<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Jaga Gambut: Mengapa Lahan Basah Bisa Terbakar?')</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" />
  <link rel="stylesheet" href="{{ asset('css/extra.css') }}?v={{ filemtime(public_path('css/extra.css')) }}" />
</head>
<body class="app-body">
  <div class="app-shell">
    <aside class="app-sidebar">
      <a class="sidebar-brand" href="{{ route('landing') }}">
        <span class="brand-mark">JG</span>
        <span><strong>Jaga Gambut</strong><small>Ruang belajar lingkungan</small></span>
      </a>
      <div class="sidebar-label">MENU UTAMA</div>
      <nav class="sidebar-nav">
        <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><span>⌂</span> Beranda</a>
        <a class="{{ request()->routeIs('materi*') ? 'active' : '' }}" href="{{ route('materi') }}"><span>▤</span> Materi Belajar</a>
        <a class="{{ request()->routeIs('simulasi') ? 'active' : '' }}" href="{{ route('simulasi') }}"><span>◌</span> Simulasi</a>
        <a class="{{ request()->routeIs('misi') ? 'active' : '' }}" href="{{ route('misi') }}"><span>◇</span> Misi Interaktif</a>
        <a class="{{ request()->routeIs('perbandingan') ? 'active' : '' }}" href="{{ route('perbandingan') }}"><span>⇄</span> Perbandingan</a>
        <a class="{{ request()->routeIs('kuis') ? 'active' : '' }}" href="{{ route('kuis') }}"><span>✓</span> Kuis Aksi 3R</a>
      </nav>
      <div class="sidebar-label sidebar-label-secondary">KOMUNITAS</div>
      <nav class="sidebar-nav">
        <a class="{{ request()->routeIs('leaderboard') ? 'active' : '' }}" href="{{ route('leaderboard') }}"><span>♧</span> Papan Peringkat</a>
        @auth
          <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>◫</span> Dashboard Saya</a>
        @endauth
      </nav>
      <div class="sidebar-bottom">
        <div class="sidebar-tip"><strong>Jaga gambut,<br>jaga masa depan.</strong><small>Mulai dari satu pengetahuan hari ini.</small></div>
        @auth
          <form method="POST" action="{{ route('logout') }}">@csrf<button class="sidebar-logout" type="submit">Keluar dari akun</button></form>
        @else
          <a class="sidebar-login" href="{{ route('login') }}">Masuk ke akun →</a>
        @endauth
      </div>
    </aside>

    <div class="app-main">
      <header class="app-topbar">
        <div><span class="topbar-kicker">MEDIA EDUKASI INTERAKTIF</span><strong>{{ View::yieldContent('title') ?: 'Jaga Gambut' }}</strong></div>
        <div class="topbar-user">
          <span class="status-dot"></span>
          @auth
            <span>Halo, {{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</span>
            <a href="{{ route('dashboard') }}" class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</a>
          @else
            <a href="{{ route('login') }}">Masuk</a>
          @endauth
        </div>
      </header>
      <main class="container">
        @yield('content')
      </main>
      <footer>Media Edukasi Interaktif Ekosistem Lahan Basah <span>•</span> Pencegahan Kebakaran Gambut</footer>
    </div>
  </div>

  <script>
    window.APP = {
      auth: @json(auth()->check()),
      scoreUrl: @json(route('score.store')),
      loginUrl: @json(route('login')),
      csrf: document.querySelector('meta[name="csrf-token"]').content
    };
  </script>
  <script src="{{ asset('js/app.js') }}"></script>
  @stack('scripts')
</body>
</html>
