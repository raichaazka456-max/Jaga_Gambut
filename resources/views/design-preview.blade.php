<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Konsep Desain — Jaga Gambut</title>
  <link rel="stylesheet" href="{{ asset('css/design-preview.css') }}">
</head>
<body>
  <div class="preview-bar">
    <span>Konsep visual awal</span>
    <strong>Jaga Gambut</strong>
    <span>Desktop 1440 px</span>
  </div>

  <header class="site-nav">
    <a class="logo" href="#">
      <span class="logo-mark">JG</span>
      <span>Jaga Gambut<small>Belajar menjaga lahan basah</small></span>
    </a>
    <nav>
      <a class="active" href="#">Beranda</a>
      <a href="#materi">Materi</a>
      <a href="#simulator">Simulasi</a>
      <a href="#aksi">Aksi</a>
    </nav>
    <button class="outline-button">Masuk</button>
  </header>

  <main>
    <section class="hero-preview">
      <div class="hero-copy">
        <p class="eyebrow">BELAJAR DARI LAHAN GAMBUT INDONESIA</p>
        <h1>Gambut basah,<br><em>api tidak mudah</em> menyala.</h1>
        <p class="hero-text">Kenali cara kerja gambut, pahami penyebab kebakaran, lalu coba sendiri langkah pencegahannya melalui simulasi singkat.</p>
        <div class="hero-actions">
          <button class="primary-button">Mulai belajar <span>→</span></button>
          <a class="text-link" href="#materi">Lihat materi</a>
        </div>
        <div class="hero-note"><span class="note-dot"></span> Materi dirancang untuk siswa SMA dan mahasiswa</div>
      </div>
      <div class="hero-art" aria-label="Ilustrasi lahan gambut">
        <div class="sun"></div>
        <div class="cloud cloud-one"></div>
        <div class="cloud cloud-two"></div>
        <div class="hill hill-back"></div>
        <div class="hill hill-front"></div>
        <div class="water-line"></div>
        <div class="plant plant-one"><i></i><b></b></div>
        <div class="plant plant-two"><i></i><b></b></div>
        <div class="bird bird-one">⌁</div>
        <div class="bird bird-two">⌁</div>
        <span class="art-label">Ekosistem gambut</span>
      </div>
    </section>

    <section class="fact-strip">
      <div><strong>01</strong><span>Gambut menyimpan air<br>dan karbon dalam jumlah besar.</span></div>
      <div><strong>02</strong><span>Saat terlalu kering, api<br>dapat merambat di bawah tanah.</span></div>
      <div><strong>03</strong><span>Pencegahan dimulai dari<br>menjaga air tetap berada di gambut.</span></div>
    </section>

    <section class="section-block" id="materi">
      <div class="section-heading"><div><p class="eyebrow">JALUR BELAJAR</p><h2>Pilih cara belajar yang paling cocok.</h2></div><a class="text-link" href="#">Semua materi →</a></div>
      <div class="learning-grid">
        <article class="learning-card card-green"><span class="card-number">01</span><div class="simple-icon">◒</div><h3>Kenali gambut</h3><p>Pelajari terbentuknya gambut dan perannya bagi lingkungan.</p><a href="#">Baca materi <span>↗</span></a></article>
        <article class="learning-card card-sand"><span class="card-number">02</span><div class="simple-icon">≈</div><h3>Ikuti aliran air</h3><p>Lihat mengapa air menjadi kunci agar gambut tidak mudah terbakar.</p><a href="#">Coba simulasi <span>↗</span></a></article>
        <article class="learning-card card-orange"><span class="card-number">03</span><div class="simple-icon">✦</div><h3>Uji pemahaman</h3><p>Jawab kuis berbasis situasi yang bisa terjadi di sekitar kita.</p><a href="#">Mulai kuis <span>↗</span></a></article>
      </div>
    </section>

    <section class="simulation-preview" id="simulator">
      <div class="simulation-copy"><p class="eyebrow">SIMULASI SINGKAT</p><h2>Apa yang terjadi saat gambut mengering?</h2><p>Geser kondisi air dan lihat perubahan yang terjadi pada lahan gambut. Tidak ada jawaban hafalan—coba, amati, lalu pahami.</p><button class="primary-button">Buka simulasi <span>→</span></button></div>
      <div class="simulation-screen"><div class="screen-top"><span>Kondisi lahan</span><strong>Mulai dari sini</strong></div><div class="mini-land"><div class="mini-water"></div><div class="mini-ground"></div><div class="mini-tree"></div></div><div class="fake-slider"><span></span></div><div class="slider-label"><small>Gambut basah</small><small>Gambut kering</small></div></div>
    </section>

    <section class="action-preview" id="aksi"><div><p class="eyebrow">SETELAH BELAJAR</p><h2>Satu pengetahuan,<br>satu tindakan.</h2></div><p>Pilih satu hal sederhana yang bisa kamu lakukan minggu ini untuk membantu mencegah kebakaran gambut.</p><button class="outline-button light">Pilih tantangan</button></section>
  </main>
  <footer>Konsep desain awal · Jaga Gambut</footer>
</body>
</html>
