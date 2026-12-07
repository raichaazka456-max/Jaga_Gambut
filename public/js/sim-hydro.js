document.addEventListener('DOMContentLoaded', () => {
  const forestSlider = document.getElementById('hydroForestSlider');
  const rainSlider = document.getElementById('hydroRainSlider');
  if (!forestSlider || !rainSlider) return;

  function updateHydro() {
    const forest = parseInt(forestSlider.value);
    const rain = parseInt(rainSlider.value);
    document.getElementById('hydroForestVal').textContent = `${forest}%`;
    document.getElementById('hydroRainVal').textContent = `${rain} mm`;

    // Tinggi kubah & kapasitas air terserap
    const domePeak = 245 - Math.round(forest * 1.3);
    document.getElementById('peatDomeShape').setAttribute('d', `M85 285 Q320 ${domePeak} 555 285 Z`);
    document.getElementById('domeWaterShape').setAttribute('d', `M115 285 Q320 ${domePeak + 28} 525 285 Z`);

    // Pohon di puncak kubah menyesuaikan persentase tutupan hutan
    const trees = document.getElementById('domeTreesGroup');
    trees.style.opacity = Math.max(0.1, forest / 100);
    trees.setAttribute('transform', `translate(0, ${domePeak - 115})`);

    // Lebatnya rintik hujan
    document.getElementById('rainDrops').setAttribute('stroke-width', Math.max(1, Math.round(rain / 90)));

    // Luapan air sungai hilir
    const runoff = Math.max(0, (rain * (105 - forest)) / 420);
    const riverH = Math.min(75, 18 + Math.round(runoff));
    const riverY = 285 - riverH;

    ['riverLeft', 'riverRight'].forEach(id => {
      const r = document.getElementById(id);
      r.setAttribute('y', riverY);
      r.setAttribute('height', riverH);
    });

    document.getElementById('domeCapText').textContent = `Tutupan Hutan Kubah: ${forest}%`;
    const banner = document.getElementById('hydroBanner');
    const statusText = document.getElementById('hydroStatusText');
    const badge = document.getElementById('hydroBadge');

    if (riverH > 50) {
      banner.className = 'status-banner status-danger';
      statusText.textContent = 'STATUS: KUBAH GUNDUL — BANJIR DI SUNGAI HILIR';
      badge.textContent = 'Risiko Banjir Hilir: TINGGI';
    } else if (riverH > 32) {
      banner.className = 'status-banner status-warning';
      statusText.textContent = 'STATUS: DAYA SERAP SPONS MENURUN';
      badge.textContent = 'Risiko Banjir Hilir: SEDANG';
    } else {
      banner.className = 'status-banner status-safe';
      statusText.textContent = 'STATUS: SPONS ALAMI OPTIMAL';
      badge.textContent = 'Risiko Banjir Hilir: RENDAH';
    }
  }

  forestSlider.addEventListener('input', updateHydro);
  rainSlider.addEventListener('input', updateHydro);
  updateHydro();
});