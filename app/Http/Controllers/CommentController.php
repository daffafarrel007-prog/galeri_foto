<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KomentarFoto;
use App\Models\Foto;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, $fotoId)
    {
        $foto = Foto::where('FotoID', $fotoId)->firstOrFail();
        $data = $request->validate([
            'IsiKomentar' => 'required|string|max:1000',
        ]);
        $comment = KomentarFoto::create([
            'FotoID' => $foto->FotoID,
            'UserID' => auth()->id(),
            'IsiKomentar' => $data['IsiKomentar'],
            'TanggalKomentar' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'id' => $comment->KomentarID,
                'user' => auth()->user()->name,
                'IsiKomentar' => $comment->IsiKomentar,
                'created_at' => $comment->TanggalKomentar,
            ]);
        }

        return redirect()->route('foto.show', $foto->FotoID)->with('success','Komentar terkirim');
    }

    public function destroy($id)
    {
        $c = KomentarFoto::where('KomentarID', $id)->firstOrFail();
        if ($c->UserID != auth()->id()) abort(403);
        $fotoId = $c->FotoID;
        $c->delete();

        if (request()->wantsJson()) {
            return response()->json(['id' => $id]);
        }

        return redirect()->route('foto.show', $fotoId)->with('success','Komentar dihapus');
    }
}
