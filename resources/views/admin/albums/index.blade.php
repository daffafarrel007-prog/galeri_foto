@extends('layouts.app')

@section('content')
<a href="javascript:history.back()" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Albums</h3>
  <a href="{{ route('admin.albums.create') }}" class="btn btn-primary">Buat Album</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="list-group">
  @foreach($albums as $a)
    <div class="list-group-item d-flex justify-content-between align-items-center">
      <div>
        <strong>{{ $a->NamaAlbum }}</strong>
        <div class="small text-muted">{{ $a->Deskripsi }}</div>
      </div>
      <div>
        <a href="{{ route('admin.albums.edit', $a->AlbumID) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
        <form method="POST" action="{{ route('admin.albums.delete', $a->AlbumID) }}" style="display:inline">
          @csrf
          <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus album ini?')">Hapus</button>
        </form>
      </div>
    </div>
  @endforeach
</div>

{{ $albums->links() }}

@endsection
