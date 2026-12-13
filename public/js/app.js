
async function postScore(payload) {
  if (!window.APP.auth) return { guest: true };
  try {
    const r = await fetch(APP.scoreUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': APP.csrf },
      body: JSON.stringify(payload)
    });
    return await r.json();
  } catch (e) {
    return { error: true };
  }
}

function saveNoteHtml(res) {
  if (res.guest) return `<a href="${APP.loginUrl}" style="color:var(--teal-light)">Masuk</a> agar skor tersimpan di leaderboard.`;
  if (res.error || !res.ok) return '(Skor gagal disimpan.)';
  return 'Skor tersimpan ke leaderboard!';
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-sidebar-group]').forEach((group) => {
    const toggleBtn = group.querySelector('[data-sidebar-toggle]');
    const submenu = group.querySelector('[data-sidebar-submenu]');
    const parentLink = group.querySelector('[data-sidebar-parent-link]');
    if (!toggleBtn || !submenu) return;

    const setExpanded = (open) => {
      group.classList.toggle('is-open', open);
      toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      submenu.hidden = !open;
    };

    toggleBtn.addEventListener('click', (event) => {
      event.preventDefault();
      event.stopPropagation();
      setExpanded(!group.classList.contains('is-open'));
    });

    if (parentLink && parentLink.dataset.currentIsIndex === 'true') {
      parentLink.addEventListener('click', (event) => {
        event.preventDefault();
        setExpanded(!group.classList.contains('is-open'));
      });
    }
  });
});
