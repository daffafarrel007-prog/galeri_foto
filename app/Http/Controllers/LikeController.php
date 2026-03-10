<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LikeFoto;
use App\Models\Foto;

class LikeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function toggle(Request $request, $fotoId)
    {
        $foto = Foto::where('FotoID', $fotoId)->firstOrFail();
        $userId = auth()->id();
        $like = LikeFoto::where('FotoID', $foto->FotoID)->where('UserID', $userId)->first();
        if ($like) {
            $like->delete();
            $action = 'unliked';
        } else {
            LikeFoto::create(['FotoID' => $foto->FotoID, 'UserID' => $userId, 'TanggalLike' => now()]);
            $action = 'liked';
        }
        $likesCount = LikeFoto::where('FotoID', $foto->FotoID)->count();
        if ($request->wantsJson()) {
            return response()->json(['action' => $action, 'likes' => $likesCount]);
        }

        return back()->with('success', 'Foto ' . $action);
    }
}
