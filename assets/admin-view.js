(() => {
  const workspace = window.parent !== window && window.parent.tricycleWorkspace;
  if (!workspace) return;
  const base = new URL(workspace.base);
  const adminPath = `${base.pathname}admin/`;

  document.addEventListener('click', event => {
    if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    const link = event.target.closest('a[href]');
    if (!link || link.target || link.hasAttribute('download')) return;
    const url = new URL(link.href);
    if (url.origin !== base.origin) return;

    if (url.pathname === `${base.pathname}controllers/logout.php`) {
      event.preventDefault();
      workspace.logout(url.href);
      return;
    }

    if (!url.pathname.startsWith(adminPath)) return;
    const match = /^([a-z_]+)\.html$/.exec(url.pathname.slice(adminPath.length));
    if (!match) return;
    event.preventDefault();
    const selection = { screen: match[1] };
    const group = url.searchParams.get('group');
    const request = url.searchParams.get('request');
    if (selection.screen === 'pending' && group && request) selection.pending = { group, request };
    workspace.open(selection);
  });
})();
