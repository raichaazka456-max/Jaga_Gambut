document.addEventListener('DOMContentLoaded', () => {
  const drainSlider = document.getElementById('subDrainSlider');
  const yearSlider = document.getElementById('subYearSlider');
  if (!drainSlider || !yearSlider) return;

  function updateSubsidence() {
    const drain = parseInt(drainSlider.value);
    const years = parseInt(yearSlider.value);
    document.getElementById('subDrainVal').textContent = `${drain} cm`;
    document.getElementById('subYearVal').textContent = `${years} Tahun`;
    document.getElementById('subCanalDepthText').textContent = `Dalam: ${drain} cm`;

    // Update air di kanal
    const canalWaterTop = 125 + Math.round(drain * 0.95);
    const canalWater = document.getElementById('subCanalWater');
    canalWater.setAttribute('y', canalWaterTop);
    canalWater.setAttribute('height', Math.max(15, 290 - canalWaterTop));

    // Hitung penurunan tanah (subsiden)
    const dropCm = Math.round(drain * 0.085 * years);
    const visualDrop = Math.min(135, Math.round(dropCm * 0.55));
    const currentSurfaceY = 125 + visualDrop;

    const peatLayer = document.getElementById('subPeatLayer');
    peatLayer.setAttribute('y', currentSurfaceY);
    peatLayer.setAttribute('height', 290 - currentSurfaceY);

    // Pohon turun dan miring jika subsiden dalam
    const tilt = dropCm > 50 ? Math.min(28, Math.round((dropCm - 50) * 0.25)) : 0;
    document.getElementById('subTree1').setAttribute('transform', `translate(150, ${currentSurfaceY}) rotate(${tilt})`);
    document.getElementById('subTree2').setAttribute('transform', `translate(360, ${currentSurfaceY}) rotate(${-tilt})`);

    // Genangan banjir jika tanah turun > 65 cm
    const floodLayer = document.getElementById('subFloodLayer');
    const floodLabel = document.getElementById('subFloodLabel');
    if (dropCm > 65) {
      const floodH = Math.min(32, Math.round((dropCm - 65) * 0.35));
      floodLayer.setAttribute('y', currentSurfaceY - floodH);
      floodLayer.setAttribute('height', floodH);
      floodLabel.setAttribute('y', currentSurfaceY - floodH + 14);
      floodLabel.style.display = 'block';
    } else {
      floodLayer.setAttribute('height', 0);
      floodLabel.style.display = 'none';
    }

    // Panah penurunan
    document.getElementById('subDropLine').setAttribute('y2', Math.max(130, currentSurfaceY));
    document.getElementById('subDepthLabel').textContent = `Amblas: -${dropCm} cm (${years} Thn)`;

    const banner = document.getElementById('subBanner');
    const statusText = document.getElementById('subStatusText');
    const riskBadge = document.getElementById('subRiskBadge');

    if (dropCm > 85) {
      banner.className = 'status-banner status-danger';
      statusText.textContent = `STATUS: SUBSIDEN PARAH (-${dropCm} cm)`;
      riskBadge.textContent = 'Risiko Banjir: SANGAT TINGGI';
    } else if (dropCm > 45) {
      banner.className = 'status-banner status-warning';
      statusText.textContent = `STATUS: PENURUNAN SEDANG (-${dropCm} cm)`;
      riskBadge.textContent = 'Risiko Banjir: SEDANG';
    } else {
      banner.className = 'status-banner status-safe';
      statusText.textContent = `STATUS: PENURUNAN RINGAN (-${dropCm} cm)`;
      riskBadge.textContent = 'Risiko Banjir: RENDAH';
    }
  }

  drainSlider.addEventListener('input', updateSubsidence);
  yearSlider.addEventListener('input', updateSubsidence);
  updateSubsidence();
});