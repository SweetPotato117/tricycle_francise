<?php if (!defined('TRICYCLE_ADMIN_VIEW')) { http_response_code(404); exit; } ?>
<?php
$mobileTabs = [
    'dashboard' => ['Home', '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/>'],
    'driver_management' => ['Drivers', '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
    'tricycle_management' => ['Tricycles', '<circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h6l3-8h4M9 9h4l2 8M9 9V6h3"/>'],
    'certification_generation' => ['Certificates', '<path d="M6 3h9l4 4v14H6zM14 3v5h5M9 12h7M9 16h7m-7-8 1.5 1.5L13 7"/>'],
    'franchise_management' => ['Operators', '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>'],
    'pending' => ['Pending', '<path d="M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>'],
    'renewals' => ['Renewals', '<path d="M20 7V3m0 4h-4M4 17v4m0-4h4M4.5 9a8 8 0 0 1 13-3L20 8M4 16l2.5 2a8 8 0 0 0 13-3"/>'],
    'notification' => ['Alerts', '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 0 1-3.46 0"/>'],
    'account_manager' => ['Accounts', '<circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/>'],
];
?>
<nav class="bottom-nav" aria-label="Quick navigation">
  <?php foreach (array_intersect_key($mobileTabs, $allowedScreens) as $tabScreen => [$tabLabel, $tabIcon]): ?>
    <a href="<?= escapeHtml($tabScreen) ?>.html" class="bn-item"<?= $screen === $tabScreen ? ' aria-current="page"' : '' ?>>
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $tabIcon ?></svg>
      <span><?= escapeHtml($tabLabel) ?></span>
      <?php if ($tabScreen === 'pending'): ?>
        <span class="bn-badge" id="mobilePendingBadge" hidden></span>
      <?php elseif ($tabScreen === 'notification'): ?>
        <span class="bn-badge notification-count" style="display: none">0</span>
      <?php endif; ?>
    </a>
  <?php endforeach; ?>
</nav>
