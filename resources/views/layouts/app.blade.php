<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Galeri Foto') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <div class="container">
        <a class="navbar-brand" href="/">Selamat Datang</a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto">
            @auth
              <li class="nav-item"><a class="nav-link" href="#">Hi, {{ auth()->user()->name }}</a></li>
              <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button class="btn btn-link nav-link" style="display:inline;">Logout</button>
                </form>
              </li>
            @else
              <li class="nav-item"><a class="nav-link" href="{{ route('login.form') }}">Login</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ route('register.form') }}">Register</a></li>
            @endauth
          </ul>
        </div>
      </div>
    </nav>

    <main class="py-4">
      <div class="container">
        @yield('content')
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      window.Laravel = { csrfToken: document.querySelector('meta[name=\'csrf-token\']').getAttribute('content') };
    </script>
    @stack('scripts')
  </body>
</html>
