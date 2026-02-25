<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('PRAGMA foreign_keys=OFF');

        // 1) rename tabel lama
        DB::statement('ALTER TABLE users RENAME TO users_old');

        // ✅ FIX: drop index lama yang namanya bentrok
        DB::statement('DROP INDEX IF EXISTS users_email_unique');

        // 2) buat tabel users baru (tanpa CHECK constraint lama)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('pangkat')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            // ✅ role sekarang boleh apa aja, kontrolnya lewat validasi app (user/admin/super_admin)
            $table->string('role')->default('user');

            $table->rememberToken();
            $table->timestamps();
        });

        // 3) copy data
        DB::statement("
            INSERT INTO users (id, name, pangkat, email, email_verified_at, password, role, remember_token, created_at, updated_at)
            SELECT
                id,
                name,
                pangkat,
                email,
                email_verified_at,
                password,
                CASE
                    WHEN role IN ('user','admin','super_admin') THEN role
                    ELSE 'user'
                END AS role,
                remember_token,
                created_at,
                updated_at
            FROM users_old
        ");

        // 4) hapus tabel lama
        DB::statement('DROP TABLE users_old');

        DB::statement('PRAGMA foreign_keys=ON');
    }

    public function down(): void
    {
        // opsional (gak wajib rollback)
    }
};