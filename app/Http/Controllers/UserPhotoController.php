<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foto;
use App\Models\Album;

class UserPhotoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $photos = Foto::where('UserID', auth()->id())->latest('TanggalUnggah')->get();
        return view('user.dashboard', compact('photos'));
    }

    public function create()
    {
        $albums = Album::orderBy('NamaAlbum')->get();
        return view('user.photos.create', compact('albums'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'JudulFoto' => 'required|string|max:255',
            'DeskripsiFoto' => 'nullable|string',
            'AlbumID' => 'nullable|integer|exists:albums,AlbumID',
            'file' => 'required|file|mimes:jpg,jpeg,png,gif|max:5120',
        ]);

        $file = $request->file('file');
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-_\.]/', '_', $file->getClientOriginalName());
        $file->move(public_path('uploads'), $filename);
        $data['LokasiFile'] = 'uploads/' . $filename;
        $data['UserID'] = auth()->id();
        $data['TanggalUnggah'] = now();
        Foto::create($data);
        return redirect()->route('user.dashboard')->with('success','Foto diunggah');
    }

    public function edit($id)
    {
        $photo = Foto::where('FotoID',$id)->where('UserID', auth()->id())->firstOrFail();
        $albums = Album::orderBy('NamaAlbum')->get();
        return view('user.photos.edit', compact('photo','albums'));
    }

    public function update(Request $request, $id)
    {
        $photo = Foto::where('FotoID',$id)->where('UserID', auth()->id())->firstOrFail();
        $data = $request->validate([
            'JudulFoto' => 'required|string|max:255',
            'DeskripsiFoto' => 'nullable|string',
            'AlbumID' => 'nullable|integer|exists:albums,AlbumID',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,gif|max:5120',
        ]);
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-_\.]/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads'), $filename);
            if ($photo->LokasiFile && file_exists(public_path($photo->LokasiFile))) {
                @unlink(public_path($photo->LokasiFile));
            }
            $data['LokasiFile'] = 'uploads/' . $filename;
        }
        $photo->update($data);
        return redirect()->route('user.dashboard')->with('success','Foto diperbarui');
    }

    public function destroy($id)
    {
        $photo = Foto::where('FotoID',$id)->where('UserID', auth()->id())->firstOrFail();
        if ($photo->LokasiFile && file_exists(public_path($photo->LokasiFile))) {
            @unlink(public_path($photo->LokasiFile));
        }
        $photo->delete();
        return redirect()->route('user.dashboard')->with('success','Foto dihapus');
    }
}
