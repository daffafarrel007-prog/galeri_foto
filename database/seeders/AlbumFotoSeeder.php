<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Album;
use App\Models\Foto;
use App\Models\User;
use Illuminate\Support\Str;

class AlbumFotoSeeder extends Seeder
{
    public function run()
    {
        // ensure a user exists
        $user = User::first() ?? User::factory()->create([ 'email' => 'admin@example.com', 'name' => 'Admin' ]);

        $albums = [
            ['NamaAlbum' => 'Pemandangan', 'Deskripsi' => 'Foto pemandangan alam'],
            ['NamaAlbum' => 'Kota', 'Deskripsi' => 'Suasana kota'],
            ['NamaAlbum' => 'Potret', 'Deskripsi' => 'Foto potret manusia'],
        ];

        foreach ($albums as $a) {
            $album = Album::create(array_merge($a, ['UserID' => $user->id]));

            for ($i=1;$i<=4;$i++) {
                Foto::create([
                    'JudulFoto' => $album->NamaAlbum . ' #' . $i,
                    'DeskripsiFoto' => 'Contoh foto ' . $i,
                    'TanggalUnggah' => now(),
                    'LokasiFile' => 'images/sample-' . (($i%3)+1) . '.jpg',
                    'AlbumID' => $album->AlbumID,
                    'UserID' => $user->id,
                ]);
            }
        }
    }
}
