<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // name dan password boleh kosong: akun Google tidak punya password,
        // dan nama asli tidak dipakai (username dipilih klien sendiri).
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->string('password')->nullable()->change();
        });

        Schema::table('users', function (Blueprint $table) {
            // Kosong sampai klien (yang masuk lewat Google) melengkapi akunnya.
            $table->string('username', 20)->nullable()->unique()->after('id');
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->boolean('is_admin')->default(false);
            $table->timestamp('dinonaktifkan_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropUnique(['google_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'google_id', 'is_admin', 'dinonaktifkan_pada']);
        });
    }
};
