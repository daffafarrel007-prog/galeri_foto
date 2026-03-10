@extends('layouts.app')

@section('content')
<h3>Edit Foto</h3>
@if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('admin.photos.update', $photo->FotoID) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div class="mb-3">
    <label class="form-label">Judul</label>
    <input name="JudulFoto" class="form-control" value="{{ old('JudulFoto',$photo->JudulFoto) }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Album</label>
    <select name="AlbumID" class="form-control">
      <option value="">-- Pilih Album --</option>
      @foreach($albums as $a)
        <option value="{{ $a->AlbumID }}" {{ $photo->AlbumID == $a->AlbumID ? 'selected' : '' }}>{{ $a->NamaAlbum }}</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Ganti File (opsional)</label>
    <input type="file" name="file" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="DeskripsiFoto" class="form-control">{{ old('DeskripsiFoto',$photo->DeskripsiFoto) }}</textarea>
  </div>
  <button class="btn btn-primary">Simpan</button>
</form>

@endsection
