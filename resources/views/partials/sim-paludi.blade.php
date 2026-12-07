<section id="sim-paludi" class="card-section">
  <div class="section-header">
    <h2>5. Simulator Paludikultur (Budidaya Ramah Gambut Tanpa Bakar)</h2>
    <p>Pilih komoditas dan geser luas lahan untuk melihat perbedaan kondisi air tanah, bentuk vegetasi, dan hasil ekonomi warga.</p>
  </div>

  <div class="sim-grid">
    <div class="svg-stage">
      <svg viewBox="0 0 640 370" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="palSky" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#0f2e2b"/>
            <stop offset="100%" stop-color="#1e4e48"/>
          </linearGradient>
          <linearGradient id="palWater" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.72"/>
            <stop offset="100%" stop-color="#0284c7" stop-opacity="0.88"/>
          </linearGradient>
        </defs>

        <rect x="0" y="0" width="640" height="155" fill="url(#palSky)"/>

        <!-- 1. SAGU RAWA -->
        <g id="cropSvg-sagu">
          <g transform="translate(130, 155)">
            <rect x="-9" y="-50" width="18" height="50" fill="#78350f"/>
            <path d="M0 -50 Q-45 -85 -65 -45 M0 -50 Q-30 -100 -10 -105 M0 -50 Q30 -100 10 -105 M0 -50 Q45 -85 65 -45" stroke="#10b981" stroke-width="8" stroke-linecap="round" fill="none"/>
          </g>
          <g transform="translate(320, 155)">
            <rect x="-10" y="-60" width="20" height="60" fill="#78350f"/>
            <path d="M0 -60 Q-50 -95 -70 -50 M0 -60 Q-35 -115 -10 -120 M0 -60 Q35 -115 10 -120 M0 -60 Q50 -95 70 -50" stroke="#059669" stroke-width="9" stroke-linecap="round" fill="none"/>
          </g>
          <g transform="translate(500, 155)">
            <rect x="-9" y="-48" width="18" height="48" fill="#78350f"/>
            <path d="M0 -48 Q-45 -80 -60 -42 M0 -48 Q-25 -95 -8 -100 M0 -48 Q25 -95 8 -100 M0 -48 Q45 -80 60 -42" stroke="#34d399" stroke-width="8" stroke-linecap="round" fill="none"/>
          </g>
        </g>

        <!-- 2. PURUN TIKUS (Rumpun Rawa) -->
        <g id="cropSvg-purun" style="display:none;">
          <g stroke="#34d399" stroke-width="4" stroke-linecap="round">
            <path d="M90 155 L75 95 M95 155 L95 85 M100 155 L115 95"/>
            <path d="M210 155 L195 90 M215 155 L215 80 M220 155 L235 92"/>
            <path d="M330 155 L315 95 M335 155 L335 82 M340 155 L355 95"/>
            <path d="M450 155 L435 88 M455 155 L455 78 M460 155 L475 90"/>
            <path d="M550 155 L535 95 M555 155 L555 85 M560 155 L575 95"/>
          </g>
        </g>

        <!-- 3. HUTAN GELAM -->
        <g id="cropSvg-gelam" style="display:none;">
          <rect x="115" y="75" width="10" height="80" fill="#d6d3d1"/>
          <ellipse cx="120" cy="65" rx="26" ry="34" fill="#059669"/>
          <rect x="265" y="65" width="12" height="90" fill="#e7e5e4"/>
          <ellipse cx="271" cy="55" rx="30" ry="38" fill="#10b981"/>
          <rect x="415" y="72" width="10" height="83" fill="#d6d3d1"/>
          <ellipse cx="420" cy="60" rx="28" ry="35" fill="#059669"/>
          <rect x="535" y="80" width="9" height="75" fill="#e7e5e4"/>
          <ellipse cx="540" cy="70" rx="24" ry="30" fill="#34d399"/>
        </g>

        <!-- 4. DRAINASE DALAM (MONOKULTUR KERING) -->
        <g id="cropSvg-monokultur" style="display:none;">
          <rect x="140" y="95" width="14" height="60" fill="#713f12"/>
          <path d="M147 95 L95 75 M147 95 L195 75 M147 95 L110 55 M147 95 L180 55" stroke="#ca8a04" stroke-width="6" stroke-linecap="round"/>
          <rect x="380" y="95" width="14" height="60" fill="#713f12"/>
          <path d="M387 95 L335 75 M387 95 L435 75 M387 95 L350 55 M387 95 L420 55" stroke="#ca8a04" stroke-width="6" stroke-linecap="round"/>
          <!-- Bara Api Peringatan -->
          <ellipse cx="265" cy="175" rx="34" ry="12" fill="#ea580c"/>
          <ellipse cx="265" cy="175" rx="18" ry="6" fill="#fde047"/>
        </g>

        <!-- Lapisan Tanah Gambut -->
        <rect x="0" y="155" width="640" height="145" fill="#3e2723"/>
        <!-- Parit Drainase Tengah (Khusus monokultur kering) -->
        <rect id="paludiDitch" x="240" y="155" width="50" height="110" fill="#182220" style="display:none;"/>

        <!-- Muka Air Tanah -->
        <rect id="paludiWater" x="0" y="165" width="640" height="135" fill="url(#palWater)"/>
        <line id="paludiWaterLine" x1="0" y1="165" x2="640" y2="165" stroke="#7dd3fc" stroke-width="2" stroke-dasharray="6 4"/>
        <text id="paludiTmaText" x="16" y="185" fill="#e0f2fe" font-size="12" font-weight="bold">Muka Air Tanah (TMA): -10 cm (Basah Alami)</text>

        <!-- Lapisan Dasar -->
        <rect x="0" y="300" width="640" height="70" fill="#261c1a"/>

        <!-- Box Info Kiri Atas -->
        <rect x="14" y="14" width="320" height="46" rx="8" fill="#0f172a" fill-opacity="0.85" stroke="#34d399"/>
        <text id="paludiCropTitle" x="26" y="33" fill="#ecfdf5" font-size="13" font-weight="bold">Model: Sagu Rawa (Tanpa Drainase)</text>
        <text id="paludiEcoText" x="26" y="50" fill="#6ee7b7" font-size="11">Emisi Karbon: 0 Ton • Bebas Kebakaran</text>
      </svg>

      <div id="paludiBanner" class="status-banner status-safe">
        <span id="paludiIncomeText">ESTIMASI HASIL: Rp 60 Juta / Tahun</span>
        <span id="paludiBadge">Ekologi: LESTARI</span>
      </div>
    </div>

    <div class="sim-controls">
      <div>
        <div class="control-label">Pilih Model Pengelolaan Lahan:</div>
        <div class="stage-buttons">
          <button class="btn-stage paludi-btn active" data-crop="sagu">1. Sagu Rawa</button>
          <button class="btn-stage paludi-btn" data-crop="purun">2. Purun Tikus</button>
          <button class="btn-stage paludi-btn" data-crop="gelam">3. Hutan Gelam</button>
          <button class="btn-stage paludi-btn" data-crop="monokultur">4. Drainase Dalam</button>
        </div>
      </div>

      <div class="slider-box">
        <div class="slider-header">
          <span>Luas Lahan Dikelola:</span>
          <span id="paludiAreaVal" style="color:var(--teal-light);">5 Hektar</span>
        </div>
        <input type="range" id="paludiAreaSlider" min="1" max="50" value="5" />
        <div class="slider-ticks">
          <span>1 Ha</span>
          <span>25 Ha</span>
          <span>50 Ha</span>
        </div>
      </div>

      <div class="sim-narration" id="paludiNarration">
        <strong>Paludikultur Sagu:</strong> Tumbuh alami di gambut basah tanpa mengeringkan lahan. Menjaga cadangan karbon sekaligus memberi pendapatan warga.
      </div>
    </div>
  </div>
</section>