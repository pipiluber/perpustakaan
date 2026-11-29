<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $consoles = [
            'Nintendo Switch',
            'Nintendo Switch Lite',
            'Nintendo Switch OLED',
            'Nintendo Switch 2',
            'Wii U',
            'Nintendo Wii',
            'Nintendo GameCube',
            'Nintendo 64',
            'Super Nintendo (SNES)',
            'Nintendo Entertainment System (NES)',
            'Famicom',
            'Super Famicom',
            'Game Boy',
            'Game Boy Color',
            'Game Boy Advance',
            'Game Boy Advance SP',
            'Nintendo DS',
            'Nintendo DSi',
            'Nintendo 3DS',
            'New Nintendo 3DS',
            'Nintendo 2DS',
            'Virtual Boy',
        ];

        // Merge typo 'NintendoSwicth' into 'Nintendo Switch' without losing books
        $typo = Kategori::where('nama_kategori', 'NintendoSwicth')->first();
        $switch = Kategori::firstOrCreate(['nama_kategori' => 'Nintendo Switch']);

        if ($typo && $typo->id !== $switch->id) {
            Buku::where('kategori_id', $typo->id)->update(['kategori_id' => $switch->id]);
            $typo->delete();
        }

        // Remove non-console categories that have no books attached
        Kategori::withCount('bukus')
            ->whereNotIn('nama_kategori', $consoles)
            ->get()
            ->each(function (Kategori $kategori) {
                if ($kategori->bukus_count === 0) {
                    $kategori->delete();
                }
            });

        foreach ($consoles as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }
    }
}
