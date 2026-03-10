@extends('layouts.app')

@section('content')
<h3>Upload Foto</h3>
@if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('admin.photos.store') }}" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label class="form-label">Judul</label>
    <input name="JudulFoto" class="form-control" value="{{ old('JudulFoto') }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Album</label>
    <select name="AlbumID" class="form-control">
      <option value="">-- Pilih Album --</option>
      @foreach($albums as $a)
        <option value="{{ $a->AlbumID }}">{{ $a->NamaAlbum }}</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">File (jpg/png)</label>
    <input type="file" name="file" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="DeskripsiFoto" class="form-control">{{ old('DeskripsiFoto') }}</textarea>
  </div>
  <button class="btn btn-primary">Upload</button>
</form>

@endsection
