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
      @php
        $sidebarMateri = config('gambut.materi', []);
        $isMateriRoute = request()->routeIs('materi*');
        $isMateriIndex = request()->routeIs('materi');
      @endphp
      <nav class="sidebar-nav">
        <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><span>⌂</span> Beranda</a>
        <div class="sidebar-group {{ $isMateriRoute ? 'is-open' : '' }}" data-sidebar-group="materi">
          <div class="sidebar-group-trigger {{ $isMateriRoute ? 'active' : '' }}">
            <a
              class="sidebar-group-link"
              href="{{ route('materi') }}"
              data-sidebar-parent-link
              data-current-is-index="{{ $isMateriIndex ? 'true' : 'false' }}"
            ><span>▤</span> Materi Belajar</a>
            <button
              type="button"
              class="sidebar-sub-toggle"
              data-sidebar-toggle
              aria-expanded="{{ $isMateriRoute ? 'true' : 'false' }}"
              aria-controls="sidebar-materi-sub"
              aria-label="Tampilkan atau sembunyikan sub-bab materi"
            >
              <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 6l4 4 4-4"/>
              </svg>
            </button>
          </div>
          <div class="sidebar-submenu" id="sidebar-materi-sub" data-sidebar-submenu{{ $isMateriRoute ? '' : ' hidden' }}>
            @foreach($sidebarMateri as $sub)
              @php
                $isSubActive = request()->routeIs('materi.detail') && request()->route('key') === $sub['key'];
              @endphp
              <a class="sidebar-subitem {{ $isSubActive ? 'is-sub-active' : '' }}" href="{{ route('materi.detail', $sub['key']) }}">
                <span class="sub-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="sub-title">{{ $sub['title'] }}</span>
              </a>
            @endforeach
            <a class="sidebar-subitem is-eval {{ request()->routeIs('materi.evaluasi') ? 'is-sub-active' : '' }}" href="{{ route('materi.evaluasi') }}">
              <span class="sub-num">★</span>
              <span class="sub-title">Evaluasi Akhir</span>
            </a>
          </div>
        </div>
        <a class="{{ request()->routeIs('simulasi') ? 'active' : '' }}" href="{{ route('simulasi') }}"><span>◌</span> Simulasi</a>
        <a class="{{ request()->routeIs('misi') ? 'active' : '' }}" href="{{ route('misi') }}"><span>◇</span> Misi Interaktif</a>
        <a class="{{ request()->routeIs('perbandingan') ? 'active' : '' }}" href="{{ route('perbandingan') }}"><span>⇄</span> Perbandingan</a>
        <a class="{{ request()->routeIs('kuis') ? 'active' : '' }}" href="{{ route('kuis') }}"><span>✓</span> Kuis Aksi 3R</a>
      </nav>
      <div class="sidebar-label sidebar-label-secondary">KOMUNITAS</div>
      <nav class="sidebar-nav">
        <a class="{{ request()->routeIs('leaderboard') ? 'active' : '' }}" href="{{ route('leaderboard') }}"><span>♧</span> Papan Peringkat</a>
        @auth
          @if(auth()->user()->isAdmin())
            <a class="{{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>⚙</span> Dashboard Admin</a>
          @elseif(auth()->user()->isGuru())
            <a class="{{ request()->routeIs('guru.dashboard', 'guru.siswa.*') ? 'active' : '' }}" href="{{ route('guru.dashboard') }}"><span>◫</span> Dashboard Guru</a>
            <a class="{{ request()->routeIs('guru.soal.*') ? 'active' : '' }}" href="{{ route('guru.soal.index') }}"><span>✎</span> Kelola Soal</a>
          @else
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>◫</span> Dashboard Saya</a>
          @endif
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
            @php
              $avatarDashboardUrl = auth()->user()->isAdmin()
                ? route('admin.dashboard')
                : (auth()->user()->isGuru() ? route('guru.dashboard') : route('dashboard'));
            @endphp
            <span>Halo, {{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</span>
            <a href="{{ $avatarDashboardUrl }}" class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</a>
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
  <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
  @stack('scripts')
</body>
</html>
