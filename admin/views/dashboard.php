<?php if (!defined('TRICYCLE_ADMIN_VIEW')) { http_response_code(404); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/head.php'; ?>
<meta charset="UTF-8">
<title>Tricycle Franchise — Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/dashboard.css?v=20261025-report-password-2">
  <link rel="stylesheet" href="css/sidebar.css">
</head>
<body>

<div class="app">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar" id="sidebar" role="navigation" aria-label="Admin navigation">
    <div class="brand">
      Reina Mercedes TODA Management System
    </div>
    <ul class="nav-list">
      <li><a href="dashboard.html" class="nav-link active" aria-current="page">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        Dashboard
      </a></li>
      <li><a href="driver_management.html" class="nav-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Driver Management
      </a></li>
      <li><a href="tricycle_management.html" class="nav-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h6l3-8h4"/><path d="M9 9h4l2 8"/><path d="M9 9V6h3"/></svg>
        Tricycle Management
      </a></li>
      <li><a href="certification_generation.html" class="nav-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 12h7M9 16h7"/><path d="m9 8 1.5 1.5L13 7"/></svg>
        Certificate Generation
      </a></li>
      <li><a href="franchise_management.html" class="nav-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Operator Management
      </a></li>
      <li><a href="pending.html" class="nav-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        Pending Registrations
        <span class="nav-badge" id="navBadge">0</span>
      </a></li>
      <li><a href="renewals.html" class="nav-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
        Renewals
      </a></li>
      <li><a href="notification.html" class="nav-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        Notifications
        <span class="nav-badge notification-count">0</span>
      </a></li>
      <li><a href="account_manager.html" class="nav-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
        Account Management
      </a></li>
    </ul>
    <div class="sidebar-footer">
      <a href="../controllers/logout.php" class="logout-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Log Out
      </a>
    </div>
  </aside>

  <div class="drawer-overlay" id="drawerOverlay" aria-hidden="true"></div>

  <!-- ===== MAIN ===== -->
  <main class="main">

    <!-- desktop topbar -->
    <div class="topbar">
      <h1>Admin Dashboard</h1>
      <div class="admin-pill" aria-label="Current user">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div>

    <!-- mobile topbar -->
    <div class="mobile-topbar">
      <div class="left">
        <button type="button" class="hamburger-btn" id="hamburgerBtn" aria-label="Open navigation menu" aria-controls="sidebar" aria-expanded="false" aria-haspopup="dialog">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <h1>Admin Dashboard</h1>
      </div>
      <div class="mobile-admin" aria-label="Current user">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </div>
    </div>

    <!-- stat cards -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-label">Franchise</div>
        <div class="stat-row">
          <div class="stat-value" id="statTotalFranchises">0</div>
          <div class="icon-badge blue-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Tricycle</div>
        <div class="stat-row">
          <div class="stat-value" id="statActiveTricycles">0</div>
          <div class="icon-badge green-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h6l3-8h4"/><path d="M9 9h4l2 8"/><path d="M9 9V6h3"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Rider</div>
        <div class="stat-row">
          <div class="stat-value" id="statActiveDrivers">0</div>
          <div class="icon-badge red-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </div>
        </div>
      </div>
    </div>

    <!-- active franchises and pending applications -->
    <div class="mid-grid">
      <div class="panel">
        <h2>Active Franchises <span class="result-count" id="activeFranchiseCount">0</span></h2>
        <div class="table-scroll" tabindex="0" role="region" aria-label="Active franchises">
          <div class="dashboard-list" id="activeFranchiseList"></div>
        </div>
      </div>

      <div class="panel">
        <h2>Pending Applications <span class="result-count" id="pendingApplicationCount">0</span></h2>
        <div class="table-scroll" tabindex="0" role="region" aria-label="Pending applications">
          <div class="dashboard-list" id="pendingApplicationList"></div>
        </div>
      </div>

      <div class="panel pie-panel">
        <h2>Franchise Status Distribution</h2>
        <div class="pie-chart" id="franchiseStatusChart" aria-label="Franchise status distribution"></div>
        <div class="pie-legend" id="franchiseStatusLegend"></div>
      </div>
    </div>

    <div class="report-toolbar report-toolbar-actions">
      <button type="button" class="report-button" id="openReportModalBtn">Generate Excel Report</button>
    </div>

    <div class="report-modal" id="reportModal" aria-hidden="true">
      <div class="report-panel">
        <h3>Generate Report</h3>
        <div class="report-form">
          <label for="reportType">Sort by</label>
          <select id="reportType">
            <option value="day">Day</option>
            <option value="month">Month</option>
            <option value="year" selected>Year</option>
          </select>

          <label for="reportValue">Select range</label>
          <input id="reportValue" type="month" value="" />

          <label for="reportPassword">Excel password</label>
          <div class="report-password-field">
            <input id="reportPassword" type="password" autocomplete="new-password" minlength="8" required />
            <button type="button" class="report-password-toggle" id="toggleReportPassword" aria-label="Show Excel password" aria-pressed="false">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>

          <div class="report-actions">
            <button type="button" class="secondary-btn" id="closeReportModalBtn">Cancel</button>
            <button type="button" class="primary-btn" id="generateReportBtn">Download Excel</button>
          </div>
        </div>
      </div>
    </div>

  </main>
</div>

<!-- mobile bottom nav -->
<nav class="bottom-nav" aria-label="Quick navigation">
  <a href="dashboard.html" class="bn-item active" aria-current="page">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
    Dashboard
  </a>
  <a href="driver_management.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    Drivers
  </a>
  <a href="tricycle_management.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h6l3-8h4"/><path d="M9 9h4l2 8"/><path d="M9 9V6h3"/></svg>
    Tricycles
  </a>
  <a href="pending.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
    Pending
  </a>
  <a href="franchise_management.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
    Renewals
  </a>
  <a href="renewals.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
    Alerts
  </a>
  <a href="account_manager.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/><circle cx="18" cy="6" r="3" fill="none"/></svg>
    Accounts
  </a>
</nav>
  <script src="js/dashboard.js?v=20261025-report-password-2"></script>
  <script src="../assets/official-header.js" defer></script>
  <script src="js/navigation.js" defer></script>
</body>
</html>
