(() => {
  const workspace = document.getElementById('admin-workspace');
  const base = new URL(workspace.dataset.base, window.location.origin);
  const session = workspace.dataset.session;
  const storageKey = `tricycle-admin:${base.pathname}`;

  function saveSelection(selection) {
    try {
      sessionStorage.setItem(storageKey, JSON.stringify({ session, selection }));
    } catch {
      // Navigation remains usable if this browser has blocked tab storage.
    }
  }

  if (workspace.dataset.bookmark) {
    saveSelection(JSON.parse(workspace.dataset.bookmark));
    window.location.replace(base);
    return;
  }

  const status = document.getElementById('workspace-status');
  const frames = new Map();
  const sessionChannel = 'BroadcastChannel' in window ? new BroadcastChannel(storageKey) : null;
  let screens = JSON.parse(workspace.dataset.screens);
  let active = null;
  let navigation = 0;
  let leaving = false;

  function setStatus(message) {
    status.textContent = message;
    status.hidden = !message;
  }

  function showFrame(frame, visible) {
    frame.hidden = !visible;
    const doc = frame.contentDocument;
    if (doc) doc.documentElement.dataset.workspaceActive = visible ? 'true' : 'false';
  }

  function returnToSignIn() {
    if (leaving) return;
    leaving = true;
    frames.forEach(({ frame }) => frame.remove());
    window.location.replace(base);
  }

  async function checkSession() {
    const url = new URL(base);
    url.searchParams.set('workspace', 'status');
    const response = await fetch(url, { cache: 'no-store', credentials: 'same-origin' });
    if (response.status === 401 || response.status === 403) {
      returnToSignIn();
      return false;
    }
    if (!response.ok) throw new Error('Session check failed');

    const access = await response.json();
    if (access.session !== session) {
      returnToSignIn();
      return false;
    }

    screens = access.screens;
    frames.forEach(({ frame }, name) => {
      if (!Object.hasOwn(screens, name)) {
        frame.remove();
        frames.delete(name);
      }
    });
    return true;
  }

  function pendingParameters(selection) {
    const pending = selection.pending;
    if (selection.screen !== 'pending' || !pending?.group || !pending?.request) return '';
    return new URLSearchParams({ group: pending.group, request: pending.request }).toString();
  }

  function loadScreen(selection) {
    const { screen } = selection;
    const params = pendingParameters(selection);
    const previous = frames.get(screen);
    // A notification can open a specific row. Ordinary navigation reuses the
    // existing screen, including its filters, scroll position and form fields.
    if (previous && (!params || previous.params === params)) return previous;
    previous?.frame.remove();

    const frame = document.createElement('iframe');
    frame.className = 'admin-view';
    frame.title = screens[screen];
    frame.hidden = true;
    const url = new URL(base);
    url.searchParams.set('view', screen);
    for (const [key, value] of new URLSearchParams(params)) url.searchParams.set(key, value);
    frame.src = url.href;

    const ready = new Promise(resolve => {
      frame.addEventListener('load', () => {
        const marker = frame.contentDocument?.querySelector('meta[name="tricycle-admin-screen"]');
        resolve(marker?.content === screen);
      }, { once: true });
    });
    const entry = { frame, params, ready };
    frames.set(screen, entry);
    workspace.append(frame);
    return entry;
  }

  async function open(selection, { recheck = true, focus = false } = {}) {
    const request = ++navigation;
    try {
      if (recheck && !await checkSession()) return;
      if (request !== navigation || leaving) return;
      if (!Object.hasOwn(screens, selection.screen)) selection = { screen: 'dashboard' };

      const entry = loadScreen(selection);
      if (!active || active.frame.hidden) setStatus(`Opening ${screens[selection.screen]}…`);
      if (!await entry.ready) {
        if (request !== navigation || leaving) return;
        entry.frame.remove();
        frames.delete(selection.screen);
        if (await checkSession()) setStatus('This screen could not open. Refresh to try again.');
        return;
      }
      if (request !== navigation || leaving) return;

      if (active && active.frame !== entry.frame) showFrame(active.frame, false);
      active = { ...entry, selection };
      showFrame(entry.frame, !document.hidden);
      setStatus('');
      document.title = `${screens[selection.screen]} | Tricycle Franchise Management`;
      saveSelection(selection);
      if (focus) {
        const heading = [...entry.frame.contentDocument.querySelectorAll('main h1')]
          .find(title => title.getClientRects().length);
        if (heading) {
          heading.tabIndex = -1;
          heading.focus({ preventScroll: true });
        } else {
          entry.frame.focus();
        }
      }
    } catch {
      if (request !== navigation || leaving) return;
      if (active) showFrame(active.frame, false);
      setStatus('The workspace could not be verified. Refresh to try again.');
    }
  }

  async function logout(url) {
    if (leaving) return;
    ++navigation;
    if (active) showFrame(active.frame, false);
    setStatus('Signing out…');
    try {
      const response = await fetch(url, { method: 'POST', credentials: 'same-origin', redirect: 'follow', cache: 'no-store' });
      if (!response.ok) throw new Error('Sign-out failed');
      sessionChannel?.postMessage({ session });
      returnToSignIn();
    } catch {
      if (active) showFrame(active.frame, true);
      setStatus('Sign-out failed. Please try again.');
    }
  }

  window.tricycleWorkspace = {
    base: base.href,
    open: selection => open(selection, { focus: true }),
    logout,
  };

  function restoreScreen() {
    return open(active?.selection ?? initialSelection);
  }

  sessionChannel?.addEventListener('message', event => {
    if (event.data?.session === session) returnToSignIn();
  });
  window.addEventListener('pagehide', () => {
    ++navigation;
    if (active) showFrame(active.frame, false);
  });
  window.addEventListener('pageshow', event => {
    if (event.persisted) restoreScreen();
  });
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      ++navigation;
      if (active) showFrame(active.frame, false);
    } else {
      restoreScreen();
    }
  });

  let initialSelection = { screen: 'dashboard' };
  try {
    const saved = JSON.parse(sessionStorage.getItem(storageKey));
    if (saved?.session === session && typeof saved.selection?.screen === 'string') initialSelection = saved.selection;
  } catch {
    // An older or unavailable selection can be replaced by the dashboard.
  }
  open(initialSelection, { recheck: false });
})();
