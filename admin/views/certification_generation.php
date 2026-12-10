<?php if (!defined('TRICYCLE_ADMIN_VIEW')) { http_response_code(404); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/head.php'; ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Certification Generation - TME T&amp;S SyneW</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --navy:#101a3d;--bg:#eceef2;--card:#ffffff;--border:#e8eaef;
    --text:#101a3d;--text-muted:#6b7280;
    --blue:#2f4bff;--blue-dark:#2338c9;--blue-light:#dde5ff;
    --green:#1fa15c;--green-light:#dcf5e7;
    --amber:#c98d15;--amber-light:#fbf0d6;
    --red:#e0483e;--red-light:#fbe3e1;
    --radius:16px;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  body{font-family:'Poppins',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}
  a{text-decoration:none;color:inherit;}
  button{font-family:inherit;cursor:pointer;}

  .app{display:flex;min-height:100vh;}

  /* ===== Sidebar ===== */
  .sidebar{position:fixed;top:0;left:0;bottom:0;width:280px;flex-shrink:0;background:var(--navy);color:#fff;display:flex;flex-direction:column;padding:22px 16px;overflow-y:auto;z-index:50;transition:transform .25s ease;}
  .brand{display:flex;align-items:center;gap:10px;font-weight:700;font-size:16px;padding:6px 10px 26px;}
  .nav-list{list-style:none;margin:0;padding:0;flex:1;}
  .nav-list li{margin-bottom:6px;}
  .nav-link{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;color:#C7CEDB;font-size:15px;font-weight:500;transition:background .15s ease,color .15s ease;}
  .nav-link svg{width:18px;height:18px;flex-shrink:0;opacity:.9;}
  .nav-link:hover{background:rgba(255,255,255,.06);color:#fff;}
  .nav-link.active{background:var(--blue);color:#fff;}
  .sidebar-footer{margin-top:10px;padding-top:16px;border-top:1px solid rgba(255,255,255,.12);}
  .nav-badge{margin-left:auto;background:var(--red);color:#fff;font-size:11px;font-weight:700;min-width:19px;height:19px;border-radius:10px;display:flex;align-items:center;justify-content:center;padding:0 5px;}
  .logout-link{display:flex;align-items:center;gap:12px;color:#C7CEDB;font-size:15px;font-weight:500;padding:10px 14px;}
  .logout-link:hover{color:#fff;}
  .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(10,14,26,.5);z-index:40;}
  .menu-toggle{display:none;}

  /* ===== Main ===== */
  .main{flex:1;min-width:0;margin-left:280px;padding:30px 36px 100px;}
  .topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:14px;}
  .page-title{font-size:28px;font-weight:800;letter-spacing:-.2px;}
  .page-subtitle{font-size:13.5px;color:var(--text-muted);font-weight:500;margin-top:4px;}
  .profile-chip{display:flex;align-items:center;gap:8px;font-weight:700;font-size:16px;color:var(--navy);}
  .profile-chip svg{width:19px;height:19px;}
  .profile-chip .chev{width:13px;height:13px;color:var(--text-muted);}

  /* ===== Doc tabs ===== */
  .doc-tabs-row{margin-bottom:22px;}
  .tabs{display:inline-flex;gap:4px;background:var(--card);padding:6px;border-radius:14px;box-shadow:0 1px 2px rgba(16,26,61,.04);flex-wrap:wrap;}
  .tab{padding:10px 20px;border:none;background:transparent;border-radius:9px;font-weight:600;font-size:14.5px;color:var(--text-muted);}
  .tab.active{background:var(--navy);color:#fff;}

  /* ===== Layout grid ===== */
  .gen-layout{display:grid;grid-template-columns:440px 1fr;gap:22px;align-items:start;}
  @media (max-width:1150px){.gen-layout{grid-template-columns:1fr;}}
  .card{background:var(--card);border-radius:var(--radius);box-shadow:0 1px 2px rgba(16,26,61,.04);overflow:hidden;}
  .card-head{padding:22px 24px 16px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border);gap:10px;}
  .card-head h2{font-size:17px;font-weight:800;}
  .card-head .zoom-note{font-size:12px;color:var(--text-muted);font-weight:500;text-align:right;}
  .card-body{padding:22px 24px 26px;}

  /* ===== Form ===== */
  .form-section{margin-top:22px;padding-top:18px;border-top:1px dashed var(--border);}
  .form-section.first{margin-top:0;padding-top:0;border-top:none;}
  .section-divider{font-size:12px;font-weight:700;color:var(--navy);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:8px;}
  .field-group{margin-bottom:15px;}
  .field-group label{display:flex;align-items:center;gap:6px;flex-wrap:wrap;font-size:13px;font-weight:600;color:var(--text);margin-bottom:7px;}
  .field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
  .field-row3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;}
  input[type=text],input[type=number],input[type=date],select,textarea{width:100%;padding:11px 13px;border-radius:11px;border:1.5px solid var(--border);font-family:'Poppins',sans-serif;font-size:13.5px;color:var(--text);background:#fbfbfd;outline:none;transition:border-color .15s,background .15s;}
  input:focus,select:focus,textarea:focus{border-color:var(--blue);background:#fff;}
  input[readonly]{background:#f3f4f7;color:var(--text-muted);cursor:not-allowed;}
  .hint{font-size:12px;color:var(--text-muted);margin-top:6px;}
  .hint.warn{color:var(--amber);font-weight:600;}
  .money{position:relative;}
  .money > span{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:13.5px;pointer-events:none;}
  .money input{padding-left:28px;}
  .pill{display:inline-flex;align-items:center;gap:5px;font-size:10.5px;font-weight:700;padding:3px 9px;border-radius:999px;}
  .pill.pulled{background:var(--green-light);color:var(--green);}
  .pill.editable{background:var(--blue-light);color:var(--blue-dark);}
  .pill.fixed{background:#f3f4f7;color:var(--text-muted);}
  .pill.manual{background:var(--amber-light);color:var(--amber);}
  .link-btn{border:none;background:none;font-size:12px;font-weight:700;color:var(--blue-dark);padding:0 2px;margin-left:auto;}
  .link-btn:hover{text-decoration:underline;}
  .unit-table-edit{width:100%;border-collapse:collapse;margin-top:2px;}
  .unit-table-edit th{font-size:10.5px;color:var(--text-muted);text-align:left;padding:0 6px 6px;font-weight:600;text-transform:uppercase;letter-spacing:.3px;}
  .unit-table-edit td{padding:3px 5px;}
  .unit-table-edit input{padding:9px 10px;font-size:12.5px;}

  .scope{display:flex;gap:4px;background:#f3f4f7;padding:4px;border-radius:12px;}
  .scope button{flex:1;border:none;background:transparent;padding:9px 10px;border-radius:9px;font-weight:600;font-size:13px;color:var(--text-muted);}
  .scope button.on{background:#fff;color:var(--navy);box-shadow:0 1px 2px rgba(16,26,61,.08);}

  .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 20px;border-radius:12px;border:none;font-weight:700;font-size:14px;}
  .btn svg{width:16px;height:16px;}
  .btn-primary{background:var(--blue);color:#fff;}
  .btn-primary:hover{background:var(--blue-dark);}
  .btn-secondary{background:#fff;color:var(--text);box-shadow:0 0 0 1.5px var(--border) inset;}
  .btn-secondary:hover{background:#f3f4f7;}
  .btn-ghost{background:transparent;color:var(--text-muted);font-weight:600;font-size:12.5px;padding:8px 10px;}
  .btn-ghost:hover{color:var(--text);}
  .btn-row{display:flex;gap:10px;margin-top:14px;flex-wrap:wrap;}
  .btn-row .btn{flex:1;min-width:160px;}

  /* ===== Preview ===== */
  .preview-wrap{position:sticky;top:30px;}
  #certificate-scale-wrap{padding:24px;background:#e4e7ee;display:flex;justify-content:center;max-height:82vh;overflow:auto;}
  .scale-box{position:relative;flex-shrink:0;}
  .doc-sheet{display:none;width:816px;min-height:1056px;background:#fff;padding:44px 56px;box-shadow:0 4px 18px rgba(15,26,51,.18);position:relative;transform-origin:top left;}
  .doc-sheet.active{display:block;}

  .bottom-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:var(--navy);z-index:180;justify-content:space-around;padding:8px 4px 10px;}
  .bottom-nav a{display:flex;flex-direction:column;align-items:center;gap:3px;color:rgba(255,255,255,.55);font-size:10.5px;font-weight:600;padding:4px 6px;}
  .bottom-nav a svg{width:19px;height:19px;}
  .bottom-nav a.active{color:#fff;}

  @media (max-width:860px){
    .sidebar{left:0;top:0;bottom:0;width:250px;transform:translateX(-100%);}
    .sidebar.open{transform:translateX(0);}
    .sidebar-overlay.open{display:block;}
    .menu-toggle{display:flex;width:40px;height:40px;border-radius:10px;background:var(--card);border:none;box-shadow:0 1px 2px rgba(16,26,61,.06);align-items:center;justify-content:center;}
    .menu-toggle svg{width:19px;height:19px;}
    .main{margin-left:0;padding:18px 16px 90px;}
    .bottom-nav{display:flex;}
    .field-row,.field-row3{grid-template-columns:1fr;}
    .tab{padding:9px 14px;font-size:13px;}
  }

  @media print{
    @page{size:A4;margin:0;}
    body{background:#fff;}
    .sidebar,.topbar,.doc-tabs-row,.form-card,.preview-wrap .card-head,.bottom-nav,.sidebar-overlay{display:none !important;}
    .app{display:block;}
    .main{padding:0;}
    .gen-layout{display:block;}
    .preview-wrap{position:static;box-shadow:none;border-radius:0;overflow:visible;}
    #certificate-scale-wrap{padding:0;background:none;max-height:none;overflow:visible;display:block;}
    .scale-box{width:auto !important;height:auto !important;}
    .doc-sheet{display:none !important;}
    .doc-sheet.print-me{display:block !important;transform:none !important;width:100%;min-height:0;box-shadow:none;padding:40px 54px;}
    .doc-sheet.print-me + .doc-sheet.print-me{break-before:page;page-break-before:always;}
  }
</style>

<!-- Document (sheet) styles — literal colors only, reused for the Word export -->
<style id="sheet-css">
  .cert-sheet{font-family:'Inter',sans-serif;color:#111;}
  .cert-sheet .cert-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:6px;}
  .cert-sheet .cert-header-text{text-align:center;flex:1;}
  .cert-sheet .cert-header-text .country{font-size:13px;font-weight:600;}
  .cert-sheet .cert-header-text .province{font-size:13px;font-weight:700;}
  .cert-sheet .cert-header-text .muni{font-size:13px;font-weight:400;}
  .cert-sheet .cert-title{text-align:center;font-size:17px;font-weight:700;letter-spacing:.5px;margin:18px 0 22px;}
  .header-logo{display:block;width:76px;height:76px;object-fit:contain;flex-shrink:0;}
  .cert-field{display:flex;align-items:baseline;margin-bottom:11px;font-size:12.5px;}
  .cert-field .f-label{width:150px;flex-shrink:0;font-weight:600;color:#222;}
  .cert-field .f-value{flex:1;border-bottom:1px solid #999;padding-bottom:2px;min-height:15px;font-weight:600;}
  .cert-field-inline{display:flex;gap:26px;}
  .cert-field-inline .cert-field{flex:1;}
  .unit-table{width:100%;border-collapse:collapse;margin:16px 0 20px;font-size:11.5px;}
  .unit-table th{background:#faf0dd;color:#b5508a;border:1px solid #333;padding:6px 8px;font-weight:700;text-align:center;}
  .unit-table td{border:1px solid #333;padding:7px 8px;text-align:center;font-weight:600;}
  .unit-table.plain th{background:#fff;color:#c4609a;}
  .cert-sign-row{display:flex;justify-content:space-between;margin-top:30px;gap:30px;}
  .cert-sign-block{flex:1;}
  .cert-sign-label{font-size:11px;margin-bottom:26px;}
  .cert-sign-name{font-size:12.5px;font-weight:700;border-top:1px solid #333;padding-top:3px;text-align:center;}
  .cert-sign-role{font-size:10.5px;text-align:center;color:#444;}
  /* Permit + Franchise Officer sheets (table-based so they also export cleanly to Word) */
  .arial{font-family:Arial,'Liberation Sans',Helvetica,sans-serif;font-size:12px;line-height:1.4;color:#111;}
  .arial table{border-collapse:collapse;}
  .arial .hdr{width:100%;margin-bottom:6px;}
  .arial .hdr td{vertical-align:middle;padding:0;}
  .arial .hdr .hl{width:100px;}
  .arial .hdr .hr{width:100px;text-align:right;}
  .arial .hdr .hr .header-logo{margin-left:auto;}
  .arial .hdr .hc{text-align:center;font-family:'Palatino Linotype','Book Antiqua',Palatino,Georgia,serif;font-weight:bold;font-size:13px;line-height:1.55;}
  .arial .doc-title{text-align:center;font-weight:bold;font-size:15px;margin:12px 0 12px;}
  .arial .u{text-decoration:underline;}
  .arial .b{font-weight:bold;}
  .arial .center{text-align:center;}
  .arial .permit-no{text-align:right;font-weight:bold;margin:2px 36px 6px 0;}
  .arial table.grant{width:100%;margin-top:4px;}
  .arial table.grant td{padding:4px 0;font-size:12.5px;vertical-align:bottom;}
  .arial table.grant td.gl{width:38%;}
  .arial table.grant td.gr{border-bottom:1px solid #444;}
  .arial table.tri{width:100%;}
  .arial table.tri td{width:33%;text-align:center;font-weight:bold;padding:0;}
  .arial .biz{text-align:center;font-weight:bold;font-size:13px;margin-top:18px;text-decoration:underline;}
  .arial .biz-sub{text-align:center;font-size:11.5px;margin-top:6px;}
  .arial .year{text-align:center;font-weight:bold;text-decoration:underline;margin-top:20px;font-size:12.5px;}
  .arial .given{margin-top:10px;font-size:12.5px;}
  .arial table.fees{width:100%;margin-top:18px;}
  .arial table.fees td,.arial table.fees th{padding:3px 4px;font-size:12.5px;text-align:left;}
  .arial table.fees th{font-weight:bold;padding-bottom:8px;}
  .arial table.fees .c1{width:52%;}
  .arial table.fees .c2{width:20%;text-align:center;}
  .arial table.fees th.c2,.arial table.fees td.c2{text-align:center;}
  .arial table.fees tr.total td{font-weight:bold;padding-top:4px;}
  .arial table.orbox{margin-top:16px;}
  .arial table.orbox td{padding:2px 0;font-weight:bold;font-size:12.5px;}
  .arial table.orbox td.k{width:130px;}
  .arial .sig-right{margin:12px 20px 0 auto;width:230px;text-align:center;}
  .arial .sig-name{font-weight:bold;text-decoration:underline;font-size:12.5px;}
  .arial .sig-role{font-size:12px;}
  .arial table.idrow{width:100%;margin-top:6px;}
  .arial table.idrow td{text-align:center;padding:2px 4px;font-size:12px;}
  .arial table.idrow .lab{width:90px;text-align:left;font-weight:normal;font-size:11px;}
  .arial table.idrow tr.vals td{font-weight:bold;border-top:1px solid #444;padding-top:6px;}
  .arial table.idrow tr.labs td{color:#444;}
  .arial table.idrow tr.addr td{font-weight:bold;border-bottom:1px solid #444;padding-bottom:4px;}
  .arial table.idrow tr.addr td.lab{font-weight:normal;border-bottom:none;font-size:11px;}
  .arial .subj{font-size:12px;margin:8px 0 4px;}
  .arial .ci{padding-left:22px;text-indent:-22px;margin:5px 0;font-size:11.5px;}
  .arial table.sub{margin:2px 0 2px 150px;}
  .arial table.sub td{padding:1px 0;font-size:11.5px;}
  .arial table.sub td.sl{width:230px;}
  .arial .soo{margin-top:14px;font-weight:bold;font-size:12px;}
  .arial table.soo-t{margin-top:2px;width:100%;}
  .arial table.soo-t td{padding:1px 0;font-size:12px;vertical-align:top;}
  .arial .copies{margin-top:18px;font-size:10px;color:#444;}
  .arial .copies span{margin-right:60px;}
</style>
<link rel="stylesheet" href="css/sidebar.css">
</head>
<body>

<div class="app">
  <div class="drawer-overlay" id="drawerOverlay" aria-hidden="true"></div>

  <aside class="sidebar" id="sidebar" role="navigation" aria-label="Admin navigation">
    <div class="brand">
      Reina Mercedes TODA Management System
    </div>
    <ul class="nav-list">
      <li><a href="dashboard.html" class="nav-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Dashboard</a></li>
      <li><a href="driver_management.html" class="nav-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Driver Management</a></li>
      <li><a href="tricycle_management.html" class="nav-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h6l3-8h4"/><path d="M9 9h4l2 8"/><path d="M9 9V6h3"/></svg>Tricycle Management</a></li>
      <li><a href="certification_generation.html" class="nav-link active" aria-current="page"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 12h7M9 16h7"/><path d="m9 8 1.5 1.5L13 7"/></svg>Certificate Generation</a></li>
      <li><a href="franchise_management.html" class="nav-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>Operator Management</a></li>
      <li><a href="pending.html" class="nav-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>Pending Registrations<span class="nav-badge" id="navBadge" style="display:none">0</span></a></li>
      <li><a href="renewals.html" class="nav-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>Renewals</a></li>
      <li><a href="notification.html" class="nav-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>Notifications<span class="nav-badge notification-count" style="display:none">0</span></a></li>
      <li><a href="account_manager.html" class="nav-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>Account Management</a></li>
    </ul>
    <div class="sidebar-footer">
      <a href="../controllers/logout.php" class="logout-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Log Out</a>
    </div>
  </aside>

  <main class="main">
    <div class="topbar">
      <div style="display:flex;align-items:center;gap:12px;">
        <button type="button" class="hamburger-btn" id="hamburgerBtn" aria-label="Open navigation menu" aria-controls="sidebar" aria-expanded="false" aria-haspopup="dialog"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
        <div>
          <h1 class="page-title">Certification Generation</h1>
          <div class="page-subtitle">Generate the official Certification of Units, Permit License, and Franchise Officer documents</div>
        </div>
      </div>

    </div>

    <div class="doc-tabs-row">
      <div class="tabs" id="docTabs">
        <button class="tab active" data-doc="cert">Certification of Units</button>
        <button class="tab" data-doc="permit">Permit License</button>
        <button class="tab" data-doc="franchise">Franchise Officer</button>
      </div>
    </div>

    <div class="gen-layout">

      <!-- ===================== FORM ===================== -->
      <div class="card form-card">
        <div class="card-head"><h2>Document Details</h2></div>
        <div class="card-body">

          <div class="form-section first" data-docs="cert permit franchise">
            <div class="section-divider">Source Record</div>
            <div class="field-group">
              <label>Select Franchise / Operator <span class="pill pulled">from system</span></label>
              <select id="operatorSelect"></select>
              <div class="hint" id="recordsStatus" role="status">Loading franchise units…</div>
              <div class="hint">Pulls active units registered by the selected franchise. All fields stay editable and are shared across the three documents.</div>
            </div>
          </div>

          <div class="form-section" data-docs="cert permit franchise">
            <div class="section-divider">Case &amp; Dates</div>
            <div class="field-row">
              <div class="field-group"><label><span id="caseLabel">Case No.</span> <span class="pill editable">editable</span></label><input type="text" id="caseNo"></div>
              <div class="field-group"><label><span id="dateLabel">Date Granted</span> <span class="pill editable">editable</span></label><input type="date" id="dateGranted"></div>
            </div>
            <div class="field-row">
              <div class="field-group" data-docs="cert permit">
                <label>Remarks <span class="pill editable">editable</span></label>
                <select id="remarks"><option>RENEW</option><option>NEW</option><option>CHANGE OF UNIT</option><option>CHANGE OF OWNERSHIP</option></select>
              </div>
              <div class="field-group" data-docs="cert"><label>Expired On <span class="pill editable">editable</span></label><input type="date" id="dateExpired"></div>
            </div>
          </div>

          <div class="form-section" data-docs="cert">
            <div class="section-divider">Certification Details</div>
            <div class="field-row">
              <div class="field-group"><label>No. of Unit/s <span class="pill editable">editable</span></label><input type="number" id="noUnits" min="1" value="1"></div>
              <div class="field-group"><label>Authority <span class="pill editable">editable</span></label><input type="text" id="authority" placeholder="e.g. 1 YEAR"></div>
            </div>
            <div class="field-group"><label>Change of Ownership — Operated by <span class="pill editable">editable</span></label><input type="text" id="changeOwnership" placeholder="(leave blank if N/A)"></div>
            <div class="field-group"><label>Certificate of Registration Name <span class="pill editable">editable</span></label><input type="text" id="crName" placeholder="(leave blank if same as operator)"></div>
          </div>

          <div class="form-section" data-docs="permit">
            <div class="section-divider">Permit Details</div>
            <div class="field-row">
              <div class="field-group"><label>Business / Occupation <span class="pill editable">editable</span></label><input type="text" id="business" value="TRICYCLE FOR HIRE"></div>
              <div class="field-group"><label>Permit Year <span class="pill editable">editable</span></label><input type="text" id="permitYear" maxlength="4"></div>
            </div>
          </div>

          <div class="form-section" data-docs="cert permit franchise">
            <div class="section-divider">Operator</div>
            <div class="field-row3">
              <div class="field-group"><label>Last Name</label><input type="text" id="lastName"></div>
              <div class="field-group"><label>First Name</label><input type="text" id="firstName"></div>
              <div class="field-group"><label>Middle Initial</label><input type="text" id="middleName"></div>
            </div>
            <div class="field-row3">
              <div class="field-group"><label>District</label><input type="text" id="addrDistrict"></div>
              <div class="field-group"><label>Municipality</label><input type="text" id="addrMuni"></div>
              <div class="field-group"><label>Province</label><input type="text" id="addrProvince"></div>
            </div>
            <div class="field-group" data-docs="cert"><label>Route</label><input type="text" id="route"></div>
          </div>

          <div class="form-section" data-docs="cert franchise">
            <div class="section-divider">Unit Described</div>
            <table class="unit-table-edit">
              <tr><th>Make</th><th>Engine No.</th><th>Chassis No.</th><th>Color</th><th>Plate No.</th></tr>
              <tr>
                <td><input type="text" id="u_make"></td><td><input type="text" id="u_engine"></td><td><input type="text" id="u_chassis"></td><td><input type="text" id="u_color"></td><td><input type="text" id="u_plate"></td>
              </tr>
            </table>
          </div>

          <div class="form-section" data-docs="permit franchise">
            <div class="section-divider">Fees &amp; Amounts <span class="pill editable">all editable</span></div>
            <div class="field-row" id="feeGrid"></div>
            <div class="field-group" data-docs="permit" style="margin-top:2px;">
              <label>Total Amount Paid <span class="pill pulled" id="totalPill">auto-sum</span> <button type="button" class="link-btn" id="autoSumBtn" style="display:none;">↺ Auto-sum</button></label>
              <div class="money"><span>₱</span><input type="number" step="0.01" min="0" id="feeTotal"></div>
              <div class="hint" id="totalHint">Calculated from the line items. Edit it to override.</div>
            </div>
          </div>

          <div class="form-section" data-docs="franchise">
            <div class="section-divider">Provisional Fare Rates <span class="pill editable">all editable</span></div>
            <div class="field-row" id="fareGrid"></div>
          </div>

          <div class="form-section" data-docs="cert permit">
            <div class="section-divider">Official Receipt</div>
            <div class="field-row3">
              <div class="field-group"><label>O.R. No. <span class="pill editable">editable</span></label><input type="text" id="orNo"></div>
              <div class="field-group" data-docs="cert"><label>Amount (₱) <span class="pill editable">editable</span></label><input type="number" id="orAmount" step="0.01"></div>
              <div class="field-group"><label>Date Issued <span class="pill editable">editable</span></label><input type="date" id="orDate"></div>
            </div>
          </div>

          <div class="form-section" data-docs="cert permit franchise">
            <div class="section-divider">Signatories <span class="pill fixed">permanent</span></div>
            <div class="hint" style="margin:-4px 0 12px;">Signatory names are permanent and are not editable per document.</div>
            <div class="field-group" data-docs="cert"><label>Prepared By</label><input type="text" value="JESSIE MAY M. SANTOS — LLSO-1" readonly></div>
            <div class="field-group" data-docs="cert"><label>Recommended / Checked By</label><input type="text" value="CESAR B. LAGUTAO — Municipal Treasurer" readonly></div>
            <div class="field-group" data-docs="cert"><label>Inspected By</label><input type="text" value="ENGR. MARLOU C. ROXAS — Municipal Planning and Dev't. Coordinator" readonly></div>
            <div class="field-group" data-docs="cert franchise"><label>Franchise Officer</label><input type="text" value="JESSIE MAY M. SANTOS — LLSO-I/Franchise Officer" readonly></div>
            <div class="field-group" data-docs="permit"><label>Secretary to the Sanggunian</label><input type="text" value="RESTITUTO P. BAUA — Secretary to the Sanggunian" readonly></div>
          </div>

          <div class="form-section" data-docs="cert permit franchise">
            <div class="section-divider">Export</div>
            <div class="scope" id="scope">
              <button type="button" class="on" data-scope="current">This document</button>
              <button type="button" data-scope="all">All 3 documents</button>
            </div>
            <div class="btn-row">
              <button class="btn btn-primary" onclick="generatePDF()">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4M7 9l5-5 5 5M5 20h14"/></svg>
                Generate PDF
              </button>
            </div>
            <div class="btn-row" style="margin-top:4px;">
              <button class="btn btn-ghost" onclick="resetToSystemData()" style="flex:none;min-width:auto;">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width:13px;height:13px;"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 019-9 9 9 0 019 9 9 9 0 01-9 9M3 12l3-3M3 12l3 3"/></svg>
                Reset to system data
              </button>
            </div>
          </div>

        </div>
      </div>

      <!-- ===================== PREVIEW ===================== -->
      <div class="card preview-wrap">
        <div class="card-head">
          <h2>Live Preview</h2>
          <span class="zoom-note" id="previewDocName">Certification of Units</span>
        </div>
        <div id="certificate-scale-wrap">
          <div class="scale-box" id="scaleBox">

            <!-- ============ 1. CERTIFICATION OF UNITS ============ -->
            <div class="doc-sheet cert-sheet active" id="sheet-cert">
              <div class="cert-header">
                <img class="header-logo" src="../assets/Reina_Mercedes,Isabela.svg" alt="Reina Mercedes logo">
                <div class="cert-header-text">
                  <div class="country">Republic of the Philippines</div>
                  <div class="province">PROVINCE OF ISABELA</div>
                  <div class="muni">Municipality of Reina Mercedes</div>
                </div>
                <img class="header-logo" src="../assets/Bagong_Pilipinas_Logo.svg.webp" alt="Bagong Pilipinas logo">
              </div>
              <div class="cert-title">CERTIFICATION OF UNITS</div>
              <div class="cert-field"><div class="f-label">CASE NO.</div><div class="f-value" id="p_caseNo"></div></div>
              <div class="cert-field">
                <div class="f-label">OPERATOR :</div>
                <div class="f-value" style="display:flex;gap:18px;">
                  <span id="p_lastName" style="flex:1;text-align:center;"></span><span id="p_firstName" style="flex:1;text-align:center;"></span><span id="p_middleName" style="flex:1;text-align:center;"></span>
                </div>
              </div>
              <div style="display:flex;gap:18px;margin:-7px 0 11px 150px;">
                <div style="flex:1;font-size:8.5px;color:#888;text-align:center;">Last Name</div>
                <div style="flex:1;font-size:8.5px;color:#888;text-align:center;">First Name</div>
                <div style="flex:1;font-size:8.5px;color:#888;text-align:center;">Middle Name/Initial</div>
              </div>
              <div class="cert-field">
                <div class="f-label">ADDRESS:</div>
                <div class="f-value" style="display:flex;gap:18px;">
                  <span id="p_district" style="flex:1;"></span><span id="p_muniAddr" style="flex:1;"></span><span id="p_provinceAddr" style="flex:1;"></span>
                </div>
              </div>
              <div class="cert-field"><div class="f-label">ROUTE :</div><div class="f-value" id="p_route"></div></div>
              <div class="cert-field-inline"><div class="cert-field"><div class="f-label">AUTHORITY :</div><div class="f-value" id="p_authority"></div></div></div>
              <div class="cert-field-inline">
                <div style="width:150px;"></div>
                <div style="flex:1;display:flex;gap:30px;">
                  <div style="flex:1;"><span style="font-weight:600;font-size:12.5px;">DATE GRANTED:</span></div>
                  <div class="f-value" id="p_dateGranted" style="flex:1;"></div>
                </div>
              </div>
              <div class="cert-field-inline" style="margin-top:-6px;">
                <div style="width:150px;"></div>
                <div style="flex:1;display:flex;gap:30px;">
                  <div style="flex:1;"><span style="font-weight:600;font-size:12.5px;">EXPIRED ON :</span></div>
                  <div class="f-value" id="p_dateExpired" style="flex:1;"></div>
                </div>
              </div>
              <div class="cert-field"><div class="f-label">NO. OF UNIT/S :</div><div class="f-value" id="p_noUnits"></div></div>
              <div class="cert-field-inline">
                <div class="cert-field" style="flex:1;"><div class="f-label">CHANGE OF OWNERSHIP:</div><div class="f-value" id="p_changeOwnership"></div></div>
                <div style="flex:0.6;font-size:12.5px;font-weight:700;align-self:flex-start;">REMARKS: <span id="p_remarks"></span></div>
              </div>
              <div class="cert-field"><div class="f-label">CERT. OF REGISTRATION NAME:</div><div class="f-value" id="p_crName"></div></div>
              <div class="cert-field"><div class="f-label">UNIT/S DESCRIBED AS FOLLOWS :</div><div class="f-value" style="border:none;"></div></div>
              <table class="unit-table">
                <thead><tr><th>MAKE</th><th>ENGINE NO.</th><th>CHASSIS NO.</th><th>COLOR</th><th>PLATE NO.</th></tr></thead>
                <tbody id="p_unit_rows"></tbody>
              </table>
              <div class="cert-sign-row">
                <div class="cert-sign-block">
                  <div class="cert-sign-label">Prepared By:</div>
                  <div class="cert-sign-name">JESSIE MAY M. SANTOS</div>
                  <div class="cert-sign-role">LLSO-1</div>
                </div>
              </div>
              <div style="margin-top:18px;font-size:12px;">
                <div style="display:flex;gap:30px;"><div style="width:150px;font-weight:600;">O.R NO. :</div><div id="p_orNo"></div></div>
                <div style="display:flex;gap:30px;margin-top:4px;"><div style="width:150px;font-weight:600;">AMOUNT:</div><div id="p_orAmount"></div></div>
                <div style="display:flex;gap:30px;margin-top:4px;"><div style="width:150px;font-weight:600;">DATE :</div><div id="p_orDate"></div></div>
              </div>
              <div class="cert-sign-row" style="margin-top:28px;">
                <div class="cert-sign-block">
                  <div class="cert-sign-label">Inspected By:</div>
                  <div class="cert-sign-name">ENGR. MARLOU C. ROXAS</div>
                  <div class="cert-sign-role">Municipal Planning and Dev't. Coordinator</div>
                </div>
                <div class="cert-sign-block">
                  <div class="cert-sign-label">Recommended/Checked by:</div>
                  <div class="cert-sign-name">CESAR B. LAGUTAO</div>
                  <div class="cert-sign-role">Municipal Treasurer</div>
                </div>
              </div>
              <div class="cert-sign-row">
                <div class="cert-sign-block"></div>
                <div class="cert-sign-block">
                  <div class="cert-sign-name" style="border-top:none;padding-top:0;">JESSIE MAY M. SANTOS</div>
                  <div class="cert-sign-role">LLSO-I/Franchise Officer</div>
                </div>
              </div>
            </div>

            <!-- ============ 2. PERMIT LICENSE TO OPERATE BUSINESS ============ -->
            <div class="doc-sheet arial" id="sheet-permit">
              <table class="hdr"><tr>
                <td class="hl"><img class="header-logo" src="../assets/Reina_Mercedes,Isabela.svg" alt="Reina Mercedes logo"></td>
                <td class="hc">Republic of the Philippines<br>PROVINCE OF ISABELA<br>Municipality of Reina Mercedes</td>
                <td class="hr">
                  <img class="header-logo" src="../assets/Bagong_Pilipinas_Logo.svg.webp" alt="Bagong Pilipinas logo">
                </td>
              </tr></table>

              <div class="doc-title" style="margin-top:22px;">PERMIT LICENSE TO OPERATE BUSINESS</div>
              <div class="permit-no">Permit No.: <span id="pm_no"></span></div>

              <div style="font-size:12.5px;margin-top:8px;">TO WHOM IT MAY CONCERN:</div>
              <table class="grant">
                <tr>
                  <td class="gl" style="padding-left:22px;">Permit is hereby granted to</td>
                  <td class="gr"><table class="tri"><tr><td id="pm_first"></td><td id="pm_mi"></td><td id="pm_last"></td></tr></table></td>
                </tr>
                <tr>
                  <td class="gl">Filipino Citizen, &amp; a resident of</td>
                  <td class="gr"><table class="tri"><tr><td id="pm_district"></td><td id="pm_muni"></td><td id="pm_prov"></td></tr></table></td>
                </tr>
              </table>

              <div class="biz" id="pm_biz"></div>
              <div class="biz-sub">(Description of Business/Occupation &amp; Privilege)</div>
              <div class="year">For the year <span id="pm_year"></span> within the Municipality of <span id="pm_muni2"></span>, <span id="pm_prov2"></span>.</div>
              <div class="given">Given &nbsp;&nbsp; this &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b id="pm_given"></b></div>

              <table class="fees">
                <tr><th class="c1">FEES:</th><th class="c2">AMOUNT</th><th>REMARKS: <span id="pm_remarks"></span></th></tr>
                <tr><td class="c1">Mayor's Permit</td><td class="c2" id="pm_f_mayor"></td><td></td></tr>
                <tr><td class="c1">Franchise</td><td class="c2" id="pm_f_franchise"></td><td></td></tr>
                <tr><td class="c1">Police Permit Fee</td><td class="c2" id="pm_f_police"></td><td></td></tr>
                <tr><td class="c1">Inspection Fee</td><td class="c2" id="pm_f_inspection"></td><td></td></tr>
                <tr><td class="c1">Franchise Sticker</td><td class="c2" id="pm_f_sticker"></td><td></td></tr>
                <tr><td class="c1">Fare Matrix</td><td class="c2" id="pm_f_farematrix"></td><td></td></tr>
                <tr><td class="c1">Surcharge</td><td class="c2" id="pm_f_surcharge"></td><td></td></tr>
                <tr class="total"><td class="c1">TOTAL AMOUNT PAID</td><td class="c2" id="pm_total"></td><td></td></tr>
              </table>

              <table class="orbox">
                <tr><td class="k">O.R Number:</td><td id="pm_or"></td></tr>
                <tr><td class="k">Date Issued:</td><td id="pm_ordate"></td></tr>
              </table>

              <div class="sig-right" style="margin-top:34px;">
                <div class="sig-name">RESTITUTO P. BAUA</div>
                <div class="sig-role">Secretary to the Sanggunian</div>
              </div>
            </div>

            <!-- ============ 3. FRANCHISE OFFICER ============ -->
            <div class="doc-sheet arial" id="sheet-franchise">
              <table class="hdr"><tr>
                <td class="hl"><img class="header-logo" src="../assets/Reina_Mercedes,Isabela.svg" alt="Reina Mercedes logo"></td>
                <td class="hc">Republic of the Philippines<br>PROVINCE OF ISABELA<br>Municipality of Reina Mercedes</td>
                <td class="hr">
                  <img class="header-logo" src="../assets/Bagong_Pilipinas_Logo.svg.webp" alt="Bagong Pilipinas logo">
                </td>
              </tr></table>

              <div class="doc-title" style="margin-top:14px;">FRANCHISE OFFICER</div>

              <table class="idrow">
                <tr class="vals"><td class="lab" style="border-top:none;"></td><td id="fo_last"></td><td id="fo_first"></td><td id="fo_mi"></td><td id="fo_case"></td></tr>
                <tr class="labs"><td class="lab"></td><td>Surname</td><td>First Name</td><td>Middle Name</td><td>Case No.</td></tr>
                <tr class="addr"><td class="lab">ADDRESS:</td><td id="fo_district"></td><td id="fo_muni"></td><td id="fo_prov"></td><td></td></tr>
              </table>

              <table class="unit-table plain" style="margin:6px 0 4px;">
                <thead><tr><th>MAKE</th><th>ENGINE NO.</th><th>CHASSIS NO.</th><th>MODEL COLOR</th><th>PLATE NO.</th></tr></thead>
                <tbody id="fo_unit_rows"></tbody>
              </table>

              <div class="subj">SUBJECT TO THE FOLLOWING CONDITION:</div>
              <div class="ci">1.&nbsp; Regulating the term for the issuance of franchise to operate a motorcycle in Reina Mercedes, Isabela</div>
              <div class="ci">2.&nbsp; This authority shall be valid for a period of one (1) year.</div>
              <div class="ci">3.&nbsp; Franchise to operate shall be issued only after complying and/or submitting the necessary documents needed;</div>
              <table class="sub">
                <tr><td class="sl">a) Certificate of Registration (CR)</td></tr>
                <tr><td class="sl">b) Official Receipt (O.R.)</td></tr>
                <tr><td class="sl">c) Picture of Unit</td></tr>
                <tr><td class="sl">d) Community Tax Certificate (CTC)</td></tr>
                <tr><td class="sl">e) Driver's License</td></tr>
              </table>
              <div class="ci">4.&nbsp; The operator shall charge provisional fare rate pursuant to the recently approved fares thru Municipal Ordinance No. 25, Series of 2022 and was enacted October 10, 2022 to wit:</div>
              <table class="sub">
                <tr><td class="sl">a) Adult</td><td id="fo_fare_adult"></td></tr>
                <tr><td class="sl">b) Senior Citizen</td><td id="fo_fare_senior"></td></tr>
                <tr><td class="sl">c) Student</td><td id="fo_fare_student"></td></tr>
                <tr><td class="sl">d) Pupil</td><td id="fo_fare_pupil"></td></tr>
              </table>
              <div class="ci">5.&nbsp; Operator shall not authorize to operate along the National High way except to cross outside his authorized route.</div>
              <div class="ci">6.&nbsp; No tricycle shall carry more than five (5) passengers at one time.</div>
              <div class="ci">7.&nbsp; The tricycle shall be Registered with Land Transportation Office.</div>
              <div class="ci">8.&nbsp; Applicant shall pay the following fees before the issuance of a provisional authority to wit:</div>
              <table class="sub">
                <tr><td class="sl">a) Franchise Fee</td><td id="fo_f_franchise"></td></tr>
                <tr><td class="sl">b) Mayor's Permit Fee</td><td id="fo_f_mayor"></td></tr>
                <tr><td class="sl">c) Police Permit Fee</td><td id="fo_f_police"></td></tr>
                <tr><td class="sl">d) Inspection Fee</td><td id="fo_f_inspection"></td></tr>
                <tr><td class="sl">e) Sticker</td><td id="fo_f_sticker"></td></tr>
                <tr><td class="sl">f) Fare Matrix</td><td id="fo_f_farematrix"></td></tr>
                <tr><td class="sl">g) Surcharge</td><td id="fo_f_surcharge"></td></tr>
              </table>
              <div class="ci">9.&nbsp; Operator shall comply with Ordinance No 1, S-13 dated January 14, 2013 and all existing Laws Rules and Regulations for tricycle service as well as the conditions herein. Non-Compliance therewith shall be a sufficient ground for revocation or suspension of this authority.</div>
              <div class="ci">10. Any alternation herein shall invalidate this authority.</div>

              <div class="soo">SO ORDERED:</div>
              <table class="soo-t">
                <tr><td id="fo_place" style="width:60%;"></td><td rowspan="2" style="text-align:center;vertical-align:bottom;">
                  <div class="sig-name">JESSIE MAY M. SANTOS</div><div class="sig-role">LLSO-I/Franchise Officer</div>
                </td></tr>
                <tr><td>DATE: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b id="fo_date"></b></td></tr>
              </table>
              <div class="copies"><span>(1) Applicant</span><span>(2) Office File</span></div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </main>
</div>

<nav class="bottom-nav" aria-label="Quick navigation">
  <a href="dashboard.html"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Dashboard</a>
  <a href="tricycle_management.html"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17h6l3-8h4"/><path d="M9 9h4l2 8"/></svg>Tricycles</a>
  <a href="certification_generation.html" class="active" aria-current="page"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 12h7M9 16h7"/></svg>Certificates</a>
  <a href="account_manager.html"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>Accounts</a>
</nav>

<script src="../assets/official-header.js" defer></script>
<script src="js/navigation.js" defer></script>
<script>
let SYSTEM_RECORDS = [];

/* Default amounts (all editable in the form) */
const FEE_DEFS = [
  {key:'mayor',      label:"Mayor's Permit",    def:200},
  {key:'franchise',  label:'Franchise',         def:275},
  {key:'police',     label:'Police Permit Fee', def:100},
  {key:'inspection', label:'Inspection Fee',    def:50},
  {key:'sticker',    label:'Sticker',           def:125},
  {key:'farematrix', label:'Fare Matrix',       def:50},
  {key:'surcharge',  label:'Surcharge',         def:200}
];
const FARE_DEFS = [
  {key:'adult',   label:'Adult',          def:15},
  {key:'senior',  label:'Senior Citizen', def:12},
  {key:'student', label:'Student',        def:12},
  {key:'pupil',   label:'Pupil',          def:5}
];
const DOCS = {
  cert:      { name:'Certification of Units',               file:'CertificationOfUnits', cap:'Case No.',   date:'Date Granted' },
  permit:    { name:'Permit License to Operate Business',   file:'PermitLicense',        cap:'Permit No.', date:'Given This' },
  franchise: { name:'Franchise Officer',                    file:'FranchiseOfficer',     cap:'Case No.',   date:'Date' }
};

const els = id => document.getElementById(id);
const setT = (id,v) => { const e = els(id); if(e) e.textContent = v; };
const up = s => (s||'').toUpperCase();
let activeDoc = 'cert', exportScope = 'current', totalManual = false, permitYearManual = false;
const ORIGINAL_TITLE = document.title;

/* ---------- build amount inputs ---------- */
function amountField(prefix, d){
  return `<div class="field-group"><label>${d.label}</label>
    <div class="money"><span>₱</span><input type="number" step="0.01" min="0" id="${prefix}_${d.key}" value="${d.def.toFixed(2)}"></div></div>`;
}
function buildAmountFields(){
  els('feeGrid').innerHTML  = FEE_DEFS.map(d => amountField('fee', d)).join('');
  els('fareGrid').innerHTML = FARE_DEFS.map(d => amountField('fare', d)).join('');
}
const sumFees = () => FEE_DEFS.reduce((a,f)=> a + (parseFloat(els('fee_'+f.key).value)||0), 0);

function syncTotal(){
  const sum = sumFees();
  if(!totalManual) els('feeTotal').value = sum.toFixed(2);
  const cur = parseFloat(els('feeTotal').value) || 0;
  const differs = Math.abs(cur - sum) > 0.004;
  const pill = els('totalPill'), hint = els('totalHint');
  pill.className = 'pill ' + (totalManual ? 'manual' : 'pulled');
  pill.textContent = totalManual ? 'manual' : 'auto-sum';
  els('autoSumBtn').style.display = totalManual ? '' : 'none';
  if(totalManual && differs){
    hint.className = 'hint warn';
    hint.textContent = `Line items add up to ₱${sum.toFixed(2)} — this total was set manually.`;
  } else {
    hint.className = 'hint';
    hint.textContent = 'Calculated from the line items. Edit it to override.';
  }
}
function resetAmounts(){
  FEE_DEFS.forEach(d => els('fee_'+d.key).value = d.def.toFixed(2));
  FARE_DEFS.forEach(d => els('fare_'+d.key).value = d.def.toFixed(2));
  totalManual = false; syncTotal();
  els('business').value = 'TRICYCLE FOR HIRE';
  permitYearManual = false; syncPermitYear();
}
function syncPermitYear(){
  const d = els('dateGranted').value;
  els('permitYear').value = d ? d.slice(0,4) : '';
}

/* ---------- operators ---------- */
function populateOperatorSelect(){
  const sel = els('operatorSelect');
  sel.replaceChildren();
  SYSTEM_RECORDS.forEach(r => {
    const option = document.createElement('option');
    option.value = r.id;
    const unitCount = r.units.length;
    option.textContent = `${r.franchiseName} — ${r.ownerName} — ${unitCount} unit${unitCount === 1 ? '' : 's'}`;
    sel.appendChild(option);
  });
  sel.disabled = SYSTEM_RECORDS.length === 0;
  if (SYSTEM_RECORDS.length) loadRecord(sel.value);
}
function splitName(fullName){
  const name = (fullName || '').trim();
  if(name.includes(',')){
    const [lastName, ...givenParts] = name.split(',');
    const given = givenParts.join(' ').trim().split(/\s+/).filter(Boolean);
    return {lastName: lastName.trim(), firstName: given.shift() || '', middleName: given.join(' ')};
  }
  const parts = name.split(/\s+/).filter(Boolean);
  if(parts.length < 2) return {lastName: parts[0] || '', firstName: '', middleName: ''};
  return {firstName: parts.shift(), lastName: parts.pop(), middleName: parts.join(' ')};
}
async function loadFranchiseRecords(){
  const status = els('recordsStatus');
  try {
    const response = await fetch('../controllers/certification_generation.php', {credentials: 'same-origin', cache: 'no-store'});
    const data = await response.json();
    if(!response.ok || !data.success) throw new Error(data.message || 'Unable to load franchise units.');
    const records = data.records || [];
    SYSTEM_RECORDS = records.map(record => {
      const hasAccountName = [record.ownerFirstName, record.ownerMiddleName, record.ownerLastName]
        .some(name => String(name || '').trim() !== '');
      const names = hasAccountName
        ? {
            firstName: record.ownerFirstName || '',
            middleName: record.ownerMiddleName || '',
            lastName: record.ownerLastName || ''
          }
        : splitName(record.ownerName);
        return {
          id: String(record.id),
          franchiseId: record.franchiseId,
        franchiseName: record.franchiseName || 'Franchise',
        ownerName: record.ownerName || '',
        caseNo: record.units?.[0]?.bodyNumber || '',
        lastName: names.lastName,
        firstName: names.firstName,
        middleName: names.middleName,
        address: record.address || '',
        issueDate: dateInputValue(record.issueDate),
        expiryDate: dateInputValue(record.expiryDate),
        units: Array.isArray(record.units) ? record.units : []
      };
    });
    populateOperatorSelect();
    status.textContent = SYSTEM_RECORDS.length
      ? `Loaded ${SYSTEM_RECORDS.length} franchise${SYSTEM_RECORDS.length === 1 ? '' : 's'} and their active units.`
      : 'No franchises are available for certificate generation.';
  } catch(error) {
    status.textContent = `Unable to load franchise units: ${error.message}`;
    els('operatorSelect').disabled = true;
    console.error('Certification generation record lookup failed:', error);
  }
}
function loadRecord(id){
  const r = SYSTEM_RECORDS.find(x => x.id === id);
  if(!r) return;
  els('caseNo').value = r.caseNo;
  els('lastName').value = r.lastName; els('firstName').value = r.firstName; els('middleName').value = r.middleName;
  els('addrDistrict').value = r.address; els('addrMuni').value = 'Reina Mercedes'; els('addrProvince').value = 'Isabela';
  els('route').value = 'WITHIN THE TERRITORIAL JURISDICTION OF REINA MERCEDES, ISABELA';
  const firstUnit = r.units[0] || {};
  els('u_make').value = firstUnit.make || ''; els('u_engine').value = firstUnit.engine || ''; els('u_chassis').value = firstUnit.chassis || '';
  els('u_color').value = firstUnit.color || ''; els('u_plate').value = firstUnit.plate || '';
  els('orNo').value = firstUnit.orNumber || '';

  if(!els('authority').value) els('authority').value = "1 YEAR";
  els('noUnits').value = r.units.length || 1;
  els('dateGranted').value = r.issueDate || todayStr();
  els('dateExpired').value = r.expiryDate || addYearStr(els('dateGranted').value);
  els('orDate').value = r.issueDate || todayStr();
  if(!permitYearManual) syncPermitYear();
  updatePreview();
}
function resetToSystemData(){
  ['authority','noUnits','dateGranted','dateExpired','orDate','orNo','orAmount','changeOwnership','crName'].forEach(i => els(i).value = '');
  resetAmounts();
  loadRecord(els('operatorSelect').value);
}

/* ---------- helpers ---------- */
function todayStr(){
  const d = new Date();
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}
function dateInputValue(value){
  const match = String(value || '').match(/^(\d{4}-\d{2}-\d{2})/);
  return match ? match[1] : '';
}
function addYearStr(value){
  const [year, month, day] = dateInputValue(value).split('-').map(Number);
  if(!year || !month || !day) return '';
  const next = new Date(year, month - 1, day);
  next.setFullYear(next.getFullYear() + 1);
  return `${next.getFullYear()}-${String(next.getMonth() + 1).padStart(2, '0')}-${String(next.getDate()).padStart(2, '0')}`;
}
function fmtDate(value){
  const [year, month, day] = dateInputValue(value).split('-').map(Number);
  if(!year || !month || !day) return '';
  return new Date(year, month - 1, day).toLocaleDateString('en-GB', {day:'2-digit', month:'long', year:'numeric'});
}
function fmtMoney(v){ if(v===''||v===null||isNaN(v)) return ''; return Number(v).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2}); }
const m2 = v => (v===''||v===null||isNaN(parseFloat(v))) ? '' : parseFloat(v).toFixed(2);

function currentUnitRows(){
  const record = SYSTEM_RECORDS.find(item => item.id === els('operatorSelect').value);
  const editedFirstUnit = {
    make: els('u_make').value,
    engine: els('u_engine').value,
    chassis: els('u_chassis').value,
    color: els('u_color').value,
    plate: els('u_plate').value
  };
  if(!record || record.units.length === 0) return [editedFirstUnit];
  return record.units.map((unit, index) => index === 0 ? {...unit, ...editedFirstUnit} : unit);
}
function renderUnitRows(targetId, units){
  const tbody = els(targetId);
  if(!tbody) return;
  tbody.replaceChildren();
  units.forEach(unit => {
    const row = document.createElement('tr');
    [unit.make, unit.engine, unit.chassis, unit.color, unit.plate].forEach(value => {
      const cell = document.createElement('td');
      cell.textContent = value || '';
      row.appendChild(cell);
    });
    tbody.appendChild(row);
  });
}

/* ---------- live preview ---------- */
function updatePreview(){
  /* 1. Certification of Units */
  setT('p_caseNo', els('caseNo').value);
  setT('p_lastName', els('lastName').value); setT('p_firstName', els('firstName').value); setT('p_middleName', els('middleName').value);
  setT('p_district', els('addrDistrict').value); setT('p_muniAddr', els('addrMuni').value); setT('p_provinceAddr', els('addrProvince').value);
  setT('p_route', els('route').value);
  setT('p_authority', els('authority').value);
  setT('p_dateGranted', fmtDate(els('dateGranted').value));
  setT('p_dateExpired', fmtDate(els('dateExpired').value));
  const selectedRecord = SYSTEM_RECORDS.find(item => item.id === els('operatorSelect').value);
  const units = currentUnitRows();
  const unitCount = selectedRecord?.units.length || Number(els('noUnits').value) || 1;
  setT('p_noUnits', unitCount + ' UNIT' + (unitCount > 1 ? 'S' : ''));
  setT('p_changeOwnership', els('changeOwnership').value);
  setT('p_crName', els('crName').value);
  setT('p_remarks', els('remarks').value);
  renderUnitRows('p_unit_rows', units);
  setT('p_orNo', els('orNo').value);
  setT('p_orAmount', els('orAmount').value ? ('₱' + fmtMoney(els('orAmount').value)) : '');
  setT('p_orDate', fmtDate(els('orDate').value));

  /* 2. Permit License */
  setT('pm_no', els('caseNo').value);
  setT('pm_first', els('firstName').value); setT('pm_mi', els('middleName').value); setT('pm_last', els('lastName').value);
  setT('pm_district', els('addrDistrict').value); setT('pm_muni', els('addrMuni').value); setT('pm_prov', els('addrProvince').value);
  setT('pm_biz', els('business').value);
  setT('pm_year', els('permitYear').value);
  setT('pm_muni2', els('addrMuni').value); setT('pm_prov2', els('addrProvince').value);
  setT('pm_given', up(fmtDate(els('dateGranted').value)));
  setT('pm_remarks', els('remarks').value);
  setT('pm_or', els('orNo').value);
  setT('pm_ordate', up(fmtDate(els('orDate').value)));
  setT('pm_total', m2(els('feeTotal').value) ? 'P ' + m2(els('feeTotal').value) : '');

  /* shared amounts */
  FEE_DEFS.forEach((f,i) => {
    const v = m2(els('fee_'+f.key).value);
    setT('pm_f_'+f.key, (i===0 && v) ? 'P ' + v : v);
    setT('fo_f_'+f.key, v);
  });
  FARE_DEFS.forEach(f => { const v = m2(els('fare_'+f.key).value); setT('fo_fare_'+f.key, v ? 'P ' + v : ''); });

  /* 3. Franchise Officer */
  setT('fo_last', els('lastName').value); setT('fo_first', els('firstName').value); setT('fo_mi', els('middleName').value);
  setT('fo_case', els('caseNo').value);
  setT('fo_district', els('addrDistrict').value); setT('fo_muni', els('addrMuni').value); setT('fo_prov', els('addrProvince').value);
  renderUnitRows('fo_unit_rows', units);
  setT('fo_place', up(els('addrMuni').value) + ', ' + up(els('addrProvince').value));
  setT('fo_date', up(fmtDate(els('dateGranted').value)));

  fitPreview();
}

/* ---------- fit the sheet inside the preview panel ---------- */
function fitPreview(){
  const wrap = els('certificate-scale-wrap'), box = els('scaleBox');
  const sheet = document.querySelector('.doc-sheet.active');
  if(!sheet) return;
  const s = Math.min(1, Math.max(0.3, (wrap.clientWidth - 48) / 816));
  sheet.style.transform = `scale(${s})`;
  box.style.width = (816 * s) + 'px';
  box.style.height = (sheet.offsetHeight * s) + 'px';
}

/* ---------- document tabs ---------- */
function setDoc(key){
  activeDoc = key;
  document.querySelectorAll('#docTabs .tab').forEach(t => t.classList.toggle('active', t.dataset.doc === key));
  document.querySelectorAll('[data-docs]').forEach(el => { el.style.display = el.dataset.docs.split(' ').includes(key) ? '' : 'none'; });
  document.querySelectorAll('.doc-sheet').forEach(s => s.classList.toggle('active', s.id === 'sheet-' + key));
  els('caseLabel').textContent = DOCS[key].cap;
  els('dateLabel').textContent = DOCS[key].date;
  els('previewDocName').textContent = DOCS[key].name;
  fitPreview();
}
els('docTabs').addEventListener('click', e => { const b = e.target.closest('.tab'); if(b) setDoc(b.dataset.doc); });
els('scope').addEventListener('click', e => {
  const b = e.target.closest('button'); if(!b) return;
  exportScope = b.dataset.scope;
  document.querySelectorAll('#scope button').forEach(x => x.classList.toggle('on', x === b));
});

/* ---------- exports ---------- */
function targetSheets(){
  const all = [...document.querySelectorAll('.doc-sheet')];
  return exportScope === 'all' ? all : [els('sheet-' + activeDoc)];
}
function fileBase(){
  const c = els('caseNo').value || 'draft';
  return exportScope === 'all' ? `TricycleFranchisePacket_${c}` : `${DOCS[activeDoc].file}_${c}`;
}
function generatePDF(){
  document.querySelectorAll('.doc-sheet').forEach(s => s.classList.remove('print-me'));
  targetSheets().forEach(s => s.classList.add('print-me'));
  document.title = fileBase();
  window.print();
}
window.addEventListener('afterprint', () => {
  document.querySelectorAll('.doc-sheet').forEach(s => s.classList.remove('print-me'));
  document.title = ORIGINAL_TITLE;
});

/* ---------- init ---------- */
buildAmountFields();

/* specific handlers first, then the generic preview refresh */
FEE_DEFS.forEach(f => els('fee_'+f.key).addEventListener('input', syncTotal));
els('feeTotal').addEventListener('input', () => { totalManual = true; syncTotal(); });
els('autoSumBtn').addEventListener('click', () => { totalManual = false; syncTotal(); updatePreview(); });
els('permitYear').addEventListener('input', () => { permitYearManual = true; });
els('dateGranted').addEventListener('input', () => { if(!permitYearManual) syncPermitYear(); });
els('operatorSelect').addEventListener('change', () => loadRecord(els('operatorSelect').value));

document.querySelectorAll('input, select:not(#operatorSelect), textarea').forEach(el => {
  el.addEventListener('input', updatePreview);
  el.addEventListener('change', updatePreview);
});

resetAmounts();
loadFranchiseRecords();
setDoc('cert');
window.addEventListener('resize', fitPreview);
if(window.ResizeObserver) new ResizeObserver(fitPreview).observe(els('certificate-scale-wrap'));
</script>
</body>
</html>
