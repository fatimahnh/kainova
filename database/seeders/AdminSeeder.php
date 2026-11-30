<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Membuat / mereset akun admin.
 * Jalankan: php artisan db:seed --class=AdminSeeder
 *
 * Login di /login bisa memakai username "admin" ATAU email di bawah.
 * Segera ganti password setelah berhasil masuk.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD', 'Kainova@2026');

        // updateOrCreate: aman dijalankan berulang kali (sekaligus mereset password)
        User::updateOrCreate(
            ['email' => 'admin@smkn2kra.sch.id'],
            [
                'name'     => 'admin',
                'password' => $password, // di-hash otomatis oleh cast 'hashed' pada model User
            ]
        );

        $this->command?->info('Akun admin siap. Username: admin | Email: admin@smkn2kra.sch.id | Password: ' . $password);
    }
}
