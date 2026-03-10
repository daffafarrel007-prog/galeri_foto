@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-4">
    @auth
    <div class="card home-upload-card">
      <div class="card-body">
        <h5>Upload Foto</h5>
        @if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('user.photos.store') }}" enctype="multipart/form-data">
          @csrf
          <div class="mb-2">
            <label class="form-label">Judul</label>
            <input name="JudulFoto" class="form-control" value="{{ old('JudulFoto') }}" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Album</label>
            <select name="AlbumID" class="form-control">
              <option value="">-- Pilih Album --</option>
              @foreach(\App\Models\Album::orderBy('NamaAlbum')->get() as $a)
                <option value="{{ $a->AlbumID }}">{{ $a->NamaAlbum }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label">File (jpg/png)</label>
            <input type="file" name="file" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Deskripsi</label>
            <textarea name="DeskripsiFoto" class="form-control">{{ old('DeskripsiFoto') }}</textarea>
          </div>
          <button class="btn btn-primary">Upload</button>
        </form>
      </div>
    </div>
    @endauth
    <div class="card home-album-card">
      <div class="card-body">
        <h5 class="card-title">Albums</h5>
        <ul class="list-group list-group-flush">
          @forelse($albums as $album)
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <a href="#">{{ $album->NamaAlbum }}</a>
              <span class="badge bg-secondary">{{ $album->fotos_count }} foto</span>
            </li>
          @empty
            <li class="list-group-item">No albums yet</li>
          @endforelse
        </ul>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="mb-3">
      <h4>Recent Photos</h4>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
      @forelse($recentPhotos as $photo)
        <div class="col">
          <div class="card h-100 home-photo-card">
            @if($photo->LokasiFile)
              <img src="{{ asset($photo->LokasiFile) }}" class="home-photo-img img-clickable" data-img="{{ asset($photo->LokasiFile) }}" alt="{{ $photo->JudulFoto }}" style="cursor:zoom-in;">
            @else
              <div class="home-photo-img bg-light" style="display:flex;align-items:center;justify-content:center">No Image</div>
            @endif
            <div class="card-body">
              <h6 class="home-photo-title mb-1">{{ $photo->JudulFoto }}</h6>
              <p class="home-photo-meta mb-1">Album: {{ $photo->album?->NamaAlbum ?? '-' }}</p>
              <div class="d-flex justify-content-between align-items-center small mb-2">
                <span>
                  <button class="btn btn-link p-0 like-btn" data-foto-id="{{ $photo->FotoID }}" style="color:#e3342f;text-decoration:none;">
                    ❤
                  </button>
                  <span id="likes-count-{{ $photo->FotoID }}">{{ $photo->likes_count ?? 0 }}</span>
                </span>
                <span>
                  💬 <span id="comments-count-{{ $photo->FotoID }}">{{ $photo->comments_count ?? 0 }}</span>
                </span>
              </div>
              <form class="comment-form mb-1" data-foto-id="{{ $photo->FotoID }}">
                @csrf
                <div class="input-group input-group-sm">
                  <input type="text" name="IsiKomentar" class="form-control" placeholder="Tulis komentar..." required @guest disabled @endguest>
                  <button class="btn btn-primary btn-sm" type="submit" @guest disabled @endguest>Kirim</button>
                </div>
              </form>
              @guest
                <div class="alert alert-warning py-1 px-2 mt-1 mb-0 small">Silakan login untuk mengirim komentar.</div>
              @endguest
              <div class="mt-1" id="comments-list-{{ $photo->FotoID }}" style="max-height:80px;overflow:auto;">
                @foreach($photo->comments as $c)
                  <div class="mb-1 small" data-comment-id="{{ $c->KomentarID }}">
                    <strong>{{ $c->user?->name ?? 'Guest' }}</strong>: {{ $c->IsiKomentar }}
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12">No photos yet</div>
      @endforelse
    </div>
  </div>
</div>


<!-- Modal untuk perbesar foto -->
<div class="modal fade" id="modalZoom" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-body p-0">
        <img src="" id="modalZoomImg" class="img-fluid w-100">
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Modal zoom
  document.querySelectorAll('.img-clickable').forEach(function(img) {
    img.addEventListener('click', function() {
      document.getElementById('modalZoomImg').src = this.dataset.img;
      var modal = new bootstrap.Modal(document.getElementById('modalZoom'));
      modal.show();
    });
  });

  // Like button
  document.querySelectorAll('.like-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var fotoId = this.dataset.fotoId;
      fetch(`/foto/${fotoId}/like`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': window.Laravel.csrfToken, 'Accept': 'application/json' },
      }).then(r => r.json()).then(data => {
        document.getElementById('likes-count-' + fotoId).textContent = data.likes;
      });
    });
  });

  // Comment form
  document.querySelectorAll('.comment-form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      var fotoId = this.dataset.fotoId;
      var input = this.querySelector('input[name="IsiKomentar"]');
      var text = input.value;
      if (!text) return;
      fetch(`/foto/${fotoId}/comments`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': window.Laravel.csrfToken, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ IsiKomentar: text })
      }).then(r => r.json()).then(data => {
        var list = document.getElementById('comments-list-' + fotoId);
        var div = document.createElement('div');
        div.className = 'mb-1 small';
        div.innerHTML = `<strong>${data.user}</strong>: ${data.IsiKomentar}`;
        list.appendChild(div);
        input.value = '';
        document.getElementById('comments-count-' + fotoId).textContent = parseInt(document.getElementById('comments-count-' + fotoId).textContent) + 1;
      });
    });
  });
});
</script>
@endpush

@endsection

<style>
  body {
    background: linear-gradient(120deg, #e0e7ef 0%, #c7e0f7 100%) !important;
  }
  .home-upload-card, .home-album-card {
    border-radius: 1.1rem;
    box-shadow: 0 2px 12px 0 rgba(44,62,80,0.08);
    border: none;
    margin-bottom: 1.5rem;
    background: #f8fbff;
  }
  .home-upload-card .card-body, .home-album-card .card-body {
    padding: 1.5rem 1.2rem;
  }
  .home-upload-card h5, .home-album-card h5 {
    font-weight: 700;
    color: #3a3a5a;
    margin-bottom: 1.2rem;
  }
  .home-photo-card {
    border-radius: 1rem;
    box-shadow: 0 1px 8px 0 rgba(44,62,80,0.08);
    border: none;
    transition: box-shadow 0.2s, transform 0.2s;
    background: #f4faff;
  }
  .home-photo-card:hover {
    box-shadow: 0 4px 24px 0 rgba(44,62,80,0.16);
    transform: translateY(-2px) scale(1.01);
  }
  .home-photo-img {
    border-radius: 0.75rem 0.75rem 0 0;
    object-fit: cover;
    height: 160px;
    width: 100%;
  }
  .home-photo-title {
    font-weight: 600;
    color: #34495e;
    margin-bottom: 0.5rem;
  }
  .home-photo-meta {
    color: #888;
    font-size: 0.95em;
  }
  .home-photo-actions .btn {
    margin-right: 0.5rem;
  }
  .list-group-item {
    border: none;
    border-radius: 0.5rem;
    margin-bottom: 0.25rem;
  }
  .alert-warning {
    font-size: 0.95em;
  }
</style>
