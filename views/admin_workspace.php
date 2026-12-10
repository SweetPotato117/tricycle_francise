<?php if (!function_exists('escapeHtml')) { http_response_code(404); exit; } ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Tricycle Franchise Management</title>
  <style>
    html, body, #admin-workspace { width: 100%; height: 100%; margin: 0; }
    body { background: #f4f6f9; color: #16283d; font: 1rem system-ui, sans-serif; }
    .admin-view { width: 100%; height: 100%; border: 0; display: block; }
    .admin-view[hidden], #workspace-status[hidden] { display: none; }
    #workspace-status { margin: 0; padding: 24px; }
  </style>
  <script src="<?= escapeHtml($base . 'assets/admin-workspace.js') ?>" defer></script>
</head>
<body>
  <main id="admin-workspace" data-base="<?= escapeHtml($base) ?>" data-session="<?= escapeHtml($sessionKey) ?>"
    data-screens="<?= escapeHtml(json_encode($allowedScreens, JSON_THROW_ON_ERROR)) ?>">
    <p id="workspace-status" role="status">Opening the admin workspace…</p>
    <noscript><form action="<?= escapeHtml($base . 'controllers/logout.php') ?>" method="post"><button>Log out</button></form></noscript>
  </main>
</body>
</html>
