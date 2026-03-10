@extends('layouts.app')

@section('content')
<a href="javascript:history.back()" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>My Photos</h3>
  <a href="{{ route('user.photos.create') }}" class="btn btn-primary">Upload Foto</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="row g-3">
  @forelse($photos as $p)
    <div class="col-sm-6 col-md-4">
      <div class="card">
        @if($p->LokasiFile)
          <img src="{{ asset($p->LokasiFile) }}" class="card-img-top img-clickable" data-img="{{ asset($p->LokasiFile) }}" style="cursor:zoom-in;">
        @endif
        <div class="card-body">
          <h6>{{ $p->JudulFoto }}</h6>
          <div class="mb-2">
            <strong>Likes:</strong> <span id="likes-count-{{ $p->FotoID }}">{{ $p->likes->count() }}</span> &nbsp; <strong>Komentar:</strong> <span id="comments-count-{{ $p->FotoID }}">{{ $p->comments->count() }}</span>
          </div>
          <div class="mb-2 d-flex gap-2">
            <button data-foto-id="{{ $p->FotoID }}" class="btn btn-sm btn-outline-primary like-btn d-flex align-items-center">
              <span class="like-icon me-1" style="transition: color 0.2s; color:{{ $p->likes->where('UserID', auth()->id())->count() ? '#e0245e' : '#6c757d' }};">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M8 2.748-.717-.737C5.6-.281 8 .522 8 2.748zm0 0C8 .522 10.4-.281 15.317 2.011c1.175 1.223.443 3.07-1.104 4.385L8 15-6.213-7.904C-7.76-9.219-8.492-7.372-7.317-6.149z"/>
                </svg>
              </span>
              <span class="like-text">{{ $p->likes->where('UserID', auth()->id())->count() ? 'Unlike' : 'Like' }}</span>
            </button>
          </div>
          <div class="mb-2">
            <form class="comment-form" data-foto-id="{{ $p->FotoID }}">
              @csrf
              <div class="input-group input-group-sm">
                <input type="text" name="IsiKomentar" class="form-control" placeholder="Tulis komentar..." required>
                <button class="btn btn-primary btn-sm" type="submit">Kirim</button>
              </div>
            </form>
            <div class="mt-2" id="comments-list-{{ $p->FotoID }}">
              @foreach($p->comments as $c)
                <div class="mb-1 small" data-comment-id="{{ $c->KomentarID }}">
                  <strong>{{ $c->user?->name ?? 'Guest' }}</strong>: {{ $c->IsiKomentar }}
                  @if($c->UserID == auth()->id())
                    <button data-delete-comment-id="{{ $c->KomentarID }}" class="btn btn-link btn-sm text-danger p-0 delete-comment">Hapus</button>
                  @endif
                </div>
              @endforeach
            </div>
          </div>
          <div class="mt-2">
            <a href="{{ route('foto.show', $p->FotoID) }}" class="btn btn-sm btn-outline-primary">View</a>
            <a href="{{ route('user.photos.edit', $p->FotoID) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form method="POST" action="{{ route('user.photos.destroy', $p->FotoID) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">Tidak ada foto</div>
  @endforelse
</div>

<div class="card mb-4">
  <div class="card-body">
    <h5 class="mb-3">Upload Foto</h5>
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
      var modalImg = document.getElementById('modalZoomImg');
      modalImg.src = this.dataset.img;
      modalImg.classList.remove('zoom-in');
      void modalImg.offsetWidth; // trigger reflow
      modalImg.classList.add('zoom-in');
      var modal = new bootstrap.Modal(document.getElementById('modalZoom'));
      modal.show();
    });
  });

  // Like button
  document.querySelectorAll('.like-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var fotoId = this.dataset.fotoId;
      var icon = this.querySelector('.like-icon');
      var text = this.querySelector('.like-text');
      fetch(`/foto/${fotoId}/like`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': window.Laravel.csrfToken, 'Accept': 'application/json' },
      }).then(r => r.json()).then(data => {
        document.getElementById('likes-count-' + fotoId).textContent = data.likes;
        if(data.action === 'liked') {
          icon.style.color = '#e0245e';
          icon.classList.add('like-animate');
          text.textContent = 'Unlike';
        } else {
          icon.style.color = '#6c757d';
          text.textContent = 'Like';
        }
        setTimeout(() => icon.classList.remove('like-animate'), 400);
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
