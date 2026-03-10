@extends('layouts.app')

@section('content')
<a href="javascript:history.back()" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Albums</h3>
  <form class="d-flex" method="GET" action="{{ route('albums.index') }}">
    <input name="q" class="form-control me-2" placeholder="Cari album" value="{{ $q ?? '' }}">
    <button class="btn btn-outline-secondary">Cari</button>
  </form>
</div>

<div class="row g-3">
  @forelse($albums as $album)
    <div class="col-md-4">
      <div class="card p-2">
        <div class="card-body">
          <h5><a href="{{ route('album.show', $album->AlbumID) }}">{{ $album->NamaAlbum }}</a></h5>
          <div class="small text-muted">{{ $album->fotos_count }} foto</div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">Tidak ada album</div>
  @endforelse
</div>

{{ $albums->links() }}

@endsection
