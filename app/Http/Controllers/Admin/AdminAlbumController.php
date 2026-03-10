<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Album;

class AdminAlbumController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','is_admin']);
    }

    public function index()
    {
        $albums = Album::orderBy('NamaAlbum')->paginate(12);
        return view('admin.albums.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.albums.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'nullable|string',
            'TanggalDibuat' => 'nullable|date',
        ]);
        $data['UserID'] = auth()->id();
        Album::create($data);
        return redirect()->route('admin.albums.index')->with('success','Album dibuat');
    }

    public function edit($id)
    {
        $album = Album::where('AlbumID',$id)->firstOrFail();
        return view('admin.albums.edit', compact('album'));
    }

    public function update(Request $request, $id)
    {
        $album = Album::where('AlbumID',$id)->firstOrFail();
        $data = $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'nullable|string',
            'TanggalDibuat' => 'nullable|date',
        ]);
        $album->update($data);
        return redirect()->route('admin.albums.index')->with('success','Album diperbarui');
    }

    public function destroy($id)
    {
        $album = Album::where('AlbumID',$id)->firstOrFail();
        $album->delete();
        return redirect()->route('admin.albums.index')->with('success','Album dihapus');
    }
}
