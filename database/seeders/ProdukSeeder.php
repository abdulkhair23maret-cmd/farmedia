<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProdukSeeder extends Seeder
{
    private string $tabel = 'products';
    private int $mitraId = 1; // produk akan masuk ke mitra dengan id ini

    public function run(): void
    {
        $data = json_decode(File::get(database_path('seeders/data/produk.json')), true);
        $adaTimestamp = Schema::hasColumn($this->tabel, 'created_at');

        foreach ($data as $p) {
            // salin foto ke storage/app/public/produk
            $src = database_path('seeders/images/' . $p['foto']);
            Storage::disk('public')->put('produk/' . $p['foto'], File::get($src));

            $row = [
                'mitra_id'         => $this->mitraId,
                'nama_produk'      => $p['nama'],
                'kategori_produk'  => $p['kategori'],
                'deskripsi_produk' => $p['deskripsi'],
                'harga'            => $p['harga'],
                'stok'             => $p['stok'],
                'berat'            => $p['berat'],
                'foto_produk'      => 'produk/' . $p['foto'],
            ];

            if ($adaTimestamp) {
                $row['created_at'] = now();
                $row['updated_at'] = now();
            }

            DB::table($this->tabel)->insert($row);
        }
    }
}
