<?php if (!defined('TRICYCLE_ADMIN_VIEW')) { http_response_code(404); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/head.php'; ?>
<meta charset="UTF-8">
<title>Tricycle Franchise — Account Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/account_manager.css">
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
      <li><a href="account_manager.html" class="nav-link active" aria-current="page">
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
      <h1>Account Management</h1>
      <div class="admin-pill" aria-label="Current user">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span id="currentAdminName">Loading...</span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div>

    <!-- mobile topbar -->
    <div class="mobile-topbar">
      <div class="left">
        <button type="button" class="hamburger-btn" id="hamburgerBtn" aria-label="Open navigation menu" aria-controls="sidebar" aria-expanded="false" aria-haspopup="dialog">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <h1>Account Management</h1>
      </div>
      <div class="mobile-admin" aria-label="Current user">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span id="currentAdminNameMobile">...</span>
      </div>
    </div>

    <!-- stat cards (mirrors admins.role and admins.status enums) -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-label">Total Accounts</div>
        <div class="stat-row">
          <div class="stat-value" id="statTotal">5</div>
          <div class="icon-badge blue-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Super Admins</div>
        <div class="stat-row">
          <div class="stat-value" id="statSuper">1</div>
          <div class="icon-badge purple-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l2.5 6.5L21 9l-5 4.5L17.5 21 12 17l-5.5 4L8 13.5 3 9l6.5-0.5z"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Admins</div>
        <div class="stat-row">
          <div class="stat-value" id="statAdmin">4</div>
          <div class="icon-badge green-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Inactive</div>
        <div class="stat-row">
          <div class="stat-value" id="statInactive">1</div>
          <div class="icon-badge red-bg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.9" y1="4.9" x2="19.1" y2="19.1"/></svg>
          </div>
        </div>
      </div>
    </div>

    <!-- toolbar: filters + search + add -->
    <div class="toolbar">
      <div class="filter-tabs" id="filterTabs" role="group" aria-label="Account role or status">
        <button class="filter-tab active" aria-pressed="true" data-filter="All">All</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Super Admin">Super Admin</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Admin">Admin</button>
        <button class="filter-tab" aria-pressed="false" data-filter="Inactive">Inactive</button>
      </div>
      <div class="toolbar-right">
        <div class="search-box">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" id="searchInput" aria-label="Search by name, username, or email" placeholder="Search accounts">
        </div>
        <button class="add-btn" id="addAccountBtn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Add Account
        </button>
      </div>
    </div>

    <!-- account table -->
    <div class="panel">
      <div class="panel-head">
        <h2>All Accounts</h2>
        <div class="result-count" id="resultCount">5 accounts</div>
      </div>
      <div class="table-scroll" tabindex="0" role="region" aria-label="Accounts">
        <table class="account-table">
          <thead>
            <tr>
              <th>Account</th>
              <th>Username</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Last Login</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="accountTableBody">
            <!-- rows injected by JS -->
          </tbody>
        </table>
      </div>
      <div class="empty-state hidden" id="emptyState">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
        <div>No accounts match your search or filter.</div>
      </div>
      <div class="pagination">
        <div class="page-info" id="pageInfo">Showing 5 of 5 accounts</div>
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
  <a href="renewals.html" class="bn-item">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
    Renewals
  </a>
  <a href="account_manager.html" class="bn-item active" aria-current="page">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/><circle cx="18" cy="6" r="3" fill="none"/></svg>
    Accounts
  </a>
</nav>
<!-- ===== ADD / EDIT ACCOUNT MODAL ===== -->
<div class="modal-overlay" id="accountModalOverlay">
  <div class="modal">
    <div class="modal-head">
      <h2 id="accountModalTitle">Add Account</h2>
      <button class="modal-close" id="accountModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form id="accountForm">

      <div class="form-section-label">Basic Details</div>
      <div class="form-grid">
        <div class="form-field">
          <label for="fFirstName">First Name</label>
          <input type="text" id="fFirstName" placeholder="e.g. Maria" required>
        </div>
        <div class="form-field">
          <label for="fMiddleName">Middle Name</label>
          <input type="text" id="fMiddleName" placeholder="e.g. Santos">
        </div>
        <div class="form-field">
          <label for="fLastName">Last Name</label>
          <input type="text" id="fLastName" placeholder="e.g. Dela Cruz" required>
        </div>
        <div class="form-field">
          <label for="fUsername">Username</label>
          <input type="text" id="fUsername" placeholder="e.g. mdelacruz" required>
        </div>
        <div class="form-field">
          <label for="fEmail">Email</label>
          <input type="email" id="fEmail" placeholder="e.g. maria@lgu.gov.ph" required>
        </div>
        <div class="form-field full">
          <label for="fAddress">Address</label>
          <input type="text" id="fAddress" placeholder="e.g. Barangay, municipality, province">
        </div>
      </div>

      <div class="form-section-label">Role Assignment</div>
      <div class="form-grid">
        <div class="form-field">
          <label for="fRole">Role</label>
          <select id="fRole" required>
            <option value="Admin">Admin</option>
            <option value="Super Admin">Super Admin</option>
          </select>
        </div>
        <div class="form-field">
          <label for="fStatus">Status</label>
          <select id="fStatus" required>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
          </select>
        </div>
        <div class="form-field full">
          <div class="role-note" id="roleNote">Admins can manage drivers, tricycles, franchises, and renewals. Super Admins can additionally manage other accounts.</div>
        </div>
      </div>

      <div class="form-section-label">Create Password</div>
      <div class="form-grid">
        <div class="form-field">
          <label for="fPassword" id="fPasswordLabel">Password</label>
          <div class="password-field">
            <input type="password" id="fPassword" placeholder="Enter password" autocomplete="new-password">
            <button type="button" class="password-toggle" data-target="fPassword" aria-label="Show password">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>
        <div class="form-field">
          <label for="fPasswordConfirm">Confirm Password</label>
          <div class="password-field">
            <input type="password" id="fPasswordConfirm" placeholder="Re-enter password" autocomplete="new-password">
            <button type="button" class="password-toggle" data-target="fPasswordConfirm" aria-label="Show password">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>
        <div class="form-field full">
          <div class="field-hint" id="passwordHint">Minimum 8 characters.</div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-secondary" id="accountCancelBtn">Cancel</button>
        <button type="submit" class="btn-primary" id="accountSaveBtn">Save Account</button>
      </div>
    </form>
  </div>
</div>

<!-- ===== DEACTIVATE / ACTIVATE CONFIRM MODAL ===== -->
<div class="modal-overlay" id="statusModalOverlay">
  <div class="modal modal-narrow">
    <div class="modal-head">
      <h2 id="statusModalTitle">Deactivate Account</h2>
      <button class="modal-close" id="statusModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <p class="confirm-text" id="statusModalText">Are you sure you want to deactivate <b id="statusTargetName">this account</b>? They will no longer be able to log in.</p>
    <div class="modal-footer">
      <button type="button" class="btn-secondary" id="statusCancelBtn">Cancel</button>
      <button type="button" class="btn-danger" id="statusConfirmBtn">Deactivate</button>
    </div>
  </div>
</div>

<!-- ===== DELETE CONFIRM MODAL ===== -->
<div class="modal-overlay" id="deleteModalOverlay">
  <div class="modal modal-narrow">
    <div class="modal-head">
      <h2>Remove Account</h2>
      <button class="modal-close" id="deleteModalClose" aria-label="Close">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <p class="confirm-text">Are you sure you want to permanently remove <b id="deleteTargetName">this account</b>? This cannot be undone.</p>
    <div class="modal-footer">
      <button type="button" class="btn-secondary" id="deleteCancelBtn">Cancel</button>
      <button type="button" class="btn-danger" id="deleteConfirmBtn">Remove</button>
    </div>
  </div>
</div>

  <script src="js/account_manager.js"></script>
  <script src="../assets/official-header.js" defer></script>
  <script src="js/navigation.js" defer></script>
</body>
</html>
