<section id="sim-hydro" class="card-section">
  <div class="section-header">
    <h2>7. Simulator Kubah Gambut (Fungsi Spons Penyimpan Air)</h2>
    <p>Gambut alami menyerap air hujan seperti spons raksasa. Ubah tutupan hutan dan curah hujan untuk melihat risiko banjir di sungai hilir.</p>
  </div>

  <div class="sim-grid">
    <div class="svg-stage">
      <svg viewBox="0 0 640 370" xmlns="http://www.w3.org/2000/svg">
        <rect x="0" y="0" width="640" height="285" fill="#0f2e2b"/>

        <!-- Awan & Rintik Hujan -->
        <g id="rainCloudGroup">
          <ellipse cx="260" cy="42" rx="55" ry="20" fill="#64748b"/>
          <ellipse cx="315" cy="38" rx="65" ry="24" fill="#94a3b8"/>
          <ellipse cx="375" cy="44" rx="50" ry="18" fill="#64748b"/>
          <g id="rainDrops" stroke="#38bdf8" stroke-width="2" stroke-dasharray="6 6">
            <line x1="240" y1="65" x2="230" y2="140"/>
            <line x1="280" y1="65" x2="270" y2="140"/>
            <line x1="320" y1="65" x2="310" y2="140"/>
            <line x1="360" y1="65" x2="350" y2="140"/>
            <line x1="400" y1="65" x2="390" y2="140"/>
          </g>
        </g>

        <!-- Kubah Gambut (Peat Dome) -->
        <path id="peatDomeShape" d="M85 285 Q320 115 555 285 Z" fill="#4e342e"/>
        <!-- Cadangan Air Terserap di dalam Kubah -->
        <path id="domeWaterShape" d="M115 285 Q320 145 525 285 Z" fill="#0284c7" fill-opacity="0.78"/>
        <text x="320" y="255" text-anchor="middle" fill="#e0f2fe" font-size="12" font-weight="bold">Cadangan Air Tersimpan di Kubah Gambut</text>

        <!-- Pohon di Puncak Kubah (Berkurang saat tutupan hutan turun) -->
        <g id="domeTreesGroup">
          <circle cx="250" cy="175" r="20" fill="#10b981"/>
          <circle cx="295" cy="160" r="24" fill="#059669"/>
          <circle cx="345" cy="162" r="23" fill="#10b981"/>
          <circle cx="390" cy="178" r="19" fill="#34d399"/>
        </g>

        <!-- Sungai Hilir Kiri & Kanan (Meluap saat limpasan tinggi) -->
        <rect id="riverLeft" x="0" y="265" width="95" height="20" fill="#0284c7"/>
        <rect id="riverRight" x="545" y="265" width="95" height="20" fill="#0284c7"/>
        <text x="47" y="255" text-anchor="middle" fill="#7dd3fc" font-size="10" font-weight="bold">Sungai Hilir</text>
        <text x="592" y="255" text-anchor="middle" fill="#7dd3fc" font-size="10" font-weight="bold">Sungai Hilir</text>

        <!-- Lapisan Dasar -->
        <rect x="0" y="285" width="640" height="85" fill="#261c1a"/>
        <text x="320" y="348" text-anchor="middle" fill="#a8a29e" font-size="12" font-weight="bold">Lapisan Tanah Mineral Dasar</text>

        <!-- Label Kapasitas -->
        <rect x="14" y="14" width="210" height="28" rx="6" fill="#0f172a" stroke="#38bdf8"/>
        <text id="domeCapText" x="24" y="32" fill="#e0f2fe" font-size="11" font-weight="bold">Tutupan Hutan Kubah: 80%</text>
      </svg>

      <div id="hydroBanner" class="status-banner status-safe">
        <span id="hydroStatusText">STATUS: SPONS ALAMI OPTIMAL</span>
        <span id="hydroBadge">Risiko Banjir Hilir: RENDAH</span>
      </div>
    </div>

    <div class="sim-controls">
      <div class="slider-box">
        <div class="slider-header">
          <span>Tutupan Hutan Kubah Gambut:</span>
          <span id="hydroForestVal" style="color:var(--teal-light);">80%</span>
        </div>
        <input type="range" id="hydroForestSlider" min="10" max="100" value="80" />
        <div class="slider-ticks">
          <span>10% (Gundul)</span>
          <span>50%</span>
          <span>100% (Alami)</span>
        </div>
      </div>

      <div class="slider-box">
        <div class="slider-header">
          <span>Intensitas Curah Hujan:</span>
          <span id="hydroRainVal" style="color:var(--teal-light);">180 mm</span>
        </div>
        <input type="range" id="hydroRainSlider" min="50" max="400" value="180" />
        <div class="slider-ticks">
          <span>50 mm (Ringan)</span>
          <span>200 mm</span>
          <span>400 mm (Ekstrem)</span>
        </div>
      </div>

      <div class="sim-narration" id="hydroNarration">
        <strong>Fungsi Hidrologis:</strong> Kubah gambut bertindak seperti spons raksasa yang menyerap air hujan saat musim basah agar sungai hilir tidak meluap, lalu melepasnya perlahan di musim kemarau.
      </div>
    </div>
  </div>
</section>