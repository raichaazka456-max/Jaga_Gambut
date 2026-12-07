<section id="sim-subsidence" class="card-section">
  <div class="section-header">
    <h2>4. Simulator Subsiden (Penurunan Permukaan Tanah Gambut)</h2>
    <p>Geser kedalaman parit dan durasi tahun untuk melihat bagaimana tanah gambut mengempis permanen, membuat pohon miring, dan memicu banjir.</p>
  </div>

  <div class="sim-grid">
    <div class="svg-stage">
      <svg viewBox="0 0 640 370" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="subSky" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#0f2e2b"/>
            <stop offset="100%" stop-color="#1e4e48"/>
          </linearGradient>
          <linearGradient id="subWater" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.75"/>
            <stop offset="100%" stop-color="#0284c7" stop-opacity="0.9"/>
          </linearGradient>
        </defs>

        <!-- Langit -->
        <rect x="0" y="0" width="640" height="125" fill="url(#subSky)"/>

        <!-- Garis Elevasi Awal (Tahun ke-0) -->
        <line x1="45" y1="125" x2="490" y2="125" stroke="#fde047" stroke-width="2" stroke-dasharray="6 4"/>
        <rect x="50" y="101" width="215" height="20" rx="4" fill="#1e293b" stroke="#fde047" stroke-width="1"/>
        <text x="58" y="115" fill="#fde047" font-size="11" font-weight="bold">Permukaan Awal Gambut (0 cm)</text>

        <!-- Lapisan Gambut (Menyusut ke bawah) -->
        <rect id="subPeatLayer" x="45" y="125" width="445" height="165" fill="#4e342e"/>
        <!-- Tekstur serat gambut -->
        <g id="subPeatFibers" stroke="#2d1b18" stroke-width="2" opacity="0.6">
          <line x1="70" y1="160" x2="130" y2="160"/>
          <line x1="210" y1="185" x2="290" y2="185"/>
          <line x1="340" y1="170" x2="420" y2="170"/>
          <line x1="110" y1="230" x2="190" y2="230"/>
        </g>

        <!-- Genangan Banjir Musim Hujan (muncul saat tanah amblas dalam) -->
        <rect id="subFloodLayer" x="45" y="125" width="445" height="0" fill="url(#subWater)"/>
        <text id="subFloodLabel" x="265" y="140" text-anchor="middle" fill="#ffffff" font-size="11" font-weight="bold" style="display:none;">GENANGAN BANJIR PERMANEN</text>

        <!-- Kanal Drainase di Kanan -->
        <rect x="490" y="125" width="150" height="165" fill="#182220"/>
        <rect id="subCanalWater" x="490" y="210" width="150" height="80" fill="url(#subWater)"/>
        <text x="565" y="145" text-anchor="middle" fill="#99f6e4" font-size="11" font-weight="bold">Kanal Drainase</text>
        <text id="subCanalDepthText" x="565" y="162" text-anchor="middle" fill="#bae6fd" font-size="11">Dalam: 60 cm</text>

        <!-- Lapisan Tanah Mineral Dasar -->
        <rect x="0" y="290" width="640" height="80" fill="#1f1614"/>
        <text x="55" y="348" fill="#a8a29e" font-size="12" font-weight="bold">Lapisan Tanah Mineral Dasar (Tidak Menyusut)</text>

        <!-- Pohon (Akan turun & miring saat subsiden parah) -->
        <g id="subTree1" transform="translate(150, 125)">
          <rect x="-6" y="-58" width="12" height="58" fill="#5c4033"/>
          <circle cx="0" cy="-70" r="30" fill="#10b981"/>
        </g>
        <g id="subTree2" transform="translate(360, 125)">
          <rect x="-5" y="-50" width="10" height="50" fill="#5c4033"/>
          <circle cx="0" cy="-62" r="26" fill="#059669"/>
        </g>

        <!-- Mistar Ukur Kiri -->
        <rect x="0" y="125" width="45" height="165" fill="#0f172a"/>
        <line x1="45" y1="125" x2="45" y2="290" stroke="#64748b" stroke-width="2"/>
        <text x="6" y="138" fill="#94a3b8" font-size="10">0cm</text>
        <text x="6" y="180" fill="#94a3b8" font-size="10">-50</text>
        <text x="6" y="225" fill="#94a3b8" font-size="10">-100</text>
        <text x="6" y="270" fill="#94a3b8" font-size="10">-150</text>

        <!-- Panah Indikator Penurunan -->
        <g id="subArrowGroup">
          <line id="subDropLine" x1="255" y1="125" x2="255" y2="145" stroke="#f87171" stroke-width="3"/>
          <rect x="175" y="152" width="165" height="24" rx="6" fill="#7f1d1d" stroke="#f87171"/>
          <text id="subDepthLabel" x="257" y="168" text-anchor="middle" fill="#fecaca" font-size="11" font-weight="bold">Amblas: -25 cm (5 Thn)</text>
        </g>
      </svg>

      <div id="subBanner" class="status-banner status-safe">
        <span id="subStatusText">STATUS: PENURUNAN RINGAN (-25 cm)</span>
        <span id="subRiskBadge">Risiko Banjir: RENDAH</span>
      </div>
    </div>

    <div class="sim-controls">
      <div class="slider-box">
        <div class="slider-header">
          <span>Kedalaman Kanal Drainase:</span>
          <span id="subDrainVal" style="color:var(--teal-light);">60 cm</span>
        </div>
        <input type="range" id="subDrainSlider" min="20" max="150" value="60" />
        <div class="slider-ticks">
          <span>20 cm (Dangkal)</span>
          <span>80 cm (Sedang)</span>
          <span>150 cm (Dalam)</span>
        </div>
      </div>

      <div class="slider-box">
        <div class="slider-header">
          <span>Durasi Pengeringan:</span>
          <span id="subYearVal" style="color:var(--teal-light);">5 Tahun</span>
        </div>
        <input type="range" id="subYearSlider" min="1" max="30" value="5" />
        <div class="slider-ticks">
          <span>1 Tahun</span>
          <span>15 Tahun</span>
          <span>30 Tahun</span>
        </div>
      </div>

      <div class="sim-narration" id="subNarration">
        <strong>Dampak Subsiden:</strong> Gambut yang dikeringkan akan memadat dan teroksidasi. Penurunan muka tanah ini bersifat <strong>permanen</strong> (tidak bisa naik lagi meski dibasahi).
      </div>
    </div>
  </div>
</section>