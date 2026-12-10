<?php if (!function_exists('escapeHtml')) { http_response_code(404); exit; } ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Opening admin workspace</title>
  <script src="<?= escapeHtml($base . 'assets/admin-workspace.js') ?>" defer></script>
</head>
<body>
  <main id="admin-workspace" data-base="<?= escapeHtml($base) ?>" data-session="<?= escapeHtml($sessionKey) ?>"
    data-bookmark="<?= escapeHtml(json_encode($selection, JSON_THROW_ON_ERROR)) ?>">
    <a href="<?= escapeHtml($base) ?>">Open admin workspace</a>
  </main>
</body>
</html>
