<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProdukTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_product_with_photo(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $response = $this->post('/produk', [
            'nama_produk' => 'Sepatu Test',
            'merek' => 'Merek Test',
            'kategori' => 'sepatu',
            'warna' => 'Hitam',
            'ukuran' => '42',
            'berat' => 500,
            'harga' => 250000,
            'stok' => 10,
            'deskripsi' => 'Deskripsi test',
            'foto' => $this->fakeImage('sepatu.png', 'image/png'),
        ]);

        $response->assertRedirect('/produk');

        $produk = Produk::where('nama_produk', 'Sepatu Test')->firstOrFail();
        Storage::disk('public')->assertExists($produk->foto);
    }

    public function test_admin_can_replace_and_delete_product_photo(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $produk = Produk::create([
            'nama_produk' => 'Produk Lama',
            'merek' => 'Merek Lama',
            'kategori' => 'pakaian',
            'warna' => null,
            'ukuran' => null,
            'berat' => 250,
            'harga' => 100000,
            'stok' => 5,
            'deskripsi' => 'Deskripsi lama',
            'foto' => $this->fakeImage('lama.png', 'image/png')->store('produk', 'public'),
        ]);

        $fotoLama = $produk->foto;

        $this->put("/produk/{$produk->id}", [
            'nama_produk' => 'Produk Baru',
            'merek' => 'Merek Baru',
            'kategori' => 'pakaian',
            'warna' => null,
            'ukuran' => null,
            'berat' => 300,
            'harga' => 150000,
            'stok' => 8,
            'deskripsi' => 'Deskripsi baru',
            'foto' => $this->fakeImage('baru.png', 'image/png'),
        ])->assertRedirect('/produk');

        $produk->refresh();
        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($produk->foto);

        $this->delete("/produk/{$produk->id}")->assertRedirect('/produk');
        Storage::disk('public')->assertMissing($produk->foto);
        $this->assertDatabaseMissing('produk', ['id' => $produk->id]);
    }

    private function actingAsAdmin(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($user);
    }

    private function fakeImage(string $name, string $mimeType): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $png)->mimeType($mimeType);
    }
}
