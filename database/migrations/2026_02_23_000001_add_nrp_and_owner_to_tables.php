<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // USERS: tambah NRP kalau belum ada
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nrp')) {
                $table->string('nrp')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'pangkat')) {
                $table->string('pangkat')->nullable()->after('nrp');
            }
        });

        // BARANGS: tambah user_id (pemilik) + gambar kalau belum ada
        Schema::table('barangs', function (Blueprint $table) {
            if (!Schema::hasColumn('barangs', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('barangs', 'gambar')) {
                $table->string('gambar')->nullable()->after('user_id');
            }
        });

        // FK (SQLite kadang rewel, jadi kita amanin hanya kalau kolom ada)
        // Kalau SQLite kamu error FK, boleh skip bagian FK ini.
        // Schema::table('barangs', function (Blueprint $table) {
        //     $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        // });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            if (Schema::hasColumn('barangs', 'gambar')) $table->dropColumn('gambar');
            if (Schema::hasColumn('barangs', 'user_id')) $table->dropColumn('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'pangkat')) $table->dropColumn('pangkat');
            if (Schema::hasColumn('users', 'nrp')) $table->dropColumn('nrp');
        });
    }
};