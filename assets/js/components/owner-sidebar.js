const ownerSidebarToggle = document.getElementById('sidebar-toggle');
const ownerSidebarIcon = document.getElementById('toggle-icon');

ownerSidebarToggle.addEventListener('click', () => {
  const collapsed = document.body.classList.toggle('owner-sidebar-collapsed');
  const label = collapsed ? 'Perluas Menu' : 'Perkecil Menu';

  ownerSidebarToggle.setAttribute('aria-expanded', String(!collapsed));
  ownerSidebarToggle.setAttribute('aria-label', label);
  ownerSidebarToggle.title = label;
  ownerSidebarIcon.textContent = collapsed ? 'menu' : 'menu_open';
});
