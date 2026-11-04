# Test Case Sistem DAM Ponpes

Dokumen ini disusun berdasarkan route, komponen Livewire, controller, dan validasi yang saat ini ada di aplikasi. Jalankan setiap skenario pada data uji yang sesuai, lalu centang hasil pada kolom **Kesimpulan**.

Catatan: role aplikasi yang terimplementasi saat ini adalah `admin` dan `user`. Istilah wali kelas/guru perlu dipetakan ke role `user` atau ditambahkan sebagai role baru sebelum diuji sebagai role terpisah.

## Daftar Modul

| Modul | Cakupan Test Case |
|---|---:|
| 1. Autentikasi | 1-6 |
| 2. Dashboard dan Akses Sistem | 7-12 |
| 3. Galeri Aset | 13-19 |
| 4. Upload Aset | 20-27 |
| 5. Manajemen dan Versi Aset | 28-41 |
| 6. Koleksi | 42-47 |
| 7. Share Link dan Download Publik | 48-52 |
| 8. Portal Publik | 53-55 |
| 9. Master Data | 56-59 |
| 10. Manajemen Pengguna | 60-65 |
| 11. Informasi, Keamanan, dan Umum | 66-70 |

## Modul 1: Autentikasi

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 1 | Login Valid | Memasukkan username dan password yang benar serta terdaftar di database. | Sistem memvalidasi kredensial dan mengarahkan pengguna ke Dashboard. | [ ] Valid<br>[ ] Tidak valid |
| 2 | Login Invalid | Memasukkan kombinasi username/password yang salah. | Sistem menolak akses, menampilkan pesan `Username atau password yang Anda masukkan salah.`, dan mengosongkan password. | [ ] Valid<br>[ ] Tidak valid |
| 3 | Login Field Kosong | Mengirim form login tanpa mengisi username dan/atau password. | Validasi menampilkan pesan `Username wajib diisi.` dan/atau `Password wajib diisi.`. | [ ] Valid<br>[ ] Tidak valid |
| 4 | Login Minimum Karakter | Mengisi username atau password kurang dari 6 karakter. | Validasi menampilkan pesan minimum 6 karakter dan login tidak diproses. | [ ] Valid<br>[ ] Tidak valid |
| 5 | Remember Me | Login dengan opsi Remember Me aktif, lalu menutup dan membuka kembali browser. | Sesi login dipertahankan sesuai konfigurasi aplikasi. | [ ] Valid<br>[ ] Tidak valid |
| 6 | Tampilkan Password | Menekan ikon mata pada kolom password setelah password terisi. | Karakter password terlihat dan dapat disembunyikan kembali. | [ ] Valid<br>[ ] Tidak valid |

## Modul 2: Dashboard dan Akses Sistem

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 7 | Akses Dashboard | Mengakses `/dashboard` setelah login. | Dashboard tampil dengan jumlah aset, kategori, tag, aset terbaru, aset populer, ringkasan kategori, dan tipe file. | [ ] Valid<br>[ ] Tidak valid |
| 8 | Proteksi Halaman Internal | Mengakses `/dashboard`, `/gallery`, atau `/collections` tanpa login. | Sistem menolak akses dan mengarahkan pengguna ke halaman login. | [ ] Valid<br>[ ] Tidak valid |
| 9 | Role Admin | Login sebagai pengguna dengan role `admin`. | Menu dan aksi admin, termasuk pengaturan, master data, manajemen pengguna, edit, dan hapus aset, tersedia. | [ ] Valid<br>[ ] Tidak valid |
| 10 | Role User | Login sebagai pengguna dengan role `user`. | Pengguna dapat mengakses fitur yang diizinkan, tetapi tidak dapat membuka halaman/aksi khusus admin. | [ ] Valid<br>[ ] Tidak valid |
| 11 | Proteksi URL Admin | Login sebagai `user`, lalu membuka `/settings`, `/categories`, `/tags`, `/users`, atau URL edit aset. | Sistem mengembalikan akses ditolak atau menolak aksi admin. | [ ] Valid<br>[ ] Tidak valid |
| 12 | Logout | Menekan tombol Logout setelah login. | Sesi dihapus, token sesi diperbarui, dan pengguna diarahkan ke `/login`. | [ ] Valid<br>[ ] Tidak valid |

## Modul 3: Galeri Aset

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 13 | Tampilkan Galeri | Membuka menu Galeri setelah login. | Daftar aset tampil dengan kategori, tag, tipe file, pagination, dan informasi aset yang tersedia. | [ ] Valid<br>[ ] Tidak valid |
| 14 | Cari Aset | Memasukkan kata kunci yang cocok dengan judul aset. | Hanya aset dengan judul yang sesuai yang ditampilkan. | [ ] Valid<br>[ ] Tidak valid |
| 15 | Cari Berdasarkan Tag | Memasukkan kata kunci yang cocok dengan nama tag aset. | Aset yang memiliki tag sesuai ditampilkan. | [ ] Valid<br>[ ] Tidak valid |
| 16 | Filter Kategori | Memilih satu kategori pada filter galeri. | Galeri hanya menampilkan aset dari kategori tersebut. | [ ] Valid<br>[ ] Tidak valid |
| 17 | Filter Tipe File | Memilih tipe file, misalnya `jpg` atau `pdf`. | Galeri hanya menampilkan aset dengan tipe file yang dipilih. | [ ] Valid<br>[ ] Tidak valid |
| 18 | Urutan Aset | Memilih urutan terbaru dan terlama. | Data tersusun berdasarkan waktu terbaru atau terlama sesuai pilihan. | [ ] Valid<br>[ ] Tidak valid |
| 19 | Reset Filter | Menggunakan pencarian/filter lalu menekan Reset Filter. | Pencarian, kategori, tipe file, dan urutan kembali ke nilai awal. | [ ] Valid<br>[ ] Tidak valid |

## Modul 4: Upload Aset

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 20 | Upload Aset Tunggal | Login sebagai `admin` atau `user`, mengisi judul, kategori, tag opsional, dan file dengan format yang diizinkan, lalu menyimpan. | Aset tersimpan, file masuk storage, tag terhubung, pesan `Aset berhasil diunggah.` tampil, dan aset muncul di galeri. | [ ] Valid<br>[ ] Tidak valid |
| 21 | Validasi Upload Aset | Mengosongkan judul/kategori/file atau mengunggah format file yang tidak diizinkan. | Sistem menolak penyimpanan dan menampilkan pesan validasi pada field terkait. | [ ] Valid<br>[ ] Tidak valid |
| 22 | Batas Ukuran Upload Tunggal | Mengunggah file yang melebihi batas ukuran upload. | Sistem menolak file dan menampilkan pesan ukuran maksimum. | [ ] Valid<br>[ ] Tidak valid |
| 23 | Tambah Kategori Saat Upload | Login sebagai `admin`, membuka modal tambah kategori, mengisi data valid, lalu menyimpan. | Kategori dibuat dan otomatis terpilih pada form upload. | [ ] Valid<br>[ ] Tidak valid |
| 24 | Tambah Tag Saat Upload | Login sebagai `admin`, membuka modal tambah tag, mengisi nama valid, lalu menyimpan. | Tag dibuat dan otomatis terpilih pada form upload. | [ ] Valid<br>[ ] Tidak valid |
| 25 | Upload Massal Valid | Memilih beberapa file valid, kategori, dan tag, lalu menjalankan upload massal. | Semua file tersimpan sebagai aset, judul dibentuk dari nama file, dan pesan berhasil tampil. | [ ] Valid<br>[ ] Tidak valid |
| 26 | Upload Massal Tanpa File | Menjalankan upload massal tanpa memilih file. | Sistem menolak proses dan menampilkan pesan file wajib diisi. | [ ] Valid<br>[ ] Tidak valid |
| 27 | Batas Total Upload Massal | Memilih file-file valid dengan total ukuran lebih dari 100 MB. | Sistem menolak proses dan menampilkan pesan total ukuran tidak boleh melebihi 100 MB. | [ ] Valid<br>[ ] Tidak valid |

## Modul 5: Manajemen dan Versi Aset

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 28 | Detail Aset | Membuka salah satu aset dari galeri. | Detail aset tampil beserta kategori, tag, pembuat, riwayat versi, dan aksi yang diizinkan. | [ ] Valid<br>[ ] Tidak valid |
| 29 | Download Aset | Menekan tombol download pada aset yang file-nya tersedia. | File terunduh dengan nama berbasis judul aset dan `download_count` bertambah satu. | [ ] Valid<br>[ ] Tidak valid |
| 30 | Download File Hilang | Mencoba download aset yang file fisiknya tidak ada di storage. | Sistem menampilkan respons `404` dan tidak mengunduh file. | [ ] Valid<br>[ ] Tidak valid |
| 31 | Download Massal | Memilih minimal satu aset lalu menekan download massal. | Sistem menghasilkan file ZIP yang berisi aset terpilih dan jumlah download aset bertambah. | [ ] Valid<br>[ ] Tidak valid |
| 32 | Download Massal Tanpa Pilihan | Menekan download massal tanpa memilih aset. | Sistem menampilkan pesan `Silakan pilih minimal 1 aset.` dan tidak membuat ZIP. | [ ] Valid<br>[ ] Tidak valid |
| 33 | Edit Aset Admin | Login sebagai `admin`, mengubah judul, deskripsi, kategori, tag, dan/atau file, lalu menyimpan. | Data aset diperbarui, file lama dihapus bila diganti, dan pengguna diarahkan ke detail aset. | [ ] Valid<br>[ ] Tidak valid |
| 34 | Edit Aset Nonadmin | Login sebagai `user` lalu mencoba membuka atau menjalankan edit aset. | Akses ditolak dan data aset tidak berubah. | [ ] Valid<br>[ ] Tidak valid |
| 35 | Hapus Aset Admin | Login sebagai `admin`, memilih aset, lalu menghapusnya. | File dan thumbnail dihapus dari storage, data aset dihapus, dan pesan berhasil tampil. | [ ] Valid<br>[ ] Tidak valid |
| 36 | Hapus Aset Nonadmin | Login sebagai `user`, lalu mencoba menghapus aset. | Sistem menolak aksi dengan pesan bahwa hanya Admin yang dapat menghapus aset. | [ ] Valid<br>[ ] Tidak valid |
| 37 | Upload Versi Baru | Login sebagai `admin` atau `user`, mengunggah file versi baru pada detail aset. | Versi baru dibuat, aset utama memakai file terbaru, dan riwayat versi bertambah. | [ ] Valid<br>[ ] Tidak valid |
| 38 | Validasi Versi Baru | Mengunggah versi baru tanpa file atau dengan format tidak diizinkan. | Sistem menolak proses dan menampilkan validasi. | [ ] Valid<br>[ ] Tidak valid |
| 39 | Restore Versi Aset | Login sebagai `admin`, memilih versi lama, lalu menjalankan Restore. | File utama diganti dengan versi terpilih dan dibuat catatan versi pemulihan baru. | [ ] Valid<br>[ ] Tidak valid |
| 40 | Hapus Riwayat Versi | Login sebagai `admin`, menghapus versi lama yang bukan file aktif. | File versi dan catatan riwayat dihapus, lalu pesan berhasil tampil. | [ ] Valid<br>[ ] Tidak valid |
| 41 | Cegah Hapus Versi Aktif | Mencoba menghapus versi yang sedang digunakan aset. | Sistem menolak penghapusan dan menampilkan pesan bahwa versi aktif tidak dapat dihapus. | [ ] Valid<br>[ ] Tidak valid |

## Modul 6: Koleksi

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 42 | Kelola Koleksi | Membuat koleksi dengan nama, deskripsi, dan status publik/private yang valid. | Koleksi tersimpan dan tampil pada daftar koleksi. | [ ] Valid<br>[ ] Tidak valid |
| 43 | Validasi Koleksi | Menyimpan koleksi tanpa nama atau dengan nama kurang dari 3 karakter. | Sistem menolak penyimpanan dan menampilkan validasi. | [ ] Valid<br>[ ] Tidak valid |
| 44 | Edit/Hapus Koleksi Milik Sendiri | Membuat koleksi sebagai `user`, lalu mengedit dan menghapus koleksi tersebut. | Perubahan tersimpan dan koleksi dapat dihapus oleh pemiliknya. | [ ] Valid<br>[ ] Tidak valid |
| 45 | Proteksi Koleksi Milik User Lain | Sebagai `user`, mencoba mengedit atau menghapus koleksi milik user lain. | Sistem menolak aksi dan menampilkan pesan hanya koleksi milik sendiri yang dapat dikelola. | [ ] Valid<br>[ ] Tidak valid |
| 46 | Kelola Koleksi Admin | Sebagai `admin`, membuka dan mengelola koleksi pengguna lain. | Admin dapat melihat, mengedit, dan menghapus koleksi sesuai hak akses admin. | [ ] Valid<br>[ ] Tidak valid |
| 47 | Tambah Aset ke Koleksi | Pada detail aset, memilih satu atau beberapa koleksi lalu menyimpan. | Relasi aset-koleksi tersimpan dan pesan pengaturan koleksi diperbarui tampil. | [ ] Valid<br>[ ] Tidak valid |

## Modul 7: Share Link dan Download Publik

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 48 | Share Link Aset | Membuat share link aset dengan masa berlaku tertentu tanpa password, lalu membukanya sebagai tamu. | Tautan dapat dibuka tanpa login dan menampilkan aset yang dibagikan. | [ ] Valid<br>[ ] Tidak valid |
| 49 | Share Link Berpassword | Membuat share link dengan password, membuka tautan, lalu memasukkan password benar. | Halaman password tampil terlebih dahulu; password benar membuka aset dan mengizinkan download. | [ ] Valid<br>[ ] Tidak valid |
| 50 | Password Share Link Salah | Memasukkan password yang salah pada share link. | Akses tidak dibuka dan pesan `Kata sandi yang dimasukkan salah.` tampil. | [ ] Valid<br>[ ] Tidak valid |
| 51 | Share Link Kedaluwarsa | Membuka share link setelah masa berlaku berakhir. | Sistem menolak akses dengan respons `410` dan pesan tautan sudah kedaluwarsa. | [ ] Valid<br>[ ] Tidak valid |
| 52 | Download dari Share Link | Menekan download dari share link aset atau koleksi yang masih valid. | Aset terunduh atau koleksi diunduh sebagai ZIP, dan jumlah download bertambah. | [ ] Valid<br>[ ] Tidak valid |

## Modul 8: Portal Publik

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 53 | Portal Publik | Membuka `/public` tanpa login. | Portal hanya menampilkan aset yang memiliki status publik. | [ ] Valid<br>[ ] Tidak valid |
| 54 | Filter Portal Publik | Mencari aset publik, memilih kategori/tipe file, dan mengubah urutan. | Hanya aset publik yang sesuai pencarian/filter/urutan yang tampil. | [ ] Valid<br>[ ] Tidak valid |
| 55 | Kerahasiaan Aset Privat | Membuka portal publik dan mencari aset yang statusnya privat. | Aset privat tidak ditampilkan pada portal publik. | [ ] Valid<br>[ ] Tidak valid |

## Modul 9: Master Data

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 56 | Manajemen Kategori Admin | Sebagai `admin`, menambah, mengedit, dan menghapus kategori dari menu kategori/pengaturan. | Operasi CRUD berhasil dan daftar kategori diperbarui. | [ ] Valid<br>[ ] Tidak valid |
| 57 | Validasi Kategori | Menyimpan kategori tanpa nama atau nama kurang dari 3 karakter. | Sistem menolak data dan menampilkan validasi. | [ ] Valid<br>[ ] Tidak valid |
| 58 | Manajemen Tag Admin | Sebagai `admin`, menambah, mengedit, dan menghapus tag. | Operasi CRUD berhasil dan daftar tag diperbarui. | [ ] Valid<br>[ ] Tidak valid |
| 59 | Validasi Tag Duplikat | Menambahkan tag dengan nama yang sudah terdaftar. | Sistem menolak data karena nama tag harus unik. | [ ] Valid<br>[ ] Tidak valid |

## Modul 10: Manajemen Pengguna

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 60 | Manajemen Pengguna | Sebagai `admin`, menambah user dengan nama, username, password, dan role yang valid. | Pengguna tersimpan dan dapat login menggunakan kredensial tersebut. | [ ] Valid<br>[ ] Tidak valid |
| 61 | Edit Pengguna | Sebagai `admin`, mengubah data user tanpa mengisi password baru. | Data non-password berubah dan password lama tetap dapat digunakan. | [ ] Valid<br>[ ] Tidak valid |
| 62 | Validasi Pengguna | Menyimpan user dengan username kurang dari 6 karakter, password kurang dari 6 karakter, atau role selain `admin`/`user`. | Sistem menolak penyimpanan dan menampilkan validasi field terkait. | [ ] Valid<br>[ ] Tidak valid |
| 63 | Username Case Normalization | Menambahkan user dengan username menggunakan huruf kapital atau spasi di awal/akhir. | Username disimpan dalam huruf kecil dan spasi luar dihapus. | [ ] Valid<br>[ ] Tidak valid |
| 64 | Hapus Pengguna Lain | Sebagai `admin`, menghapus pengguna lain. | Pengguna terhapus dari daftar. | [ ] Valid<br>[ ] Tidak valid |
| 65 | Cegah Hapus Akun Sendiri | Sebagai `admin`, mencoba menghapus akun yang sedang digunakan. | Sistem menolak dengan pesan `Akun yang sedang digunakan tidak dapat dihapus.`. | [ ] Valid<br>[ ] Tidak valid |

## Modul 11: Informasi, Keamanan, dan Umum

| No | Test Case | Skenario Pengujian | Hasil yang Diharapkan | Kesimpulan |
|---:|---|---|---|---|
| 66 | Halaman Tentang | Membuka menu Tentang setelah login. | Informasi aplikasi tampil dan halaman dapat diakses tanpa mengubah data. | [ ] Valid<br>[ ] Tidak valid |
| 67 | Rate Limit Login | Mengirim percobaan login berulang melebihi batas route login. | Sistem menerapkan throttling dan menolak sementara permintaan berlebih. | [ ] Valid<br>[ ] Tidak valid |
| 68 | Rate Limit Verifikasi Share | Mengirim verifikasi password share link berulang melebihi 5 kali per menit. | Sistem menerapkan throttling pada endpoint verifikasi. | [ ] Valid<br>[ ] Tidak valid |
| 69 | Pagination | Memiliki lebih banyak data daripada kapasitas satu halaman, lalu berpindah halaman pada galeri, koleksi, kategori, tag, atau pengguna. | Data halaman berikutnya tampil tanpa duplikasi atau kehilangan data. | [ ] Valid<br>[ ] Tidak valid |
| 70 | Konsistensi Data Setelah Hapus | Menghapus kategori, tag, koleksi, atau aset yang sudah digunakan pada relasi. | Sistem menangani relasi sesuai aturan database tanpa error fatal dan tampilan tetap konsisten. | [ ] Valid<br>[ ] Tidak valid |
