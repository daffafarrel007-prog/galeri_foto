@extends('layouts.app')

@section('content')
<a href="javascript:history.back()" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="admin-dashboard-title">Manajemen Foto</h3>
  <a href="{{ route('admin.photos.create') }}" class="btn btn-primary">Upload Foto</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="row g-4">
  @foreach($photos as $p)
    <div class="col-sm-6 col-md-4">
      <div class="card admin-card h-100">
        @if($p->LokasiFile)
          <img src="{{ asset($p->LokasiFile) }}" class="admin-photo-img mb-2">
        @endif
        <div class="card-body">
          <div class="admin-photo-title">{{ $p->JudulFoto }}</div>
          <div class="admin-photo-actions mb-2">
            <a href="{{ route('admin.photos.edit', $p->FotoID) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form method="POST" action="{{ route('admin.photos.delete', $p->FotoID) }}" style="display:inline">
              @csrf
              <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus foto ini?')">Hapus</button>
            </form>
          </div>
          <div class="mt-3">
            <button class="btn btn-sm btn-info" type="button" data-bs-toggle="collapse" data-bs-target="#likes-{{ $p->FotoID }}">Lihat Likes</button>
            <div class="collapse mt-2" id="likes-{{ $p->FotoID }}">
              <strong>Disukai oleh:</strong>
              <ul class="list-group list-group-flush">
                @foreach($p->likes as $like)
                  <li class="list-group-item admin-list-group-item py-1">{{ $like->user->name ?? 'User ID: '.$like->UserID }}</li>
                @endforeach
                @if($p->likes->count() == 0)
                  <li class="list-group-item admin-list-group-item py-1 text-muted">Belum ada like</li>
                @endif
              </ul>
            </div>
          </div>
          <div class="mt-3">
            <button class="btn btn-sm btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#comments-{{ $p->FotoID }}">Lihat Komentar</button>
            <div class="collapse mt-2" id="comments-{{ $p->FotoID }}">
              <strong>Komentar:</strong>
              <ul class="list-group list-group-flush">
                @foreach($p->comments as $c)
                  <li class="list-group-item admin-list-group-item py-1 d-flex justify-content-between align-items-center">
                    <span><strong>{{ $c->user->name ?? 'User ID: '.$c->UserID }}</strong>: {{ $c->IsiKomentar }}</span>
                    <form method="POST" action="{{ route('admin.comments.delete', $c->KomentarID) }}" onsubmit="return confirm('Hapus komentar ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                  </li>
                @endforeach
                @if($p->comments->count() == 0)
                  <li class="list-group-item admin-list-group-item py-1 text-muted">Belum ada komentar</li>
                @endif
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endforeach
</div>
<div class="mt-4">{{ $photos->links() }}</div>

@endsection
