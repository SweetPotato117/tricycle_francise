<?php if (!defined('TRICYCLE_ADMIN_VIEW')) { http_response_code(404); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/head.php'; ?>
<meta charset="UTF-8">
<title>Tricycle Franchise — Tricycle Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/tricycle_management.css?v=document-image-viewer">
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
      <li><a href="dashboard.html" class="nav-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        Dashboard
      </a></li>
      <li><a href="driver_management.html" class="nav-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Driver Management
      </a></li>
      <li><a href="tricycle_management.html" class="nav-link active" aria-current="page">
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
      <h1>Tricycle Management</h1>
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
        <h1>Tricycle Management</h1>
      </div>
      <div class="mobile-admin" aria-label="Current user">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </div>
    </div>

    <!-- stat cards -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-label">Total Tricycles</div>
        <div class="stat-row">
          <div class="stat-value" id="statTotal">8</div>
          <div class="icon-badge blue-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h6l3-8h4"/><path d="M9 9h4l2 8"/><path d="M9 9V6h3"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Assigned to Franchise</div>
        <div class="stat-row">
          <div class="stat-value" id="statFranchise">5</div>
          <div class="icon-badge green-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Assigned to Driver</div>
        <div class="stat-row">
          <div class="stat-value" id="statDriver">4</div>
          <div class="icon-badge purple-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Unassigned</div>
        <div class="stat-row">
          <div class="stat-value" id="statUnassigned">3</div>
          <div class="icon-badge yellow-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          </div>
        </div>
      </div>
    </div>

    <!-- toolbar: filters + search + add -->
    <div class="toolbar">
      <div class="filter-tabs" id="filterTabs" role="group" aria-label="Tricycle status">
        <button class="filter-tab active" aria-pressed="true" data-filter="All">All</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Pending">Pending</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Active">Active</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Inactive">Inactive</button>
      </div>
      <div class="toolbar-right">
        <div class="search-box">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" id="searchInput" aria-label="Search by rider, plate, engine, or chassis number" placeholder="Search tricycles">
        </div>
        <button class="add-btn" id="addTrikeBtn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Add Tricycle
        </button>
      </div>
    </div>

    <!-- tricycle table -->
    <div class="panel">
      <div class="panel-head">
        <h2>All Tricycles</h2>
        <div class="result-count" id="resultCount">8 tricycles</div>
      </div>
      <div class="table-scroll" tabindex="0" role="region" aria-label="Tricycles">
        <table class="trike-table">
          <thead>
            <tr>
              <th>Tricycle</th>
              <th>Body No./Sticker</th>
              <th>Plate Number</th>
              <th>Engine No.</th>
              <th>Chassis No.</th>
              <th>Rider</th>
              <th>Franchise</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="trikeTableBody">
            <!-- rows injected by JS -->
          </tbody>
        </table>
      </div>
      <div class="empty-state hidden" id="emptyState">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h6l3-8h4"/><path d="M9 9h4l2 8"/><path d="M9 9V6h3"/></svg>
        <div>No tricycles match your search or filter.</div>
      </div>
      <div class="pagination">
        <div class="page-info" id="pageInfo">Showing 8 of 8 tricycles</div>
        <div class="page-btns">
          <button class="page-btn active">1</button>
        </div>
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
  <a href="tricycle_management.html" class="bn-item active" aria-current="page">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h6l3-8h4"/><path d="M9 9h4l2 8"/><path d="M9 9V6h3"/></svg>
    Tricycles
  </a>
  <a href="pending.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
    Pending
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
<!-- ===== ADD / EDIT TRICYCLE MODAL ===== -->
<div class="modal-overlay" id="trikeModalOverlay">
  <div class="modal">
    <div class="modal-head">
      <h2 id="trikeModalTitle">Add Tricycle</h2>
      <button class="modal-close" id="trikeModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form id="trikeForm">
      <div class="form-grid">
          <div class="form-field">
          <label for="fBrand">Brand</label>
          <input type="text" id="fBrand" placeholder="e.g. Honda TMX155" required>
        </div>
        <div class="form-field">
          <label for="fSticker">Body Number / Sticker</label>
          <input type="text" id="fSticker" placeholder="e.g. BNS-045" required>
        </div>
        <div class="form-field">
          <label for="fOrNumber">Official Receipt Number</label>
          <input type="text" id="fOrNumber" placeholder="Enter the O.R. number">
        </div>
        <div class="form-field">
          <label for="fPlate">Plate Number</label>
          <input type="text" id="fPlate" placeholder="e.g. ABC-1234" required>
        </div>
        <div class="form-field">
          <label for="fEngine">Engine Number</label>
          <input type="text" id="fEngine" placeholder="Engine number" required>
        </div>
        <div class="form-field">
          <label for="fChassis">Chassis Number</label>
          <input type="text" id="fChassis" placeholder="Chassis number" required>
        </div>
        <div class="form-field">
          <label for="fColor">Color</label>
          <input type="text" id="fColor" placeholder="e.g. Red">
        </div>
        <div class="form-field">
          <label for="fRider">Assigned Rider</label>
          <select id="fRider">
            <option value="">Unassigned</option>
          </select>
        </div>
        <div class="form-field">
          <label for="fFranchise">Assigned Franchise</label>
          <select id="fFranchise">
            <option value="">Unassigned</option>
            <option value="Santos Franchise">Santos Franchise</option>
            <option value="Reyes Franchise">Reyes Franchise</option>
            <option value="Bautista Franchise">Bautista Franchise</option>
            <option value="Mendoza Franchise">Mendoza Franchise</option>
            <option value="Fernandez Franchise">Fernandez Franchise</option>
          </select>
        </div>
        <div class="form-field full">
          <label for="fDriver">Assigned Driver</label>
          <select id="fDriver">
            <option value="">Unassigned</option>
            <option value="Juan Dela Cruz">Juan Dela Cruz</option>
            <option value="Jose Ramos">Jose Ramos</option>
            <option value="Carlo Mendoza">Carlo Mendoza</option>
            <option value="Regie Santos">Regie Santos</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-secondary" id="trikeCancelBtn">Cancel</button>
        <button type="submit" class="btn-primary" id="trikeSaveBtn">Save Tricycle</button>
      </div>
    </form>
  </div>
</div>

<!-- ===== VIEW TRICYCLE MODAL ===== -->
<div class="modal-overlay" id="viewModalOverlay">
  <div class="modal">
    <div class="modal-head">
      <h2>Tricycle Details</h2>
      <button class="modal-close" id="viewModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="view-grid">
      <div class="view-item"><div class="vlabel">Brand</div><div class="vvalue" id="vBrand">—</div></div>
      <div class="view-item"><div class="vlabel">Body Number / Sticker</div><div class="vvalue" id="vSticker">—</div></div>
      <div class="view-item"><div class="vlabel">Plate Number</div><div class="vvalue" id="vPlate">—</div></div>
      <div class="view-item"><div class="vlabel">Engine Number</div><div class="vvalue" id="vEngine">—</div></div>
      <div class="view-item"><div class="vlabel">Chassis Number</div><div class="vvalue" id="vChassis">—</div></div>
      <div class="view-item"><div class="vlabel">Color</div><div class="vvalue" id="vColor">—</div></div>
      <div class="view-item"><div class="vlabel">Tricycle ID</div><div class="vvalue" id="vId">—</div></div>
      <div class="view-item"><div class="vlabel">Assigned Rider</div><div class="vvalue" id="vRider">—</div></div>
      <div class="view-item"><div class="vlabel">Assigned Franchise</div><div class="vvalue" id="vFranchise">—</div></div>
      <div class="view-item"><div class="vlabel">Assigned Driver</div><div class="vvalue" id="vDriver">—</div></div>
      <div class="view-item full"><div class="vlabel">Uploaded OR Document</div><div class="vvalue" id="vOrDocument">—</div></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-secondary" id="viewCloseBtn">Close</button>
    </div>
  </div>
</div>

<!-- ===== DELETE CONFIRM MODAL ===== -->
<div class="modal-overlay" id="deleteModalOverlay">
  <div class="modal modal-narrow">
    <div class="modal-head">
      <h2>Remove Tricycle</h2>
      <button class="modal-close" id="deleteModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <p class="confirm-text">Are you sure you want to remove <b id="deleteTargetName">this tricycle</b> from the system? This cannot be undone.</p>
    <div class="modal-footer">
      <button type="button" class="btn-secondary" id="deleteCancelBtn">Cancel</button>
      <button type="button" class="btn-danger" id="deleteConfirmBtn">Remove</button>
    </div>
  </div>
</div>

<div class="image-viewer" id="imageViewer" role="dialog" aria-modal="true" aria-label="Document image preview" aria-hidden="true">
  <button type="button" class="image-viewer-close" id="imageViewerClose" aria-label="Close image preview">&times;</button>
  <img id="imageViewerImage" alt="">
</div>

  <script src="js/tricycle_management.js?v=document-image-viewer"></script>
  <script src="../assets/official-header.js" defer></script>
  <script src="js/navigation.js" defer></script>
</body>
</html>
