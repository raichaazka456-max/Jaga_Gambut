<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jaga Gambut — Media Edukasi Lahan Basah &amp; Pencegahan Kebakaran</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #f4f1e8;
            --bg-paper: #fffdf8;
            --green-dark: #183c32;
            --green-mid: #275847;
            --lime-soft: #d5e3ae;
            --orange-accent: #d77842;
            --orange-hover: #c56530;
            --text-ink: #18352e;
            --text-muted: #60736a;
            --border-line: #d9e1d6;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            background-color: var(--bg-cream);
            color: var(--text-ink);
            font-family: 'DM Sans', sans-serif;
            line-height: 1.6;
        }

        /* Navbar */
        .lp-nav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(244, 241, 232, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-line);
            padding: 16px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .lp-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--text-ink);
        }
        .lp-logo {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--green-dark);
            color: var(--lime-soft);
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 13px;
        }
        .lp-brand strong { display: block; font-size: 16px; line-height: 1.1; }
        .lp-brand small { display: block; font-size: 11px; color: var(--text-muted); }
        .lp-links { display: flex; align-items: center; gap: 26px; }
        .lp-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 600;
            transition: color 0.2s;
        }
        .lp-links a:hover { color: var(--green-dark); }
        .lp-nav-actions { display: flex; align-items: center; gap: 10px; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-orange { background: var(--orange-accent); color: #ffffff; }
        .btn-orange:hover { background: var(--orange-hover); transform: translateY(-2px); }
        .btn-outline-light {
            border: 1.5px solid rgba(213, 227, 174, 0.45);
            color: #f4f1e8;
            background: transparent;
        }
        .btn-outline-light:hover { background: rgba(213, 227, 174, 0.12); border-color: var(--lime-soft); }
        .btn-outline-dark {
            border: 1.5px solid #b8c7ba;
            color: var(--text-ink);
            background: transparent;
        }
        .btn-outline-dark:hover { border-color: var(--green-dark); background: #e8eee2; }

        /* Hero Section */
        .lp-hero-wrap { padding: 32px 7% 20px; }
        .lp-hero {
            background: var(--green-dark);
            border-radius: 22px;
            padding: 56px 52px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 44px;
            align-items: center;
            color: #f4f1e8;
            box-shadow: 0 18px 36px rgba(24, 60, 50, 0.14);
        }
        .lp-eyebrow {
            display: inline-block;
            color: var(--lime-soft);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }
        .lp-hero h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(36px, 4.5vw, 56px);
            line-height: 1.08;
            letter-spacing: -0.02em;
            margin-bottom: 20px;
            color: #ffffff;
        }
        .lp-hero p {
            color: #d2e0d4;
            font-size: 16px;
            line-height: 1.7;
            max-width: 520px;
            margin-bottom: 30px;
        }
        .lp-hero-btns { display: flex; flex-wrap: wrap; gap: 14px; }
        .lp-hero-visual {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            aspect-ratio: 4 / 3;
            background: var(--green-mid);
            border: 1px solid rgba(213, 227, 174, 0.22);
        }
        .lp-hero-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .lp-visual-badge {
            position: absolute;
            bottom: 14px;
            left: 14px;
            right: 14px;
            background: rgba(24, 60, 50, 0.88);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(213, 227, 174, 0.25);
            color: #f4f1e8;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12px;
        }

        /* Stats Strip */
        .lp-stats {
            padding: 24px 7%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
        .stat-box {
            background: var(--bg-paper);
            border: 1px solid var(--border-line);
            border-radius: 14px;
            padding: 22px 24px;
        }
        .stat-box strong {
            display: block;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 28px;
            color: var(--orange-accent);
            margin-bottom: 4px;
        }
        .stat-box span { font-size: 13px; color: var(--text-muted); }

        /* Features */
        .lp-section { padding: 52px 7%; }
        .lp-section-head { max-width: 640px; margin-bottom: 32px; }
        .lp-section-head h2 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(26px, 3vw, 36px);
            line-height: 1.15;
            margin: 8px 0 10px;
        }
        .lp-section-head p { color: var(--text-muted); font-size: 15px; }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }
        .feature-card {
            background: var(--bg-paper);
            border: 1px solid var(--border-line);
            border-radius: 14px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, border-color 0.2s;
        }
        .feature-card:hover { transform: translateY(-3px); border-color: var(--green-dark); }
        .feature-num {
            display: inline-block;
            font-size: 12px;
            font-weight: 800;
            color: var(--orange-accent);
            margin-bottom: 18px;
        }
        .feature-card h3 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 21px;
            margin-bottom: 8px;
        }
        .feature-card p { font-size: 13.5px; color: var(--text-muted); margin-bottom: 20px; }
        .feature-card a {
            font-size: 13px;
            font-weight: 700;
            color: var(--green-dark);
            text-decoration: none;
        }
        .feature-card a:hover { color: var(--orange-accent); }

        /* Bottom CTA */
        .lp-cta-wrap { padding: 10px 7% 64px; }
        .lp-cta {
            background: var(--green-dark);
            border-radius: 18px;
            padding: 42px 46px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            color: #f4f1e8;
        }
        .lp-cta h2 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(24px, 2.8vw, 32px);
            margin-bottom: 6px;
            color: #ffffff;
        }
        .lp-cta p { color: #c8d9ca; font-size: 14px; max-width: 520px; }

        /* Footer */
        .lp-footer {
            border-top: 1px solid var(--border-line);
            background: var(--bg-paper);
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 12px;
            color: var(--text-muted);
        }

        @media (max-width: 960px) {
            .lp-links { display: none; }
            .lp-hero { grid-template-columns: 1fr; padding: 36px 28px; }
            .lp-stats { grid-template-columns: 1fr; }
            .feature-grid { grid-template-columns: repeat(2, 1fr); }
            .lp-cta { flex-direction: column; align-items: flex-start; padding: 32px 28px; }
        }
        @media (max-width: 560px) {
            .feature-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <header class="lp-nav">
        <a href="{{ route('landing') }}" class="lp-brand">
            <span class="lp-logo">JG</span>
            <div>
                <strong>Jaga Gambut</strong>
                <small>Ruang belajar lingkungan</small>
            </div>
        </a>

        <nav class="lp-links">
            <a href="#tentang">Tentang Gambut</a>
            <a href="#fitur">Fitur Belajar</a>
            <a href="{{ route('leaderboard') }}">Papan Peringkat</a>
        </nav>

        <div class="lp-nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-outline-dark">Dashboard</a>
                <a href="{{ route('home') }}" class="btn btn-orange">Masuk Ruang Belajar</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-dark">Masuk</a>
                <a href="{{ route('home') }}" class="btn btn-orange">Mulai Belajar</a>
            @endauth
        </div>
    </header>

    <main>
        <section class="lp-hero-wrap">
            <div class="lp-hero">
                <div>
                    <span class="lp-eyebrow">Media Edukasi Lingkungan</span>
                    <h1>Kenali Gambut, Jaga Masa Depan</h1>
                    <p>
                        Pelajari pentingnya ekosistem lahan basah dan gambut, pahami penyebab kebakaran,
                        lihat dampaknya bagi udara dan kehidupan, serta praktikkan cara menjaganya secara interaktif.
                    </p>
                    <div class="lp-hero-btns">
                        <a href="{{ route('home') }}" class="btn btn-orange">Mulai Belajar →</a>
                        <a href="{{ route('simulasi') }}" class="btn btn-outline-light">Coba Simulasi</a>
                    </div>
                </div>

            <div class="lp-hero-visual">
                <img src="{{ asset('images/lahan_gambut.jpeg') }}" alt="Ekosistem Tanah Lahan Gambut">
            </div>
            </div>
        </section>

        <section id="tentang" class="lp-stats">
            <div class="stat-box">
                <strong>2x Lebih Besar</strong>
                <span>Kemampuan lahan gambut menyimpan karbon dibanding hutan mineral biasa.</span>
            </div>
            <div class="stat-box">
                <strong>Spons Alami</strong>
                <span>Menyerap air saat musim hujan dan mencegah kekeringan saat kemarau.</span>
            </div>
            <div class="stat-box">
                <strong>3R Gambut</strong>
                <span>Rewetting (pembasahan), Revegetation (penanaman kembali), dan Revitalization.</span>
            </div>
        </section>

        <section id="fitur" class="lp-section">
            <div class="lp-section-head">
                <span class="lp-eyebrow" style="color: var(--green-dark);">Alur Pembelajaran</span>
                <h2>Belajar Interaktif dalam Empat Langkah</h2>
                <p>Dirancang agar siswa mudah memahami konsep pencegahan kebakaran lahan gambut tanpa istilah yang rumit.</p>
            </div>

            <div class="feature-grid">
                <article class="feature-card">
                    <div>
                        <span class="feature-num">01 / MATERI</span>
                        <h3>Materi Belajar</h3>
                        <p>Pahami karakteristik tanah gambut, penyebab kebakaran, dan dampaknya bagi kesehatan.</p>
                    </div>
                    <a href="{{ route('materi') }}">Buka Materi →</a>
                </article>

                <article class="feature-card">
                    <div>
                        <span class="feature-num">02 / SIMULASI</span>
                        <h3>Simulasi Gambut</h3>
                        <p>Atur tinggi muka air dan lihat langsung perubahan kondisi gambut dari aman hingga rawan terbakar.</p>
                    </div>
                    <a href="{{ route('simulasi') }}">Jalankan Simulasi →</a>
                </article>

                <article class="feature-card">
                    <div>
                        <span class="feature-num">03 / MISI</span>
                        <h3>Misi Interaktif</h3>
                        <p>Kelompokkan berbagai tindakan manusia ke dalam zona penyelamat gambut atau pemicu kebakaran.</p>
                    </div>
                    <a href="{{ route('misi') }}">Mainkan Misi →</a>
                </article>

                <article class="feature-card">
                    <div>
                        <span class="feature-num">04 / EVALUASI</span>
                        <h3>Kuis Aksi 3R</h3>
                        <p>Uji pemahamanmu lewat studi kasus singkat, kumpulkan skor, dan raih lencana pencapaian.</p>
                    </div>
                    <a href="{{ route('kuis') }}">Kerjakan Kuis →</a>
                </article>
            </div>
        </section>

        <section class="lp-cta-wrap">
            <div class="lp-cta">
                <div>
                    <h2>Siap Menjelajahi Ruang Belajar Jaga Gambut?</h2>
                    <p>Masuk ke beranda aplikasi untuk mengakses seluruh materi, simulasi, misi drag &amp; drop, hingga papan peringkat.</p>
                </div>
                <a href="{{ route('home') }}" class="btn btn-orange">Masuk ke Beranda →</a>
            </div>
        </section>
    </main>

    <footer class="lp-footer">
        <span><strong>Jaga Gambut</strong> — Media Edukasi Lahan Basah &amp; Pencegahan Kebakaran</span>
        <span>Edukasi Lingkungan Lahan Gambut</span>
    </footer>

</body>
</html>