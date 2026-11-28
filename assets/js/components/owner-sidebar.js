const ownerSidebarStorageKey = 'owner-sidebar-collapsed';
const ownerSidebarRoot = document.documentElement;

try {
  ownerSidebarRoot.classList.toggle(
    'owner-sidebar-collapsed',
    localStorage.getItem(ownerSidebarStorageKey) === 'true'
  );
} catch {}

document.addEventListener('DOMContentLoaded', () => {
  const ownerSidebarToggle = document.getElementById('sidebar-toggle');
  const ownerSidebarIcon = document.getElementById('toggle-icon');
  if (!ownerSidebarToggle || !ownerSidebarIcon) return;

  function setOwnerSidebarCollapsed(collapsed) {
    ownerSidebarRoot.classList.toggle('owner-sidebar-collapsed', collapsed);
    const label = collapsed ? 'Perluas Menu' : 'Perkecil Menu';

    ownerSidebarToggle.setAttribute('aria-expanded', String(!collapsed));
    ownerSidebarToggle.setAttribute('aria-label', label);
    ownerSidebarToggle.title = label;
    ownerSidebarIcon.textContent = collapsed ? 'menu' : 'menu_open';
  }

  setOwnerSidebarCollapsed(ownerSidebarRoot.classList.contains('owner-sidebar-collapsed'));

  ownerSidebarToggle.addEventListener('click', () => {
    const collapsed = !ownerSidebarRoot.classList.contains('owner-sidebar-collapsed');
    setOwnerSidebarCollapsed(collapsed);
    try {
      localStorage.setItem(ownerSidebarStorageKey, String(collapsed));
    } catch {}
  });
});
