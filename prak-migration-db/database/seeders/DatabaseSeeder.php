<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Penjualan::create(['name' => 'Water Gun', 'code' => 'TOY#GW01', 'category' => 'Water Games', 'price' => 100, 'stock_count' => 1000]);
        Penjualan::create(['name' => 'Word Puzzles', 'code' => 'TOY#PZ01', 'category' => 'Puzzles', 'price' => 200, 'stock_count' => 200]);
        Penjualan::create(['name' => 'Basket Ball', 'code' => 'TOY#BB01', 'category' => 'Outdoor Toys', 'price' => 2000, 'stock_count' => 500]);
        // Anggota::create(['nama' => 'Ani']);
        // Anggota::create(['nama' => 'Budi']);
        // Anggota::create(['nama' => 'Citra']);
        
        // Buku::create(['judul' => 'Pemrograman Web']);
        // Buku::create(['judul' => 'Basis Data']);
        
        // Peminjaman::create(['anggota_id' => 1, 'buku_id' => 1, 'tanggal_pinjam' => '2026=12=01']);
        // Peminjaman::create(['anggota_id' => 1, 'buku_id' => 2, 'tanggal_pinjam' => '2026=12=02']);
        // Peminjaman::create(['anggota_id' => 2, 'buku_id' => 2, 'tanggal_pinjam' => '2026=12=03']);
        // User::factory(10)->create();
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
