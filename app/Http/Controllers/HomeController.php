<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Foto;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // get albums with count of fotos
        $albums = Album::withCount('fotos')->orderBy('NamaAlbum')->get();

        // recent photos with comments/likes count and eager load comments.user for AJAX
        $recentPhotos = Foto::with(['comments.user','likes'])->withCount(['comments','likes'])->latest('TanggalUnggah')->take(12)->get();

        return view('home', compact('albums', 'recentPhotos'));
    }

    public function albums(Request $request)
    {
        $q = $request->input('q');
        $query = Album::withCount('fotos')->orderBy('NamaAlbum');
        if ($q) {
            $query->where('NamaAlbum', 'like', "%{$q}%");
        }
        $albums = $query->paginate(12)->withQueryString();
        return view('albums.index', compact('albums','q'));
    }

    public function showAlbum($id)
    {
        $album = Album::with('fotos')->where('AlbumID', $id)->firstOrFail();
        return view('album.show', compact('album'));
    }

    public function showFoto($id)
    {
        $foto = Foto::with(['album','comments.user','likes'])->where('FotoID', $id)->firstOrFail();
        return view('foto.show', compact('foto'));
    }
}
