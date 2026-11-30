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

  const sidebar = document.getElementById('sidebar');
  const shell = document.querySelector('.owner-page-shell');
  const openButton = document.getElementById('owner-menu-open');
  const closeButton = document.getElementById('owner-menu-close');
  if (!sidebar || !shell || !openButton || !closeButton) return;

  const mobile = matchMedia('(max-width: 1023px)');
  let menuOpen = false;
  let closingHistoryEntry = false;

  function setMenuOpen(open) {
    const restoreFocus = !open && (menuOpen || sidebar.contains(document.activeElement));
    menuOpen = open;
    ownerSidebarRoot.classList.toggle('owner-menu-open', open);
    openButton.setAttribute('aria-expanded', String(open));
    shell.inert = open;

    if (open) {
      sidebar.inert = false;
      sidebar.removeAttribute('aria-hidden');
      sidebar.setAttribute('role', 'dialog');
      sidebar.setAttribute('aria-modal', 'true');
      sidebar.scrollTop = 0;
      closeButton.focus({preventScroll: true});
    } else {
      if (restoreFocus) (mobile.matches ? openButton : ownerSidebarToggle).focus({preventScroll: true});
      sidebar.inert = mobile.matches;
      if (mobile.matches) sidebar.setAttribute('aria-hidden', 'true');
      else sidebar.removeAttribute('aria-hidden');
      sidebar.removeAttribute('role');
      sidebar.removeAttribute('aria-modal');
    }
  }

  function closeMenu() {
    setMenuOpen(false);
    if (history.state?.ownerMobileMenu && !closingHistoryEntry) {
      closingHistoryEntry = true;
      history.back();
    }
  }

  function syncMenu() {
    if (mobile.matches) setMenuOpen(!closingHistoryEntry && history.state?.ownerMobileMenu === true);
    else closeMenu();
  }

  openButton.addEventListener('click', () => {
    if (!mobile.matches || menuOpen || closingHistoryEntry) return;
    history.pushState({...history.state, ownerMobileMenu: true}, '');
    setMenuOpen(true);
  });
  closeButton.addEventListener('click', closeMenu);
  document.getElementById('owner-menu-backdrop')?.addEventListener('click', closeMenu);
  mobile.addEventListener('change', syncMenu);
  window.addEventListener('pageshow', syncMenu);
  window.addEventListener('popstate', () => {
    closingHistoryEntry = false;
    syncMenu();
  });

  sidebar.addEventListener('click', event => {
    const link = event.target.closest('nav a[href]');
    if (!menuOpen || !link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    // Replace the menu entry so Back returns to the previous page, not to an open menu.
    if (link.href === location.href) closeMenu();
    else location.replace(link.href);
  });

  sidebar.addEventListener('submit', () => {
    if (!menuOpen) return;
    const {ownerMobileMenu, ...pageState} = history.state;
    history.replaceState(pageState, '');
    setMenuOpen(false);
  });

  document.addEventListener('keydown', event => {
    if (!menuOpen) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      event.stopImmediatePropagation();
      closeMenu();
    }
    if (event.key !== 'Tab') return;

    const first = closeButton;
    const last = sidebar.querySelector('.logout-button');
    if ((event.shiftKey && document.activeElement === first) || (!event.shiftKey && document.activeElement === last)) {
      event.preventDefault();
      (event.shiftKey ? last : first).focus();
    }
  }, true);

  syncMenu();
});
