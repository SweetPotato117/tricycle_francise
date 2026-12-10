<?php if (!defined('TRICYCLE_ADMIN_VIEW')) { http_response_code(404); exit; } ?>
<base href="<?= escapeHtml($base . 'admin/') ?>">
<meta name="tricycle-admin-screen" content="<?= escapeHtml($screen) ?>">
<script src="<?= escapeHtml($base . 'assets/admin-safe-html.js') ?>"></script>
<script src="<?= escapeHtml($base . 'assets/admin-view.js') ?>" defer></script>
<?php if (!isset($allowedScreens['account_manager'])): ?>
<style>a[href="account_manager.html"] { display: none !important; }</style>
<?php endif; ?>
