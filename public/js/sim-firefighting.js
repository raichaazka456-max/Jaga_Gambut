document.addEventListener('DOMContentLoaded', () => {
  const wellSlider = document.getElementById('fireWellSlider');
  const timeSlider = document.getElementById('fireTimeSlider');
  if (!wellSlider || !timeSlider) return;

  function updateFire() {
    const wells = parseInt(wellSlider.value);
    const time = parseInt(timeSlider.value);
    document.getElementById('fireWellVal').textContent = `${wells} Titik`;
    document.getElementById('fireTimeVal').textContent = `${time} Menit`;

    const burned = Math.max(0.15, (time * 0.18) / (wells + 1)).toFixed(2);
    const radius = Math.min(115, Math.max(18, burned * 14));

    document.getElementById('fireHotspot').setAttribute('rx', radius);
    document.getElementById('fireHotspotCore').setAttribute('rx', radius * 0.5);

    // Semburan air membesar sesuai jumlah sumur bor
    const jetMain = document.getElementById('waterJetMain');
    const jetDash = document.getElementById('waterJetDash');
    if (wells === 0) {
      jetMain.style.opacity = '0';
      jetDash.style.opacity = '0';
    } else {
      jetMain.style.opacity = '0.9';
      jetDash.style.opacity = '1';
      jetMain.setAttribute('stroke-width', Math.min(14, 3 + wells));
    }

    document.getElementById('fireSmokeGroup').style.opacity = burned > 1.5 ? '0.9' : '0.25';
    document.getElementById('fireAreaText').textContent = `Estimasi Terbakar: ${burned} Hektar`;

    const banner = document.getElementById('fireBanner');
    const statusText = document.getElementById('fireStatusText');
    const badge = document.getElementById('fireBadge');

    if (burned > 4) {
      banner.className = 'status-banner status-danger';
      statusText.textContent = 'STATUS: API MENJALAR KE GAMBUT DALAM';
      badge.textContent = 'Kesiapan: KRITIS';
    } else if (burned > 1.5) {
      banner.className = 'status-banner status-warning';
      statusText.textContent = 'STATUS: TERKENDALI SEBAGIAN';
      badge.textContent = 'Kesiapan: CUKUP';
    } else {
      banner.className = 'status-banner status-safe';
      statusText.textContent = 'STATUS: API BERHASIL DIPADAMKAN';
      badge.textContent = 'Kesiapan: OPTIMAL';
    }
  }

  wellSlider.addEventListener('input', updateFire);
  timeSlider.addEventListener('input', updateFire);
  updateFire();
});