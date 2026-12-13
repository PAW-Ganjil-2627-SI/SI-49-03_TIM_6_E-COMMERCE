<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produk = [
            [
                'nama_produk' => 'Kaos Polos Cotton Combed',
                'merek' => 'Uniqlo',
                'kategori' => 'pakaian',
                'warna' => 'Hitam',
                'ukuran' => 'L',
                'berat' => 200,
                'harga' => 99000,
                'stok' => 50,
                'deskripsi' => 'Kaos polos bahan cotton combed 30s, adem dan nyaman dipakai harian.',
                'foto' => 'produk/kaos-uniqlo.jpg',
            ],
            [
                'nama_produk' => 'Hoodie Zip Fleece Premium',
                'merek' => 'H&M',
                'kategori' => 'pakaian',
                'warna' => 'Abu-abu',
                'ukuran' => 'XL',
                'berat' => 600,
                'harga' => 299000,
                'stok' => 25,
                'deskripsi' => 'Hoodie resleting bahan fleece tebal dengan kantong di kedua sisi.',
                'foto' => 'produk/hoodie-hm.jpg',
            ],
            [
                'nama_produk' => 'Sepatu Running Revolution',
                'merek' => 'Nike',
                'kategori' => 'sepatu',
                'warna' => 'Putih',
                'ukuran' => '42',
                'berat' => 800,
                'harga' => 1299000,
                'stok' => 15,
                'deskripsi' => 'Sepatu lari ringan dengan bantalan empuk untuk kenyamanan maksimal.',
                'foto' => 'produk/sepatu-nike.jpg',
            ],
            [
                'nama_produk' => 'Headphone Bluetooth Noise Cancelling',
                'merek' => 'Sony',
                'kategori' => 'elektronik',
                'warna' => 'Hitam',
                'ukuran' => null,
                'berat' => 250,
                'harga' => 1499000,
                'stok' => 20,
                'deskripsi' => 'Headphone nirkabel dengan fitur peredam bising dan baterai 30 jam.',
                'foto' => 'produk/headphone-sony.jpg',
            ],
            [
                'nama_produk' => 'Tas Ransel Laptop 15 Inch',
                'merek' => 'Eiger',
                'kategori' => 'aksesoris',
                'warna' => 'Navy',
                'ukuran' => null,
                'berat' => 900,
                'harga' => 449000,
                'stok' => 30,
                'deskripsi' => 'Ransel anti air dengan kompartemen khusus laptop sampai 15 inch.',
                'foto' => 'produk/tas-eiger.jpg',
            ],
        ];

        foreach ($produk as $item) {
            Produk::updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );
        }
    }
}