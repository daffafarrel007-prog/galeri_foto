@extends('layouts.app')

@section('content')
<a href="javascript:history.back()" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="card">
  <div class="card-body">
    <h3>{{ $album->NamaAlbum }}</h3>
    <p>{{ $album->Deskripsi }}</p>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 mt-3">
      @foreach($album->fotos as $photo)
        <div class="col">
          <div class="card h-100">
            @if($photo->LokasiFile)
              <img src="{{ asset($photo->LokasiFile) }}" class="card-img-top" alt="{{ $photo->JudulFoto }}">
            @endif
            <div class="card-body">
              <h6 class="card-title">{{ $photo->JudulFoto }}</h6>
              <a href="{{ route('foto.show', $photo->FotoID) }}" class="stretched-link">Lihat</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endsection
