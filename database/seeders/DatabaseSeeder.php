<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use App\Models\JenisTiket;
use App\Models\Kunjungan;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $petugas = User::create([
            'name' => 'Petugas',
            'email' => 'petugas@test.com',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $d = Destinasi::create([
            'nama' => 'Wisata Buntu Dengen Kambo',
            'deskripsi' => 'Destinasi wisata alam di Kota Palopo.',
            'alamat' => 'Kota Palopo',
            'jam_operasional' => '08.00 - 18.00',
        ]);

        foreach (['Gazebo', 'Toilet', 'Area Parkir', 'Spot Foto'] as $f) {
            $d->fasilitas()->create(['nama' => $f]);
        }

        $dewasa = $d->jenisTikets()->create(['nama' => 'Dewasa', 'harga' => 10000]);
        $anak = $d->jenisTikets()->create(['nama' => 'Anak-anak', 'harga' => 5000]);

        $asal = ['Palopo', 'Luwu', 'Makassar', 'Toraja'];
        for ($i = 0; $i < 30; $i++) {
            Kunjungan::create([
                'jenis_tiket_id' => rand(0, 1) ? $dewasa->id : $anak->id,
                'user_id' => $petugas->id,
                'tanggal' => now()->subDays($i)->toDateString(),
                'jumlah_pengunjung' => rand(5, 50),
                'asal_daerah' => $asal[array_rand($asal)],
            ]);
        }

        $d->ulasans()->create(['nama' => 'Andi', 'rating' => 5, 'komentar' => 'Tempatnya indah.', 'status' => 'disetujui']);
        $d->ulasans()->create(['nama' => 'Budi', 'rating' => 4, 'komentar' => 'Pemandangan bagus.', 'status' => 'menunggu']);
    }
}