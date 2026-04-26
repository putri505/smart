<?php

namespace Database\Seeders;

use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'username' => 'admin',
            'email'    => 'admin@smartsarpras.sch.id',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // Create Siswa
        $naya = User::create([
            'username' => 'NayaYaa98',
            'email'    => 'Naya8@gmail.com',
            'password' => Hash::make('naya123'),
            'role'     => 'siswa',
        ]);

        $arya = User::create([
            'username' => 'Arya123',
            'email'    => 'arya@gmail.com',
            'password' => Hash::make('arya123'),
            'role'     => 'siswa',
        ]);

        $rara = User::create([
            'username' => 'Rara456',
            'email'    => 'rara@gmail.com',
            'password' => Hash::make('rara123'),
            'role'     => 'siswa',
        ]);

        $emir = User::create([
            'username' => 'Emir789',
            'email'    => 'emir@gmail.com',
            'password' => Hash::make('emir123'),
            'role'     => 'siswa',
        ]);

        // Laporan Naya
        $l1 = Laporan::create([
            'user_id'         => $naya->id,
            'judul'           => 'Keramik WC Wanita Pecah',
            'kategori'        => 'Kerusakan',
            'lokasi'          => 'Samping Masjid',
            'deskripsi'       => 'Keramik di WC wanita dekat masjid pecah dan membahayakan pengguna.',
            'status'          => 'proses',
            'tanggapan_admin' => null,
        ]);

        $l2 = Laporan::create([
            'user_id'         => $naya->id,
            'judul'           => 'PC Lab B Rusak',
            'kategori'        => 'Kerusakan',
            'lokasi'          => 'Lab B',
            'deskripsi'       => 'PC nomor 5 di Lab B tidak bisa menyala.',
            'status'          => 'selesai',
            'tanggapan_admin' => 'PC telah diperbaiki oleh teknisi, sudah bisa digunakan kembali.',
        ]);
        $l2->created_at = now()->subDays(18);
        $l2->save();

        $l3 = Laporan::create([
            'user_id'         => $naya->id,
            'judul'           => 'Kursi Lab Rusak',
            'kategori'        => 'Kerusakan',
            'lokasi'          => 'Lab A',
            'deskripsi'       => 'Beberapa kursi di Lab A kakinya patah.',
            'status'          => 'ditolak',
            'tanggapan_admin' => 'Laporan tidak sesuai prosedur, harap lampirkan foto kerusakan.',
        ]);
        $l3->created_at = now()->subDays(10);
        $l3->save();

        // Laporan Arya
        Laporan::create([
            'user_id'   => $arya->id,
            'judul'     => 'Air Toilet Mati',
            'kategori'  => 'Kebersihan',
            'lokasi'    => 'Toilet Wanita',
            'deskripsi' => 'Air di toilet wanita tidak mengalir.',
            'status'    => 'ditolak',
            'tanggapan_admin' => 'Sudah dicek, pompa air masih berfungsi normal.',
        ]);

        // Laporan Emir
        Laporan::create([
            'user_id'   => $emir->id,
            'judul'     => 'AC Lab A Rusak',
            'kategori'  => 'Fasilitas',
            'lokasi'    => 'Lab A',
            'deskripsi' => 'AC di Lab A tidak dingin, menyebabkan ruangan panas.',
            'status'    => 'selesai',
            'tanggapan_admin' => 'AC sudah diperbaiki oleh teknisi.',
        ]);

        // Notifikasi untuk Naya
        Notifikasi::create([
            'user_id'    => $naya->id,
            'laporan_id' => $l3->id,
            'judul'      => 'Laporan Ditolak',
            'pesan'      => "Laporan 'Kursi Lab Rusak' telah ditolak. Alasan: Laporan tidak sesuai prosedur.",
            'tipe'       => 'ditolak',
            'is_read'    => false,
            'created_at' => now()->subMinutes(5),
        ]);

        Notifikasi::create([
            'user_id'    => $naya->id,
            'laporan_id' => $l1->id,
            'judul'      => 'Laporan Diproses',
            'pesan'      => "Laporan 'Keramik WC Wanita Pecah' sedang ditangani oleh admin.",
            'tipe'       => 'proses',
            'is_read'    => false,
            'created_at' => now()->subHours(1),
        ]);

        Notifikasi::create([
            'user_id'    => $naya->id,
            'laporan_id' => $l2->id,
            'judul'      => 'Laporan Selesai',
            'pesan'      => "Laporan 'PC Lab B Rusak' telah selesai diperbaiki.",
            'tipe'       => 'selesai',
            'is_read'    => true,
            'created_at' => now()->subDay(),
        ]);
    }
}
