<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KomentarFoto;

class AdminCommentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','is_admin']);
    }

    public function destroy($id)
    {
        $comment = KomentarFoto::where('KomentarID', $id)->firstOrFail();
        $comment->delete();
        if (request()->wantsJson()) {
            return response()->json(['id' => $id]);
        }
        return back()->with('success','Komentar dihapus');
    }
}
