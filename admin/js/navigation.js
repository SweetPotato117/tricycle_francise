(() => {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('drawerOverlay');
  const opener = document.getElementById('hamburgerBtn');
  const mobile = window.matchMedia('(max-width: 860px)');
  const tabs = document.querySelector('.bottom-nav');
  const currentTab = tabs.querySelector('[aria-current="page"]');
  const background = [document.querySelector('.main'), tabs];
  const currentLink = sidebar.querySelector('[aria-current="page"]');
  const screen = document.querySelector('meta[name="tricycle-admin-screen"]')?.content;
  const closeButton = document.createElement('button');
  closeButton.className = 'drawer-close';
  closeButton.type = 'button';
  closeButton.textContent = 'Close';
  closeButton.setAttribute('aria-label', 'Close navigation menu');
  sidebar.querySelector('.brand').append(closeButton);

  // Workspace iframes start hidden and can be resized while a screen is open.
  new ResizeObserver(() => {
    if (tabs.clientWidth) currentTab.scrollIntoView({ block: 'nearest', inline: 'nearest' });
  }).observe(tabs);

  const pendingCount = document.getElementById('navBadge');
  const pendingTabCount = document.getElementById('mobilePendingBadge');
  function syncPendingCount() {
    pendingTabCount.textContent = pendingCount.textContent;
    pendingTabCount.hidden = pendingCount.style.display === 'none' || Number(pendingCount.textContent) < 1;
  }
  if (pendingTabCount) {
    new MutationObserver(syncPendingCount).observe(pendingCount, { childList: true, attributeFilter: ['style'] });
    syncPendingCount();
  }

  function setBadgeCount(badge, count) {
    badge.textContent = count;
    badge.style.display = count ? 'flex' : 'none';
  }

  // Screens that already load these records keep their own badge updates.
  if (screen && screen !== 'notification') {
    fetch('../controllers/notification.php', { cache: 'no-store' }).then(async response => {
      if (!response.ok) return;
      const result = await response.json();
      const count = (result.notifications || []).filter(notification => !notification.isRead).length;
      document.querySelectorAll('.notification-count').forEach(badge => setBadgeCount(badge, count));
    }).catch(() => {});
  }

  if (screen && !['dashboard', 'pending'].includes(screen)) {
    fetch('../controllers/pending.php', { cache: 'no-store' }).then(async response => {
      if (!response.ok) return;
      const result = await response.json();
      const count = (result.groups || []).flatMap(group => group.requests || []).filter(request => request.status === 'Pending').length;
      setBadgeCount(pendingCount, count);
    }).catch(() => {});
  }

  function closeDrawer() {
    if (!sidebar.classList.contains('open')) return;

    sidebar.classList.remove('open');
    overlay.classList.remove('open');
    document.body.classList.remove('admin-drawer-open');
    background.forEach(region => { region.inert = false; });
    opener.setAttribute('aria-expanded', 'false');
    sidebar.removeAttribute('aria-modal');
    if (mobile.matches) {
      opener.focus({ preventScroll: true });
      sidebar.inert = true;
    } else {
      currentLink?.focus({ preventScroll: true });
    }
  }

  function syncViewport() {
    sidebar.setAttribute('role', mobile.matches ? 'dialog' : 'navigation');
    closeDrawer();
    if (mobile.matches && sidebar.contains(document.activeElement)) opener.focus({ preventScroll: true });
    sidebar.inert = mobile.matches;
  }

  opener.addEventListener('click', () => {
    if (!mobile.matches) return;

    sidebar.inert = false;
    sidebar.classList.add('open');
    overlay.classList.add('open');
    document.body.classList.add('admin-drawer-open');
    opener.setAttribute('aria-expanded', 'true');
    sidebar.setAttribute('aria-modal', 'true');
    closeButton.focus({ preventScroll: true });
    background.forEach(region => { region.inert = true; });
  });

  closeButton.addEventListener('click', closeDrawer);
  overlay.addEventListener('click', closeDrawer);
  sidebar.addEventListener('click', event => {
    if (event.target.closest('a')) closeDrawer();
  });
  sidebar.addEventListener('keydown', event => {
    if (!sidebar.classList.contains('open')) return;

    if (event.key === 'Escape') {
      event.preventDefault();
      event.stopPropagation();
      closeDrawer();
    }

    if (event.key === 'Tab') {
      const links = sidebar.querySelectorAll('a[href]');
      const lastLink = links[links.length - 1];
      if (event.shiftKey && document.activeElement === closeButton) {
        event.preventDefault();
        lastLink.focus();
      } else if (!event.shiftKey && document.activeElement === lastLink) {
        event.preventDefault();
        closeButton.focus();
      }
    }
  });

  const filters = document.getElementById('filterTabs');
  filters?.addEventListener('click', () => {
    filters.querySelectorAll('.filter-tab').forEach(button => {
      button.setAttribute('aria-pressed', String(button.classList.contains('active')));
    });
  });

  mobile.addEventListener('change', syncViewport);
  syncViewport();
})();
