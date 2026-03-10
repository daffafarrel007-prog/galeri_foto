@extends('layouts.app')

@section('content')
<a href="javascript:history.back()" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="card">
  <div class="card-body">
    <h3>{{ $foto->JudulFoto }}</h3>
    @if($foto->LokasiFile)
      <img src="{{ asset($foto->LokasiFile) }}" class="img-fluid mb-3">
    @endif
    <p>{{ $foto->DeskripsiFoto }}</p>
    <p class="small text-muted">Album: {{ $foto->album?->NamaAlbum ?? '-' }}</p>
    <div class="mb-3">
      <strong>Likes:</strong> <span id="likes-count">{{ $foto->likes->count() }}</span> &nbsp; <strong>Comments:</strong> <span id="comments-count">{{ $foto->comments->count() }}</span>
    </div>

    <div class="mb-3 d-flex gap-2">
      <button id="like-button" class="btn btn-sm btn-outline-primary d-flex align-items-center">
        <span class="like-icon me-1" style="transition: color 0.2s; color:{{ auth()->check() && $foto->likes->where('UserID', auth()->id())->count() ? '#e0245e' : '#6c757d' }};">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8 2.748-.717-.737C5.6-.281 8 .522 8 2.748zm0 0C8 .522 10.4-.281 15.317 2.011c1.175 1.223.443 3.07-1.104 4.385L8 15-6.213-7.904C-7.76-9.219-8.492-7.372-7.317-6.149z"/>
          </svg>
        </span>
        <span class="like-text">{{ auth()->check() && $foto->likes->where('UserID', auth()->id())->count() ? 'Unlike' : 'Like' }}</span>
      </button>
    </div>

    <div>
      <h5>Komentar</h5>
      <div id="comments-list">
      @foreach($foto->comments as $c)
        <div class="mb-2" data-comment-id="{{ $c->KomentarID }}">
          <strong>{{ $c->user?->name ?? 'Guest' }}</strong>
          <div>{{ $c->IsiKomentar }}</div>
        </div>
      @endforeach
      </div>

      @auth
        <form id="comment-form">
          @csrf
          <div class="mb-2">
            <textarea id="comment-text" name="IsiKomentar" class="form-control" rows="3" required></textarea>
          </div>
          <button class="btn btn-primary btn-sm">Kirim Komentar</button>
        </form>
      @else
        <div class="small">Silakan <a href="{{ route('login.form') }}">login</a> untuk komen atau like.</div>
      @endauth
    </div>

    <script>
      (function(){
        const fotoId = {{ $foto->FotoID }};
        const csrf = window.Laravel.csrfToken;

        // like button
        const likeBtn = document.getElementById('like-button');
        if (likeBtn) {
          likeBtn.addEventListener('click', function(e){
            e.preventDefault();
            fetch(`/foto/${fotoId}/like`, {
              method: 'POST',
              headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            }).then(r => r.json()).then(data => {
              document.getElementById('likes-count').textContent = data.likes;
              const icon = likeBtn.querySelector('.like-icon');
              const text = likeBtn.querySelector('.like-text');
              if(data.action === 'liked') {
                icon.style.color = '#e0245e';
                icon.classList.add('like-animate');
                text.textContent = 'Unlike';
              } else {
                icon.style.color = '#6c757d';
                text.textContent = 'Like';
              }
              setTimeout(() => icon.classList.remove('like-animate'), 400);
            }).catch(err => console.error(err));
          });
        }

        // comment form
        const commentForm = document.getElementById('comment-form');
        if (commentForm) {
          commentForm.addEventListener('submit', function(e){
            e.preventDefault();
            const text = document.getElementById('comment-text').value;
            if (!text) return;
            fetch(`/foto/${fotoId}/comments`, {
              method: 'POST',
              headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json', 'Accept': 'application/json' },
              body: JSON.stringify({ IsiKomentar: text })
            }).then(r => r.json()).then(data => {
              // prepend comment
              const node = document.createElement('div');
              node.className = 'mb-2';
              node.setAttribute('data-comment-id', data.id);
              node.innerHTML = `<strong>${data.user}</strong><div>${data.IsiKomentar}</div>`;
              const list = document.getElementById('comments-list');
              list.insertBefore(node, list.firstChild);
              // increment count
              const cc = document.getElementById('comments-count');
              cc.textContent = parseInt(cc.textContent || '0') + 1;
              document.getElementById('comment-text').value = '';
            }).catch(err => console.error(err));
          });
        }

        // delegate delete comment
        document.addEventListener('click', function(e){
          const del = e.target.closest('.delete-comment');
          if (del) {
            const id = del.getAttribute('data-delete-comment-id');
            if (!id) return;
            fetch(`/comments/${id}`, {
              method: 'DELETE',
              headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            }).then(r => r.json()).then(data => {
              const el = document.querySelector(`[data-comment-id="${data.id}"]`);
              if (el) el.remove();
              const cc = document.getElementById('comments-count');
              cc.textContent = Math.max(0, parseInt(cc.textContent || '0') - 1);
            }).catch(err => console.error(err));
          }
        });

      })();
    </script>
  </div>
</div>
@endsection
