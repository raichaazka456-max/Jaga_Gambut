<section id="sim-firefighting" class="card-section">
  <div class="section-header">
    <h2>6. Simulator Embung & Sumur Bor (Respons Pemadaman Dini)</h2>
    <p>Atur jumlah sumur bor dan kecepatan tiba regu pemadam (MPA) saat muncul titik panas sebelum api menjalar ke gambut dalam.</p>
  </div>

  <div class="sim-grid">
    <div class="svg-stage">
      <svg viewBox="0 0 640 370" xmlns="http://www.w3.org/2000/svg">
        <rect x="0" y="0" width="640" height="165" fill="#1e293b"/>

        <!-- Menara Pantau Api di Kiri -->
        <g stroke="#94a3b8" stroke-width="3">
          <line x1="45" y1="165" x2="55" y2="70"/>
          <line x1="85" y1="165" x2="75" y2="70"/>
          <line x1="50" y1="120" x2="80" y2="120"/>
        </g>
        <rect x="48" y="52" width="34" height="18" rx="3" fill="#0f766e" stroke="#5eead4"/>
        <text x="65" y="45" text-anchor="middle" fill="#cbd5e1" font-size="10" font-weight="bold">Menara Pantau</text>

        <!-- Lapisan Tanah & Akuifer Bawah Tanah -->
        <rect x="0" y="165" width="640" height="135" fill="#3e2723"/>
        <rect x="0" y="255" width="640" height="45" fill="#0284c7" fill-opacity="0.55"/>
        <text x="16" y="282" fill="#bae6fd" font-size="11" font-weight="bold">Cadangan Air Bawah Tanah (Sumber Sumur Bor)</text>
        <rect x="0" y="300" width="640" height="70" fill="#261c1a"/>

        <!-- Pipa Sumur Bor & Pompa Air -->
        <rect x="135" y="148" width="14" height="130" fill="#38bdf8" stroke="#e0f2fe" stroke-width="1"/>
        <rect x="122" y="142" width="40" height="23" rx="4" fill="#0284c7"/>
        <text x="142" y="134" text-anchor="middle" fill="#7dd3fc" font-size="11" font-weight="bold">Pompa & Sumur Bor</text>

        <!-- Asap Kebakaran -->
        <g id="fireSmokeGroup" opacity="0.75">
          <circle cx="445" cy="115" r="24" fill="#94a3b8"/>
          <circle cx="480" cy="95" r="30" fill="#cbd5e1"/>
          <circle cx="515" cy="110" r="22" fill="#94a3b8"/>
        </g>

        <!-- Titik Api Permukaan & Bawah Tanah -->
        <ellipse id="fireHotspot" cx="465" cy="175" rx="50" ry="22" fill="#dc2626"/>
        <ellipse id="fireHotspotCore" cx="465" cy="175" rx="26" ry="11" fill="#facc15"/>
        <text id="fireSubLabel" x="465" y="214" text-anchor="middle" fill="#fca5a5" font-size="11" font-weight="bold">Bara Gambut</text>

        <!-- Semprotan Air dari Pompa ke Titik Api -->
        <path id="waterJetMain" d="M162 150 Q310 65 455 168" stroke="#38bdf8" stroke-width="8" fill="none" stroke-linecap="round"/>
        <path id="waterJetDash" d="M162 150 Q310 65 455 168" stroke="#e0f2fe" stroke-width="3" fill="none" stroke-dasharray="10 8"/>

        <!-- Info Luas Terbakar -->
        <rect x="200" y="16" width="250" height="32" rx="8" fill="#0f172a" stroke="#facc15"/>
        <text id="fireAreaText" x="325" y="37" text-anchor="middle" fill="#fef08a" font-size="13" font-weight="bold">Estimasi Terbakar: 0.75 Hektar</text>
      </svg>

      <div id="fireBanner" class="status-banner status-safe">
        <span id="fireStatusText">STATUS: API BERHASIL DIPADAMKAN</span>
        <span id="fireBadge">Kesiapan: OPTIMAL</span>
      </div>
    </div>

    <div class="sim-controls">
      <div class="slider-box">
        <div class="slider-header">
          <span>Jumlah Sumur Bor & Embung Aktif:</span>
          <span id="fireWellVal" style="color:var(--teal-light);">5 Titik</span>
        </div>
        <input type="range" id="fireWellSlider" min="0" max="15" value="5" />
        <div class="slider-ticks">
          <span>0 (Tidak Ada)</span>
          <span>7 Titik</span>
          <span>15 Titik</span>
        </div>
      </div>

      <div class="slider-box">
        <div class="slider-header">
          <span>Waktu Tiba Regu Pemadam (MPA):</span>
          <span id="fireTimeVal" style="color:var(--teal-light);">25 Menit</span>
        </div>
        <input type="range" id="fireTimeSlider" min="5" max="120" value="25" />
        <div class="slider-ticks">
          <span>5 Mnt (Cepat)</span>
          <span>60 Mnt</span>
          <span>120 Mnt (Terlambat)</span>
        </div>
      </div>

      <div class="sim-narration" id="fireNarration">
        <strong>Kunci Pemadaman Gambut:</strong> Memadamkan api gambut membutuhkan pasokan air besar dari sumur bor/embung untuk membanjiri lapisan bara di bawah permukaan tanah.
      </div>
    </div>
  </div>
</section>