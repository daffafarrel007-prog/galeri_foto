@extends('layouts.app')

@section('content')
<a href="javascript:history.back()" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<h3>Edit Album</h3>
@if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('admin.albums.update', $album->AlbumID) }}">
  @csrf @method('PUT')
  <div class="mb-3">
    <label class="form-label">Nama Album</label>
    <input name="NamaAlbum" class="form-control" value="{{ old('NamaAlbum',$album->NamaAlbum) }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="Deskripsi" class="form-control">{{ old('Deskripsi',$album->Deskripsi) }}</textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Tanggal Dibuat</label>
    <input type="date" name="TanggalDibuat" class="form-control" value="{{ old('TanggalDibuat',$album->TanggalDibuat) }}">
  </div>
  <button class="btn btn-primary">Simpan</button>
</form>

@endsection
