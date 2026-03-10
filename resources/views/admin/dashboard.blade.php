@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 admin-dashboard-title">Dashboard Admin</h1>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-secondary">Logout</button></form>
    </div>
    <div class="col-12 col-md-10 col-lg-8">
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card admin-card text-center">
                    <div class="card-body py-4">
                        <div class="mb-2" style="font-size:2.2rem;color:#6c63ff;"><i class="bi bi-collection"></i></div>
                        <div class="fw-bold">Albums</div>
                        <div class="fs-4">{{ $stats['albums'] ?? 0 }}</div>
                        <a href="{{ route('admin.albums.index') }}" class="btn btn-sm btn-primary mt-2">Kelola</a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card admin-card text-center">
                    <div class="card-body py-4">
                        <div class="mb-2" style="font-size:2.2rem;color:#ffb347;"><i class="bi bi-image"></i></div>
                        <div class="fw-bold">Photos</div>
                        <div class="fs-4">{{ $stats['photos'] ?? 0 }}</div>
                        <a href="{{ route('admin.photos.index') }}" class="btn btn-sm btn-primary mt-2">Kelola</a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card admin-card text-center">
                    <div class="card-body py-4">
                        <div class="mb-2" style="font-size:2.2rem;color:#ff6f91;"><i class="bi bi-chat-dots"></i></div>
                        <div class="fw-bold">Comments</div>
                        <div class="fs-4">{{ $stats['comments'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card admin-card text-center">
                    <div class="card-body py-4">
                        <div class="mb-2" style="font-size:2.2rem;color:#00b894;"><i class="bi bi-heart"></i></div>
                        <div class="fw-bold">Likes</div>
                        <div class="fs-4">{{ $stats['likes'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card admin-card mb-4">
            <div class="card-body">
                <h5 class="mb-3">Foto Terbaru</h5>
                <div class="d-flex flex-wrap gap-3">
                    @foreach($recentPhotos as $p)
                        <div style="width:70px">
                            @if($p->LokasiFile)
                                <img src="{{ asset($p->LokasiFile) }}" class="admin-photo-img mb-1" style="height:48px;width:100%;object-fit:cover;border-radius:0.5rem;">
                            @else
                                <div class="bg-light" style="height:48px;display:flex;align-items:center;justify-content:center">No Image</div>
                            @endif
                            <div class="small admin-photo-title text-center">{{ $p->JudulFoto }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="card admin-card">
            <div class="card-body">
                <h5 class="mb-3">Pengguna Terbaru</h5>
                <ul class="list-group list-group-flush">
                    @foreach($recentUsers as $u)
                        <li class="list-group-item admin-list-group-item">{{ $u->name }} <span class="small text-muted">({{ $u->email }})</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

