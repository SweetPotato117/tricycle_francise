<?php if (!defined('TRICYCLE_ADMIN_VIEW')) { http_response_code(404); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/head.php'; ?>
<meta charset="UTF-8">
<title>Tricycle Franchise — Renewals</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/renewals.css">
  <link rel="stylesheet" href="css/sidebar.css">
</head>
<body>

<div class="app">

<div class="app">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar" id="sidebar" role="navigation" aria-label="Admin navigation">
    <div class="brand">
      Reina Mercedes TODA Management System
    </div>
    <ul class="nav-list">
      <li><a href="dashboard.html" class="nav-link">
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
      <li><a href="renewals.html" class="nav-link active" aria-current="page">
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
      <h1>Renewals</h1>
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
        <h1>Renewals</h1>
      </div>
      <div class="mobile-admin" aria-label="Current user">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </div>
    </div>

    <!-- stat cards -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-label">Expiring Renewals</div>
        <div class="stat-row">
          <div class="stat-value" id="statExpiring">0</div>
          <div class="icon-badge yellow-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Active Franchise</div>
        <div class="stat-row">
          <div class="stat-value" id="statActiveFranchise">0</div>
          <div class="icon-badge green-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Pending</div>
        <div class="stat-row">
          <div class="stat-value" id="statPendingFranchise">0</div>
          <div class="icon-badge purple-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Expired</div>
        <div class="stat-row">
          <div class="stat-value" id="statExpiredFranchise">0</div>
          <div class="icon-badge red-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
          </div>
        </div>
      </div>
    </div>

    <!-- toolbar: filters + search + add -->
    <div class="toolbar">
      <div class="filter-tabs" id="filterTabs" role="group" aria-label="Renewal status">
        <button class="filter-tab active" aria-pressed="true" data-filter="All">All</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Not Submitted">Not Submitted</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Submitted">Submitted</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Confirmed">Confirmed</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Rejected">Rejected</button>
      </div>
      <div class="toolbar-right">
        <div class="search-box">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" id="searchInput" aria-label="Search by franchise name" placeholder="Search by franchise name...">
        </div>
        <button class="add-btn" id="addRenewalBtn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Add Renewal
        </button>
      </div>
    </div>

    <!-- renewal table -->
    <div class="panel" id="renewalListPanel">
      <div class="panel-head">
        <h2>All Renewals</h2>
        <div class="result-count" id="resultCount">7 renewals</div>
      </div>
      <div class="table-scroll" tabindex="0" role="region" aria-label="Renewals">
        <table class="renewal-table">
          <thead>
            <tr>
              <th>Franchise</th>
              <th>Renewal Year</th>
              <th>Receipt</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="renewalTableBody">
            <!-- rows injected by JS -->
          </tbody>
        </table>
      </div>
      <div class="empty-state hidden" id="emptyState">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
        <div id="emptyStateMessage">No renewals match your search or filter.</div>
        <button type="button" class="btn-primary" id="emptyAddRenewalBtn">Add Renewal</button>
      </div>
      <div class="pagination">
        <div class="page-info" id="pageInfo">Showing 7 of 7 renewals</div>
        <div class="page-btns">
          <button class="page-btn active">1</button>
        </div>
      </div>
    </div>

    <div class="panel panel-spaced">
      <div class="panel-head">
        <h2>All Franchises</h2>
        <div class="result-count" id="franchiseResultCount">0 franchises</div>
      </div>
      <div class="table-scroll" tabindex="0" role="region" aria-label="Franchises">
        <table class="franchise-renewal-table">
          <thead>
            <tr>
              <th>Franchise</th>
              <th>Owner</th>
              <th>Expiry Date</th>
              <th>Renewal Status</th>
            </tr>
          </thead>
          <tbody id="franchiseRenewalTableBody"></tbody>
        </table>
      </div>
      <div class="empty-state hidden" id="franchiseEmptyState">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <div>No franchises match your search or filter.</div>
      </div>
    </div>

  </main>
</div>

<!-- mobile bottom nav -->
<nav class="bottom-nav" aria-label="Quick navigation">
  <a href="dashboard.html" class="bn-item">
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
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
    Franchise
  </a>
  <a href="renewals.html" class="bn-item active" aria-current="page">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
    Renewals
  </a>
  <a href="account_manager.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/><circle cx="18" cy="6" r="3" fill="none"/></svg>
    Accounts
  </a>
</nav>
<!-- ===== ADD / EDIT RENEWAL MODAL ===== -->
<div class="modal-overlay" id="renewalModalOverlay">
  <div class="modal">
    <div class="modal-head">
      <h2 id="renewalModalTitle">Add Renewal</h2>
      <button class="modal-close" id="renewalModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form id="renewalForm">
      <div class="form-grid">
        <div class="form-field full">
          <label for="fFranchise">Franchise</label>
          <select id="fFranchise" required>
            <option value="" disabled selected>Select franchise</option>
            <option value="Santos Franchise">Santos Franchise</option>
            <option value="Reyes Franchise">Reyes Franchise</option>
            <option value="Bautista Franchise">Bautista Franchise</option>
            <option value="Mendoza Franchise">Mendoza Franchise</option>
            <option value="Fernandez Franchise">Fernandez Franchise</option>
            <option value="Villanueva Franchise">Villanueva Franchise</option>
            <option value="Ramos Franchise">Ramos Franchise</option>
          </select>
        </div>
        <div class="form-field full">
          <div class="form-field-note">The renewal term runs from the current expiry date to the same date the following year. Approval activates the renewed term.</div>
        </div>
        <div class="form-field full">
          <label>Payment Receipt Photo</label>
          <div id="fReceiptArea"></div>
          <input type="file" id="fReceiptFile" accept="image/*" class="receipt-file-hidden">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-secondary" id="renewalCancelBtn">Cancel</button>
        <button type="submit" class="btn-primary" id="renewalSaveBtn">Save Renewal</button>
      </div>
    </form>
  </div>
</div>

<!-- ===== VIEW RENEWAL MODAL ===== -->
<div class="modal-overlay" id="viewModalOverlay">
  <div class="modal">
    <div class="modal-head">
      <h2>Renewal Details</h2>
      <button class="modal-close" id="viewModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="view-grid">
      <div class="view-item"><div class="vlabel">Franchise</div><div class="vvalue" id="vFranchise">—</div></div>
      <div class="view-item"><div class="vlabel">Renewal Year</div><div class="vvalue" id="vYear">—</div></div>
      <div class="view-item"><div class="vlabel">Confirmed By</div><div class="vvalue" id="vConfirmedBy">—</div></div>
      <div class="view-item"><div class="vlabel">Confirmed At</div><div class="vvalue" id="vConfirmedAt">—</div></div>
    </div>
    <div class="vlabel view-section-label">Payment Receipt</div>
    <div class="receipt-panel" id="receiptPanel"></div>
    <input type="file" id="receiptFileInput" accept="image/*" class="receipt-file-hidden">
    <div class="modal-footer">
      <button type="button" class="btn-secondary" id="viewCloseBtn">Close</button>
    </div>
  </div>
</div>

<!-- ===== LIGHTBOX ===== -->
<div class="lightbox-overlay" id="lightboxOverlay">
  <button class="lightbox-close" id="lightboxCloseBtn" aria-label="Close">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
  </button>
  <img id="lightboxImg" src="" alt="Receipt">
</div>

<!-- ===== CONFIRM RECEIPT MODAL ===== -->
<div class="modal-overlay" id="confirmModalOverlay">
  <div class="modal modal-narrow">
    <div class="modal-head">
      <h2>Confirm Receipt</h2>
      <button class="modal-close" id="confirmModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <p class="confirm-text">Confirm that the payment receipt for <b id="confirmTargetName">this renewal</b> has been verified? This will mark the receipt status as <b>Confirmed</b>.</p>
    <div class="modal-footer">
      <button type="button" class="btn-secondary" id="confirmCancelBtn">Cancel</button>
      <button type="button" class="btn-success" id="confirmYesBtn">Confirm</button>
    </div>
  </div>
</div>

<!-- ===== DELETE CONFIRM MODAL ===== -->
<div class="modal-overlay" id="deleteModalOverlay">
  <div class="modal modal-narrow">
    <div class="modal-head">
      <h2>Remove Renewal</h2>
      <button class="modal-close" id="deleteModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <p class="confirm-text">Are you sure you want to remove this renewal record for <b id="deleteTargetName">this franchise</b>? This cannot be undone.</p>
    <div class="modal-footer">
      <button type="button" class="btn-secondary" id="deleteCancelBtn">Cancel</button>
      <button type="button" class="btn-danger" id="deleteConfirmBtn">Remove</button>
    </div>
  </div>
</div>

  <script src="js/renewals.js"></script>
  <script src="../assets/official-header.js" defer></script>
  <script src="js/navigation.js" defer></script>
</body>
</html>
