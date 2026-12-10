<?php if (!function_exists('escapeHtml')) { http_response_code(404); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tricycle Franchise - Sign In</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy: #1B2A4A;
      --navy-dark: #16223c;
      --blue: #2456C7;
      --blue-dark: #1d47ab;
      --text-gray: #5B6472;
      --border-gray: #E3E5E9;
      --field-bg: #EDEEF1;
      --danger-bg: #fde8e8;
      --danger-text: #b42318;
      --danger-border: #f1b4b4;
    }

    * { box-sizing: border-box; }

    html, body {
      margin: 0;
      padding: 0;
      min-height: 100%;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      min-height: 100vh;
      min-height: 100svh;
      padding: 40px;
      background: #b7bcc4 url('<?= escapeHtml($base . 'assets/bgimage.png') ?>') center center / cover no-repeat;
    }

    .login-card {
      width: 100%;
      max-width: 480px;
      background: #fff;
      border: 1px solid var(--border-gray);
      border-radius: 16px;
      box-shadow: 0 16px 44px rgba(20, 28, 46, 0.22);
      padding: 38px;
    }

    .portal-identity {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 0 0 24px;
      color: var(--navy);
      font-size: 13px;
      font-weight: 600;
    }

    .login-card h1 {
      margin: 0 0 24px;
      font-size: clamp(28px, 6vw, 36px);
      font-weight: 700;
      color: var(--navy);
      letter-spacing: -0.5px;
    }

    .alert {
      margin-bottom: 18px;
      padding: 12px 14px;
      border-radius: 10px;
      background: var(--danger-bg);
      border: 1px solid var(--danger-border);
      color: var(--danger-text);
      font-size: 14px;
      font-weight: 500;
    }

    label {
      display: block;
      font-size: 17px;
      font-weight: 600;
      color: var(--navy);
      margin-bottom: 10px;
    }

    .field-group {
      margin-bottom: 22px;
    }

    .input-wrapper {
      display: flex;
      align-items: center;
      background: var(--field-bg);
      border: 1px solid var(--border-gray);
      border-radius: 10px;
      padding: 14px 18px;
      gap: 12px;
    }

    .input-wrapper svg {
      flex-shrink: 0;
      color: #6B7280;
    }

    .input-wrapper:focus-within {
      border-color: var(--blue);
      outline: 2px solid var(--blue);
      outline-offset: 2px;
    }

    .input-wrapper input {
      border: none;
      background: transparent;
      outline: none;
      font-family: 'Poppins', sans-serif;
      font-size: 16px;
      color: var(--navy);
      width: 100%;
    }

    .input-wrapper input::placeholder {
      color: #8A93A3;
      font-weight: 400;
    }

    .password-toggle {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      min-width: 44px;
      min-height: 44px;
      margin: -12px -10px -12px 0;
      border: none;
      background: transparent;
      color: var(--blue);
      cursor: pointer;
    }

    .password-toggle svg {
      display: block;
      width: 20px;
      height: 20px;
    }

    .password-toggle svg[hidden] { display: none; }

    .password-toggle:focus-visible {
      outline: 2px solid var(--blue);
      outline-offset: 3px;
      border-radius: 2px;
    }

    .password-toggle:hover {
      background: #dce6fa;
      border-radius: 8px;
    }

    .sign-in-btn {
      width: 100%;
      background: var(--blue);
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 18px;
      font-family: 'Poppins', sans-serif;
      font-size: 19px;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.15s ease;
    }

    .sign-in-btn:hover:enabled {
      background: var(--blue-dark);
    }

    .sign-in-btn:active:enabled { background: var(--navy-dark); }
    .sign-in-btn:focus-visible { outline: 2px solid var(--blue); outline-offset: 3px; }
    .sign-in-btn:disabled { opacity: .82; cursor: wait; }
    .sign-in-spinner {
      display: inline-block;
      width: 18px;
      height: 18px;
      margin: 0 9px -4px 0;
      border: 2px solid rgba(255,255,255,.5);
      border-top-color: #fff;
      border-radius: 50%;
      animation: login-spin .8s linear infinite;
    }

    .sign-in-status { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
    @keyframes login-spin { to { transform: rotate(360deg); } }
    @media (prefers-reduced-motion: reduce) {
      .sign-in-spinner { animation: none; }
      .sign-in-btn { transition: none; }
    }

    @media (max-width: 600px) {
      body { justify-content: center; padding: 16px; }
      .login-card { padding: 26px 20px; }
    }
  </style>
</head>
<body>
  <main class="login-card">
    <p class="portal-identity"><img src="<?= escapeHtml($base . 'assets/Reina_Mercedes,Isabela.svg') ?>" alt="" width="42" height="42"> Reina Mercedes · Tricycle Franchise</p>
    <h1>Admin sign-in</h1>

    <form method="post" action="<?= escapeHtml($base . 'controllers/index.php') ?>" data-base="<?= escapeHtml($base) ?>">
      <div class="alert" id="sign-in-error" role="alert" tabindex="-1"<?= $loginError === '' ? ' hidden' : '' ?>><?= escapeHtml([
          'missing' => 'Enter your email address or username and password.',
          'restricted' => 'This account does not have access to the admin portal.',
          'invalid' => 'The email address, username, or password did not match.',
      ][$loginError] ?? 'Sign-in could not finish. Please try again.') ?></div>
      <div class="field-group">
        <label for="email">Email Address / Username</label>
        <div class="input-wrapper">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
            <polyline points="22,6 12,13 2,6"></polyline>
          </svg>
          <input type="text" id="email" name="email" autocomplete="username" autocapitalize="none" spellcheck="false" required>
        </div>
      </div>

      <div class="field-group">
        <label for="password">Password</label>
        <div class="input-wrapper">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
          </svg>
          <input type="password" id="password" name="password" autocomplete="current-password" required>
          <button type="button" class="password-toggle" id="password-toggle" aria-label="Show password" aria-pressed="false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"></path>
              <circle cx="12" cy="12" r="3"></circle>
            </svg>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
              <path d="M3 10c2.2 3.5 5.2 5.5 9 5.5s6.8-2 9-5.5"></path>
              <path d="m6 11-1 2"></path>
              <path d="m12 15.5v2"></path>
              <path d="m18 11 1 2"></path>
            </svg>
          </button>
        </div>
      </div>


      <button type="submit" class="sign-in-btn">Sign In</button>

      <span class="sign-in-status" id="sign-in-status" role="status"></span>
    </form>
  </main>

  <script>
    const form = document.querySelector('form');
    const button = form.querySelector('button[type="submit"]');
    const errorBox = document.getElementById('sign-in-error');
    const status = document.getElementById('sign-in-status');
    const password = document.getElementById('password');
    const passwordToggle = document.getElementById('password-toggle');
    const passwordIcons = passwordToggle.querySelectorAll('svg');

    passwordToggle.addEventListener('click', () => {
      const isVisible = password.type === 'text';
      password.type = isVisible ? 'password' : 'text';
      passwordToggle.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
      passwordToggle.setAttribute('aria-pressed', String(!isVisible));
      passwordIcons[0].hidden = !isVisible;
      passwordIcons[1].hidden = isVisible;
    });

    function showError(error) {
      const messages = {
        missing: 'Enter your email address or username and password.',
        restricted: 'This account does not have access to the admin portal.',
        invalid: 'The email address, username, or password did not match.'
      };
      errorBox.textContent = Object.hasOwn(messages, error) ? messages[error] : 'Sign-in could not finish. Please try again.';
      errorBox.hidden = false;
      errorBox.focus();
    }

    if (!errorBox.hidden) errorBox.focus();
    window.addEventListener('pageshow', event => {
      if (event.persisted) window.location.replace(form.dataset.base);
    });

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (button.disabled) return;
      errorBox.hidden = true;
      button.disabled = true;
      button.setAttribute('aria-busy', 'true');
      button.innerHTML = '<span class="sign-in-spinner" aria-hidden="true"></span>Signing in…';
      status.textContent = 'Signing in.';
      let redirecting = false;
      try {
        const response = await fetch(form.action, {
          method: 'POST', headers: { Accept: 'application/json' },
          body: new URLSearchParams(new FormData(form)), cache: 'no-store'
        });
        const result = await response.json();
        if (response.ok && result.success) {
          status.textContent = 'Signed in. Opening dashboard.';
          window.location.replace(form.dataset.base);
          redirecting = true;
        } else {
          showError(result.error);
        }
      } catch {
        showError(null);
      } finally {
        if (!redirecting) {
          button.disabled = false;
          button.removeAttribute('aria-busy');
          button.textContent = 'Sign In';
          status.textContent = '';
        }
      }
    });
  </script>
</body>
</html>
