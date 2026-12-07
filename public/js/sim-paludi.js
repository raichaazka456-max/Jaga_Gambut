document.addEventListener('DOMContentLoaded', () => {
  const btns = document.querySelectorAll('.paludi-btn');
  const areaSlider = document.getElementById('paludiAreaSlider');
  if (!btns.length || !areaSlider) return;

  let currentCrop = 'sagu';
  const data = {
    sagu: {
      title: 'Model: Sagu Rawa (Tanpa Drainase)',
      eco: 'Emisi Karbon: 0 Ton • Bebas Kebakaran',
      tma: 'Muka Air Tanah (TMA): -10 cm (Basah Alami)',
      rate: 12,
      badge: 'Ekologi: LESTARI',
      danger: false,
      waterY: 165,
      note: '<strong>Paludikultur Sagu:</strong> Tumbuh alami di gambut basah tanpa mengeringkan lahan. Menjaga cadangan karbon sekaligus memberi pendapatan berkelanjutan.'
    },
    purun: {
      title: 'Model: Purun Tikus (Restorasi Lahan)',
      eco: 'Memulihkan Lahan Bekas Terbakar • Filter Air',
      tma: 'Muka Air Tanah (TMA): -5 cm (Sangat Basah)',
      rate: 9,
      badge: 'Ekologi: SANGAT BAIK',
      danger: false,
      waterY: 160,
      note: '<strong>Paludikultur Purun:</strong> Tumbuhan rawa lokal yang cepat tumbuh di gambut terdegradasi dan bernilai ekonomi sebagai bahan anyaman ramah lingkungan.'
    },
    gelam: {
      title: 'Model: Hutan Gelam (Agroforestri Basah)',
      eco: 'Tahan Asam & Genangan • Habitat Satwa',
      tma: 'Muka Air Tanah (TMA): -15 cm (Lembap Aman)',
      rate: 10.5,
      badge: 'Ekologi: LESTARI',
      danger: false,
      waterY: 170,
      note: '<strong>Paludikultur Gelam:</strong> Kayu konstruksi lokal yang tumbuh subur pada lahan rawa gambut tanpa perlu pengeringan kanal.'
    },
    monokultur: {
      title: 'Model: Drainase Dalam (Non-Paludikultur)',
      eco: 'Emisi Karbon Tinggi • Rawan Kebakaran Berulang',
      tma: 'Muka Air Tanah (TMA): -85 cm (Kering Kritis!)',
      rate: 14,
      badge: 'Risiko Kebakaran: TINGGI',
      danger: true,
      waterY: 255,
      note: '<strong>Peringatan Drainase:</strong> Keuntungan awal tinggi, tetapi parit dalam menguras air gambut hingga memicu subsiden dan kebakaran bawah tanah.'
    }
  };

  function updatePaludi() {
    const area = parseInt(areaSlider.value);
    const info = data[currentCrop];
    document.getElementById('paludiAreaVal').textContent = `${area} Hektar`;
    document.getElementById('paludiCropTitle').textContent = info.title;
    document.getElementById('paludiEcoText').textContent = info.eco;
    document.getElementById('paludiTmaText').textContent = info.tma;
    document.getElementById('paludiIncomeText').textContent = `ESTIMASI HASIL: Rp ${(info.rate * area).toLocaleString('id-ID')} Juta / Tahun`;
    document.getElementById('paludiBadge').textContent = info.badge;
    document.getElementById('paludiNarration').innerHTML = info.note;

    // Ganti ilustrasi tanaman sesuai pilihan
    ['sagu', 'purun', 'gelam', 'monokultur'].forEach(key => {
      const el = document.getElementById(`cropSvg-${key}`);
      if (el) el.style.display = (key === currentCrop) ? 'block' : 'none';
    });

    document.getElementById('paludiDitch').style.display = (currentCrop === 'monokultur') ? 'block' : 'none';

    const water = document.getElementById('paludiWater');
    const waterLine = document.getElementById('paludiWaterLine');
    water.setAttribute('y', info.waterY);
    water.setAttribute('height', 300 - info.waterY);
    waterLine.setAttribute('y1', info.waterY);
    waterLine.setAttribute('y2', info.waterY);

    document.getElementById('paludiBanner').className = info.danger ? 'status-banner status-danger' : 'status-banner status-safe';
  }

  btns.forEach(btn => {
    btn.addEventListener('click', () => {
      btns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentCrop = btn.dataset.crop;
      updatePaludi();
    });
  });

  areaSlider.addEventListener('input', updatePaludi);
  updatePaludi();
});