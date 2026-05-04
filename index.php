<?php
require_once 'auth.php';
requireLogin(); // Redirect ke login.php jika belum login

$currentUser = getLoggedInUser();

// Handle logout
if (isset($_GET['logout'])) {
    doLogout();
    header('Location: login.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Parking  IoT Equipment Checker</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<!-- jsPDF CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<style>
:root {
  --bg:       #f4f6fb;
  --bg2:      #eef1f8;
  --bg3:      #ffffff;
  --panel:    #ffffff;
  --border:   #dde3ef;
  --border2:  #e8ecf5;

  --accent:   #2563eb;
  --accent2:  #1d4ed8;
  --accent-bg:#eff4ff;

  --green:    #16a34a;
  --green-bg: #f0fdf4;
  --green-bd: #bbf7d0;

  --red:      #dc2626;
  --red-bg:   #fef2f2;
  --red-bd:   #fecaca;

  --yellow:   #d97706;
  --yellow-bg:#fffbeb;
  --yellow-bd:#fde68a;

  --purple:   #7c3aed;
  --orange:   #ea580c;

  --text:     #1e293b;
  --text2:    #475569;
  --text3:    #94a3b8;
  --text4:    #cbd5e1;

  --mono: 'JetBrains Mono', monospace;
  --head: 'Plus Jakarta Sans', sans-serif;
  --body: 'Plus Jakarta Sans', sans-serif;

  --shadow-sm: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
  --shadow:    0 4px 12px rgba(0,0,0,.08), 0 2px 4px rgba(0,0,0,.04);
  --shadow-lg: 0 10px 30px rgba(0,0,0,.1);
  --radius: 12px;
  --radius-sm: 8px;
}

*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior: smooth; }
body { background:var(--bg); color:var(--text); font-family:var(--body); font-size:15px; min-height:100vh; -webkit-font-smoothing:antialiased; }

/* ── TOPBAR ── */
.topbar {
  position: sticky; top: 0; z-index: 200;
  background: rgba(255,255,255,.92); backdrop-filter: blur(16px);
  border-bottom: 1px solid var(--border);
  height: 60px; padding: 0 24px;
  display: flex; align-items: center; justify-content: space-between;
  box-shadow: var(--shadow-sm);
}
.logo { display:flex; align-items:center; gap:10px; font-family:var(--head); font-weight:800; font-size:17px; color:var(--text); letter-spacing:-.3px; }
.logo-icon { width:34px; height:34px; background:var(--accent); border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:17px; box-shadow:0 3px 8px rgba(37,99,235,.35); }
.topbar-right { display:flex; align-items:center; gap:16px; }
.clock-chip { background:var(--bg2); border:1px solid var(--border); border-radius:20px; padding:5px 12px; font-family:var(--mono); font-size:12px; color:var(--text2); display:flex; align-items:center; gap:7px; }
.live-dot { width:7px; height:7px; background:var(--green); border-radius:50%; animation:pulse 2s infinite; }
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(.75)} }
.date-chip { font-family:var(--body); font-size:12px; color:var(--text3); font-weight:500; }

/* ── NAV TABS ── */
.nav-wrap { background:var(--bg3); border-bottom:1px solid var(--border); position:sticky; top:60px; z-index:199; box-shadow:var(--shadow-sm); }
.nav-tabs { display:flex; gap:0; padding:0 24px; overflow-x:auto; -webkit-overflow-scrolling:touch; scrollbar-width:none; }
.nav-tabs::-webkit-scrollbar { display:none; }
.nav-tab { padding:14px 18px; cursor:pointer; font-family:var(--head); font-weight:600; font-size:13px; color:var(--text3); border-bottom:2px solid transparent; white-space:nowrap; transition:all .2s; display:flex; align-items:center; gap:6px; }
.nav-tab:hover { color:var(--text2); background:var(--bg2); }
.nav-tab.active { color:var(--accent); border-bottom-color:var(--accent); background:var(--accent-bg); }
.nav-tab .tab-icon { font-size:14px; }

/* ── MAIN ── */
.main { padding:24px; max-width:1280px; margin:0 auto; }
.section { display:none; }
.section.active { display:block; }

/* ── PAGE HEADER ── */
.page-header { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; margin-bottom:20px; flex-wrap:wrap; }
.page-title { font-family:var(--head); font-weight:800; font-size:24px; color:var(--text); letter-spacing:-.4px; }
.page-subtitle { font-size:13px; color:var(--text3); margin-top:3px; font-weight:500; }

/* ── INFO STRIP ── */
.info-strip { display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:20px; }
.info-chip { display:flex; align-items:center; gap:6px; background:var(--bg3); border:1px solid var(--border); border-radius:20px; padding:5px 12px; font-family:var(--mono); font-size:11px; color:var(--text2); white-space:nowrap; }
.info-chip .cv { font-weight:600; color:var(--accent); }
.info-chip.ok-chip .cv { color:var(--green); }
.info-chip.rusak-chip .cv { color:var(--red); }
.info-chip.warn-chip .cv { color:var(--yellow); }

/* ── ALERT BANNER ── */
.alert-banner { display:flex; align-items:flex-start; gap:12px; border-radius:var(--radius-sm); padding:14px 16px; margin-bottom:20px; font-size:14px; }
.alert-banner.warn { background:var(--yellow-bg); border:1px solid var(--yellow-bd); color:var(--yellow); }
.alert-banner.info { background:var(--accent-bg); border:1px solid #bfdbfe; color:var(--accent); }
.alert-banner.danger { background:var(--red-bg); border:1px solid var(--red-bd); color:var(--red); }
.alert-icon { font-size:20px; flex-shrink:0; margin-top:1px; }
.alert-text { flex:1; min-width:0; }
.alert-text strong { display:block; font-weight:700; font-size:13px; margin-bottom:3px; }
.alert-text span { font-size:13px; opacity:.85; }

/* ── STATS GRID ── */
.stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:24px; }
.stat-card { background:var(--panel); border:1px solid var(--border); border-radius:var(--radius); padding:20px; transition:box-shadow .2s, transform .2s; cursor:default; }
.stat-card:hover { box-shadow:var(--shadow); transform:translateY(-2px); }
.stat-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; }
.stat-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; }
.stat-card.total .stat-icon { background:#eff6ff; }
.stat-card.ok    .stat-icon { background:var(--green-bg); }
.stat-card.rusak .stat-icon { background:var(--red-bg); }
.stat-card.periksa .stat-icon { background:var(--yellow-bg); }
.stat-label { font-family:var(--mono); font-size:10px; color:var(--text3); letter-spacing:1.5px; text-transform:uppercase; }
.stat-value { font-family:var(--head); font-weight:800; font-size:40px; line-height:1; margin-bottom:4px; }
.stat-card.total  .stat-value { color:var(--accent); }
.stat-card.ok     .stat-value { color:var(--green); }
.stat-card.rusak  .stat-value { color:var(--red); }
.stat-card.periksa .stat-value { color:var(--yellow); }
.stat-desc { font-size:12px; color:var(--text3); font-weight:500; }
.progress-bar-wrap { height:4px; background:var(--border); border-radius:2px; overflow:hidden; margin-top:12px; }
.progress-bar { height:100%; background:linear-gradient(90deg,var(--green),#4ade80); border-radius:2px; transition:width .5s ease; }

/* ── TWO COL ── */
.two-col { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:24px; }

/* ── PANEL ── */
.panel-card, .panel-full { background:var(--panel); border:1px solid var(--border); border-radius:var(--radius); overflow:hidden; box-shadow:var(--shadow-sm); }
.panel-full { margin-bottom:20px; }
.panel-header { padding:14px 18px; border-bottom:1px solid var(--border2); display:flex; align-items:center; justify-content:space-between; background:var(--bg2); }
.panel-title { font-family:var(--head); font-weight:700; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:var(--text2); }
.panel-body { padding:16px 18px; }

/* ── BADGES ── */
.badge { display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:20px; font-family:var(--mono); font-size:11px; font-weight:600; letter-spacing:.5px; }
.badge::before { content:''; width:5px; height:5px; border-radius:50%; flex-shrink:0; }
.badge-ok     { background:var(--green-bg); color:var(--green); border:1px solid var(--green-bd); }
.badge-ok::before     { background:var(--green); }
.badge-rusak  { background:var(--red-bg); color:var(--red); border:1px solid var(--red-bd); }
.badge-rusak::before  { background:var(--red); }
.badge-periksa { background:var(--yellow-bg); color:var(--yellow); border:1px solid var(--yellow-bd); }
.badge-periksa::before { background:var(--yellow); animation:pulse 2s infinite; }

.kategori-badge { display:inline-block; padding:2px 8px; border-radius:4px; font-size:11px; font-family:var(--mono); font-weight:500; }
.kat-sensor { background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; }
.kat-servo  { background:#f5f3ff; color:#7c3aed; border:1px solid #ddd6fe; }
.kat-lcd    { background:#fff7ed; color:#ea580c; border:1px solid #fed7aa; }
.kat-custom { background:var(--green-bg); color:var(--green); border:1px solid var(--green-bd); }

/* ── TABLE ── */
.table-wrap { overflow-x:auto; -webkit-overflow-scrolling:touch; }
.data-table { width:100%; border-collapse:collapse; min-width:600px; }
.data-table th { padding:10px 14px; text-align:left; font-family:var(--mono); font-size:10px; letter-spacing:1.5px; text-transform:uppercase; color:var(--text3); background:var(--bg2); border-bottom:1px solid var(--border); white-space:nowrap; }
.data-table td { padding:13px 14px; border-bottom:1px solid var(--border2); font-size:13.5px; vertical-align:middle; }
.data-table tr:last-child td { border-bottom:none; }
.data-table tbody tr:hover { background:var(--bg2); }
.komponen-name { font-weight:700; font-size:14px; color:var(--text); }
.pin-tag { display:inline-block; background:#eff6ff; border:1px solid #bfdbfe; color:#3b82f6; padding:1px 7px; border-radius:4px; font-family:var(--mono); font-size:11px; margin:1px; }

/* ── ACTIVITY ── */
.activity-item { display:flex; align-items:center; gap:12px; padding:11px 0; border-bottom:1px solid var(--border2); }
.activity-item:last-child { border-bottom:none; }
.activity-dot { width:9px; height:9px; border-radius:50%; flex-shrink:0; }
.activity-info { flex:1; min-width:0; }
.activity-name { font-weight:600; font-size:13.5px; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.activity-meta { font-family:var(--mono); font-size:11px; color:var(--text3); margin-top:2px; }
.activity-time { font-family:var(--mono); font-size:11px; color:var(--text3); white-space:nowrap; }

/* ── CHECKLIST ── */
.checklist-top { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:12px; }
.inspector-row { display:flex; align-items:center; gap:8px; }
.inspector-row label { font-family:var(--mono); font-size:11px; color:var(--text3); letter-spacing:1px; text-transform:uppercase; white-space:nowrap; }
.inspector-row input { width:180px; }

.cat-section { margin-bottom:24px; }
.cat-header { display:flex; align-items:center; justify-content:space-between; padding:12px 16px; border-radius:var(--radius-sm) var(--radius-sm) 0 0; border:1px solid var(--border); }
.cat-header.sensor { background:#eff6ff; border-color:#bfdbfe; }
.cat-header.servo  { background:#f5f3ff; border-color:#ddd6fe; }
.cat-header.lcd    { background:#fff7ed; border-color:#fed7aa; }
.cat-header.custom { background:var(--green-bg); border-color:var(--green-bd); }
.cat-label { font-family:var(--head); font-weight:700; font-size:13px; letter-spacing:.5px; }
.cat-header.sensor .cat-label { color:#1d4ed8; }
.cat-header.servo  .cat-label { color:#6d28d9; }
.cat-header.lcd    .cat-label { color:#c2410c; }
.cat-header.custom .cat-label { color:var(--green); }
.cat-count { font-family:var(--mono); font-size:11px; color:var(--text3); }
.cat-body { border:1px solid var(--border); border-top:none; border-radius:0 0 var(--radius-sm) var(--radius-sm); background:var(--panel); overflow:hidden; }

.checklist-row { border-bottom:1px solid var(--border2); transition:background .15s; }
.checklist-row:last-child { border-bottom:none; }
.checklist-row:hover { background:var(--bg2); }
.cr-inner { display:grid; grid-template-columns:1fr 200px 1fr auto; align-items:stretch; }
.cr-info { padding:14px 16px; border-right:1px solid var(--border2); }
.cr-name { font-weight:700; font-size:14.5px; color:var(--text); margin-bottom:6px; }
.cr-pins { display:flex; flex-wrap:wrap; gap:3px; }
.cr-status { padding:14px 16px; border-right:1px solid var(--border2); display:flex; flex-direction:column; justify-content:center; gap:6px; }
.cr-status-label { font-family:var(--mono); font-size:10px; color:var(--text3); letter-spacing:1px; text-transform:uppercase; }
.status-buttons { display:flex; gap:5px; flex-wrap:wrap; }
.status-btn { padding:5px 10px; border-radius:6px; border:1.5px solid; cursor:pointer; font-family:var(--mono); font-size:11px; font-weight:600; transition:all .15s; background:transparent; white-space:nowrap; }
.status-btn.ok-btn { border-color:var(--green-bd); color:var(--text3); }
.status-btn.ok-btn:hover, .status-btn.ok-btn.selected { background:var(--green-bg); color:var(--green); border-color:var(--green); }
.status-btn.rusak-btn { border-color:var(--red-bd); color:var(--text3); }
.status-btn.rusak-btn:hover, .status-btn.rusak-btn.selected { background:var(--red-bg); color:var(--red); border-color:var(--red); }
.status-btn.periksa-btn { border-color:var(--yellow-bd); color:var(--text3); }
.status-btn.periksa-btn:hover, .status-btn.periksa-btn.selected { background:var(--yellow-bg); color:var(--yellow); border-color:var(--yellow); }
.cr-note { padding:14px 16px; border-right:1px solid var(--border2); display:flex; flex-direction:column; justify-content:center; gap:5px; }
.cr-note-label { font-family:var(--mono); font-size:10px; color:var(--text3); letter-spacing:1px; text-transform:uppercase; }
.cr-note textarea { background:var(--bg); border:1px solid var(--border); color:var(--text); padding:7px 10px; border-radius:6px; font-family:var(--body); font-size:13px; min-height:56px; width:100%; resize:vertical; outline:none; transition:border-color .2s, box-shadow .2s; }
.cr-note textarea:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(37,99,235,.1); }
.cr-action { padding:14px 16px; display:flex; align-items:center; justify-content:center; }
.save-btn { padding:7px 14px; background:var(--accent-bg); border:1px solid #bfdbfe; color:var(--accent); border-radius:var(--radius-sm); cursor:pointer; font-family:var(--mono); font-size:11px; font-weight:600; letter-spacing:.5px; transition:all .2s; white-space:nowrap; }
.save-btn:hover { background:var(--accent); color:white; }

/* Mobile checklist stack */
@media(max-width:700px) {
  .cr-inner { grid-template-columns:1fr; }
  .cr-info, .cr-status, .cr-note { border-right:none; border-bottom:1px solid var(--border2); }
  .cr-action { justify-content:flex-start; border-top:none; }
}

/* ── BUTTONS ── */
.btn { padding:9px 18px; border-radius:var(--radius-sm); border:none; cursor:pointer; font-family:var(--head); font-weight:700; font-size:13px; letter-spacing:.3px; transition:all .2s; display:inline-flex; align-items:center; gap:7px; white-space:nowrap; }
.btn-primary { background:var(--accent); color:white; box-shadow:0 3px 10px rgba(37,99,235,.3); }
.btn-primary:hover { background:var(--accent2); transform:translateY(-1px); box-shadow:0 5px 16px rgba(37,99,235,.35); }
.btn-outline { background:var(--bg3); border:1px solid var(--border); color:var(--text2); }
.btn-outline:hover { border-color:var(--accent); color:var(--accent); background:var(--accent-bg); }
.btn-success { background:#16a34a; color:white; box-shadow:0 3px 10px rgba(22,163,74,.25); }
.btn-success:hover { background:#15803d; transform:translateY(-1px); }
.btn-danger { background:var(--red); color:white; }
.btn-danger:hover { background:#b91c1c; }
.btn-pdf { background:#dc2626; color:white; box-shadow:0 3px 10px rgba(220,38,38,.25); }
.btn-pdf:hover { background:#b91c1c; transform:translateY(-1px); box-shadow:0 5px 16px rgba(220,38,38,.3); }
.btn-sm { padding:6px 13px; font-size:12px; }

/* ── INPUTS ── */
input[type="text"], input[type="number"], textarea, select {
  background:var(--bg3); border:1px solid var(--border); color:var(--text);
  padding:9px 12px; border-radius:var(--radius-sm); font-family:var(--body);
  font-size:14px; outline:none; transition:border-color .2s, box-shadow .2s; width:100%;
}
input:focus, textarea:focus, select:focus {
  border-color:var(--accent); box-shadow:0 0 0 3px rgba(37,99,235,.1);
}
select { cursor:pointer; }
.form-group { margin-bottom:14px; }
.form-group label { display:block; font-family:var(--mono); font-size:11px; color:var(--text2); letter-spacing:1px; text-transform:uppercase; margin-bottom:5px; font-weight:600; }
.pin-row { display:grid; grid-template-columns:1fr 1fr; gap:10px; }

/* ── MODAL ── */
.modal-overlay { display:none; position:fixed; inset:0; background:rgba(15,23,42,.5); z-index:1000; align-items:center; justify-content:center; padding:16px; backdrop-filter:blur(4px); }
.modal-overlay.show { display:flex; }
.modal { background:var(--bg3); border:1px solid var(--border); border-radius:16px; width:100%; max-width:560px; max-height:90vh; overflow:hidden; display:flex; flex-direction:column; box-shadow:var(--shadow-lg); }
.modal.wide { max-width:680px; }
.modal-header { padding:18px 22px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; background:var(--bg2); }
.modal-title { font-family:var(--head); font-weight:700; font-size:15px; color:var(--text); }
.modal-close { width:30px; height:30px; display:flex; align-items:center; justify-content:center; border:1px solid var(--border); border-radius:6px; cursor:pointer; color:var(--text3); transition:all .2s; background:var(--bg3); font-size:15px; }
.modal-close:hover { border-color:var(--red); color:var(--red); background:var(--red-bg); }
.modal-body { padding:22px; overflow-y:auto; flex:1; }
.modal-footer { padding:14px 22px; border-top:1px solid var(--border); display:flex; justify-content:flex-end; gap:10px; background:var(--bg2); }

/* ── STICKY BAR ── */
.sticky-bar { position:sticky; bottom:0; z-index:100; background:rgba(255,255,255,.96); backdrop-filter:blur(12px); border-top:1px solid var(--border); padding:12px 24px; display:flex; align-items:center; justify-content:space-between; gap:12px; box-shadow:0 -4px 12px rgba(0,0,0,.06); flex-wrap:wrap; }
.sticky-info { font-family:var(--mono); font-size:12px; color:var(--text3); }
.sticky-info span { color:var(--accent); font-weight:600; }
.sticky-actions { display:flex; gap:8px; }

/* ── TOAST ── */
#toast { position:fixed; bottom:24px; right:24px; z-index:9999; min-width:260px; background:var(--text); border-radius:10px; padding:13px 18px; display:flex; align-items:center; gap:10px; transform:translateY(120px); opacity:0; transition:all .35s cubic-bezier(.34,1.56,.64,1); box-shadow:var(--shadow-lg); }
#toast.show { transform:translateY(0); opacity:1; }
#toast .toast-icon { font-size:16px; }
#toast .toast-msg { font-size:13.5px; color:white; font-weight:600; flex:1; }
#toast.success .toast-icon { color:#4ade80; }
#toast.error   .toast-icon { color:#f87171; }

/* ── LOADER ── */
.loader { text-align:center; padding:40px 20px; color:var(--text3); font-family:var(--mono); font-size:13px; }
.spinner { width:28px; height:28px; border:2.5px solid var(--border); border-top-color:var(--accent); border-radius:50%; animation:spin .7s linear infinite; margin:0 auto 12px; }
@keyframes spin { to { transform:rotate(360deg) } }

/* ── ACTION LINK ── */
.action-link { color:var(--accent); cursor:pointer; font-family:var(--mono); font-size:11px; font-weight:600; padding:4px 8px; border:1px solid transparent; border-radius:5px; transition:all .15s; display:inline-flex; align-items:center; gap:4px; }
.action-link:hover { border-color:var(--accent); background:var(--accent-bg); }
.action-link.del { color:var(--red); }
.action-link.del:hover { border-color:var(--red); background:var(--red-bg); }

/* ── EMPTY STATE ── */
.empty-state { text-align:center; padding:48px 20px; color:var(--text3); }
.empty-state .empty-icon { font-size:40px; margin-bottom:12px; }
.empty-state p { font-size:14px; font-weight:500; }

/* ── HEADER ACTIONS GROUP ── */
.header-actions { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }

/* ── RESPONSIVE ── */
@media(max-width:1024px) {
  .stats-grid { grid-template-columns:repeat(2,1fr); }
  .two-col { grid-template-columns:1fr; }
}
@media(max-width:640px) {
  .topbar { padding:0 16px; }
  .topbar .date-chip { display:none; }
  .main { padding:16px; }
  .nav-tabs { padding:0 12px; }
  .nav-tab { padding:12px 14px; font-size:12px; }
  .stats-grid { grid-template-columns:repeat(2,1fr); gap:10px; }
  .stat-value { font-size:32px; }
  .page-title { font-size:20px; }
  .checklist-top { flex-direction:column; }
  .inspector-row input { width:100%; }
  .inspector-row { width:100%; }
  .sticky-bar { padding:10px 16px; }
  .modal-body { padding:16px; }
  .modal-header, .modal-footer { padding:14px 16px; }
  #toast { left:16px; right:16px; bottom:16px; min-width:unset; }
  .page-header { flex-direction:column; }
  .page-header .btn { width:100%; justify-content:center; }
  .header-actions { width:100%; }
  .header-actions .btn { flex:1; justify-content:center; }
}
@media(max-width:400px) {
  .stats-grid { grid-template-columns:1fr; }
}
</style>
</head>
<body>

<header class="topbar">
  <div class="logo">
    <div class="logo-icon">⬡</div>
    Smart Parking IoT Checker
  </div>
  <div class="topbar-right">
    <div class="clock-chip">
      <div class="live-dot"></div>
      <span id="clock">--:--:--</span>
    </div>
    <span class="date-chip" id="currentDate">--</span>
  </div>
</header>

<div class="nav-wrap">
  <nav class="nav-tabs">
    <div class="nav-tab active" onclick="switchTab('dashboard')"><span class="tab-icon">📊</span>Dashboard</div>
    <div class="nav-tab" onclick="switchTab('checklist')"><span class="tab-icon">📋</span>Form Checklist</div>
    <div class="nav-tab" onclick="switchTab('tabel')"><span class="tab-icon">🗂</span>Tabel Status</div>
    <div class="nav-tab" onclick="switchTab('kelola')"><span class="tab-icon">⚙️</span>Kelola</div>
  </nav>
</div>

<div class="main">

  <!-- ═══ DASHBOARD ═══ -->
  <div id="tab-dashboard" class="section active">
    <div class="page-header">
      <div>
        <div class="page-title">System Dashboard</div>
        <div class="page-subtitle">Monitoring kondisi perangkat IoT secara real-time</div>
      </div>
      <button class="btn btn-outline btn-sm" onclick="loadDashboard()">↻ Refresh</button>
    </div>

    <div class="info-strip">
      <div class="info-chip">🕐 Update: <span class="cv" id="infoTime">—</span></div>
      <div class="info-chip ok-chip">✅ OK: <span class="cv" id="infoOk">—</span></div>
      <div class="info-chip rusak-chip">❌ Rusak: <span class="cv" id="infoRusak">—</span></div>
      <div class="info-chip warn-chip">⚠️ Perlu Periksa: <span class="cv" id="infoPeriksa">—</span></div>
      <div class="info-chip">📊 Health: <span class="cv" id="infoHealth">—</span></div>
    </div>

    <div id="alertBanner"></div>

    <div class="stats-grid">
      <div class="stat-card total">
        <div class="stat-top">
          <div class="stat-label">Total Komponen</div>
          <div class="stat-icon">🔧</div>
        </div>
        <div class="stat-value" id="stat-total">—</div>
        <div class="stat-desc">Seluruh perangkat IoT</div>
      </div>
      <div class="stat-card ok">
        <div class="stat-top">
          <div class="stat-label">Berfungsi Baik</div>
          <div class="stat-icon">✅</div>
        </div>
        <div class="stat-value" id="stat-ok">—</div>
        <div class="stat-desc">Status OK</div>
        <div class="progress-bar-wrap"><div class="progress-bar" id="progress-ok" style="width:0%"></div></div>
      </div>
      <div class="stat-card rusak">
        <div class="stat-top">
          <div class="stat-label">Rusak</div>
          <div class="stat-icon">❌</div>
        </div>
        <div class="stat-value" id="stat-rusak">—</div>
        <div class="stat-desc">Perlu penggantian</div>
      </div>
      <div class="stat-card periksa">
        <div class="stat-top">
          <div class="stat-label">Perlu Diperiksa</div>
          <div class="stat-icon">⚠️</div>
        </div>
        <div class="stat-value" id="stat-periksa">—</div>
        <div class="stat-desc">Belum diverifikasi</div>
      </div>
    </div>

    <div class="two-col">
      <div class="panel-card">
        <div class="panel-header">
          <span class="panel-title">Status Komponen</span>
          <button class="btn btn-outline btn-sm" onclick="switchTab('tabel')">Lihat Semua →</button>
        </div>
        <div class="table-wrap" id="comp-overview"><div class="loader"><div class="spinner"></div>Memuat...</div></div>
      </div>
      <div class="panel-card">
        <div class="panel-header"><span class="panel-title">Aktivitas Terbaru</span></div>
        <div class="panel-body" id="activity-feed"><div class="loader"><div class="spinner"></div>Memuat...</div></div>
      </div>
    </div>
  </div>

  <!-- ═══ CHECKLIST ═══ -->
  <div id="tab-checklist" class="section">
    <div class="checklist-top">
      <div>
        <div class="page-title">Form Checklist</div>
        <div class="info-strip" style="margin-top:10px;margin-bottom:0">
          <div class="info-chip warn-chip">⚠️ Default: <span class="cv">Perlu Diperiksa</span></div>
          <div class="info-chip">📋 Pilih status → klik <span class="cv">Simpan</span></div>
        </div>
      </div>
      <div class="inspector-row">
        <label>Petugas:</label>
        <input type="text" id="inspectorName" value="Admin">
      </div>
    </div>
    <div id="checklist-content"><div class="loader"><div class="spinner"></div>Memuat komponen...</div></div>
  </div>

  <!-- ═══ TABEL STATUS ═══ -->
  <div id="tab-tabel" class="section">
    <div class="page-header">
      <div>
        <div class="page-title">Tabel Status</div>
        <div class="page-subtitle">Status terkini tiap komponen</div>
      </div>
      <div class="header-actions">
        <button class="btn btn-outline btn-sm" onclick="loadAll()">↻ Refresh</button>
        <button class="btn btn-pdf btn-sm" onclick="exportPDF()" id="btnExportPdf">
          📄 Export PDF
        </button>
      </div>
    </div>
    <div class="panel-full" style="margin-top:16px">
      <div class="table-wrap" id="tabel-content"><div class="loader"><div class="spinner"></div>Memuat data...</div></div>
    </div>
  </div>

  <!-- ═══ KELOLA KOMPONEN ═══ -->
  <div id="tab-kelola" class="section">
    <div class="page-header">
      <div>
        <div class="page-title">Kelola Komponen</div>
        <div class="page-subtitle">Tambah, edit, atau hapus perangkat IoT</div>
      </div>
      <button class="btn btn-primary" onclick="openAddModal()">➕ Tambah Komponen</button>
    </div>
    <div class="panel-full" style="margin-top:16px">
      <div class="table-wrap" id="kelola-content"><div class="loader"><div class="spinner"></div>Memuat...</div></div>
    </div>
  </div>

</div>

<!-- Sticky Bar -->
<div class="sticky-bar" id="stickyBar" style="display:none">
  <div class="sticky-info"><span id="checkedCount">0</span> dari <span id="totalCount">0</span> komponen diisi</div>
  <div class="sticky-actions">
    <button class="btn btn-outline btn-sm" onclick="resetChecklist()">↺ Reset</button>
    <button class="btn btn-primary btn-sm" onclick="submitAll()">💾 Simpan Semua</button>
  </div>
</div>

<!-- Modal: History -->
<div class="modal-overlay" id="historyModal">
  <div class="modal wide">
    <div class="modal-header">
      <span class="modal-title" id="modalTitle">Riwayat</span>
      <button class="modal-close" onclick="closeModal('historyModal')">✕</button>
    </div>
    <div class="modal-body" id="modalBody"></div>
  </div>
</div>

<!-- Modal: Tambah Komponen -->
<div class="modal-overlay" id="addModal">
  <div class="modal wide">
    <div class="modal-header">
      <span class="modal-title">Tambah Komponen Baru</span>
      <button class="modal-close" onclick="closeModal('addModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="alert-banner info" style="margin-bottom:16px">
        <span class="alert-icon">ℹ️</span>
        <div class="alert-text">
          <strong>Status Default: Perlu Diperiksa</strong>
          <span>Komponen baru akan masuk dengan status "Perlu Diperiksa".</span>
        </div>
      </div>
      <div class="form-group">
        <label>Kategori Komponen</label>
        <select id="addKategori" onchange="updatePinFields()">
          <option value="">-- Pilih Kategori --</option>
          <option value="Ultrasonic Sensor">Ultrasonic Sensor (HC-SR04)</option>
          <option value="Servo">Servo Motor</option>
          <option value="LCD I2C">LCD I2C</option>
          <option value="DHT11/DHT22">DHT11 / DHT22 (Suhu &amp; Kelembaban)</option>
          <option value="PIR Sensor">PIR Sensor (Gerak)</option>
          <option value="Relay">Relay Module</option>
          <option value="Stepper Motor">Stepper Motor</option>
          <option value="OLED Display">OLED Display (I2C)</option>
          <option value="Buzzer">Buzzer</option>
          <option value="LED">LED</option>
          <option value="Lainnya">Lainnya / Custom</option>
        </select>
      </div>
      <div class="form-group">
        <label>Nama / Label Komponen</label>
        <input type="text" id="addNama" placeholder="Contoh: S7, Motor1, Relay-Pintu...">
      </div>
      <div id="pinFields"></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline btn-sm" onclick="closeModal('addModal')">Batal</button>
      <button class="btn btn-success btn-sm" onclick="submitAddKomponen()">✓ Tambahkan</button>
    </div>
  </div>
</div>

<!-- Modal: Edit Komponen -->
<div class="modal-overlay" id="editModal">
  <div class="modal wide">
    <div class="modal-header">
      <span class="modal-title">Edit Komponen</span>
      <button class="modal-close" onclick="closeModal('editModal')">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="editId">
      <div class="form-group">
        <label>Kategori</label>
        <select id="editKategori" onchange="updateEditPinFields()">
          <option value="Ultrasonic Sensor">Ultrasonic Sensor</option>
          <option value="Servo">Servo Motor</option>
          <option value="LCD I2C">LCD I2C</option>
          <option value="DHT11/DHT22">DHT11 / DHT22</option>
          <option value="PIR Sensor">PIR Sensor</option>
          <option value="Relay">Relay</option>
          <option value="Stepper Motor">Stepper Motor</option>
          <option value="OLED Display">OLED Display</option>
          <option value="Buzzer">Buzzer</option>
          <option value="LED">LED</option>
          <option value="Lainnya">Lainnya</option>
        </select>
      </div>
      <div class="form-group">
        <label>Nama / Label</label>
        <input type="text" id="editNama">
      </div>
      <div id="editPinFields"></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline btn-sm" onclick="closeModal('editModal')">Batal</button>
      <button class="btn btn-primary btn-sm" onclick="submitEdit()">💾 Simpan</button>
    </div>
  </div>
</div>

<!-- Modal: Hapus -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Hapus Komponen</span>
      <button class="modal-close" onclick="closeModal('deleteModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="alert-banner danger">
        <span class="alert-icon">⚠️</span>
        <div class="alert-text">
          <strong>Konfirmasi Hapus Permanen</strong>
          <span id="deleteConfirmText">Apakah Anda yakin ingin menghapus komponen ini?</span>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline btn-sm" onclick="closeModal('deleteModal')">Batal</button>
      <button class="btn btn-danger btn-sm" onclick="confirmDelete()">🗑 Hapus Permanen</button>
    </div>
  </div>
</div>

<div id="toast">
  <span class="toast-icon" id="toastIcon">✓</span>
  <span class="toast-msg" id="toastMsg"></span>
</div>

<script>
let allComponents = [];
let checklistState = {};
let deleteTargetId = null;

document.addEventListener('DOMContentLoaded', () => {
  updateClock();
  setInterval(updateClock, 1000);
  loadDashboard();
});

function updateClock() {
  const now = new Date();
  document.getElementById('clock').textContent = now.toLocaleTimeString('id-ID');
  document.getElementById('currentDate').textContent = now.toLocaleDateString('id-ID', { weekday:'short', day:'numeric', month:'short', year:'numeric' });
}

function switchTab(tab) {
  document.querySelectorAll('.nav-tab').forEach(el => {
    el.classList.toggle('active', el.getAttribute('onclick').includes("'"+tab+"'"));
  });
  document.querySelectorAll('.section').forEach(el => el.classList.remove('active'));
  document.getElementById('tab-'+tab).classList.add('active');
  document.getElementById('stickyBar').style.display = tab === 'checklist' ? 'flex' : 'none';
  if (tab === 'checklist') loadChecklist();
  if (tab === 'tabel')     loadAll();
  if (tab === 'dashboard') loadDashboard();
  if (tab === 'kelola')    loadKelola();
}

async function api(params) {
  const url = 'api.php?' + new URLSearchParams(params);
  const res = await fetch(url);
  return res.json();
}

// ─── Dashboard ───
async function loadDashboard() {
  try {
    const [sd, kd] = await Promise.all([api({action:'get_stats'}), api({action:'get_komponen'})]);
    if (sd.success) {
      const s = sd.stats;
      document.getElementById('stat-total').textContent   = s.total;
      document.getElementById('stat-ok').textContent      = s.ok_count;
      document.getElementById('stat-rusak').textContent   = s.rusak_count;
      document.getElementById('stat-periksa').textContent = s.periksa_count;
      const pct = s.total > 0 ? Math.round(s.ok_count / s.total * 100) : 0;
      document.getElementById('progress-ok').style.width  = pct + '%';
      document.getElementById('infoTime').textContent    = new Date().toLocaleTimeString('id-ID');
      document.getElementById('infoOk').textContent      = s.ok_count + ' unit';
      document.getElementById('infoRusak').textContent   = s.rusak_count + ' unit';
      document.getElementById('infoPeriksa').textContent = s.periksa_count + ' unit';
      document.getElementById('infoHealth').textContent  = pct + '% Normal';

      const b = document.getElementById('alertBanner');
      if (parseInt(s.rusak_count) > 0) {
        b.innerHTML = `<div class="alert-banner danger">
          <span class="alert-icon">🚨</span>
          <div class="alert-text"><strong>${s.rusak_count} Komponen Rusak</strong><span>Segera lakukan pengecekan dan penggantian komponen yang rusak.</span></div>
          <button class="btn btn-outline btn-sm" onclick="switchTab('checklist')" style="border-color:var(--red);color:var(--red);background:var(--red-bg);flex-shrink:0">Cek Sekarang</button>
        </div>`;
      } else if (parseInt(s.periksa_count) > 0) {
        b.innerHTML = `<div class="alert-banner warn">
          <span class="alert-icon">⚠️</span>
          <div class="alert-text"><strong>${s.periksa_count} Komponen Belum Diperiksa</strong><span>Lakukan pemeriksaan rutin untuk memastikan semua perangkat berfungsi normal.</span></div>
          <button class="btn btn-outline btn-sm" onclick="switchTab('checklist')" style="flex-shrink:0">Mulai Checklist</button>
        </div>`;
      } else {
        b.innerHTML = `<div class="alert-banner info">
          <span class="alert-icon">✅</span>
          <div class="alert-text"><strong>Semua Komponen Berfungsi Normal</strong><span>Sistem IoT dalam kondisi baik. Lakukan pengecekan berkala untuk performa optimal.</span></div>
        </div>`;
      }
      renderActivity(sd.activity);
    }
    if (kd.success) { allComponents = kd.data; renderOverview(kd.data); }
  } catch(e) {
    document.getElementById('infoTime').textContent = 'Error — cek koneksi PHP & MySQL';
  }
}

function renderOverview(comps) {
  if (!comps.length) {
    document.getElementById('comp-overview').innerHTML = '<div class="empty-state"><div class="empty-icon">📭</div><p>Belum ada komponen</p></div>';
    return;
  }
  let html = '<table class="data-table"><thead><tr><th>Komponen</th><th>Kategori</th><th>Pin</th><th>Status</th></tr></thead><tbody>';
  comps.forEach(c => {
    html += `<tr><td><span class="komponen-name">${escHtml(c.nama)}</span></td><td>${getKatBadge(c.kategori)}</td><td>${getPinDisplay(c)}</td><td>${getBadge(c.status)}</td></tr>`;
  });
  html += '</tbody></table>';
  document.getElementById('comp-overview').innerHTML = html;
}

function renderActivity(items) {
  if (!items || !items.length) {
    document.getElementById('activity-feed').innerHTML = '<div class="empty-state"><div class="empty-icon">📭</div><p>Belum ada aktivitas</p></div>';
    return;
  }
  let html = '';
  items.forEach(item => {
    const c = item.status === 'OK' ? 'var(--green)' : item.status === 'RUSAK' ? 'var(--red)' : 'var(--yellow)';
    const t = new Date(item.dicek_pada).toLocaleString('id-ID', { day:'numeric', month:'short', hour:'2-digit', minute:'2-digit' });
    html += `<div class="activity-item">
      <div class="activity-dot" style="background:${c}"></div>
      <div class="activity-info">
        <div class="activity-name">${escHtml(item.kategori)} ${escHtml(item.nama)}</div>
        <div class="activity-meta">${escHtml(item.dicek_oleh)} · ${getBadgeText(item.status)}</div>
      </div>
      <div class="activity-time">${t}</div>
    </div>`;
  });
  document.getElementById('activity-feed').innerHTML = html;
}

// ─── Checklist ───
async function loadChecklist() {
  if (!allComponents.length) {
    const d = await api({action:'get_komponen'});
    if (d.success) allComponents = d.data;
  }
  const grouped = {};
  allComponents.forEach(c => {
    if (!grouped[c.kategori]) grouped[c.kategori] = [];
    grouped[c.kategori].push(c);
  });
  allComponents.forEach(c => {
    if (!checklistState[c.id]) checklistState[c.id] = { status: c.status || 'PERLU_PERIKSA', catatan: c.catatan || '' };
  });

  const catClass = k => k === 'Servo' ? 'servo' : k === 'LCD I2C' ? 'lcd' : k === 'Ultrasonic Sensor' ? 'sensor' : 'custom';
  let html = '';
  for (const [kat, items] of Object.entries(grouped)) {
    const cc = catClass(kat);
    html += `<div class="cat-section">
      <div class="cat-header ${cc}">
        <span class="cat-label">⬡ ${escHtml(kat)}</span>
        <span class="cat-count">${items.length} unit</span>
      </div>
      <div class="cat-body">`;
    items.forEach(c => {
      const cur = checklistState[c.id] || { status: c.status || 'PERLU_PERIKSA', catatan: c.catatan || '' };
      html += `<div class="checklist-row" id="crow-${c.id}">
        <div class="cr-inner">
          <div class="cr-info">
            <div class="cr-name">${escHtml(c.nama)}</div>
            <div class="cr-pins">${getPinDisplay(c)}</div>
          </div>
          <div class="cr-status">
            <div class="cr-status-label">Status</div>
            <div class="status-buttons">
              <button class="status-btn ok-btn ${cur.status==='OK'?'selected':''}" onclick="setStatus(${c.id},'OK',this)">✓ OK</button>
              <button class="status-btn rusak-btn ${cur.status==='RUSAK'?'selected':''}" onclick="setStatus(${c.id},'RUSAK',this)">✕ Rusak</button>
              <button class="status-btn periksa-btn ${cur.status==='PERLU_PERIKSA'?'selected':''}" onclick="setStatus(${c.id},'PERLU_PERIKSA',this)">? Periksa</button>
            </div>
          </div>
          <div class="cr-note">
            <div class="cr-note-label">Catatan</div>
            <textarea placeholder="Catatan pemeriksaan..." onchange="setNote(${c.id},this.value)">${escHtml(cur.catatan)}</textarea>
          </div>
          <div class="cr-action">
            <button class="save-btn" onclick="saveSingle(${c.id})">Simpan</button>
          </div>
        </div>
      </div>`;
    });
    html += '</div></div>';
  }

  if (!html) html = '<div class="empty-state"><div class="empty-icon">📭</div><p>Tidak ada komponen. Tambah dulu di tab Kelola.</p></div>';
  document.getElementById('checklist-content').innerHTML = html;
  updateStickyCount();
}

function setStatus(id, status, btn) {
  checklistState[id] = checklistState[id] || {};
  checklistState[id].status = status;
  document.getElementById('crow-'+id).querySelectorAll('.status-btn').forEach(b => b.classList.remove('selected'));
  btn.classList.add('selected');
  updateStickyCount();
}
function setNote(id, val) { checklistState[id] = checklistState[id] || {}; checklistState[id].catatan = val; }
function updateStickyCount() {
  document.getElementById('checkedCount').textContent = Object.keys(checklistState).length;
  document.getElementById('totalCount').textContent   = allComponents.length;
}

async function saveSingle(id) {
  const s = checklistState[id];
  if (!s) { showToast('Pilih status dahulu', 'error'); return; }
  const inspector = document.getElementById('inspectorName').value || 'Admin';
  const form = new FormData();
  form.append('action', 'submit_checklist');
  form.append('komponen_id', id);
  form.append('status', s.status || 'PERLU_PERIKSA');
  form.append('catatan', s.catatan || '');
  form.append('dicek_oleh', inspector);
  const res = await fetch('api.php', {method:'POST', body:form});
  const data = await res.json();
  if (data.success) {
    showToast('✓ Disimpan!', 'success');
    const row = document.getElementById('crow-'+id);
    row.style.background = 'var(--green-bg)';
    setTimeout(() => row.style.background = '', 2000);
  } else {
    showToast('Gagal: ' + data.message, 'error');
  }
}

async function submitAll() {
  const inspector = document.getElementById('inspectorName').value || 'Admin';
  const checks = Object.entries(checklistState).map(([id, s]) => ({
    komponen_id: parseInt(id), status: s.status || 'PERLU_PERIKSA', catatan: s.catatan || ''
  }));
  if (!checks.length) { showToast('Tidak ada data', 'error'); return; }
  const res = await fetch('api.php?action=bulk_submit', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({dicek_oleh: inspector, checks})
  });
  const data = await res.json();
  if (data.success) {
    showToast('✓ ' + data.message, 'success');
    setTimeout(() => { loadDashboard(); switchTab('dashboard'); }, 1500);
  } else showToast('Error: ' + data.message, 'error');
}

function resetChecklist() {
  checklistState = {};
  allComponents.forEach(c => { checklistState[c.id] = { status: c.status || 'PERLU_PERIKSA', catatan: c.catatan || '' }; });
  loadChecklist();
  showToast('Form direset ke status terakhir dari DB', 'success');
}

// ─── Tabel ───
async function loadAll() {
  document.getElementById('tabel-content').innerHTML = '<div class="loader"><div class="spinner"></div>Memuat data...</div>';
  const data = await api({action:'get_komponen'});
  if (!data.success) return;
  allComponents = data.data;
  if (!data.data.length) {
    document.getElementById('tabel-content').innerHTML = '<div class="empty-state"><div class="empty-icon">📭</div><p>Belum ada komponen terdaftar.</p></div>';
    return;
  }
  let html = '<table class="data-table"><thead><tr><th>#</th><th>Kategori</th><th>Nama</th><th>Pin Konfigurasi</th><th>Status</th><th>Catatan</th><th>Petugas</th><th>Waktu Cek</th><th>Aksi</th></tr></thead><tbody>';
  data.data.forEach((c, i) => {
    const t = c.dicek_pada ? new Date(c.dicek_pada).toLocaleString('id-ID') : '—';
    html += `<tr>
      <td style="color:var(--text3);font-family:var(--mono);font-size:11px">${String(i+1).padStart(2,'0')}</td>
      <td>${getKatBadge(c.kategori)}</td>
      <td><span class="komponen-name">${escHtml(c.nama)}</span></td>
      <td>${getPinDisplay(c)}</td>
      <td>${getBadge(c.status)}</td>
      <td style="color:var(--text2);font-size:13px;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${escHtml(c.catatan||'—')}</td>
      <td style="font-size:13px;color:var(--text2)">${escHtml(c.dicek_oleh||'—')}</td>
      <td style="font-family:var(--mono);font-size:11px;color:var(--text3);white-space:nowrap">${t}</td>
      <td><span class="action-link" onclick="showHistory(${c.id},'${escAttr(c.kategori+' '+c.nama)}')">📋 Riwayat</span></td>
    </tr>`;
  });
  html += '</tbody></table>';
  document.getElementById('tabel-content').innerHTML = html;
}

// ─── EXPORT PDF ───
async function exportPDF() {
  if (!allComponents.length) {
    showToast('Tidak ada data untuk di-export', 'error');
    return;
  }

  const btn = document.getElementById('btnExportPdf');
  btn.disabled = true;
  btn.textContent = '⏳ Membuat PDF...';

  try {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });

    const now = new Date();
    const dateStr = now.toLocaleDateString('id-ID', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
    const timeStr = now.toLocaleTimeString('id-ID');
    const fileName = `Laporan_IoT_${now.getFullYear()}${String(now.getMonth()+1).padStart(2,'0')}${String(now.getDate()).padStart(2,'0')}_${String(now.getHours()).padStart(2,'0')}${String(now.getMinutes()).padStart(2,'0')}.pdf`;

    // ── Hitung statistik ──
    const total   = allComponents.length;
    const okCount = allComponents.filter(c => c.status === 'OK').length;
    const rusakCount = allComponents.filter(c => c.status === 'RUSAK').length;
    const periksaCount = allComponents.filter(c => !c.status || c.status === 'PERLU_PERIKSA').length;
    const healthPct = total > 0 ? Math.round(okCount / total * 100) : 0;

    const pageW = doc.internal.pageSize.getWidth();
    const pageH = doc.internal.pageSize.getHeight();
    let y = 0;

    // ── Header bar biru ──
    doc.setFillColor(37, 99, 235);
    doc.rect(0, 0, pageW, 22, 'F');

    doc.setTextColor(255, 255, 255);
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(14);
    doc.text('Smart Parking IoT Equipment Checker', 14, 10);
    doc.setFontSize(9);
    doc.setFont('helvetica', 'normal');
    doc.text('Laporan Status Komponen', 14, 16);

    // Tanggal di kanan header
    doc.setFontSize(8);
    doc.text(dateStr + '  |  ' + timeStr, pageW - 14, 10, { align: 'right' });

    y = 30;

    // ── Kotak statistik ──
    const statBoxes = [
      { label: 'Total Komponen', value: String(total), color: [37, 99, 235] },
      { label: 'OK / Berfungsi',  value: String(okCount), color: [22, 163, 74] },
      { label: 'Rusak',           value: String(rusakCount), color: [220, 38, 38] },
      { label: 'Perlu Diperiksa', value: String(periksaCount), color: [217, 119, 6] },
      { label: 'Health Score',    value: healthPct + '%', color: [124, 58, 237] },
    ];

    const boxW = (pageW - 28 - (statBoxes.length - 1) * 4) / statBoxes.length;
    statBoxes.forEach((b, i) => {
      const x = 14 + i * (boxW + 4);
      // Background
      doc.setFillColor(248, 250, 252);
      doc.setDrawColor(221, 227, 239);
      doc.roundedRect(x, y, boxW, 18, 2, 2, 'FD');
      // Accent strip kiri
      doc.setFillColor(...b.color);
      doc.rect(x, y, 3, 18, 'F');
      // Nilai
      doc.setTextColor(...b.color);
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(16);
      doc.text(b.value, x + boxW / 2 + 1.5, y + 10, { align: 'center' });
      // Label
      doc.setTextColor(100, 116, 139);
      doc.setFont('helvetica', 'normal');
      doc.setFontSize(7);
      doc.text(b.label, x + boxW / 2 + 1.5, y + 15, { align: 'center' });
    });

    y += 24;

    // ── Judul tabel ──
    doc.setTextColor(30, 41, 59);
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(10);
    doc.text('Daftar Status Komponen', 14, y);
    y += 6;

    // ── Helper: pin display plain text ──
    function pinText(c) {
      const parts = [];
      if (c.pin_trig)  parts.push('TRIG:' + c.pin_trig);
      if (c.pin_echo)  parts.push('ECHO:' + c.pin_echo);
      if (c.pin_sda)   parts.push('SDA:' + c.pin_sda);
      if (c.pin_scl)   parts.push('SCL:' + c.pin_scl);
      if (c.pin_servo) parts.push('PIN:' + c.pin_servo);
      return parts.join(' / ') || '—';
    }
    function statusText(s) {
      if (!s || s === 'PERLU_PERIKSA') return 'Perlu Periksa';
      if (s === 'OK')    return 'OK';
      if (s === 'RUSAK') return 'Rusak';
      return s;
    }
    function statusColors(s) {
      if (s === 'OK')    return { fill: [240, 253, 244], text: [22, 163, 74] };
      if (s === 'RUSAK') return { fill: [254, 242, 242], text: [220, 38, 38] };
      return { fill: [255, 251, 235], text: [217, 119, 6] };
    }

    // ── Tabel data dengan autoTable ──
    const tableRows = allComponents.map((c, i) => [
      String(i + 1).padStart(2, '0'),
      c.kategori || '—',
      c.nama || '—',
      pinText(c),
      statusText(c.status),
      c.catatan || '—',
    //   c.dicek_oleh || '—',
      c.dicek_pada ? new Date(c.dicek_pada).toLocaleString('id-ID') : '—',
    ]);

    doc.autoTable({
      startY: y,
      head: [['#', 'Kategori', 'Nama', 'Pin Config', 'Status', 'Catatan', 'Waktu Cek']],
      body: tableRows,
      margin: { left: 14, right: 14 },
      styles: {
        font: 'helvetica',
        fontSize: 8,
        cellPadding: 3,
        lineColor: [221, 227, 239],
        lineWidth: 0.2,
        textColor: [30, 41, 59],
        valign: 'middle',
      },
      headStyles: {
        fillColor: [37, 99, 235],
        textColor: [255, 255, 255],
        fontStyle: 'bold',
        fontSize: 7.5,
        letterSpacing: 0.5,
      },
      alternateRowStyles: {
        fillColor: [248, 250, 252],
      },
      columnStyles: {
        0: { halign: 'center', cellWidth: 10 },
        1: { cellWidth: 32 },
        2: { cellWidth: 28, fontStyle: 'bold' },
        3: { cellWidth: 38, fontSize: 7 },
        4: { halign: 'center', cellWidth: 26 },
        5: { cellWidth: 40 },
        // 6: { cellWidth: 24 },
        6: { cellWidth: 36, fontSize: 7 },
      },
      // Warnai sel status sesuai kondisi
      didDrawCell(data) {
        if (data.section === 'body' && data.column.index === 4) {
          const rawStatus = allComponents[data.row.index]?.status;
          const { fill, text } = statusColors(rawStatus);
          // Gambar ulang background sel
          doc.setFillColor(...fill);
          doc.rect(data.cell.x, data.cell.y, data.cell.width, data.cell.height, 'F');
          // Tulis ulang teks dengan warna status
          doc.setTextColor(...text);
          doc.setFont('helvetica', 'bold');
          doc.setFontSize(8);
          doc.text(
            statusText(rawStatus),
            data.cell.x + data.cell.width / 2,
            data.cell.y + data.cell.height / 2 + 1,
            { align: 'center' }
          );
        }
      },
    });

    // ── Footer setiap halaman ──
    const totalPages = doc.internal.getNumberOfPages();
    for (let p = 1; p <= totalPages; p++) {
      doc.setPage(p);
      doc.setFillColor(248, 250, 252);
      doc.rect(0, pageH - 10, pageW, 10, 'F');
      doc.setDrawColor(221, 227, 239);
      doc.line(0, pageH - 10, pageW, pageH - 10);
      doc.setTextColor(148, 163, 184);
      doc.setFont('helvetica', 'normal');
      doc.setFontSize(7);
      doc.text('Smart Parking IoT Equipment Checker  |  Digenerate otomatis: ' + dateStr + ' ' + timeStr, 14, pageH - 3.5);
      doc.text('Halaman ' + p + ' / ' + totalPages, pageW - 14, pageH - 3.5, { align: 'right' });
    }

    doc.save(fileName);
    showToast('✓ PDF berhasil didownload!', 'success');

  } catch(err) {
    console.error(err);
    showToast('Gagal membuat PDF: ' + err.message, 'error');
  } finally {
    btn.disabled = false;
    btn.innerHTML = '📄 Export PDF';
  }
}

// ─── Kelola ───
async function loadKelola() {
  document.getElementById('kelola-content').innerHTML = '<div class="loader"><div class="spinner"></div>Memuat...</div>';
  const data = await api({action:'get_komponen'});
  if (!data.success) return;
  allComponents = data.data;
  if (!data.data.length) {
    document.getElementById('kelola-content').innerHTML = '<div class="empty-state"><div class="empty-icon">📭</div><p>Belum ada komponen. Klik "Tambah Komponen" untuk memulai.</p></div>';
    return;
  }
  let html = '<table class="data-table"><thead><tr><th>#</th><th>Kategori</th><th>Nama</th><th>Pin Konfigurasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>';
  data.data.forEach((c, i) => {
    html += `<tr>
      <td style="color:var(--text3);font-family:var(--mono);font-size:11px">${String(i+1).padStart(2,'0')}</td>
      <td>${getKatBadge(c.kategori)}</td>
      <td><span class="komponen-name">${escHtml(c.nama)}</span></td>
      <td>${getPinDisplay(c)}</td>
      <td>${getBadge(c.status)}</td>
      <td style="display:flex;gap:6px;flex-wrap:wrap">
        <span class="action-link" onclick="openEditModal(${c.id})">✏ Edit</span>
        <span class="action-link del" onclick="openDeleteModal(${c.id},'${escAttr(c.kategori+' '+c.nama)}')">🗑 Hapus</span>
      </td>
    </tr>`;
  });
  html += '</tbody></table>';
  document.getElementById('kelola-content').innerHTML = html;
}

// ─── Tambah Komponen ───
function openAddModal() {
  document.getElementById('addKategori').value = '';
  document.getElementById('addNama').value = '';
  document.getElementById('pinFields').innerHTML = '';
  document.getElementById('addModal').classList.add('show');
}

function buildPinFields(kat, pfx) {
  if (!kat) return '';
  const f = (id, label, ph) => `<div class="form-group"><label>${label}</label><input type="number" id="${pfx}_${id}" placeholder="${ph}" min="0" max="39"></div>`;
  if (kat === 'Ultrasonic Sensor')  return `<div class="pin-row">${f('pin_trig','Pin TRIG','mis. 4')}${f('pin_echo','Pin ECHO','mis. 34')}</div>`;
  if (kat === 'Servo')               return f('pin_servo','Pin Servo','mis. 13');
  if (kat === 'LCD I2C' || kat === 'OLED Display') return `<div class="pin-row">${f('pin_sda','Pin SDA (I2C)','mis. 23')}${f('pin_scl','Pin SCL (I2C)','mis. 27')}</div>`;
  if (['DHT11/DHT22','PIR Sensor','Buzzer','LED'].includes(kat)) return f('pin_servo','Pin Data','mis. 5');
  if (['Relay','Stepper Motor'].includes(kat)) return `<div class="pin-row">${f('pin_trig','Pin 1 / IN1','mis. 18')}${f('pin_echo','Pin 2 / IN2','mis. 19')}</div>`;
  return `<p style="font-family:var(--mono);font-size:11px;color:var(--text3);margin-bottom:10px;letter-spacing:1px">KONFIGURASI PIN (isi yang relevan)</p>
    <div class="pin-row">${f('pin_trig','Pin 1 / TRIG','—')}${f('pin_echo','Pin 2 / ECHO','—')}</div>
    <div class="pin-row">${f('pin_sda','Pin SDA','—')}${f('pin_scl','Pin SCL','—')}</div>
    ${f('pin_servo','Pin Servo / Data','—')}`;
}

function updatePinFields()     { document.getElementById('pinFields').innerHTML     = buildPinFields(document.getElementById('addKategori').value, 'add'); }
function updateEditPinFields() { document.getElementById('editPinFields').innerHTML = buildPinFields(document.getElementById('editKategori').value, 'edit'); }

async function submitAddKomponen() {
  const kat  = document.getElementById('addKategori').value;
  const nama = document.getElementById('addNama').value.trim();
  if (!kat)  { showToast('Pilih kategori dahulu', 'error'); return; }
  if (!nama) { showToast('Nama komponen wajib diisi', 'error'); return; }
  const gv = id => { const el = document.getElementById('add_'+id); return el ? (el.value || '') : ''; };
  const form = new FormData();
  form.append('action', 'add_komponen');
  form.append('kategori', kat);
  form.append('nama', nama);
  form.append('pin_trig',  gv('pin_trig'));
  form.append('pin_echo',  gv('pin_echo'));
  form.append('pin_sda',   gv('pin_sda'));
  form.append('pin_scl',   gv('pin_scl'));
  form.append('pin_servo', gv('pin_servo'));
  const res = await fetch('api.php', {method:'POST', body:form});
  const data = await res.json();
  if (data.success) {
    showToast('✓ Komponen ditambahkan', 'success');
    closeModal('addModal');
    allComponents = [];
    loadKelola();
  } else showToast('Gagal: ' + data.message, 'error');
}

// ─── Edit Komponen ───
function openEditModal(id) {
  const c = allComponents.find(x => x.id == id);
  if (!c) return;
  document.getElementById('editId').value = id;
  document.getElementById('editKategori').value = c.kategori;
  document.getElementById('editNama').value = c.nama;
  document.getElementById('editPinFields').innerHTML = buildPinFields(c.kategori, 'edit');
  setTimeout(() => {
    const sv = (fid, val) => { const el = document.getElementById('edit_'+fid); if (el && val) el.value = val; };
    sv('pin_trig',  c.pin_trig);
    sv('pin_echo',  c.pin_echo);
    sv('pin_sda',   c.pin_sda);
    sv('pin_scl',   c.pin_scl);
    sv('pin_servo', c.pin_servo);
  }, 50);
  document.getElementById('editModal').classList.add('show');
}

async function submitEdit() {
  const id   = document.getElementById('editId').value;
  const kat  = document.getElementById('editKategori').value;
  const nama = document.getElementById('editNama').value.trim();
  if (!nama) { showToast('Nama wajib diisi', 'error'); return; }
  const gv = fid => { const el = document.getElementById('edit_'+fid); return el ? (el.value || '') : ''; };
  const form = new FormData();
  form.append('action', 'edit_komponen');
  form.append('id', id);
  form.append('kategori', kat);
  form.append('nama', nama);
  form.append('pin_trig',  gv('pin_trig'));
  form.append('pin_echo',  gv('pin_echo'));
  form.append('pin_sda',   gv('pin_sda'));
  form.append('pin_scl',   gv('pin_scl'));
  form.append('pin_servo', gv('pin_servo'));
  const res = await fetch('api.php', {method:'POST', body:form});
  const data = await res.json();
  if (data.success) {
    showToast('✓ Komponen diperbarui', 'success');
    closeModal('editModal');
    allComponents = [];
    loadKelola();
  } else showToast('Gagal: ' + data.message, 'error');
}

// ─── Delete ───
function openDeleteModal(id, name) {
  deleteTargetId = id;
  document.getElementById('deleteConfirmText').textContent = `Hapus "${name}"? Semua riwayat pemeriksaan juga akan terhapus permanen.`;
  document.getElementById('deleteModal').classList.add('show');
}
async function confirmDelete() {
  if (!deleteTargetId) return;
  const form = new FormData();
  form.append('action', 'delete_komponen');
  form.append('id', deleteTargetId);
  const res = await fetch('api.php', {method:'POST', body:form});
  const data = await res.json();
  if (data.success) {
    showToast('🗑 Komponen dihapus', 'success');
    closeModal('deleteModal');
    allComponents = [];
    loadKelola();
  } else showToast('Gagal: ' + data.message, 'error');
  deleteTargetId = null;
}

// ─── History ───
async function showHistory(id, name) {
  document.getElementById('modalTitle').textContent = 'Riwayat: ' + name;
  document.getElementById('modalBody').innerHTML = '<div class="loader"><div class="spinner"></div>Memuat...</div>';
  document.getElementById('historyModal').classList.add('show');
  const data = await api({action:'get_history', id});
  if (!data.success || !data.data.length) {
    document.getElementById('modalBody').innerHTML = '<div class="empty-state"><div class="empty-icon">📭</div><p>Belum ada riwayat pemeriksaan</p></div>';
    return;
  }
  let html = '<div class="table-wrap"><table class="data-table"><thead><tr><th>#</th><th>Status</th><th>Catatan</th><th>Petugas</th><th>Waktu</th></tr></thead><tbody>';
  data.data.forEach((h, i) => {
    html += `<tr>
      <td style="color:var(--text3);font-family:var(--mono);font-size:11px">${i+1}</td>
      <td>${getBadge(h.status)}</td>
      <td style="font-size:13px;color:var(--text2)">${escHtml(h.catatan||'—')}</td>
      <td style="font-size:13px">${escHtml(h.dicek_oleh)}</td>
      <td style="font-family:var(--mono);font-size:11px;color:var(--text3);white-space:nowrap">${new Date(h.dicek_pada).toLocaleString('id-ID')}</td>
    </tr>`;
  });
  html += '</tbody></table></div>';
  document.getElementById('modalBody').innerHTML = html;
}

// ─── Modals ───
function closeModal(id) { document.getElementById(id).classList.remove('show'); }
['historyModal','addModal','editModal','deleteModal'].forEach(id => {
  document.getElementById(id).addEventListener('click', e => {
    if (e.target === document.getElementById(id)) closeModal(id);
  });
});

// ─── Helpers ───
function escHtml(str) {
  return String(str||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function escAttr(str) {
  return String(str||'').replace(/'/g,"\\'");
}
function getPinDisplay(c) {
  let p = '';
  if (c.pin_trig)  p += `<span class="pin-tag">TRIG:${c.pin_trig}</span>`;
  if (c.pin_echo)  p += `<span class="pin-tag">ECHO:${c.pin_echo}</span>`;
  if (c.pin_sda)   p += `<span class="pin-tag">SDA:${c.pin_sda}</span>`;
  if (c.pin_scl)   p += `<span class="pin-tag">SCL:${c.pin_scl}</span>`;
  if (c.pin_servo) p += `<span class="pin-tag">PIN:${c.pin_servo}</span>`;
  return p || '<span style="color:var(--text4);font-size:12px">—</span>';
}
function getBadge(s) {
  if (!s || s === 'PERLU_PERIKSA') return '<span class="badge badge-periksa">Perlu Periksa</span>';
  if (s === 'OK')    return '<span class="badge badge-ok">OK</span>';
  if (s === 'RUSAK') return '<span class="badge badge-rusak">Rusak</span>';
  return `<span class="badge badge-periksa">${escHtml(s)}</span>`;
}
function getBadgeText(s) {
  if (!s || s === 'PERLU_PERIKSA') return '⚠ Perlu Diperiksa';
  if (s === 'OK')    return '✓ OK';
  if (s === 'RUSAK') return '✕ Rusak';
  return s;
}
function getKatBadge(k) {
  if (k === 'Ultrasonic Sensor') return `<span class="kategori-badge kat-sensor">Sensor</span>`;
  if (k === 'Servo')              return `<span class="kategori-badge kat-servo">Servo</span>`;
  if (k === 'LCD I2C')            return `<span class="kategori-badge kat-lcd">LCD I2C</span>`;
  return `<span class="kategori-badge kat-custom">${escHtml(k)}</span>`;
}
function showToast(msg, type = 'success') {
  const t = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  document.getElementById('toastIcon').textContent = type === 'success' ? '✓' : '✕';
  t.className = 'show ' + type;
  clearTimeout(window._tt);
  window._tt = setTimeout(() => { t.className = ''; }, 3200);
}
</script>
</body>
</html>