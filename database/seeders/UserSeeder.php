<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin', 'email' => 'admin@sipesma.com', 'nip' => '123456', 'role' => 'admin', 'password' => Hash::make('admin123')],
            ['name' => 'Panitia Sidang', 'email' => 'panitia@sipesma.com', 'nip' => 'PNT001', 'role' => 'panitia', 'password' => Hash::make('panitia123')],
            ['name' => 'Dr. Ahmad Fauzi, M.Kom', 'email' => 'ahmad.fauzi@unfari.ac.id', 'nip' => '198501001', 'role' => 'penguji', 'password' => Hash::make('penguji123')],
            ['name' => 'Dr. Siti Nurhaliza, M.T', 'email' => 'siti.nurhaliza@unfari.ac.id', 'nip' => '198502002', 'role' => 'penguji', 'password' => Hash::make('penguji123')],
            ['name' => 'Prof. Dedi Hartono, Ph.D', 'email' => 'dedi.hartono@unfari.ac.id', 'nip' => '198507007', 'role' => 'penguji', 'password' => Hash::make('penguji123')],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(['email' => $user['email']], $user);
        }

        // Mahasiswa akan didaftarkan oleh admin, tidak perlu seed dummy data
        // Data mahasiswa akan dibuat saat admin menambahkan user baru

        // Sample Announcements
        \App\Models\Announcement::create([
            'title' => 'Pengumuman Jadwal Sidang',
            'content' => 'Jadwal sidang periode ini telah tersedia. Silakan cek jadwal masing-masing di menu sidang.',
            'type' => 'info',
            'is_active' => true
        ]);

        \App\Models\Announcement::create([
            'title' => 'Batas Waktu Pendaftaran',
            'content' => 'Batas waktu pendaftaran sidang adalah tanggal 31 Januari 2026. Pastikan semua berkas sudah lengkap.',
            'type' => 'warning',
            'is_active' => true
        ]);
    }
}