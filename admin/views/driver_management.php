<?php if (!defined('TRICYCLE_ADMIN_VIEW')) { http_response_code(404); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/head.php'; ?>
<meta charset="UTF-8">
<title>Tricycle Franchise — Driver Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/driver_management.css?v=document-image-viewer">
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
      <li><a href="driver_management.html" class="nav-link active" aria-current="page">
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
      <h1>Driver Management</h1>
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
        <h1>Driver Management</h1>
      </div>
      <div class="mobile-admin" aria-label="Current user">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </div>
    </div>

    <!-- stat cards (mirrors drivers.status enum: Pending / For Review / Approved) -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-label">Total Drivers</div>
        <div class="stat-row">
          <div class="stat-value" id="statTotal">8</div>
          <div class="icon-badge blue-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Pending</div>
        <div class="stat-row">
          <div class="stat-value" id="statPending">3</div>
          <div class="icon-badge yellow-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">For Review</div>
        <div class="stat-row">
          <div class="stat-value" id="statReview">2</div>
          <div class="icon-badge purple-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Approved</div>
        <div class="stat-row">
          <div class="stat-value" id="statApproved">3</div>
          <div class="icon-badge green-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
        </div>
      </div>
    </div>

    <!-- toolbar: filters + search + add -->
    <div class="toolbar">
      <div class="filter-tabs" id="filterTabs" role="group" aria-label="Driver status">
        <button class="filter-tab active" aria-pressed="true" data-filter="All">All</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Pending">Pending</button>
        <button class="filter-tab" aria-pressed="false" data-filter="For Review">For Review</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Approved">Approved</button>
      </div>
      <div class="toolbar-right">
        <div class="search-box">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" id="searchInput" aria-label="Search by name or contact number" placeholder="Search drivers">
        </div>
        <button class="add-btn" id="addDriverBtn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Add Driver
        </button>
      </div>
    </div>

    <!-- driver table -->
    <div class="panel">
      <div class="panel-head">
        <h2>All Drivers</h2>
        <div class="result-count" id="resultCount">8 drivers</div>
      </div>
      <div class="table-scroll" tabindex="0" role="region" aria-label="Drivers">
        <table class="driver-table">
          <thead>
            <tr>
              <th>Driver</th>
              <th>Contact Number</th>
              <th>Age / Gender</th>
              <th>Assigned Tricycle</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="driverTableBody">
            <!-- rows injected by JS -->
          </tbody>
        </table>
      </div>
      <div class="empty-state hidden" id="emptyState">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <div>No drivers match your search or filter.</div>
      </div>
      <div class="pagination">
        <div class="page-info" id="pageInfo">Showing 8 of 8 drivers</div>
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
  <a href="driver_management.html" class="bn-item active" aria-current="page">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    Drivers
  </a>
  <a href="pending.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
    Pending
  </a>
  <a href="renewals.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
    Renewals
  </a>
  <a href="notification.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
    Alerts
  </a>
  <a href="account_manager.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/><circle cx="18" cy="6" r="3" fill="none"/></svg>
    Accounts
  </a>
</nav>
<!-- ===== ADD / EDIT DRIVER MODAL ===== -->
<div class="modal-overlay" id="driverModalOverlay">
  <div class="modal">
    <div class="modal-head">
      <h2 id="driverModalTitle">Add Driver</h2>
      <button class="modal-close" id="driverModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form id="driverForm">
      <div class="form-grid">
        <div class="form-field full">
          <label for="fFullName">Full Name</label>
          <input type="text" id="fFullName" placeholder="e.g. Juan Dela Cruz" required>
        </div>
        <div class="form-field">
          <label for="fContact">Contact Number</label>
          <input type="text" id="fContact" placeholder="09XX XXX XXXX" required>
        </div>
        <div class="form-field">
          <label for="fAge">Age</label>
          <input type="number" id="fAge" min="18" max="80" placeholder="e.g. 34" required>
        </div>
        <div class="form-field">
          <label for="fGender">Gender</label>
          <select id="fGender" required>
            <option value="" disabled selected>Select gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
          </select>
        </div>
        <div class="form-field">
          <label for="fStatus">Status</label>
          <select id="fStatus" required>
            <option value="Pending">Pending</option>
            <option value="For Review">For Review</option>
            <option value="Approved">Approved</option>
          </select>
        </div>
        <div class="form-field full">
          <label for="fAddress">Address</label>
          <textarea id="fAddress" placeholder="Complete address"></textarea>
        </div>
        <div class="form-field full">
          <label>Driver's License (Front)</label>
          <input type="text" id="fLicenseNumber" placeholder="Driver's license number" required>
          <div class="file-field" data-upload-label="driverLicenseFile">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span>Upload driver's license (image or PDF)</span>
          </div>
          <input type="file" id="driverLicenseFile" accept="image/*,.pdf">
          <div class="file-field" data-upload-label="driverLicenseBackFile">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span>Upload driver's license back image (required for new drivers)</span>
          </div>
          <input type="file" id="driverLicenseBackFile" accept="image/jpeg,image/png,image/gif,image/webp">
        </div>
        <div class="form-field">
          <label>OR/CR</label>
          <input type="text" id="fOrCrNumber" placeholder="OR/CR number" required>
          <div class="file-field" data-upload-label="orCrFile">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span>Upload OR/CR</span>
          </div>
          <input type="file" id="orCrFile" accept="image/*,.pdf">
        </div>
        <div class="form-field">
          <label>President's Certificate</label>
          <div class="file-field" data-upload-label="presidentCertificateFile">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span>Upload certificate</span>
          </div>
          <input type="file" id="presidentCertificateFile" accept="image/*,.pdf">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-secondary" id="driverCancelBtn">Cancel</button>
        <button type="submit" class="btn-primary" id="driverSaveBtn">Save Driver</button>
      </div>
    </form>
  </div>
</div>

<!-- ===== VIEW DRIVER MODAL ===== -->
<div class="modal-overlay" id="viewModalOverlay">
  <div class="modal">
    <div class="modal-head">
      <h2>Driver Details</h2>
      <button class="modal-close" id="viewModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="view-grid">
      <div class="view-item"><div class="vlabel">Full Name</div><div class="vvalue" id="vFullName">—</div></div>
      <div class="view-item"><div class="vlabel">Status</div><div class="vvalue" id="vStatus">—</div></div>
      <div class="view-item"><div class="vlabel">Contact Number</div><div class="vvalue" id="vContact">—</div></div>
      <div class="view-item"><div class="vlabel">Age / Gender</div><div class="vvalue" id="vAgeGender">—</div></div>
      <div class="view-item"><div class="vlabel">Assigned Tricycle</div><div class="vvalue" id="vTricycle">—</div></div>
      <div class="view-item"><div class="vlabel">Driver ID</div><div class="vvalue" id="vId">—</div></div>
      <div class="view-item full"><div class="vlabel">Address</div><div class="vvalue" id="vAddress">—</div></div>
      <div class="view-item"><div class="vlabel">Driver's License Number</div><div class="vvalue" id="vLicenseNumber">—</div></div>
      <div class="view-item"><div class="vlabel">OR/CR Number</div><div class="vvalue" id="vOrCrNumber">—</div></div>
    </div>
    <div class="doc-list" id="driverDocuments">
      <div class="doc-row"><div class="doc-name">Driver's License (Front)</div><span class="doc-link">No file</span></div>
      <div class="doc-row"><div class="doc-name">Driver's License (Back)</div><span class="doc-link">No file</span></div>
      <div class="doc-row"><div class="doc-name">OR/CR</div><span class="doc-link">No file</span></div>
      <div class="doc-row"><div class="doc-name">President's Certificate</div><span class="doc-link">No file</span></div>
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
      <h2>Remove Driver</h2>
      <button class="modal-close" id="deleteModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <p class="confirm-text">Are you sure you want to remove <b id="deleteTargetName">this driver</b>? Any tricycle assignment linked to this driver will be unassigned. This cannot be undone.</p>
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

  <script src="js/driver_management.js?v=document-image-viewer"></script>
  <script src="../assets/official-header.js" defer></script>
  <script src="js/navigation.js" defer></script>
</body>
</html>
