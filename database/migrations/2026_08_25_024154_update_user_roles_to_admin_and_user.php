<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('role', 'super_admin')->update(['role' => 'admin']);

        Schema::table('users', function ($table) {
            $table->enum('role', ['admin', 'user'])->default('user')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function ($table) {
            $table->enum('role', ['super_admin', 'admin'])->default('admin')->change();
        });

        DB::table('users')->where('role', 'admin')->update(['role' => 'super_admin']);
    }
};
