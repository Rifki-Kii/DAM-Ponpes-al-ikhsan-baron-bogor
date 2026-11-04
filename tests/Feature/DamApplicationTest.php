<?php

use App\Livewire\Admin\UserManager;
use App\Livewire\Asset\AssetDetail;
use App\Livewire\Asset\GalleryAsset;
use App\Livewire\Auth\Login;
use App\Livewire\Master\CategoryManager;
use App\Livewire\Master\TagManager;
use App\Models\Asset;
use App\Models\Category;
use App\Models\ShareLink;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('public');
});

test('unauthenticated user is redirected to login from root', function () {
    $response = $this->get('/');
    $response->assertRedirect(route('login'));
});

test('login page can be rendered', function () {
    $response = $this->get('/login');
    $response->assertSuccessful();
    $response->assertSee('Masuk ke panel');
    Livewire::test(Login::class)->assertSuccessful();
});

test('users can authenticate using username and password via livewire', function () {
    $user = User::factory()->create([
        'username' => 'admindam',
        'password' => Hash::make('password123'),
        'role' => 'admin',
    ]);

    Livewire::test(Login::class)
        ->set('username', 'admindam')
        ->set('password', 'password123')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

test('users cannot authenticate with invalid credentials', function () {
    User::factory()->create([
        'username' => 'admindam',
        'password' => Hash::make('password123'),
    ]);

    Livewire::test(Login::class)
        ->set('username', 'admindam')
        ->set('password', 'wrong-password')
        ->call('authenticate')
        ->assertHasErrors(['username']);

    $this->assertGuest();
});

test('authenticated admin can access dashboard and management pages', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/dashboard')->assertSuccessful();
    $this->actingAs($admin)->get('/gallery')->assertSuccessful();
    $this->actingAs($admin)->get('/collections')->assertSuccessful();
    $this->actingAs($admin)->get('/settings')->assertSuccessful();
    $this->actingAs($admin)->get('/users')->assertSuccessful();
    $this->actingAs($admin)->get('/categories')->assertSuccessful();
    $this->actingAs($admin)->get('/tags')->assertSuccessful();
    $this->actingAs($admin)->get('/about')->assertSuccessful();
});

test('regular user cannot access admin-only pages', function () {
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)->get('/dashboard')->assertSuccessful();
    $this->actingAs($user)->get('/gallery')->assertSuccessful();
    $this->actingAs($user)->get('/collections')->assertSuccessful();
    $this->actingAs($user)->get('/settings')->assertForbidden();
    $this->actingAs($user)->get('/users')->assertForbidden();
    $this->actingAs($user)->get('/categories')->assertForbidden();
    $this->actingAs($user)->get('/tags')->assertForbidden();
});

test('admin can manage users through UserManager', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin);

    Livewire::test(UserManager::class)
        ->set('name', 'Budi Santoso')
        ->set('username', 'budisantoso')
        ->set('password', 'password123')
        ->set('role', 'user')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('users', [
        'username' => 'budisantoso',
        'role' => 'user',
    ]);
});

test('admin can manage categories and tags', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    Livewire::test(CategoryManager::class)
        ->set('name', 'Dokumentasi Santri')
        ->set('description', 'Foto kegiatan santri')
        ->call('store')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('categories', ['name' => 'Dokumentasi Santri']);

    Livewire::test(TagManager::class)
        ->set('name', 'ramadhan')
        ->call('store')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('tags', ['name' => 'ramadhan']);
});

test('user can upload asset in gallery', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Brosur']);
    $tag = Tag::create(['name' => 'promosi']);

    $this->actingAs($admin);

    $file = UploadedFile::fake()->create('brosur.png', 500, 'image/png');

    Livewire::test(GalleryAsset::class)
        ->set('uploadTitle', 'Brosur PSB 2026')
        ->set('uploadCategoryId', (string) $category->id)
        ->set('uploadTagIds', [(string) $tag->id])
        ->set('uploadFile', $file)
        ->call('saveUpload')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('assets', [
        'title' => 'Brosur PSB 2026',
        'category_id' => $category->id,
        'file_type' => 'png',
    ]);
});

test('asset detail allows version management', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Dokumentasi']);
    $asset = Asset::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Logo Utama',
        'file_path' => 'assets/logo.png',
        'file_type' => 'png',
        'file_size' => 100,
    ]);

    $this->actingAs($admin);

    $newFile = UploadedFile::fake()->create('logo-v2.png', 120, 'image/png');

    Livewire::test(AssetDetail::class, ['asset' => $asset])
        ->set('newVersionFile', $newFile)
        ->set('versionDescription', 'Update warna emas')
        ->call('saveNewVersion')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('asset_versions', [
        'asset_id' => $asset->id,
        'version_number' => 2,
    ]);
});

test('share link works for public and password protected assets', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Publik']);

    $fileContent = 'Fake file content';
    Storage::disk('public')->put('assets/test.pdf', $fileContent);

    $asset = Asset::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Panduan Pendaftaran',
        'file_path' => 'assets/test.pdf',
        'file_type' => 'pdf',
        'file_size' => 50,
    ]);

    $share = ShareLink::create([
        'token' => 'token123abc',
        'shareable_type' => Asset::class,
        'shareable_id' => $asset->id,
        'password' => Hash::make('rahasia123'),
        'expires_at' => now()->addDays(7),
    ]);

    // Akses tanpa password harus menampilkan halaman password
    $this->get(route('share.show', 'token123abc'))
        ->assertSuccessful()
        ->assertSee('Masukkan Kata Sandi');

    $sessionToken = 'test-token-12345';

    // Submit password salah
    $this->from(route('share.show', 'token123abc'))
        ->withSession(['_token' => $sessionToken])
        ->post(route('share.verify', 'token123abc'), [
            'password' => 'salah',
            '_token' => $sessionToken,
        ])
        ->assertRedirect(route('share.show', 'token123abc'))
        ->assertSessionHasErrors(['password']);

    // Submit password benar
    $this->from(route('share.show', 'token123abc'))
        ->withSession(['_token' => $sessionToken])
        ->post(route('share.verify', 'token123abc'), [
            'password' => 'rahasia123',
            '_token' => $sessionToken,
        ])
        ->assertRedirect(route('share.show', 'token123abc'));

    // Akses setelah unlock harus berhasil melihat aset
    $this->withSession(['unlocked_shares' => ['token123abc']])
        ->get(route('share.show', 'token123abc'))
        ->assertSuccessful()
        ->assertSee('Panduan Pendaftaran');
});

test('public portal displays public assets', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Publik']);

    Asset::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Brosur Terbuka',
        'file_path' => 'assets/brosur.pdf',
        'file_type' => 'pdf',
        'file_size' => 50,
        'is_public' => true,
    ]);

    Asset::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Dokumen Internal',
        'file_path' => 'assets/internal.pdf',
        'file_type' => 'pdf',
        'file_size' => 50,
        'is_public' => false,
    ]);

    $this->get('/public')
        ->assertSuccessful()
        ->assertSee('Brosur Terbuka')
        ->assertDontSee('Dokumen Internal');
});

test('user can download asset directly and download count increments', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Dokumen']);

    Storage::disk('public')->put('assets/sample.pdf', 'Sample PDF Content');

    $asset = Asset::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Buku Panduan',
        'file_path' => 'assets/sample.pdf',
        'file_type' => 'pdf',
        'file_size' => 20,
        'download_count' => 0,
    ]);

    $response = $this->actingAs($admin)->get(route('assets.download', $asset));
    $response->assertSuccessful();

    $this->assertEquals(1, $asset->fresh()->download_count);
});

test('bulk download creates zip file of multiple assets', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Media']);

    Storage::disk('public')->put('assets/f1.jpg', 'fake image 1');
    Storage::disk('public')->put('assets/f2.jpg', 'fake image 2');

    $a1 = Asset::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Foto Kegiatan 1',
        'file_path' => 'assets/f1.jpg',
        'file_type' => 'jpg',
        'file_size' => 10,
    ]);

    $a2 = Asset::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Foto Kegiatan 2',
        'file_path' => 'assets/f2.jpg',
        'file_type' => 'jpg',
        'file_size' => 10,
    ]);

    $response = $this->actingAs($admin)->get(route('assets.bulk-download', ['ids' => "{$a1->id},{$a2->id}"]));
    $response->assertSuccessful();
    $response->assertHeader('content-type', 'application/zip');
});

test('admin cannot delete their own active user account', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin);

    Livewire::test(UserManager::class)
        ->call('delete', $admin->id)
        ->assertStatus(422);

    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});
