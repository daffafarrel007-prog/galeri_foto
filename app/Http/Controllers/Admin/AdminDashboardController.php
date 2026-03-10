<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Album;
use App\Models\Foto;
use App\Models\KomentarFoto;
use App\Models\LikeFoto;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','is_admin']);
    }

    public function index()
    {
        $stats = [
            'albums' => Album::count(),
            'photos' => Foto::count(),
            'comments' => KomentarFoto::count(),
            'likes' => LikeFoto::count(),
            'users' => User::count(),
        ];

        $recentPhotos = Foto::latest('TanggalUnggah')->take(6)->get();
        $recentUsers = User::latest()->take(6)->get();

        return view('admin.dashboard', compact('stats','recentPhotos','recentUsers'));
    }
}
