<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Rumah Sakit — RS Nusantara Medika Husada</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#F3F6F6;
    --surface:#FFFFFF;
    --sidebar:#0F4C5C;
    --sidebar-hover:#14647A;
    --primary:#0F4C5C;
    --primary-2:#14677A;
    --ink:#16262B;
    --muted:#66797F;
    --muted-2:#8A9AA0;
    --border:#E1E8E9;
    --accent:#DD8A1F;
    --accent-bg:#FBF0DF;
    --success:#25966B;
    --success-bg:#E4F5ED;
    --warning:#D69A1F;
    --warning-bg:#FBF1DD;
    --danger:#CF4B41;
    --danger-bg:#FAE7E5;
    --info:#2B6D9E;
    --info-bg:#E7F1F8;
    --shadow: 0 1px 2px rgba(15,76,92,0.06), 0 1px 1px rgba(15,76,92,0.04);
  }
  *{box-sizing:border-box;}
  html,body{margin:0;padding:0;}
  body{
    font-family:'IBM Plex Sans',-apple-system,sans-serif;
    background:var(--bg);
    color:var(--ink);
    -webkit-font-smoothing:antialiased;
  }
  .mono{font-family:'IBM Plex Mono',monospace;}
  .app{display:flex;min-height:100vh;}

  /* SIDEBAR */
  .sidebar{
    width:236px;flex-shrink:0;background:var(--sidebar);
    color:#fff;padding:22px 16px;display:flex;flex-direction:column;gap:22px;
  }
  .brand{display:flex;align-items:center;gap:10px;padding:0 8px;}
  .brand-mark{
    width:34px;height:34px;border-radius:8px;background:rgba(255,255,255,0.12);
    display:flex;align-items:center;justify-content:center;flex-shrink:0;
  }
  .brand-text{line-height:1.25;}
  .brand-text .name{font-weight:600;font-size:13.5px;letter-spacing:0.2px;}
  .brand-text .sub{font-size:10.5px;color:rgba(255,255,255,0.55);letter-spacing:0.4px;text-transform:uppercase;}

  .nav{display:flex;flex-direction:column;gap:2px;margin-top:6px;}
  .nav-label{font-size:10.5px;text-transform:uppercase;letter-spacing:0.6px;color:rgba(255,255,255,0.4);padding:10px 12px 6px;}
  .nav-item{
    display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;
    font-size:13.5px;color:rgba(255,255,255,0.78);cursor:pointer;
  }
  .nav-item svg{flex-shrink:0;opacity:0.85;}
  .nav-item:hover{background:rgba(255,255,255,0.07);}
  .nav-item.active{background:rgba(255,255,255,0.14);color:#fff;font-weight:500;}
  .nav-item.active svg{opacity:1;}

  .sidebar-footer{
    margin-top:auto;padding:12px;border-top:1px solid rgba(255,255,255,0.12);
    display:flex;align-items:center;gap:10px;
  }
  .avatar{
    width:32px;height:32px;border-radius:50%;background:var(--accent);
    display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:#4A2E05;
    flex-shrink:0;
  }
  .sidebar-footer .who{line-height:1.3;}
  .sidebar-footer .who .n{font-size:12.5px;font-weight:500;}
  .sidebar-footer .who .r{font-size:10.5px;color:rgba(255,255,255,0.5);}

  /* MAIN */
  .main{flex:1;min-width:0;padding:22px 28px 40px;}

  .topbar{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;gap:20px;flex-wrap:wrap;}
  .topbar h1{font-size:21px;font-weight:600;margin:0 0 4px;}
  .topbar .desc{font-size:13px;color:var(--muted);margin:0;}
  .topbar-right{display:flex;align-items:center;gap:12px;}
  .pulse-wrap{width:150px;height:34px;overflow:hidden;opacity:0.85;}
  .searchbox{
    display:flex;align-items:center;gap:8px;background:var(--surface);border:1px solid var(--border);
    border-radius:9px;padding:8px 12px;min-width:230px;box-shadow:var(--shadow);
  }
  .searchbox input{border:none;outline:none;font-size:13px;font-family:inherit;width:100%;background:transparent;color:var(--ink);}
  .searchbox svg{color:var(--muted-2);flex-shrink:0;}
  .date-chip{
    font-size:12px;color:var(--muted);background:var(--surface);border:1px solid var(--border);
    padding:8px 12px;border-radius:9px;box-shadow:var(--shadow);white-space:nowrap;
  }

  /* STAT CARDS */
  .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
  .stat-card{
    background:var(--surface);border:1px solid var(--border);border-radius:12px;
    padding:16px 18px;box-shadow:var(--shadow);position:relative;overflow:hidden;
  }
  .stat-card::before{content:"";position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--bar-color,var(--primary));}
  .stat-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
  .stat-label{font-size:12px;color:var(--muted);font-weight:500;}
  .stat-icon{
    width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;
    background:var(--icon-bg,var(--info-bg));color:var(--icon-color,var(--info));flex-shrink:0;
  }
  .stat-value{font-family:'IBM Plex Mono',monospace;font-size:26px;font-weight:600;letter-spacing:-0.5px;}
  .stat-sub{font-size:11.5px;color:var(--muted-2);margin-top:4px;}
  .stat-sub b{color:var(--success);font-weight:600;}
  .stat-sub b.down{color:var(--danger);}

  /* PANELS */
  .panels{display:grid;grid-template-columns:1.1fr 0.8fr;gap:14px;margin-bottom:14px;}
  .panel{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:18px 20px;box-shadow:var(--shadow);}
  .panel-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
  .panel-head h3{font-size:14px;font-weight:600;margin:0;}
  .panel-head .hint{font-size:11px;color:var(--muted-2);}
  .panel-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;}

  .legend{display:flex;flex-wrap:wrap;gap:12px;margin-top:12px;font-size:11.5px;color:var(--muted);}
  .legend span{display:flex;align-items:center;gap:5px;}
  .legend i{width:9px;height:9px;border-radius:2px;display:inline-block;}

  /* TABLE PANEL */
  .table-panel{background:var(--surface);border:1px solid var(--border);border-radius:12px;box-shadow:var(--shadow);overflow:hidden;}
  .table-head{
    display:flex;align-items:center;justify-content:space-between;padding:16px 20px;
    border-bottom:1px solid var(--border);flex-wrap:wrap;gap:10px;
  }
  .table-head h3{font-size:14px;font-weight:600;margin:0;}
  .table-head .hint{font-size:11px;color:var(--muted-2);margin-top:2px;}
  .controls{display:flex;gap:8px;flex-wrap:wrap;}
  .controls input[type=text]{
    font-family:inherit;font-size:12.5px;padding:7px 10px 7px 30px;border:1px solid var(--border);
    border-radius:8px;outline:none;width:190px;background:#fff url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="%2366797F" stroke-width="2"><circle cx="6" cy="6" r="5"/><line x1="10" y1="10" x2="13" y2="13"/></svg>') 9px center no-repeat;
  }
  .controls select{
    font-family:inherit;font-size:12.5px;padding:7px 10px;border:1px solid var(--border);
    border-radius:8px;outline:none;background:#fff;color:var(--ink);
  }
  table{width:100%;border-collapse:collapse;font-size:12.5px;}
  thead th{
    text-align:left;padding:10px 16px;font-size:10.8px;text-transform:uppercase;letter-spacing:0.4px;
    color:var(--muted-2);border-bottom:1px solid var(--border);background:#FAFBFB;font-weight:600;white-space:nowrap;
  }
  tbody td{padding:11px 16px;border-bottom:1px solid var(--border);vertical-align:middle;white-space:nowrap;}
  tbody tr:last-child td{border-bottom:none;}
  tbody tr:hover{background:#FAFCFC;}
  .pname{font-weight:500;}
  .psub{font-size:11px;color:var(--muted-2);}
  .badge{
    display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:20px;
    font-size:11px;font-weight:600;white-space:nowrap;
  }
  .badge::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor;}
  .badge.kritis{background:var(--danger-bg);color:var(--danger);}
  .badge.observasi{background:var(--warning-bg);color:var(--warning);}
  .badge.stabil{background:var(--success-bg);color:var(--success);}
  .badge.pemulihan{background:var(--info-bg);color:var(--info);}
  .dept-chip{
    font-size:11px;padding:3px 8px;border-radius:6px;background:#F1F4F5;color:var(--muted);border:1px solid var(--border);
  }
  .table-foot{
    display:flex;align-items:center;justify-content:space-between;padding:12px 20px;
    border-top:1px solid var(--border);font-size:12px;color:var(--muted);
  }
  .pager{display:flex;align-items:center;gap:6px;}
  .pager button{
    width:28px;height:28px;border-radius:7px;border:1px solid var(--border);background:#fff;
    display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--muted);
  }
  .pager button:disabled{opacity:0.35;cursor:default;}
  .pager button:not(:disabled):hover{background:#F3F6F6;}
  .pager .pnum{font-family:'IBM Plex Mono',monospace;font-size:12px;color:var(--ink);padding:0 6px;}

  @media (max-width: 1100px){
    .panels{grid-template-columns:1fr;}
    .stats{grid-template-columns:repeat(2,1fr);}
  }
  @media (max-width: 800px){
    .sidebar{display:none;}
    .main{padding:16px;}
  }

  /* ===== NAVIGASI ANTAR HALAMAN (VIEW) ===== */
  .view{display:none;}
  .view.active{display:block;}
  .nav-item{position:relative;}

  .view-header{margin-bottom:20px;}
  .view-header h1{font-size:21px;font-weight:600;margin:0 0 4px;}
  .view-header .desc{font-size:13px;color:var(--muted);margin:0;}

  /* ===== LOCK SCREEN DATA PASIEN ===== */
  .lock-screen{
    max-width:420px;margin:30px auto;background:var(--surface);border:1px solid var(--border);
    border-radius:14px;padding:32px 28px;text-align:center;box-shadow:var(--shadow);
  }
  .lock-icon{
    width:52px;height:52px;border-radius:50%;background:var(--danger-bg);color:var(--danger);
    display:flex;align-items:center;justify-content:center;margin:0 auto 16px;
  }
  .lock-screen h2{font-size:16px;margin:0 0 6px;}
  .lock-screen p{font-size:12.5px;color:var(--muted);margin:0 0 18px;line-height:1.5;}
  .lock-form{display:flex;flex-direction:column;gap:10px;}
  .lock-form input{
    padding:10px 12px;border:1px solid var(--border);border-radius:9px;font-size:13px;
    font-family:inherit;outline:none;text-align:center;
  }
  .lock-form input:focus{border-color:var(--primary-2);}
  .lock-btn{
    background:var(--primary);color:#fff;border:none;padding:10px 12px;border-radius:9px;
    font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;
  }
  .lock-btn:hover{background:var(--primary-2);}
  .lock-error{font-size:11.5px;color:var(--danger);min-height:14px;}
  .lock-hint{font-size:10.5px;color:var(--muted-2);margin-top:14px;}

  .content-toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;}
  .btn-outline{
    border:1px solid var(--border);background:#fff;color:var(--muted);font-size:12px;
    padding:7px 12px;border-radius:8px;cursor:pointer;display:flex;align-items:center;gap:6px;
    font-family:inherit;
  }
  .btn-outline:hover{background:#F3F6F6;}

  /* ===== RUANG & BED ===== */
  .bed-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:14px;}
  .bed-card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:16px 18px;box-shadow:var(--shadow);}
  .bed-card .bed-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;}
  .bed-card .bed-name{font-size:13.5px;font-weight:600;}
  .bed-card .bed-count{font-family:'IBM Plex Mono',monospace;font-size:12px;color:var(--muted);}
  .bar-track{height:8px;background:#EEF2F2;border-radius:5px;overflow:hidden;}
  .bar-fill{height:100%;border-radius:5px;transition:width .3s;}
  .bed-note{font-size:11px;color:var(--muted-2);margin-top:8px;}

  /* ===== PENGATURAN ===== */
  .settings-list{display:flex;flex-direction:column;}
  .settings-row{
    display:flex;justify-content:space-between;align-items:center;gap:12px;
    padding:12px 2px;border-bottom:1px solid var(--border);
  }
  .settings-row:last-child{border-bottom:none;}
  .settings-title{font-size:13px;font-weight:500;}
  .settings-sub{font-size:11.5px;color:var(--muted-2);margin-top:2px;}
  .settings-kv{display:flex;justify-content:space-between;font-size:12.5px;padding:9px 2px;border-bottom:1px solid var(--border);}
  .settings-kv:last-child{border-bottom:none;}
  .settings-kv .k{color:var(--muted);}
  .settings-kv .v{font-weight:500;font-family:'IBM Plex Mono',monospace;}

  .switch{position:relative;display:inline-block;width:38px;height:22px;flex-shrink:0;}
  .switch input{opacity:0;width:0;height:0;}
  .slider{
    position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;
    background:#D7DEDF;border-radius:22px;transition:.2s;
  }
  .slider::before{
    content:"";position:absolute;height:16px;width:16px;left:3px;bottom:3px;
    background:#fff;border-radius:50%;transition:.2s;
  }
  .switch input:checked + .slider{background:var(--primary-2);}
  .switch input:checked + .slider::before{transform:translateX(16px);}
</style>
</head>
<body>
<div class="app">

  <aside class="sidebar">
    <div class="brand">
      <div class="brand-mark">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.29 1.51 4.04 3 5.5l7 7Z"/></svg>
      </div>
      <div class="brand-text">
        <div class="name">RS Nusantara Medika</div>
        <div class="sub">Sistem Informasi</div>
      </div>
    </div>

    <nav class="nav" id="navMenu">
      <div class="nav-label">Menu Utama</div>
      <div class="nav-item" data-view="dashboard" onclick="gantiTampilan('dashboard')">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
        Dashboard
      </div>
      <div class="nav-item" data-view="pasien" onclick="gantiTampilan('pasien')">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Data Pasien
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="margin-left:auto;opacity:0.65;"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      </div>
      <div class="nav-item" data-view="rekam-medis" onclick="gantiTampilan('rekam-medis')">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 15h6"/><path d="M9 11h6"/></svg>
        Rekam Medis
      </div>
      <div class="nav-item" data-view="jadwal" onclick="gantiTampilan('jadwal')">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        Jadwal Dokter
      </div>
      <div class="nav-item" data-view="ruang" onclick="gantiTampilan('ruang')">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h20v16H2z"/><path d="M2 9h20M9 21V9"/></svg>
        Ruang &amp; Bed
      </div>

      <div class="nav-label">Laporan</div>
      <div class="nav-item" data-view="statistik" onclick="gantiTampilan('statistik')">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15l4-6 4 3 5-8"/></svg>
        Statistik
      </div>
      <div class="nav-item" data-view="pengaturan" onclick="gantiTampilan('pengaturan')">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        Pengaturan
      </div>
    </nav>

    <div class="sidebar-footer">
      <div class="avatar">MI</div>
      <div class="who">
        <div class="n">M. Ibrahim (Baim)</div>
        <div class="r">Admin Sistem Informasi</div>
      </div>
    </div>
  </aside>

  <main class="main">

  <div class="view active" id="view-dashboard">
    <div class="topbar">
      <div>
        <h1>Dashboard Rumah Sakit</h1>
        <p class="desc">Ringkasan data pasien dan operasional harian</p>
      </div>
      <div class="topbar-right">
        <div class="pulse-wrap">
          <svg viewBox="0 0 150 34" width="150" height="34">
            <polyline id="ecgLine" points="0,17 20,17 27,17 32,4 38,30 44,17 55,17 62,17 68,10 73,24 78,17 150,17"
              fill="none" stroke="#DD8A1F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              stroke-dasharray="220" stroke-dashoffset="220">
              <animate attributeName="stroke-dashoffset" from="220" to="0" dur="2.4s" repeatCount="indefinite"/>
            </polyline>
          </svg>
        </div>
        <div class="date-chip" id="todayDate">Senin, 13 Juli 2026</div>
      </div>
    </div>

    <section class="stats" id="statCards"></section>

    <section class="panels">
      <div class="panel">
        <div class="panel-head">
          <h3>Jumlah Pasien per Poli / Departemen</h3>
          <span class="hint">Total 50 pasien</span>
        </div>
        <div style="position:relative;height:230px;">
          <canvas id="deptChart" role="img" aria-label="Grafik batang jumlah pasien per departemen"></canvas>
        </div>
      </div>
      <div class="panel">
        <div class="panel-head">
          <h3>Distribusi Status Pasien</h3>
        </div>
        <div style="position:relative;height:190px;">
          <canvas id="statusChart" role="img" aria-label="Grafik donat distribusi status pasien"></canvas>
        </div>
        <div class="legend" id="statusLegend"></div>
      </div>
    </section>

    <section class="panels" style="grid-template-columns:1fr;">
      <div class="panel">
        <div class="panel-head">
          <h3>Tren Kunjungan Pasien — 7 Hari Terakhir</h3>
          <span class="hint">Berdasarkan tanggal masuk</span>
        </div>
        <div style="position:relative;height:170px;">
          <canvas id="trendChart" role="img" aria-label="Grafik area tren kunjungan pasien 7 hari terakhir"></canvas>
        </div>
      </div>
    </section>

    <section class="table-panel">
      <div class="table-head">
        <div>
          <h3>Daftar Pasien</h3>
          <div class="hint" id="tableCount">Menampilkan 50 dari 50 pasien</div>
        </div>
        <div class="controls">
          <input type="text" id="searchInput" placeholder="Cari nama pasien...">
          <select id="statusFilter">
            <option value="Semua">Semua Status</option>
            <option value="Kritis">Kritis</option>
            <option value="Observasi">Observasi</option>
            <option value="Stabil">Stabil</option>
            <option value="Pemulihan">Pemulihan</option>
          </select>
          <select id="deptFilter">
            <option value="Semua">Semua Departemen</option>
          </select>
        </div>
      </div>
      <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Pasien</th>
              <th>Usia / JK</th>
              <th>Diagnosis</th>
              <th>Departemen</th>
              <th>Ruangan</th>
              <th>Dokter Penanggung Jawab</th>
              <th>Status</th>
              <th>Tgl Masuk</th>
            </tr>
          </thead>
          <tbody id="tableBody"></tbody>
        </table>
      </div>
      <div class="table-foot">
        <span id="pageInfo">Halaman 1 dari 7</span>
        <div class="pager" id="pager"></div>
      </div>
    </section>

  </div>
  <!-- ===== akhir view-dashboard (tidak diubah) ===== -->

  <!-- ===== VIEW: DATA PASIEN (rahasia, terkunci password) ===== -->
  <div class="view" id="view-pasien">
    <div class="view-header">
      <h1>Data Pasien</h1>
      <p class="desc">Basis data lengkap 100 pasien aktif — termasuk NIK, alamat, dan kontak. Bersifat rahasia.</p>
    </div>

    <div class="lock-screen" id="lockScreenPasien">
      <div class="lock-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      </div>
      <h2>Akses Data Rahasia</h2>
      <p>Halaman ini memuat data identitas dan kontak pasien (NIK, alamat, No. HP). Masukkan kata sandi admin untuk membuka.</p>
      <div class="lock-form">
        <input type="password" id="inputPasswordPasien" placeholder="Kata sandi" onkeydown="if(event.key==='Enter') bukaKunciPasien()">
        <button class="lock-btn" onclick="bukaKunciPasien()">Buka Data Pasien</button>
        <div class="lock-error" id="pesanErrorPasien"></div>
      </div>
      <div class="lock-hint">Demo tugas kuliah — kata sandi contoh: <b>uniba2026</b></div>
    </div>

    <div id="kontenPasien" style="display:none;">
      <div class="content-toolbar">
        <span class="hint" id="tableCountPasien">Menampilkan 100 dari 100 pasien</span>
        <button class="btn-outline" onclick="kunciKembaliPasien()">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          Kunci Kembali
        </button>
      </div>
      <div class="table-panel">
        <div class="table-head">
          <div>
            <h3>Daftar Pasien Lengkap</h3>
            <div class="hint">NIK ditampilkan tersamar demi keamanan data</div>
          </div>
          <div class="controls">
            <input type="text" id="searchInputPasien" placeholder="Cari nama / diagnosis...">
            <select id="statusFilterPasien">
              <option value="Semua">Semua Status</option>
              <option value="Kritis">Kritis</option>
              <option value="Observasi">Observasi</option>
              <option value="Stabil">Stabil</option>
              <option value="Pemulihan">Pemulihan</option>
            </select>
            <select id="deptFilterPasien">
              <option value="Semua">Semua Departemen</option>
            </select>
          </div>
        </div>
        <div style="overflow-x:auto;">
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>No. RM</th>
                <th>NIK</th>
                <th>Nama Pasien</th>
                <th>Usia/JK</th>
                <th>Gol. Darah</th>
                <th>BB/TB</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Penjamin</th>
                <th>Diagnosis</th>
                <th>Departemen</th>
                <th>Ruangan</th>
                <th>Dokter</th>
                <th>Status</th>
                <th>Tgl Masuk</th>
              </tr>
            </thead>
            <tbody id="tableBodyPasien"></tbody>
          </table>
        </div>
        <div class="table-foot">
          <span id="pageInfoPasien">Halaman 1 dari 13</span>
          <div class="pager" id="pagerPasien"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== VIEW: REKAM MEDIS ===== -->
  <div class="view" id="view-rekam-medis">
    <div class="view-header">
      <h1>Rekam Medis</h1>
      <p class="desc">Riwayat kunjungan dan diagnosis pasien. Identitas lengkap ada di menu Data Pasien (terkunci).</p>
    </div>
    <div class="table-panel">
      <div class="table-head">
        <div>
          <h3>Riwayat Diagnosis</h3>
          <div class="hint" id="tableCountRekam">Menampilkan 100 dari 100 catatan</div>
        </div>
        <div class="controls">
          <input type="text" id="searchInputRekam" placeholder="Cari nama / diagnosis...">
        </div>
      </div>
      <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Pasien</th>
              <th>Diagnosis</th>
              <th>Departemen</th>
              <th>Dokter Penanggung Jawab</th>
              <th>Status</th>
              <th>Tgl Masuk</th>
            </tr>
          </thead>
          <tbody id="tableBodyRekam"></tbody>
        </table>
      </div>
      <div class="table-foot">
        <span id="pageInfoRekam">Halaman 1 dari 10</span>
        <div class="pager" id="pagerRekam"></div>
      </div>
    </div>
  </div>

  <!-- ===== VIEW: JADWAL DOKTER ===== -->
  <div class="view" id="view-jadwal">
    <div class="view-header">
      <h1>Jadwal Dokter</h1>
      <p class="desc">Jadwal praktik dan beban pasien aktif per dokter, dihitung otomatis dari data pasien.</p>
    </div>
    <div class="table-panel">
      <div class="table-head">
        <div>
          <h3>Dokter Praktik</h3>
          <div class="hint">Jumlah pasien aktif tersinkron dengan data pasien saat ini</div>
        </div>
      </div>
      <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>Dokter</th>
              <th>Spesialisasi</th>
              <th>Departemen Utama</th>
              <th>Jadwal Praktik</th>
              <th>Pasien Aktif</th>
            </tr>
          </thead>
          <tbody id="tableBodyJadwal"></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ===== VIEW: RUANG & BED ===== -->
  <div class="view" id="view-ruang">
    <div class="view-header">
      <h1>Ruang &amp; Bed</h1>
      <p class="desc">Okupansi ruangan per departemen, dihitung otomatis dari jumlah pasien aktif saat ini.</p>
    </div>
    <div class="bed-grid" id="bedGrid"></div>
  </div>

  <!-- ===== VIEW: STATISTIK ===== -->
  <div class="view" id="view-statistik">
    <div class="view-header">
      <h1>Statistik</h1>
      <p class="desc">Analisis tambahan dari 100 data pasien — jenis kelamin, golongan darah, diagnosis, dan penjamin.</p>
    </div>
    <section class="panels">
      <div class="panel">
        <div class="panel-head"><h3>Distribusi Jenis Kelamin</h3></div>
        <div style="position:relative;height:200px;"><canvas id="genderChart"></canvas></div>
      </div>
      <div class="panel">
        <div class="panel-head"><h3>Distribusi Golongan Darah</h3></div>
        <div style="position:relative;height:200px;"><canvas id="golDarahChart"></canvas></div>
      </div>
    </section>
    <section class="panels">
      <div class="panel">
        <div class="panel-head"><h3>5 Diagnosis Terbanyak</h3></div>
        <div style="position:relative;height:220px;"><canvas id="diagnosisChart"></canvas></div>
      </div>
      <div class="panel">
        <div class="panel-head"><h3>Distribusi Penjamin / Asuransi</h3></div>
        <div style="position:relative;height:220px;"><canvas id="penjaminChart"></canvas></div>
        <div class="legend" id="penjaminLegend"></div>
      </div>
    </section>
  </div>

  <!-- ===== VIEW: PENGATURAN ===== -->
  <div class="view" id="view-pengaturan">
    <div class="view-header">
      <h1>Pengaturan</h1>
      <p class="desc">Informasi sistem dan preferensi tampilan.</p>
    </div>
    <section class="panels">
      <div class="panel">
        <div class="panel-head"><h3>Informasi Sistem</h3></div>
        <div class="settings-list" id="infoSistemList"></div>
      </div>
      <div class="panel">
        <div class="panel-head"><h3>Preferensi</h3></div>
        <div class="settings-list">
          <div class="settings-row">
            <div>
              <div class="settings-title">Notifikasi Status Kritis</div>
              <div class="settings-sub">Kirim peringatan saat ada pasien berstatus kritis</div>
            </div>
            <label class="switch"><input type="checkbox" checked><span class="slider"></span></label>
          </div>
          <div class="settings-row">
            <div>
              <div class="settings-title">Mode Gelap</div>
              <div class="settings-sub">Tampilan latar gelap untuk dashboard</div>
            </div>
            <label class="switch"><input type="checkbox"><span class="slider"></span></label>
          </div>
          <div class="settings-row">
            <div>
              <div class="settings-title">Kunci Otomatis Data Pasien</div>
              <div class="settings-sub">Kunci ulang halaman Data Pasien setelah berpindah menu</div>
            </div>
            <label class="switch"><input type="checkbox" id="toggleAutoLock" checked onchange="AUTO_LOCK_PASIEN=this.checked"><span class="slider"></span></label>
          </div>
        </div>
      </div>
    </section>
  </div>

  </main>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
/* ================= DATA PASIEN (SUMBER: Excel RS Nusantara Medika Husada) ================= */
// Data asli 100 pasien aktif hasil impor dari file Excel yang diunggah pengguna.
// Setiap objek merepresentasikan satu baris data pasien lengkap dengan tanda vital.
const dataPasienSumber = [
{
"no": 1,
"noRM": "RM-174441",
"nik": "217190114441514",
"nama": "Hendra Kusuma",
"usia": 10,
"jenisKelamin": "L",
"golDarah": "B-",
"beratBadan": 38,
"tinggiBadan": 123,
"alamat": "Jl. Gajah Mada No. 72, Kec. Sei Beduk, Batam",
"telepon": "0853-2160-9423",
"penjamin": "Umum / Pribadi",
"diagnosis": "Campak",
"departemen": "Poli Anak",
"ruangan": "PA-02",
"dokter": "dr. Rina Marlina, Sp.JP",
"status": "Observasi",
"tanggalStr": "13 Jul 2026"
},
{
"no": 2,
"noRM": "RM-707314",
"nik": "2171791112601936",
"nama": "Indah Wibowo",
"usia": 79,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 64,
"tinggiBadan": 152,
"alamat": "Jl. Letjend Suprapto No. 41, Kec. Batam Kota, Batam",
"telepon": "0817-8811-9238",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Demam Tifoid",
"departemen": "Poli Umum",
"ruangan": "PU-04",
"dokter": "dr. Rina Marlina, Sp.JP",
"status": "Observasi",
"tanggalStr": "13 Jul 2026"
},
{
"no": 3,
"noRM": "RM-433632",
"nik": "217170227823492",
"nama": "Oktavia Handayani",
"usia": 47,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 61,
"tinggiBadan": 153,
"alamat": "Jl. Letjend Suprapto No. 152, Kec. Nongsa, Batam",
"telepon": "0874-1606-3068",
"penjamin": "Allianz",
"diagnosis": "Tifoid",
"departemen": "Rawat Inap",
"ruangan": "RI-13",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Stabil",
"tanggalStr": "13 Jul 2026"
},
{
"no": 4,
"noRM": "RM-749641",
"nik": "2171812010542035",
"nama": "Zainal Firmansyah",
"usia": 64,
"jenisKelamin": "L",
"golDarah": "B+",
"beratBadan": 74,
"tinggiBadan": 161,
"alamat": "Komp. Marina No. 105, Kec. Batu Aji, Batam",
"telepon": "0892-8606-5951",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Apendisitis",
"departemen": "Poli Bedah",
"ruangan": "PB-06",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Stabil",
"tanggalStr": "13 Jul 2026"
},
{
"no": 5,
"noRM": "RM-517479",
"nik": "217145162948450",
"nama": "Hendra Rahayu",
"usia": 64,
"jenisKelamin": "L",
"golDarah": "B+",
"beratBadan": 59,
"tinggiBadan": 166,
"alamat": "Jl. Sudirman No. 86, Kec. Bengkong, Batam",
"telepon": "0822-4475-1349",
"penjamin": "Umum / Pribadi",
"diagnosis": "Sesak Napas Akut",
"departemen": "IGD",
"ruangan": "IGD-06",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Pemulihan",
"tanggalStr": "13 Jul 2026"
},
{
"no": 6,
"noRM": "RM-390743",
"nik": "217128149563858",
"nama": "Sari Hidayat",
"usia": 46,
"jenisKelamin": "P",
"golDarah": "AB-",
"beratBadan": 53,
"tinggiBadan": 155,
"alamat": "Jl. Sudirman No. 92, Kec. Bengkong, Batam",
"telepon": "0825-1422-3159",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Hernia Inguinalis",
"departemen": "Poli Bedah",
"ruangan": "PB-07",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Stabil",
"tanggalStr": "13 Jul 2026"
},
{
"no": 7,
"noRM": "RM-976822",
"nik": "217160253995742",
"nama": "Citra Susanto",
"usia": 21,
"jenisKelamin": "P",
"golDarah": "AB-",
"beratBadan": 65,
"tinggiBadan": 164,
"alamat": "Jl. R. Suprapto No. 155, Kec. Batu Aji, Batam",
"telepon": "0815-1151-5888",
"penjamin": "Prudential",
"diagnosis": "Demam Tifoid",
"departemen": "Poli Umum",
"ruangan": "PU-16",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Stabil",
"tanggalStr": "13 Jul 2026"
},
{
"no": 8,
"noRM": "RM-719176",
"nik": "217164111454582",
"nama": "Ayu Firmansyah",
"usia": 34,
"jenisKelamin": "P",
"golDarah": "B-",
"beratBadan": 53,
"tinggiBadan": 168,
"alamat": "Jl. Letjend Suprapto No. 51, Kec. Sagulung, Batam",
"telepon": "0840-9279-1434",
"penjamin": "Allianz",
"diagnosis": "ISPA",
"departemen": "Poli Umum",
"ruangan": "PU-01",
"dokter": "dr. Bayu Kristanto, Sp.An",
"status": "Stabil",
"tanggalStr": "12 Jul 2026"
},
{
"no": 9,
"noRM": "RM-197251",
"nik": "217158136946635",
"nama": "Ayu Setiawan",
"usia": 60,
"jenisKelamin": "P",
"golDarah": "O+",
"beratBadan": 54,
"tinggiBadan": 167,
"alamat": "Jl. Raja Ali Haji No. 118, Kec. Batu Aji, Batam",
"telepon": "0888-5333-1711",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Sepsis",
"departemen": "ICU",
"ruangan": "ICU-01",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Observasi",
"tanggalStr": "12 Jul 2026"
},
{
"no": 10,
"noRM": "RM-996865",
"nik": "217139137578428",
"nama": "Wulan Rahayu",
"usia": 25,
"jenisKelamin": "P",
"golDarah": "AB+",
"beratBadan": 64,
"tinggiBadan": 152,
"alamat": "Jl. Hang Tuah No. 91, Kec. Bengkong, Batam",
"telepon": "0892-6977-3664",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Apendisitis",
"departemen": "Poli Bedah",
"ruangan": "PB-01",
"dokter": "dr. Hendra Gunawan, Sp.PD",
"status": "Stabil",
"tanggalStr": "12 Jul 2026"
},
{
"no": 11,
"noRM": "RM-153045",
"nik": "217193271454872",
"nama": "Irfan Wibowo",
"usia": 26,
"jenisKelamin": "L",
"golDarah": "A+",
"beratBadan": 55,
"tinggiBadan": 172,
"alamat": "Perum. Batam Center No. 55, Kec. Sagulung, Batam",
"telepon": "0832-7658-8956",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Migrain Kronis",
"departemen": "Poli Umum",
"ruangan": "PU-03",
"dokter": "dr. Bayu Kristanto, Sp.An",
"status": "Pemulihan",
"tanggalStr": "12 Jul 2026"
},
{
"no": 12,
"noRM": "RM-539589",
"nik": "2171942810736183",
"nama": "Hendra Anggraini",
"usia": 48,
"jenisKelamin": "L",
"golDarah": "B+",
"beratBadan": 74,
"tinggiBadan": 180,
"alamat": "Jl. Gajah Mada No. 68, Kec. Sagulung, Batam",
"telepon": "0844-4346-6147",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Sesak Napas Akut",
"departemen": "IGD",
"ruangan": "IGD-02",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Stabil",
"tanggalStr": "12 Jul 2026"
},
{
"no": 13,
"noRM": "RM-720859",
"nik": "217198304465941",
"nama": "Joko Susanto",
"usia": 65,
"jenisKelamin": "L",
"golDarah": "AB-",
"beratBadan": 76,
"tinggiBadan": 176,
"alamat": "Jl. Hang Tuah No. 137, Kec. Sagulung, Batam",
"telepon": "0898-2983-1672",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Gagal Napas",
"departemen": "ICU",
"ruangan": "ICU-03",
"dokter": "dr. Rina Marlina, Sp.JP",
"status": "Pemulihan",
"tanggalStr": "12 Jul 2026"
},
{
"no": 14,
"noRM": "RM-348728",
"nik": "217158286765847",
"nama": "Nanda Firmansyah",
"usia": 55,
"jenisKelamin": "L",
"golDarah": "O-",
"beratBadan": 77,
"tinggiBadan": 167,
"alamat": "Jl. Engku Putri No. 3, Kec. Batam Kota, Batam",
"telepon": "0848-1359-7484",
"penjamin": "Prudential",
"diagnosis": "Diabetes Melitus",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-06",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Pemulihan",
"tanggalStr": "12 Jul 2026"
},
{
"no": 15,
"noRM": "RM-397005",
"nik": "2171963110719633",
"nama": "Wahyu Wibowo",
"usia": 4,
"jenisKelamin": "L",
"golDarah": "A+",
"beratBadan": 17,
"tinggiBadan": 104,
"alamat": "Jl. Gajah Mada No. 102, Kec. Batam Kota, Batam",
"telepon": "0896-6053-1744",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Campak",
"departemen": "Poli Anak",
"ruangan": "PA-05",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Observasi",
"tanggalStr": "12 Jul 2026"
},
{
"no": 16,
"noRM": "RM-691573",
"nik": "217124119979281",
"nama": "Zahra Hidayat",
"usia": 27,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 67,
"tinggiBadan": 156,
"alamat": "Jl. Ahmad Yani No. 84, Kec. Sei Beduk, Batam",
"telepon": "0836-9792-3455",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Tifoid",
"departemen": "Rawat Inap",
"ruangan": "RI-24",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Stabil",
"tanggalStr": "12 Jul 2026"
},
{
"no": 17,
"noRM": "RM-492077",
"nik": "217130279981009",
"nama": "Ratna Pratama",
"usia": 55,
"jenisKelamin": "P",
"golDarah": "AB+",
"beratBadan": 52,
"tinggiBadan": 151,
"alamat": "Jl. Sudirman No. 29, Kec. Nongsa, Batam",
"telepon": "0887-6310-9005",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Gagal Jantung",
"departemen": "Rawat Inap",
"ruangan": "RI-01",
"dokter": "dr. Rina Marlina, Sp.JP",
"status": "Stabil",
"tanggalStr": "11 Jul 2026"
},
{
"no": 18,
"noRM": "RM-350132",
"nik": "2171262511474571",
"nama": "Yuni Wijaya",
"usia": 48,
"jenisKelamin": "P",
"golDarah": "B+",
"beratBadan": 63,
"tinggiBadan": 153,
"alamat": "Jl. Ahmad Yani No. 156, Kec. Batu Aji, Batam",
"telepon": "0870-5198-7043",
"penjamin": "Prudential",
"diagnosis": "TB Paru",
"departemen": "Rawat Inap",
"ruangan": "RI-07",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Pemulihan",
"tanggalStr": "11 Jul 2026"
},
{
"no": 19,
"noRM": "RM-869440",
"nik": "217176305799817",
"nama": "Nanda Suryani",
"usia": 63,
"jenisKelamin": "L",
"golDarah": "AB-",
"beratBadan": 72,
"tinggiBadan": 162,
"alamat": "Jl. Raja Ali Haji No. 152, Kec. Lubuk Baja, Batam",
"telepon": "0872-8616-8136",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Keracunan Makanan",
"departemen": "IGD",
"ruangan": "IGD-04",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Stabil",
"tanggalStr": "11 Jul 2026"
},
{
"no": 20,
"noRM": "RM-611233",
"nik": "217137215615581",
"nama": "Hana Wibowo",
"usia": 65,
"jenisKelamin": "P",
"golDarah": "B-",
"beratBadan": 60,
"tinggiBadan": 163,
"alamat": "Jl. Letjend Suprapto No. 49, Kec. Batu Aji, Batam",
"telepon": "0887-5526-1166",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Hernia Inguinalis",
"departemen": "Poli Bedah",
"ruangan": "PB-03",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Kritis",
"tanggalStr": "11 Jul 2026"
},
{
"no": 21,
"noRM": "RM-388375",
"nik": "2171893010756327",
"nama": "Putri Wibowo",
"usia": 27,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 72,
"tinggiBadan": 153,
"alamat": "Perum. Batam Center No. 130, Kec. Sagulung, Batam",
"telepon": "0859-9692-5831",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Fraktur Tungkai",
"departemen": "IGD",
"ruangan": "IGD-08",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Stabil",
"tanggalStr": "11 Jul 2026"
},
{
"no": 22,
"noRM": "RM-498676",
"nik": "217178179756802",
"nama": "Indah Nugroho",
"usia": 17,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 58,
"tinggiBadan": 168,
"alamat": "Komp. Nagoya No. 5, Kec. Sei Beduk, Batam",
"telepon": "0820-7505-1693",
"penjamin": "Prudential",
"diagnosis": "Migrain Kronis",
"departemen": "Poli Umum",
"ruangan": "PU-12",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Stabil",
"tanggalStr": "11 Jul 2026"
},
{
"no": 23,
"noRM": "RM-180913",
"nik": "217147139899843",
"nama": "Fajar Hidayat",
"usia": 8,
"jenisKelamin": "L",
"golDarah": "B+",
"beratBadan": 42,
"tinggiBadan": 126,
"alamat": "Jl. R. Suprapto No. 34, Kec. Sagulung, Batam",
"telepon": "0878-1618-6517",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "ISPA",
"departemen": "Poli Anak",
"ruangan": "PA-07",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Observasi",
"tanggalStr": "11 Jul 2026"
},
{
"no": 24,
"noRM": "RM-906325",
"nik": "2171273012817887",
"nama": "Sari Wijaya",
"usia": 25,
"jenisKelamin": "P",
"golDarah": "B+",
"beratBadan": 48,
"tinggiBadan": 161,
"alamat": "Komp. Nagoya No. 97, Kec. Batu Aji, Batam",
"telepon": "0858-7266-8348",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Stroke Ringan",
"departemen": "Rawat Inap",
"ruangan": "RI-25",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Kritis",
"tanggalStr": "11 Jul 2026"
},
{
"no": 25,
"noRM": "RM-817870",
"nik": "217151114921525",
"nama": "Sari Gunawan",
"usia": 65,
"jenisKelamin": "P",
"golDarah": "B-",
"beratBadan": 57,
"tinggiBadan": 165,
"alamat": "Jl. Gatot Subroto No. 55, Kec. Nongsa, Batam",
"telepon": "0851-7572-5386",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Gastritis",
"departemen": "Poli Umum",
"ruangan": "PU-02",
"dokter": "dr. Bayu Kristanto, Sp.An",
"status": "Pemulihan",
"tanggalStr": "10 Jul 2026"
},
{
"no": 26,
"noRM": "RM-820892",
"nik": "217191189715114",
"nama": "Dedi Ramadhan",
"usia": 53,
"jenisKelamin": "L",
"golDarah": "AB-",
"beratBadan": 71,
"tinggiBadan": 180,
"alamat": "Jl. Engku Putri No. 12, Kec. Batam Kota, Batam",
"telepon": "0817-2512-7939",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Vertigo",
"departemen": "Poli Umum",
"ruangan": "PU-05",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Observasi",
"tanggalStr": "10 Jul 2026"
},
{
"no": 27,
"noRM": "RM-367095",
"nik": "217115231739821",
"nama": "Kurniawan Permata",
"usia": 82,
"jenisKelamin": "L",
"golDarah": "AB-",
"beratBadan": 74,
"tinggiBadan": 163,
"alamat": "Komp. Nagoya No. 18, Kec. Nongsa, Batam",
"telepon": "0898-4228-6967",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Apendisitis",
"departemen": "Poli Bedah",
"ruangan": "PB-02",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Stabil",
"tanggalStr": "10 Jul 2026"
},
{
"no": 28,
"noRM": "RM-576786",
"nik": "217151207577906",
"nama": "Nanda Santoso",
"usia": 40,
"jenisKelamin": "L",
"golDarah": "AB-",
"beratBadan": 59,
"tinggiBadan": 180,
"alamat": "Jl. Sudirman No. 192, Kec. Batam Kota, Batam",
"telepon": "0843-2341-8705",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Pneumonia",
"departemen": "Rawat Inap",
"ruangan": "RI-06",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Observasi",
"tanggalStr": "10 Jul 2026"
},
{
"no": 29,
"noRM": "RM-326895",
"nik": "2171711812779595",
"nama": "Hendra Pratama",
"usia": 57,
"jenisKelamin": "L",
"golDarah": "AB-",
"beratBadan": 55,
"tinggiBadan": 169,
"alamat": "Jl. Gajah Mada No. 76, Kec. Bengkong, Batam",
"telepon": "0887-5636-2647",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Pneumonia",
"departemen": "Rawat Inap",
"ruangan": "RI-08",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Stabil",
"tanggalStr": "10 Jul 2026"
},
{
"no": 30,
"noRM": "RM-504924",
"nik": "217120214416221",
"nama": "Oktavia Rahayu",
"usia": 70,
"jenisKelamin": "P",
"golDarah": "O-",
"beratBadan": 69,
"tinggiBadan": 154,
"alamat": "Jl. Ahmad Yani No. 10, Kec. Lubuk Baja, Batam",
"telepon": "0823-6493-3392",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Pneumonia",
"departemen": "Rawat Inap",
"ruangan": "RI-16",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Stabil",
"tanggalStr": "10 Jul 2026"
},
{
"no": 31,
"noRM": "RM-930541",
"nik": "217127178416912",
"nama": "Juwita Setiawan",
"usia": 39,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 67,
"tinggiBadan": 162,
"alamat": "Jl. Letjend Suprapto No. 34, Kec. Batu Aji, Batam",
"telepon": "0881-7044-8657",
"penjamin": "Prudential",
"diagnosis": "Sepsis",
"departemen": "ICU",
"ruangan": "ICU-08",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Stabil",
"tanggalStr": "10 Jul 2026"
},
{
"no": 32,
"noRM": "RM-765905",
"nik": "217180183805961",
"nama": "Hana Rahayu",
"usia": 83,
"jenisKelamin": "P",
"golDarah": "B+",
"beratBadan": 71,
"tinggiBadan": 160,
"alamat": "Jl. Letjend Suprapto No. 165, Kec. Sekupang, Batam",
"telepon": "0889-9740-2530",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Demam Berdarah",
"departemen": "Rawat Inap",
"ruangan": "RI-20",
"dokter": "dr. Hendra Gunawan, Sp.PD",
"status": "Pemulihan",
"tanggalStr": "10 Jul 2026"
},
{
"no": 33,
"noRM": "RM-412071",
"nik": "2171461612859011",
"nama": "Zainal Firmansyah",
"usia": 41,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 89,
"tinggiBadan": 178,
"alamat": "Jl. Letjend Suprapto No. 185, Kec. Lubuk Baja, Batam",
"telepon": "0851-8861-6714",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Batu Empedu",
"departemen": "Poli Bedah",
"ruangan": "PB-12",
"dokter": "dr. Hendra Gunawan, Sp.PD",
"status": "Observasi",
"tanggalStr": "10 Jul 2026"
},
{
"no": 34,
"noRM": "RM-883300",
"nik": "2171842310656930",
"nama": "Yuni Wibowo",
"usia": 34,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 70,
"tinggiBadan": 155,
"alamat": "Perum. Batam Center No. 24, Kec. Batam Kota, Batam",
"telepon": "0839-3266-9348",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Luka Bakar Ringan",
"departemen": "IGD",
"ruangan": "IGD-01",
"dokter": "dr. Bayu Kristanto, Sp.An",
"status": "Stabil",
"tanggalStr": "09 Jul 2026"
},
{
"no": 35,
"noRM": "RM-238890",
"nik": "217154124635669",
"nama": "Chandra Saputra",
"usia": 29,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 63,
"tinggiBadan": 163,
"alamat": "Jl. Raja Ali Haji No. 78, Kec. Batam Kota, Batam",
"telepon": "0831-8179-9900",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Hipertensi",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-01",
"dokter": "dr. Bayu Kristanto, Sp.An",
"status": "Stabil",
"tanggalStr": "09 Jul 2026"
},
{
"no": 36,
"noRM": "RM-332360",
"nik": "217161175827046",
"nama": "Hana Suryani",
"usia": 79,
"jenisKelamin": "P",
"golDarah": "AB-",
"beratBadan": 53,
"tinggiBadan": 164,
"alamat": "Komp. Nagoya No. 191, Kec. Nongsa, Batam",
"telepon": "0871-9698-6632",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Fraktur Tertutup",
"departemen": "Poli Bedah",
"ruangan": "PB-04",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Stabil",
"tanggalStr": "09 Jul 2026"
},
{
"no": 37,
"noRM": "RM-189318",
"nik": "217141139887818",
"nama": "Putra Kusuma",
"usia": 23,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 74,
"tinggiBadan": 173,
"alamat": "Komp. Nagoya No. 116, Kec. Sei Beduk, Batam",
"telepon": "0888-4697-9561",
"penjamin": "Umum / Pribadi",
"diagnosis": "Batu Empedu",
"departemen": "Poli Bedah",
"ruangan": "PB-05",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Observasi",
"tanggalStr": "09 Jul 2026"
},
{
"no": 38,
"noRM": "RM-910208",
"nik": "217163209571042",
"nama": "Maya Hidayat",
"usia": 82,
"jenisKelamin": "P",
"golDarah": "AB-",
"beratBadan": 69,
"tinggiBadan": 167,
"alamat": "Jl. Ahmad Yani No. 115, Kec. Sei Beduk, Batam",
"telepon": "0847-5891-9022",
"penjamin": "Prudential",
"diagnosis": "Gagal Jantung",
"departemen": "Rawat Inap",
"ruangan": "RI-12",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Pemulihan",
"tanggalStr": "09 Jul 2026"
},
{
"no": 39,
"noRM": "RM-926918",
"nik": "2171661110633153",
"nama": "Gilang Utami",
"usia": 34,
"jenisKelamin": "L",
"golDarah": "B-",
"beratBadan": 78,
"tinggiBadan": 177,
"alamat": "Jl. Raja Ali Haji No. 107, Kec. Sekupang, Batam",
"telepon": "0822-5835-6352",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "ISPA",
"departemen": "Poli Umum",
"ruangan": "PU-09",
"dokter": "dr. Andi Prasetyo, Sp.PD",
"status": "Pemulihan",
"tanggalStr": "09 Jul 2026"
},
{
"no": 40,
"noRM": "RM-888939",
"nik": "217167179556070",
"nama": "Fitri Wibowo",
"usia": 63,
"jenisKelamin": "P",
"golDarah": "O-",
"beratBadan": 61,
"tinggiBadan": 162,
"alamat": "Komp. Marina No. 147, Kec. Sei Beduk, Batam",
"telepon": "0871-4178-7026",
"penjamin": "Prudential",
"diagnosis": "Luka Bakar Ringan",
"departemen": "IGD",
"ruangan": "IGD-11",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Pemulihan",
"tanggalStr": "09 Jul 2026"
},
{
"no": 41,
"noRM": "RM-550089",
"nik": "217110296557825",
"nama": "Wulan Ramadhan",
"usia": 82,
"jenisKelamin": "P",
"golDarah": "O+",
"beratBadan": 65,
"tinggiBadan": 151,
"alamat": "Jl. Hang Tuah No. 18, Kec. Batam Kota, Batam",
"telepon": "0834-2402-9576",
"penjamin": "Allianz",
"diagnosis": "Sesak Napas Akut",
"departemen": "IGD",
"ruangan": "IGD-13",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Observasi",
"tanggalStr": "09 Jul 2026"
},
{
"no": 42,
"noRM": "RM-827691",
"nik": "217172162482213",
"nama": "Sari Pratama",
"usia": 50,
"jenisKelamin": "P",
"golDarah": "AB-",
"beratBadan": 62,
"tinggiBadan": 152,
"alamat": "Jl. Gatot Subroto No. 175, Kec. Nongsa, Batam",
"telepon": "0868-3828-8292",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Migrain Kronis",
"departemen": "Poli Umum",
"ruangan": "PU-14",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Observasi",
"tanggalStr": "09 Jul 2026"
},
{
"no": 43,
"noRM": "RM-544154",
"nik": "2171622412432612",
"nama": "Hana Suryani",
"usia": 41,
"jenisKelamin": "P",
"golDarah": "B-",
"beratBadan": 49,
"tinggiBadan": 164,
"alamat": "Jl. Gatot Subroto No. 64, Kec. Bengkong, Batam",
"telepon": "0818-7596-6559",
"penjamin": "Umum / Pribadi",
"diagnosis": "Pneumonia",
"departemen": "Rawat Inap",
"ruangan": "RI-03",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Observasi",
"tanggalStr": "08 Jul 2026"
},
{
"no": 44,
"noRM": "RM-197923",
"nik": "217140315544262",
"nama": "Zainal Hidayat",
"usia": 38,
"jenisKelamin": "L",
"golDarah": "O-",
"beratBadan": 67,
"tinggiBadan": 180,
"alamat": "Jl. Gajah Mada No. 122, Kec. Batu Aji, Batam",
"telepon": "0829-1400-1757",
"penjamin": "Allianz",
"diagnosis": "Hipertensi",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-02",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Stabil",
"tanggalStr": "08 Jul 2026"
},
{
"no": 45,
"noRM": "RM-436653",
"nik": "217195133617744",
"nama": "Fitri Susanto",
"usia": 79,
"jenisKelamin": "P",
"golDarah": "O-",
"beratBadan": 53,
"tinggiBadan": 160,
"alamat": "Komp. Marina No. 103, Kec. Batam Kota, Batam",
"telepon": "0899-9117-5722",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Hipertensi",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-05",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Stabil",
"tanggalStr": "08 Jul 2026"
},
{
"no": 46,
"noRM": "RM-753534",
"nik": "2171982211456383",
"nama": "Ayu Santoso",
"usia": 11,
"jenisKelamin": "P",
"golDarah": "A+",
"beratBadan": 27,
"tinggiBadan": 119,
"alamat": "Jl. Hang Tuah No. 161, Kec. Sei Beduk, Batam",
"telepon": "0897-9742-7226",
"penjamin": "Umum / Pribadi",
"diagnosis": "ISPA",
"departemen": "Poli Anak",
"ruangan": "PA-04",
"dokter": "dr. Hendra Gunawan, Sp.PD",
"status": "Kritis",
"tanggalStr": "08 Jul 2026"
},
{
"no": 47,
"noRM": "RM-862712",
"nik": "217192144463399",
"nama": "Fajar Kusuma",
"usia": 31,
"jenisKelamin": "L",
"golDarah": "B+",
"beratBadan": 84,
"tinggiBadan": 175,
"alamat": "Jl. R. Suprapto No. 40, Kec. Batu Aji, Batam",
"telepon": "0843-4232-3842",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Gagal Ginjal Kronis",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-08",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Stabil",
"tanggalStr": "08 Jul 2026"
},
{
"no": 48,
"noRM": "RM-490963",
"nik": "217146227896543",
"nama": "Bunga Gunawan",
"usia": 73,
"jenisKelamin": "P",
"golDarah": "O+",
"beratBadan": 68,
"tinggiBadan": 158,
"alamat": "Jl. Gatot Subroto No. 85, Kec. Batu Aji, Batam",
"telepon": "0897-1857-6482",
"penjamin": "Prudential",
"diagnosis": "Cedera Kepala Berat",
"departemen": "ICU",
"ruangan": "ICU-06",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Stabil",
"tanggalStr": "08 Jul 2026"
},
{
"no": 49,
"noRM": "RM-490084",
"nik": "2171661210489674",
"nama": "Lestari Rahayu",
"usia": 10,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 35,
"tinggiBadan": 126,
"alamat": "Komp. Marina No. 72, Kec. Bengkong, Batam",
"telepon": "0857-7521-6150",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Demam Berdarah",
"departemen": "Poli Anak",
"ruangan": "PA-08",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Stabil",
"tanggalStr": "08 Jul 2026"
},
{
"no": 50,
"noRM": "RM-563864",
"nik": "2171931812704505",
"nama": "Made Rahayu",
"usia": 35,
"jenisKelamin": "L",
"golDarah": "B+",
"beratBadan": 70,
"tinggiBadan": 179,
"alamat": "Jl. Letjend Suprapto No. 179, Kec. Lubuk Baja, Batam",
"telepon": "0836-9824-5442",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Demam Berdarah",
"departemen": "Rawat Inap",
"ruangan": "RI-22",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Kritis",
"tanggalStr": "08 Jul 2026"
},
{
"no": 51,
"noRM": "RM-270387",
"nik": "217168305854050",
"nama": "Putri Santoso",
"usia": 76,
"jenisKelamin": "P",
"golDarah": "B+",
"beratBadan": 71,
"tinggiBadan": 162,
"alamat": "Jl. R. Suprapto No. 173, Kec. Bengkong, Batam",
"telepon": "0812-6523-5833",
"penjamin": "Umum / Pribadi",
"diagnosis": "Demam Berdarah",
"departemen": "Rawat Inap",
"ruangan": "RI-23",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Observasi",
"tanggalStr": "08 Jul 2026"
},
{
"no": 52,
"noRM": "RM-360096",
"nik": "217110187558319",
"nama": "Kurniawan Kusuma",
"usia": 2,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 14,
"tinggiBadan": 86,
"alamat": "Jl. R. Suprapto No. 186, Kec. Batam Kota, Batam",
"telepon": "0845-6400-5947",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "ISPA",
"departemen": "Poli Anak",
"ruangan": "PA-10",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Pemulihan",
"tanggalStr": "08 Jul 2026"
},
{
"no": 53,
"noRM": "RM-125990",
"nik": "217132207915065",
"nama": "Satrio Permata",
"usia": 36,
"jenisKelamin": "L",
"golDarah": "B-",
"beratBadan": 77,
"tinggiBadan": 174,
"alamat": "Komp. Nagoya No. 10, Kec. Sei Beduk, Batam",
"telepon": "0845-3608-2771",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "TB Paru",
"departemen": "Rawat Inap",
"ruangan": "RI-04",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Pemulihan",
"tanggalStr": "07 Jul 2026"
},
{
"no": 54,
"noRM": "RM-527398",
"nik": "217152278662020",
"nama": "Citra Santoso",
"usia": 66,
"jenisKelamin": "P",
"golDarah": "O+",
"beratBadan": 75,
"tinggiBadan": 150,
"alamat": "Jl. R. Suprapto No. 179, Kec. Batam Kota, Batam",
"telepon": "0837-7883-7381",
"penjamin": "Allianz",
"diagnosis": "Demam Tifoid",
"departemen": "Poli Umum",
"ruangan": "PU-07",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Stabil",
"tanggalStr": "07 Jul 2026"
},
{
"no": 55,
"noRM": "RM-220351",
"nik": "2171791711495352",
"nama": "Oktavia Kusuma",
"usia": 50,
"jenisKelamin": "P",
"golDarah": "O-",
"beratBadan": 67,
"tinggiBadan": 164,
"alamat": "Jl. Ahmad Yani No. 79, Kec. Lubuk Baja, Batam",
"telepon": "0829-2169-1977",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Cedera Kepala Berat",
"departemen": "ICU",
"ruangan": "ICU-04",
"dokter": "dr. Rina Marlina, Sp.JP",
"status": "Stabil",
"tanggalStr": "07 Jul 2026"
},
{
"no": 56,
"noRM": "RM-870214",
"nik": "217151295412496",
"nama": "Made Firmansyah",
"usia": 80,
"jenisKelamin": "L",
"golDarah": "O-",
"beratBadan": 83,
"tinggiBadan": 180,
"alamat": "Jl. R. Suprapto No. 11, Kec. Sekupang, Batam",
"telepon": "0840-1339-5415",
"penjamin": "Umum / Pribadi",
"diagnosis": "Dispepsia",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-04",
"dokter": "dr. Andi Prasetyo, Sp.PD",
"status": "Observasi",
"tanggalStr": "07 Jul 2026"
},
{
"no": 57,
"noRM": "RM-156837",
"nik": "217134266799167",
"nama": "Made Hakim",
"usia": 17,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 62,
"tinggiBadan": 175,
"alamat": "Jl. Gajah Mada No. 69, Kec. Sekupang, Batam",
"telepon": "0891-8242-1845",
"penjamin": "Allianz",
"diagnosis": "Gagal Jantung",
"departemen": "Rawat Inap",
"ruangan": "RI-10",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Pemulihan",
"tanggalStr": "07 Jul 2026"
},
{
"no": 58,
"noRM": "RM-197736",
"nik": "217138138473522",
"nama": "Yusuf Utami",
"usia": 37,
"jenisKelamin": "L",
"golDarah": "O-",
"beratBadan": 84,
"tinggiBadan": 167,
"alamat": "Jl. Raja Ali Haji No. 70, Kec. Sagulung, Batam",
"telepon": "0874-5781-9337",
"penjamin": "Allianz",
"diagnosis": "Demam Berdarah",
"departemen": "Rawat Inap",
"ruangan": "RI-11",
"dokter": "dr. Bayu Kristanto, Sp.An",
"status": "Stabil",
"tanggalStr": "07 Jul 2026"
},
{
"no": 59,
"noRM": "RM-536196",
"nik": "217122207605176",
"nama": "Sari Hidayat",
"usia": 46,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 68,
"tinggiBadan": 153,
"alamat": "Jl. Gatot Subroto No. 24, Kec. Batu Aji, Batam",
"telepon": "0858-3500-8770",
"penjamin": "Allianz",
"diagnosis": "Dispepsia",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-07",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Stabil",
"tanggalStr": "07 Jul 2026"
},
{
"no": 60,
"noRM": "RM-540226",
"nik": "217168203636105",
"nama": "Tri Anggraini",
"usia": 20,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 66,
"tinggiBadan": 164,
"alamat": "Jl. Ahmad Yani No. 41, Kec. Batam Kota, Batam",
"telepon": "0852-2391-1861",
"penjamin": "Prudential",
"diagnosis": "Cedera Kepala Ringan",
"departemen": "IGD",
"ruangan": "IGD-10",
"dokter": "dr. Rina Marlina, Sp.JP",
"status": "Stabil",
"tanggalStr": "07 Jul 2026"
},
{
"no": 61,
"noRM": "RM-371782",
"nik": "217141305899540",
"nama": "Ratna Permata",
"usia": 74,
"jenisKelamin": "P",
"golDarah": "B-",
"beratBadan": 55,
"tinggiBadan": 160,
"alamat": "Perum. Batam Center No. 20, Kec. Lubuk Baja, Batam",
"telepon": "0873-4919-5499",
"penjamin": "Prudential",
"diagnosis": "TB Paru",
"departemen": "Rawat Inap",
"ruangan": "RI-05",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Stabil",
"tanggalStr": "06 Jul 2026"
},
{
"no": 62,
"noRM": "RM-130434",
"nik": "2171592011837624",
"nama": "Made Permata",
"usia": 45,
"jenisKelamin": "L",
"golDarah": "O+",
"beratBadan": 56,
"tinggiBadan": 178,
"alamat": "Jl. R. Suprapto No. 137, Kec. Batam Kota, Batam",
"telepon": "0832-8657-3091",
"penjamin": "Umum / Pribadi",
"diagnosis": "Dispepsia",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-03",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Observasi",
"tanggalStr": "06 Jul 2026"
},
{
"no": 63,
"noRM": "RM-274446",
"nik": "217198191426314",
"nama": "Juwita Gunawan",
"usia": 72,
"jenisKelamin": "P",
"golDarah": "B-",
"beratBadan": 63,
"tinggiBadan": 163,
"alamat": "Jl. Hang Tuah No. 111, Kec. Sekupang, Batam",
"telepon": "0818-5806-6873",
"penjamin": "Umum / Pribadi",
"diagnosis": "Pneumonia",
"departemen": "Rawat Inap",
"ruangan": "RI-14",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Stabil",
"tanggalStr": "06 Jul 2026"
},
{
"no": 64,
"noRM": "RM-563688",
"nik": "217190195771920",
"nama": "Tri Wibowo",
"usia": 58,
"jenisKelamin": "P",
"golDarah": "A+",
"beratBadan": 71,
"tinggiBadan": 161,
"alamat": "Jl. Engku Putri No. 119, Kec. Sei Beduk, Batam",
"telepon": "0856-9312-2215",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Sepsis",
"departemen": "ICU",
"ruangan": "ICU-05",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Observasi",
"tanggalStr": "06 Jul 2026"
},
{
"no": 65,
"noRM": "RM-365618",
"nik": "217114304586848",
"nama": "Budi Hidayat",
"usia": 57,
"jenisKelamin": "L",
"golDarah": "O+",
"beratBadan": 79,
"tinggiBadan": 174,
"alamat": "Jl. Gatot Subroto No. 95, Kec. Sagulung, Batam",
"telepon": "0817-6438-5476",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Demam Berdarah",
"departemen": "Rawat Inap",
"ruangan": "RI-18",
"dokter": "dr. Bayu Kristanto, Sp.An",
"status": "Stabil",
"tanggalStr": "06 Jul 2026"
},
{
"no": 66,
"noRM": "RM-588461",
"nik": "217197266483981",
"nama": "Ratna Permata",
"usia": 26,
"jenisKelamin": "P",
"golDarah": "AB+",
"beratBadan": 55,
"tinggiBadan": 155,
"alamat": "Jl. Sudirman No. 32, Kec. Sekupang, Batam",
"telepon": "0827-8088-9238",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "TB Paru",
"departemen": "Rawat Inap",
"ruangan": "RI-19",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Pemulihan",
"tanggalStr": "06 Jul 2026"
},
{
"no": 67,
"noRM": "RM-691303",
"nik": "217117278836049",
"nama": "Citra Hakim",
"usia": 24,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 56,
"tinggiBadan": 163,
"alamat": "Jl. Sudirman No. 191, Kec. Bengkong, Batam",
"telepon": "0813-7487-5169",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Dispepsia",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-12",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Observasi",
"tanggalStr": "06 Jul 2026"
},
{
"no": 68,
"noRM": "RM-806215",
"nik": "217179239644762",
"nama": "Satrio Anggraini",
"usia": 45,
"jenisKelamin": "L",
"golDarah": "A-",
"beratBadan": 56,
"tinggiBadan": 173,
"alamat": "Jl. Ahmad Yani No. 71, Kec. Bengkong, Batam",
"telepon": "0842-8546-6671",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Hipertensi",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-13",
"dokter": "dr. Hendra Gunawan, Sp.PD",
"status": "Stabil",
"tanggalStr": "06 Jul 2026"
},
{
"no": 69,
"noRM": "RM-137778",
"nik": "217157289498041",
"nama": "Oki Ramadhan",
"usia": 18,
"jenisKelamin": "L",
"golDarah": "B-",
"beratBadan": 61,
"tinggiBadan": 167,
"alamat": "Jl. Hang Tuah No. 11, Kec. Nongsa, Batam",
"telepon": "0827-1685-6050",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Gagal Jantung Akut",
"departemen": "ICU",
"ruangan": "ICU-02",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Kritis",
"tanggalStr": "05 Jul 2026"
},
{
"no": 70,
"noRM": "RM-722503",
"nik": "217123249541710",
"nama": "Nanda Hakim",
"usia": 25,
"jenisKelamin": "L",
"golDarah": "A+",
"beratBadan": 82,
"tinggiBadan": 172,
"alamat": "Perum. Batam Center No. 165, Kec. Batam Kota, Batam",
"telepon": "0895-9543-5941",
"penjamin": "Allianz",
"diagnosis": "Keracunan Makanan",
"departemen": "IGD",
"ruangan": "IGD-07",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Stabil",
"tanggalStr": "05 Jul 2026"
},
{
"no": 71,
"noRM": "RM-862560",
"nik": "217187267475720",
"nama": "Oktavia Utami",
"usia": 27,
"jenisKelamin": "P",
"golDarah": "O-",
"beratBadan": 71,
"tinggiBadan": 153,
"alamat": "Jl. Sudirman No. 62, Kec. Sagulung, Batam",
"telepon": "0841-5934-2996",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Cedera Kepala Ringan",
"departemen": "IGD",
"ruangan": "IGD-12",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Observasi",
"tanggalStr": "05 Jul 2026"
},
{
"no": 72,
"noRM": "RM-250069",
"nik": "2171392411568529",
"nama": "Fitri Setiawan",
"usia": 65,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 63,
"tinggiBadan": 161,
"alamat": "Jl. Engku Putri No. 174, Kec. Sekupang, Batam",
"telepon": "0843-1153-8622",
"penjamin": "Allianz",
"diagnosis": "Vertigo",
"departemen": "Poli Umum",
"ruangan": "PU-08",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Stabil",
"tanggalStr": "04 Jul 2026"
},
{
"no": 73,
"noRM": "RM-807764",
"nik": "217192271785381",
"nama": "Dewi Firmansyah",
"usia": 71,
"jenisKelamin": "P",
"golDarah": "AB-",
"beratBadan": 50,
"tinggiBadan": 150,
"alamat": "Jl. Raja Ali Haji No. 196, Kec. Lubuk Baja, Batam",
"telepon": "0814-3955-5477",
"penjamin": "Prudential",
"diagnosis": "Luka Robek",
"departemen": "Poli Bedah",
"ruangan": "PB-08",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Pemulihan",
"tanggalStr": "04 Jul 2026"
},
{
"no": 74,
"noRM": "RM-770030",
"nik": "2171132511745745",
"nama": "Bunga Saputra",
"usia": 50,
"jenisKelamin": "P",
"golDarah": "AB+",
"beratBadan": 67,
"tinggiBadan": 152,
"alamat": "Jl. Gajah Mada No. 176, Kec. Sagulung, Batam",
"telepon": "0893-5949-8912",
"penjamin": "Allianz",
"diagnosis": "Luka Bakar Ringan",
"departemen": "IGD",
"ruangan": "IGD-14",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Stabil",
"tanggalStr": "04 Jul 2026"
},
{
"no": 75,
"noRM": "RM-640546",
"nik": "2171272010603662",
"nama": "Budi Wijaya",
"usia": 59,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 78,
"tinggiBadan": 160,
"alamat": "Jl. Letjend Suprapto No. 131, Kec. Sei Beduk, Batam",
"telepon": "0861-5902-6511",
"penjamin": "Allianz",
"diagnosis": "Keracunan Makanan",
"departemen": "IGD",
"ruangan": "IGD-15",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Stabil",
"tanggalStr": "04 Jul 2026"
},
{
"no": 76,
"noRM": "RM-338596",
"nik": "217116288509589",
"nama": "Dedi Permata",
"usia": 20,
"jenisKelamin": "L",
"golDarah": "A-",
"beratBadan": 83,
"tinggiBadan": 160,
"alamat": "Komp. Marina No. 63, Kec. Batam Kota, Batam",
"telepon": "0891-7229-3421",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Luka Robek",
"departemen": "Poli Bedah",
"ruangan": "PB-11",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Stabil",
"tanggalStr": "04 Jul 2026"
},
{
"no": 77,
"noRM": "RM-598369",
"nik": "217180155737932",
"nama": "Citra Kusuma",
"usia": 25,
"jenisKelamin": "P",
"golDarah": "AB-",
"beratBadan": 59,
"tinggiBadan": 166,
"alamat": "Jl. Raja Ali Haji No. 80, Kec. Sagulung, Batam",
"telepon": "0838-9835-4295",
"penjamin": "Allianz",
"diagnosis": "Tifoid",
"departemen": "Rawat Inap",
"ruangan": "RI-02",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Stabil",
"tanggalStr": "03 Jul 2026"
},
{
"no": 78,
"noRM": "RM-497562",
"nik": "2171961510765930",
"nama": "Zahra Permata",
"usia": 54,
"jenisKelamin": "P",
"golDarah": "O+",
"beratBadan": 59,
"tinggiBadan": 160,
"alamat": "Jl. Engku Putri No. 74, Kec. Bengkong, Batam",
"telepon": "0862-9977-1006",
"penjamin": "Umum / Pribadi",
"diagnosis": "Vertigo",
"departemen": "Poli Umum",
"ruangan": "PU-06",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Observasi",
"tanggalStr": "03 Jul 2026"
},
{
"no": 79,
"noRM": "RM-889359",
"nik": "217172131765658",
"nama": "Eka Firmansyah",
"usia": 23,
"jenisKelamin": "P",
"golDarah": "AB+",
"beratBadan": 71,
"tinggiBadan": 153,
"alamat": "Jl. Hang Tuah No. 48, Kec. Batam Kota, Batam",
"telepon": "0871-8843-8216",
"penjamin": "Allianz",
"diagnosis": "Sesak Napas Akut",
"departemen": "IGD",
"ruangan": "IGD-05",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Stabil",
"tanggalStr": "03 Jul 2026"
},
{
"no": 80,
"noRM": "RM-185131",
"nik": "217130173752229",
"nama": "Bunga Utami",
"usia": 29,
"jenisKelamin": "P",
"golDarah": "AB+",
"beratBadan": 54,
"tinggiBadan": 157,
"alamat": "Perum. Batam Center No. 177, Kec. Sei Beduk, Batam",
"telepon": "0831-1043-7693",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "TB Paru",
"departemen": "Rawat Inap",
"ruangan": "RI-09",
"dokter": "dr. Hendra Gunawan, Sp.PD",
"status": "Stabil",
"tanggalStr": "03 Jul 2026"
},
{
"no": 81,
"noRM": "RM-879238",
"nik": "217199277773531",
"nama": "Dewi Pratama",
"usia": 85,
"jenisKelamin": "P",
"golDarah": "A+",
"beratBadan": 51,
"tinggiBadan": 161,
"alamat": "Jl. R. Suprapto No. 105, Kec. Lubuk Baja, Batam",
"telepon": "0864-2622-9017",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Demam Tifoid",
"departemen": "Poli Umum",
"ruangan": "PU-11",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Stabil",
"tanggalStr": "03 Jul 2026"
},
{
"no": 82,
"noRM": "RM-832409",
"nik": "217194223782388",
"nama": "Wulan Santoso",
"usia": 10,
"jenisKelamin": "P",
"golDarah": "O+",
"beratBadan": 20,
"tinggiBadan": 138,
"alamat": "Jl. Ahmad Yani No. 172, Kec. Batu Aji, Batam",
"telepon": "0850-7171-6381",
"penjamin": "Umum / Pribadi",
"diagnosis": "ISPA",
"departemen": "Poli Anak",
"ruangan": "PA-06",
"dokter": "dr. Hendra Gunawan, Sp.PD",
"status": "Pemulihan",
"tanggalStr": "03 Jul 2026"
},
{
"no": 83,
"noRM": "RM-929924",
"nik": "2171171211807655",
"nama": "Oki Rahayu",
"usia": 62,
"jenisKelamin": "L",
"golDarah": "A+",
"beratBadan": 70,
"tinggiBadan": 162,
"alamat": "Jl. Sudirman No. 37, Kec. Sei Beduk, Batam",
"telepon": "0857-9406-3621",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Gagal Ginjal Kronis",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-09",
"dokter": "dr. Hendra Gunawan, Sp.PD",
"status": "Pemulihan",
"tanggalStr": "03 Jul 2026"
},
{
"no": 84,
"noRM": "RM-545120",
"nik": "2171202310923956",
"nama": "Fajar Suryani",
"usia": 64,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 82,
"tinggiBadan": 174,
"alamat": "Jl. Gatot Subroto No. 21, Kec. Nongsa, Batam",
"telepon": "0880-5813-6262",
"penjamin": "Prudential",
"diagnosis": "Cedera Kepala Berat",
"departemen": "ICU",
"ruangan": "ICU-07",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Observasi",
"tanggalStr": "02 Jul 2026"
},
{
"no": 85,
"noRM": "RM-595351",
"nik": "217122313403587",
"nama": "Zainal Hakim",
"usia": 46,
"jenisKelamin": "L",
"golDarah": "AB-",
"beratBadan": 58,
"tinggiBadan": 180,
"alamat": "Komp. Marina No. 52, Kec. Lubuk Baja, Batam",
"telepon": "0863-8793-8822",
"penjamin": "Prudential",
"diagnosis": "ISPA",
"departemen": "Poli Umum",
"ruangan": "PU-15",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Observasi",
"tanggalStr": "02 Jul 2026"
},
{
"no": 86,
"noRM": "RM-223119",
"nik": "217191196794618",
"nama": "Zainal Pratama",
"usia": 37,
"jenisKelamin": "L",
"golDarah": "O+",
"beratBadan": 85,
"tinggiBadan": 177,
"alamat": "Jl. Ahmad Yani No. 117, Kec. Nongsa, Batam",
"telepon": "0839-3188-8834",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "Dispepsia",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-11",
"dokter": "dr. Hendra Gunawan, Sp.PD",
"status": "Stabil",
"tanggalStr": "02 Jul 2026"
},
{
"no": 87,
"noRM": "RM-392683",
"nik": "217154309659785",
"nama": "Hendra Gunawan",
"usia": 41,
"jenisKelamin": "L",
"golDarah": "A+",
"beratBadan": 82,
"tinggiBadan": 179,
"alamat": "Jl. Engku Putri No. 46, Kec. Lubuk Baja, Batam",
"telepon": "0853-1452-2889",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Keracunan Makanan",
"departemen": "IGD",
"ruangan": "IGD-03",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Stabil",
"tanggalStr": "01 Jul 2026"
},
{
"no": 88,
"noRM": "RM-545798",
"nik": "2171381512738611",
"nama": "Maya Suryani",
"usia": 3,
"jenisKelamin": "P",
"golDarah": "AB-",
"beratBadan": 15,
"tinggiBadan": 94,
"alamat": "Perum. Batam Center No. 35, Kec. Sei Beduk, Batam",
"telepon": "0817-5082-2988",
"penjamin": "Allianz",
"diagnosis": "Demam Berdarah",
"departemen": "Poli Anak",
"ruangan": "PA-03",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Pemulihan",
"tanggalStr": "01 Jul 2026"
},
{
"no": 89,
"noRM": "RM-220764",
"nik": "217169123884696",
"nama": "Indah Setiawan",
"usia": 78,
"jenisKelamin": "P",
"golDarah": "AB+",
"beratBadan": 59,
"tinggiBadan": 153,
"alamat": "Jl. Gatot Subroto No. 102, Kec. Batam Kota, Batam",
"telepon": "0897-7511-6992",
"penjamin": "Umum / Pribadi",
"diagnosis": "Gastritis",
"departemen": "Poli Umum",
"ruangan": "PU-10",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Stabil",
"tanggalStr": "01 Jul 2026"
},
{
"no": 90,
"noRM": "RM-748151",
"nik": "217168212672734",
"nama": "Yuni Permata",
"usia": 68,
"jenisKelamin": "P",
"golDarah": "AB+",
"beratBadan": 52,
"tinggiBadan": 160,
"alamat": "Jl. Letjend Suprapto No. 21, Kec. Sagulung, Batam",
"telepon": "0842-8138-7560",
"penjamin": "Asuransi Mandiri Inhealth",
"diagnosis": "ISPA",
"departemen": "Poli Umum",
"ruangan": "PU-13",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Pemulihan",
"tanggalStr": "01 Jul 2026"
},
{
"no": 91,
"noRM": "RM-874814",
"nik": "2171152410814084",
"nama": "Yusuf Kusuma",
"usia": 81,
"jenisKelamin": "L",
"golDarah": "A-",
"beratBadan": 87,
"tinggiBadan": 162,
"alamat": "Jl. Ahmad Yani No. 16, Kec. Sei Beduk, Batam",
"telepon": "0852-8792-9214",
"penjamin": "Prudential",
"diagnosis": "Fraktur Tertutup",
"departemen": "Poli Bedah",
"ruangan": "PB-09",
"dokter": "dr. Bayu Kristanto, Sp.An",
"status": "Stabil",
"tanggalStr": "01 Jul 2026"
},
{
"no": 92,
"noRM": "RM-710169",
"nik": "217152141629945",
"nama": "Lutfi Firmansyah",
"usia": 62,
"jenisKelamin": "L",
"golDarah": "B+",
"beratBadan": 57,
"tinggiBadan": 174,
"alamat": "Jl. Raja Ali Haji No. 123, Kec. Sekupang, Batam",
"telepon": "0854-3868-8612",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Pneumonia",
"departemen": "Rawat Inap",
"ruangan": "RI-17",
"dokter": "dr. Siti Rahmawati, Sp.A",
"status": "Stabil",
"tanggalStr": "01 Jul 2026"
},
{
"no": 93,
"noRM": "RM-676566",
"nik": "2171452911792946",
"nama": "Satrio Hidayat",
"usia": 5,
"jenisKelamin": "L",
"golDarah": "B+",
"beratBadan": 22,
"tinggiBadan": 114,
"alamat": "Jl. Hang Tuah No. 87, Kec. Nongsa, Batam",
"telepon": "0827-2584-7453",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Demam Berdarah",
"departemen": "Poli Anak",
"ruangan": "PA-09",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Stabil",
"tanggalStr": "01 Jul 2026"
},
{
"no": 94,
"noRM": "RM-112038",
"nik": "2171971311969797",
"nama": "Wulan Kusuma",
"usia": 10,
"jenisKelamin": "P",
"golDarah": "O-",
"beratBadan": 36,
"tinggiBadan": 131,
"alamat": "Jl. Engku Putri No. 112, Kec. Sekupang, Batam",
"telepon": "0845-6573-2827",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Asma Bronkial",
"departemen": "Poli Anak",
"ruangan": "PA-01",
"dokter": "dr. Bayu Kristanto, Sp.An",
"status": "Stabil",
"tanggalStr": "30 Jun 2026"
},
{
"no": 95,
"noRM": "RM-856086",
"nik": "2171161910596761",
"nama": "Eka Ramadhan",
"usia": 59,
"jenisKelamin": "P",
"golDarah": "B-",
"beratBadan": 72,
"tinggiBadan": 161,
"alamat": "Jl. Ahmad Yani No. 169, Kec. Sei Beduk, Batam",
"telepon": "0824-9313-4485",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Cedera Kepala Ringan",
"departemen": "IGD",
"ruangan": "IGD-09",
"dokter": "dr. Fajar Nugraha, Sp.S",
"status": "Stabil",
"tanggalStr": "30 Jun 2026"
},
{
"no": 96,
"noRM": "RM-489244",
"nik": "2171801312949452",
"nama": "Fitri Hidayat",
"usia": 34,
"jenisKelamin": "P",
"golDarah": "B+",
"beratBadan": 75,
"tinggiBadan": 152,
"alamat": "Jl. Ahmad Yani No. 70, Kec. Sei Beduk, Batam",
"telepon": "0826-5670-2374",
"penjamin": "Allianz",
"diagnosis": "Demam Berdarah",
"departemen": "Rawat Inap",
"ruangan": "RI-15",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Kritis",
"tanggalStr": "30 Jun 2026"
},
{
"no": 97,
"noRM": "RM-853258",
"nik": "217150217487070",
"nama": "Oki Permata",
"usia": 43,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 64,
"tinggiBadan": 167,
"alamat": "Jl. Gajah Mada No. 120, Kec. Batu Aji, Batam",
"telepon": "0876-2739-6228",
"penjamin": "Allianz",
"diagnosis": "Anemia",
"departemen": "Poli Penyakit Dalam",
"ruangan": "PD-10",
"dokter": "dr. Dewi Anjani, Sp.OG",
"status": "Stabil",
"tanggalStr": "30 Jun 2026"
},
{
"no": 98,
"noRM": "RM-443341",
"nik": "217183204883610",
"nama": "Joko Anggraini",
"usia": 70,
"jenisKelamin": "L",
"golDarah": "A+",
"beratBadan": 87,
"tinggiBadan": 172,
"alamat": "Perum. Batam Center No. 79, Kec. Sei Beduk, Batam",
"telepon": "0874-9433-8648",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "TB Paru",
"departemen": "Rawat Inap",
"ruangan": "RI-21",
"dokter": "dr. Bambang Kusnadi, Sp.B",
"status": "Pemulihan",
"tanggalStr": "30 Jun 2026"
},
{
"no": 99,
"noRM": "RM-786041",
"nik": "217196255741133",
"nama": "Hendra Hidayat",
"usia": 23,
"jenisKelamin": "L",
"golDarah": "O+",
"beratBadan": 80,
"tinggiBadan": 161,
"alamat": "Jl. Engku Putri No. 187, Kec. Nongsa, Batam",
"telepon": "0824-8060-3194",
"penjamin": "Prudential",
"diagnosis": "Apendisitis",
"departemen": "Poli Bedah",
"ruangan": "PB-10",
"dokter": "dr. Ratih Puspita, Sp.KK",
"status": "Stabil",
"tanggalStr": "30 Jun 2026"
},
{
"no": 100,
"noRM": "RM-989587",
"nik": "217117149536325",
"nama": "Eko Permata",
"usia": 69,
"jenisKelamin": "L",
"golDarah": "O-",
"beratBadan": 89,
"tinggiBadan": 170,
"alamat": "Komp. Nagoya No. 81, Kec. Sekupang, Batam",
"telepon": "0895-8837-9609",
"penjamin": "Umum / Pribadi",
"diagnosis": "Cedera Kepala Berat",
"departemen": "ICU",
"ruangan": "ICU-09",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Stabil",
"tanggalStr": "30 Jun 2026"
}
];

// Data tambahan untuk 3 poli baru yang dibuka: Poli Mata, Poli Gigi, Poli THT
const dataPasienPoliBaru = [
{
"no": 101,
"noRM": "RM-677814",
"nik": "2181590830166131",
"nama": "Aldi Anggraini",
"usia": 49,
"jenisKelamin": "L",
"golDarah": "O+",
"beratBadan": 51,
"tinggiBadan": 154,
"alamat": "Jl. Engku Putri No. 162, Kec. Sei Beduk, Batam",
"telepon": "0837-1968-3028",
"penjamin": "Umum / Pribadi",
"diagnosis": "Miopia",
"departemen": "Poli Mata",
"ruangan": "MT-01",
"dokter": "dr. Salsabila Putri, Sp.M",
"status": "Pemulihan",
"tanggalStr": "30 Jun 2026"
},
{
"no": 102,
"noRM": "RM-315963",
"nik": "2148219935181909",
"nama": "Melati Anggraini",
"usia": 17,
"jenisKelamin": "P",
"golDarah": "AB-",
"beratBadan": 57,
"tinggiBadan": 148,
"alamat": "Perum. Batam Center No. 120, Kec. Lubuk Baja, Batam",
"telepon": "0841-9711-8005",
"penjamin": "BPJS Kesehatan (PBI)",
"diagnosis": "Miopia",
"departemen": "Poli Mata",
"ruangan": "MT-02",
"dokter": "dr. Salsabila Putri, Sp.M",
"status": "Stabil",
"tanggalStr": "4 Jul 2026"
},
{
"no": 103,
"noRM": "RM-927425",
"nik": "2191186252760189",
"nama": "Bimo Permata",
"usia": 64,
"jenisKelamin": "L",
"golDarah": "A-",
"beratBadan": 69,
"tinggiBadan": 178,
"alamat": "Jl. R. Suprapto No. 149, Kec. Lubuk Baja, Batam",
"telepon": "0830-6572-6737",
"penjamin": "Umum / Pribadi",
"diagnosis": "Mata Kering",
"departemen": "Poli Mata",
"ruangan": "MT-03",
"dokter": "dr. Reza Firmansyah, Sp.M",
"status": "Stabil",
"tanggalStr": "9 Jul 2026"
},
{
"no": 104,
"noRM": "RM-184495",
"nik": "2175291703423667",
"nama": "Bimo Permata",
"usia": 26,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 72,
"tinggiBadan": 172,
"alamat": "Komp. Marina No. 36, Kec. Sekupang, Batam",
"telepon": "0820-8359-7580",
"penjamin": "Allianz",
"diagnosis": "Mata Kering",
"departemen": "Poli Mata",
"ruangan": "MT-04",
"dokter": "dr. Reza Firmansyah, Sp.M",
"status": "Stabil",
"tanggalStr": "13 Jul 2026"
},
{
"no": 105,
"noRM": "RM-824035",
"nik": "2179244026859952",
"nama": "Aldi Kusuma",
"usia": 22,
"jenisKelamin": "L",
"golDarah": "O+",
"beratBadan": 90,
"tinggiBadan": 164,
"alamat": "Komp. Nagoya No. 102, Kec. Sekupang, Batam",
"telepon": "0842-1884-8481",
"penjamin": "Umum / Pribadi",
"diagnosis": "Katarak",
"departemen": "Poli Mata",
"ruangan": "MT-05",
"dokter": "dr. Reza Firmansyah, Sp.M",
"status": "Stabil",
"tanggalStr": "13 Jul 2026"
},
{
"no": 106,
"noRM": "RM-255766",
"nik": "2101092815901396",
"nama": "Reza Permata",
"usia": 18,
"jenisKelamin": "L",
"golDarah": "A-",
"beratBadan": 55,
"tinggiBadan": 171,
"alamat": "Perum. Batam Center No. 122, Kec. Batam Kota, Batam",
"telepon": "0850-5132-6691",
"penjamin": "Allianz",
"diagnosis": "Katarak",
"departemen": "Poli Mata",
"ruangan": "MT-06",
"dokter": "dr. Reza Firmansyah, Sp.M",
"status": "Observasi",
"tanggalStr": "4 Jul 2026"
},
{
"no": 107,
"noRM": "RM-484512",
"nik": "2128038528084148",
"nama": "Aldi Wijaya",
"usia": 55,
"jenisKelamin": "L",
"golDarah": "B-",
"beratBadan": 69,
"tinggiBadan": 166,
"alamat": "Perum. Batam Center No. 163, Kec. Batu Aji, Batam",
"telepon": "0820-6827-4650",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Impaksi Gigi Bungsu",
"departemen": "Poli Gigi",
"ruangan": "GG-01",
"dokter": "drg. Melati Anjani, Sp.KG",
"status": "Stabil",
"tanggalStr": "6 Jul 2026"
},
{
"no": 108,
"noRM": "RM-314301",
"nik": "2143957551313735",
"nama": "Zaskia Saputra",
"usia": 9,
"jenisKelamin": "P",
"golDarah": "A-",
"beratBadan": 43,
"tinggiBadan": 117,
"alamat": "Perum. Batam Center No. 165, Kec. Batam Kota, Batam",
"telepon": "0840-1031-8855",
"penjamin": "Allianz",
"diagnosis": "Gigi Berlubang",
"departemen": "Poli Gigi",
"ruangan": "GG-02",
"dokter": "drg. Farhan Ramadhan",
"status": "Stabil",
"tanggalStr": "6 Jul 2026"
},
{
"no": 109,
"noRM": "RM-675311",
"nik": "2112220297299752",
"nama": "Arya Wijaya",
"usia": 59,
"jenisKelamin": "L",
"golDarah": "B+",
"beratBadan": 73,
"tinggiBadan": 179,
"alamat": "Jl. Gajah Mada No. 186, Kec. Batam Kota, Batam",
"telepon": "0845-3146-1350",
"penjamin": "Allianz",
"diagnosis": "Gigi Berlubang",
"departemen": "Poli Gigi",
"ruangan": "GG-03",
"dokter": "drg. Melati Anjani, Sp.KG",
"status": "Stabil",
"tanggalStr": "7 Jul 2026"
},
{
"no": 110,
"noRM": "RM-635347",
"nik": "2186205798682828",
"nama": "Bimo Pratama",
"usia": 56,
"jenisKelamin": "L",
"golDarah": "B+",
"beratBadan": 85,
"tinggiBadan": 170,
"alamat": "Jl. Gajah Mada No. 199, Kec. Nongsa, Batam",
"telepon": "0811-8211-4000",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Impaksi Gigi Bungsu",
"departemen": "Poli Gigi",
"ruangan": "GG-04",
"dokter": "drg. Melati Anjani, Sp.KG",
"status": "Pemulihan",
"tanggalStr": "9 Jul 2026"
},
{
"no": 111,
"noRM": "RM-637040",
"nik": "2134018780175989",
"nama": "Dimas Wijaya",
"usia": 64,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 83,
"tinggiBadan": 153,
"alamat": "Jl. R. Suprapto No. 130, Kec. Batu Aji, Batam",
"telepon": "0822-5541-8411",
"penjamin": "Prudential",
"diagnosis": "Gigi Berlubang",
"departemen": "Poli Gigi",
"ruangan": "GG-05",
"dokter": "drg. Farhan Ramadhan",
"status": "Stabil",
"tanggalStr": "10 Jul 2026"
},
{
"no": 112,
"noRM": "RM-270703",
"nik": "2113412524273167",
"nama": "Fadli Permata",
"usia": 28,
"jenisKelamin": "L",
"golDarah": "AB-",
"beratBadan": 52,
"tinggiBadan": 165,
"alamat": "Komp. Nagoya No. 132, Kec. Sekupang, Batam",
"telepon": "0852-4665-3645",
"penjamin": "Allianz",
"diagnosis": "Gigi Berlubang",
"departemen": "Poli Gigi",
"ruangan": "GG-06",
"dokter": "drg. Farhan Ramadhan",
"status": "Stabil",
"tanggalStr": "7 Jul 2026"
},
{
"no": 113,
"noRM": "RM-141511",
"nik": "2106589481131144",
"nama": "Arya Saputra",
"usia": 29,
"jenisKelamin": "L",
"golDarah": "O+",
"beratBadan": 83,
"tinggiBadan": 179,
"alamat": "Jl. Letjend Suprapto No. 109, Kec. Bengkong, Batam",
"telepon": "0859-3974-5430",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Benda Asing di Telinga",
"departemen": "Poli THT",
"ruangan": "THT-01",
"dokter": "dr. Bimo Santosa, Sp.THT-KL",
"status": "Stabil",
"tanggalStr": "6 Jul 2026"
},
{
"no": 114,
"noRM": "RM-751903",
"nik": "2114193141705864",
"nama": "Rizky Kusuma",
"usia": 35,
"jenisKelamin": "L",
"golDarah": "AB+",
"beratBadan": 52,
"tinggiBadan": 167,
"alamat": "Jl. Engku Putri No. 29, Kec. Nongsa, Batam",
"telepon": "0818-1707-9632",
"penjamin": "Umum / Pribadi",
"diagnosis": "Sinusitis",
"departemen": "Poli THT",
"ruangan": "THT-02",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Stabil",
"tanggalStr": "13 Jul 2026"
},
{
"no": 115,
"noRM": "RM-790298",
"nik": "2150400088387371",
"nama": "Anjani Handayani",
"usia": 36,
"jenisKelamin": "P",
"golDarah": "B-",
"beratBadan": 80,
"tinggiBadan": 161,
"alamat": "Komp. Nagoya No. 130, Kec. Bengkong, Batam",
"telepon": "0851-8080-9110",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Tonsilitis",
"departemen": "Poli THT",
"ruangan": "THT-03",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Stabil",
"tanggalStr": "9 Jul 2026"
},
{
"no": 116,
"noRM": "RM-265185",
"nik": "2146201684934072",
"nama": "Arya Saputra",
"usia": 61,
"jenisKelamin": "L",
"golDarah": "AB-",
"beratBadan": 56,
"tinggiBadan": 150,
"alamat": "Komp. Marina No. 94, Kec. Sagulung, Batam",
"telepon": "0827-8304-1059",
"penjamin": "BPJS Kesehatan (Mandiri)",
"diagnosis": "Otitis Media",
"departemen": "Poli THT",
"ruangan": "THT-04",
"dokter": "dr. Bimo Santosa, Sp.THT-KL",
"status": "Stabil",
"tanggalStr": "12 Jul 2026"
},
{
"no": 117,
"noRM": "RM-414201",
"nik": "2183380141269060",
"nama": "Rizky Rahayu",
"usia": 32,
"jenisKelamin": "L",
"golDarah": "AB-",
"beratBadan": 53,
"tinggiBadan": 180,
"alamat": "Jl. Letjend Suprapto No. 169, Kec. Sekupang, Batam",
"telepon": "0829-4814-2384",
"penjamin": "Allianz",
"diagnosis": "Sinusitis",
"departemen": "Poli THT",
"ruangan": "THT-05",
"dokter": "dr. Bimo Santosa, Sp.THT-KL",
"status": "Pemulihan",
"tanggalStr": "9 Jul 2026"
},
{
"no": 118,
"noRM": "RM-685658",
"nik": "2188909310025167",
"nama": "Nabila Anggraini",
"usia": 54,
"jenisKelamin": "P",
"golDarah": "A+",
"beratBadan": 92,
"tinggiBadan": 182,
"alamat": "Jl. Engku Putri No. 126, Kec. Bengkong, Batam",
"telepon": "0813-1308-9707",
"penjamin": "Allianz",
"diagnosis": "Otitis Media",
"departemen": "Poli THT",
"ruangan": "THT-06",
"dokter": "dr. Yulianti Putri, Sp.THT",
"status": "Pemulihan",
"tanggalStr": "11 Jul 2026"
}
];

const daftarDepartemen = [
  {nama:"IGD"},
  {nama:"Poli Umum"},
  {nama:"Poli Anak"},
  {nama:"Poli Penyakit Dalam"},
  {nama:"Poli Bedah"},
  {nama:"ICU"},
  {nama:"Rawat Inap"},
  {nama:"Poli Mata"},
  {nama:"Poli Gigi"},
  {nama:"Poli THT"},
];

const daftarStatus = ["Kritis","Observasi","Stabil","Pemulihan"];

const NAMA_BULAN = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];
const TANGGAL_HARI_INI = new Date(2026,6,13); // 13 Juli 2026

function tambahNolDiDepan(n){ return n.toString().padStart(2,'0'); }
function acakAngka(min,maks){ return Math.floor(Math.random()*(maks-min+1))+min; }

function formatTanggal(tanggal){
  return `${tambahNolDiDepan(tanggal.getDate())} ${NAMA_BULAN[tanggal.getMonth()]} ${tanggal.getFullYear()}`;
}

// Mengubah teks tanggal format Excel ("13 Jul 2026") menjadi objek Date JavaScript
function parseTanggalIndo(teks){
  const bagian = teks.trim().split(" ");
  const tanggal = parseInt(bagian[0], 10);
  const bulan = NAMA_BULAN.indexOf(bagian[1]);
  const tahun = parseInt(bagian[2], 10);
  return new Date(tahun, bulan, tanggal);
}

// Menyamarkan NIK demi keamanan data: hanya 4 digit awal & akhir yang tampil
function samarkanNIK(nik){
  const teks = String(nik);
  if(teks.length <= 8) return teks;
  return teks.slice(0,4) + "•".repeat(teks.length-8) + teks.slice(-4);
}

// Menggabungkan data mentah dari Excel menjadi struktur data pasien yang dipakai di seluruh dashboard
const dataPasien = dataPasienSumber.concat(dataPasienPoliBaru).map(p => ({
  no: p.no,
  noRM: p.noRM,
  nik: p.nik,
  nikSamar: samarkanNIK(p.nik),
  nama: p.nama,
  usia: p.usia,
  jenisKelamin: p.jenisKelamin,
  golDarah: p.golDarah,
  beratBadan: p.beratBadan,
  tinggiBadan: p.tinggiBadan,
  alamat: p.alamat,
  telepon: p.telepon,
  penjamin: p.penjamin,
  diagnosis: p.diagnosis,
  departemen: p.departemen,
  ruangan: p.ruangan,
  dokter: p.dokter,
  status: p.status,
  tanggal: parseTanggalIndo(p.tanggalStr),
}));

// Daftar dokter unik, diturunkan langsung dari data pasien asli (tersinkron otomatis)
const daftarDokter = [...new Set(dataPasien.map(p=>p.dokter))];

/* ================= KARTU STATISTIK ================= */
const totalPasien = dataPasien.length;
const jumlahRawatInap = dataPasien.filter(p=>["Rawat Inap","ICU"].includes(p.departemen)).length;
const jumlahKritis = dataPasien.filter(p=>p.status==="Kritis").length;
const rataRataUsia = Math.round(dataPasien.reduce((a,p)=>a+p.usia,0)/dataPasien.length);

const TOTAL_TEMPAT_TIDUR = 52; // kapasitas gabungan ICU (12) + Rawat Inap (40)
const persenOkupansi = Math.round((jumlahRawatInap/TOTAL_TEMPAT_TIDUR)*100);

const pasienBaruHariIni = dataPasien.filter(p=>p.tanggal.toDateString()===TANGGAL_HARI_INI.toDateString()).length;

const dataKartuStatistik = [
  {label:"Total Pasien Aktif", nilai: totalPasien, keterangan:`↑ ${pasienBaruHariIni} pasien baru hari ini`, kelasKeterangan:"", warna:"var(--primary)", warnaLatarIkon:"var(--info-bg)", warnaIkon:"var(--info)",
    ikon:'<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'},
  {label:"Rawat Inap & ICU", nilai: jumlahRawatInap, keterangan:`Okupansi tempat tidur ~${persenOkupansi}% dari ${TOTAL_TEMPAT_TIDUR} bed`, kelasKeterangan:"", warna:"var(--accent)", warnaLatarIkon:"var(--accent-bg)", warnaIkon:"var(--accent)",
    ikon:'<path d="M2 4h20v16H2z"/><path d="M2 9h20M9 21V9"/>'},
  {label:"Kondisi Kritis", nilai: jumlahKritis, keterangan:"Perlu pemantauan intensif", kelasKeterangan:"down", warna:"var(--danger)", warnaLatarIkon:"var(--danger-bg)", warnaIkon:"var(--danger)",
    ikon:'<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>'},
  {label:"Rata-rata Usia Pasien", nilai: rataRataUsia+" thn", keterangan:"Dari seluruh pasien aktif", kelasKeterangan:"", warna:"var(--success)", warnaLatarIkon:"var(--success-bg)", warnaIkon:"var(--success)",
    ikon:'<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'},
];

const elemenKartuStatistik = document.getElementById('statCards');
elemenKartuStatistik.innerHTML = dataKartuStatistik.map(s=>`
  <div class="stat-card" style="--bar-color:${s.warna}">
    <div class="stat-top">
      <span class="stat-label">${s.label}</span>
      <span class="stat-icon" style="--icon-bg:${s.warnaLatarIkon};--icon-color:${s.warnaIkon}">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${s.ikon}</svg>
      </span>
    </div>
    <div class="stat-value">${s.nilai}</div>
    <div class="stat-sub"><b class="${s.kelasKeterangan}">${s.keterangan}</b></div>
  </div>
`).join('');

/* ================= GRAFIK ================= */
Chart.defaults.font.family = "'IBM Plex Sans', sans-serif";
Chart.defaults.color = "#66797F";

// Grafik jumlah pasien per departemen
const jumlahPerDepartemen = daftarDepartemen.map(d => ({
  nama: d.nama,
  jumlah: dataPasien.filter(p=>p.departemen===d.nama).length
}));

new Chart(document.getElementById('deptChart'), {
  type: 'bar',
  data: {
    labels: jumlahPerDepartemen.map(d=>d.nama),
    datasets: [{
      label: 'Jumlah Pasien',
      data: jumlahPerDepartemen.map(d=>d.jumlah),
      backgroundColor: '#14677A',
      borderRadius: 4,
      maxBarThickness: 34,
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { display:false }, tooltip:{ callbacks:{ label: (c)=>` ${c.parsed.y} pasien` } } },
    scales: {
      x: { grid:{display:false}, ticks:{font:{size:10.5}, maxRotation:20, minRotation:0} },
      y: { beginAtZero:true, ticks:{stepSize:5, precision:0}, grid:{color:'#EEF2F2'} }
    }
  }
});

// Grafik donat distribusi status pasien
const warnaStatus = { "Kritis":"#CF4B41", "Observasi":"#D69A1F", "Stabil":"#25966B", "Pemulihan":"#2B6D9E" };
const jumlahPerStatus = daftarStatus.map(s => dataPasien.filter(p=>p.status===s).length);

new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: daftarStatus,
    datasets: [{
      data: jumlahPerStatus,
      backgroundColor: daftarStatus.map(s=>warnaStatus[s]),
      borderWidth: 2,
      borderColor: '#fff',
    }]
  },
  options: {
    responsive:true, maintainAspectRatio:false, cutout:'68%',
    plugins:{ legend:{display:false}, tooltip:{ callbacks:{ label:(c)=>` ${c.label}: ${c.parsed} pasien` } } }
  }
});

document.getElementById('statusLegend').innerHTML = daftarStatus.map(s=>{
  const persen = Math.round((dataPasien.filter(p=>p.status===s).length/totalPasien)*100);
  return `<span><i style="background:${warnaStatus[s]}"></i>${s} — ${persen}%</span>`;
}).join('');

// Grafik tren kunjungan 7 hari terakhir
const labelTren = [];
const dataTren = [];
for(let i=6;i>=0;i--){
  const tanggal = new Date(TANGGAL_HARI_INI);
  tanggal.setDate(tanggal.getDate()-i);
  const label = `${tambahNolDiDepan(tanggal.getDate())} ${NAMA_BULAN[tanggal.getMonth()]}`;
  labelTren.push(label);
  const jumlahMasuk = dataPasien.filter(p=> p.tanggal.toDateString() === tanggal.toDateString()).length;
  dataTren.push(jumlahMasuk);
}

new Chart(document.getElementById('trendChart'), {
  type: 'line',
  data: {
    labels: labelTren,
    datasets: [{
      label:'Pasien Masuk',
      data: dataTren,
      borderColor:'#DD8A1F',
      backgroundColor:'rgba(221,138,31,0.10)',
      borderWidth:2,
      fill:true,
      tension:0.35,
      pointRadius:4,
      pointBackgroundColor:'#DD8A1F',
      pointBorderColor:'#fff',
      pointBorderWidth:2,
    }]
  },
  options: {
    responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{display:false}, tooltip:{ callbacks:{ label:(c)=>` ${c.parsed.y} pasien masuk` } } },
    scales:{
      x:{ grid:{display:false} },
      y:{ beginAtZero:true, ticks:{stepSize:1, precision:0}, grid:{color:'#EEF2F2'} }
    }
  }
});

/* ================= TABEL PASIEN ================= */
const elemenFilterDepartemen = document.getElementById('deptFilter');
daftarDepartemen.forEach(d=>{
  const opsi = document.createElement('option');
  opsi.value = d.nama; opsi.textContent = d.nama;
  elemenFilterDepartemen.appendChild(opsi);
});

const inputPencarian = document.getElementById('searchInput');
const elemenFilterStatus = document.getElementById('statusFilter');
const isiTabel = document.getElementById('tableBody');
const jumlahDitampilkanTeks = document.getElementById('tableCount');
const infoHalaman = document.getElementById('pageInfo');
const elemenPaginasi = document.getElementById('pager');

const JUMLAH_PER_HALAMAN = 8;
let halamanSekarang = 1;

function kelasBadgeStatus(s){
  return { "Kritis":"kritis","Observasi":"observasi","Stabil":"stabil","Pemulihan":"pemulihan" }[s];
}

// Menyaring data pasien berdasarkan kata kunci pencarian, status, dan departemen yang dipilih
function ambilDataTerfilter(){
  const kataKunci = inputPencarian.value.trim().toLowerCase();
  const statusTerpilih = elemenFilterStatus.value;
  const departemenTerpilih = elemenFilterDepartemen.value;
  return dataPasien.filter(p=>{
    const cocokPencarian = !kataKunci || p.nama.toLowerCase().includes(kataKunci) || p.diagnosis.toLowerCase().includes(kataKunci);
    const cocokStatus = statusTerpilih==="Semua" || p.status===statusTerpilih;
    const cocokDepartemen = departemenTerpilih==="Semua" || p.departemen===departemenTerpilih;
    return cocokPencarian && cocokStatus && cocokDepartemen;
  });
}

// Menggambar ulang isi tabel sesuai halaman dan filter yang sedang aktif
function tampilkanTabel(){
  const dataTerfilter = ambilDataTerfilter();
  const totalHalaman = Math.max(1, Math.ceil(dataTerfilter.length / JUMLAH_PER_HALAMAN));
  if(halamanSekarang > totalHalaman) halamanSekarang = totalHalaman;
  const awalData = (halamanSekarang-1)*JUMLAH_PER_HALAMAN;
  const dataHalamanIni = dataTerfilter.slice(awalData, awalData+JUMLAH_PER_HALAMAN);

  isiTabel.innerHTML = dataHalamanIni.map(p=>`
    <tr>
      <td class="mono" style="color:var(--muted-2)">${p.no}</td>
      <td class="pname">${p.nama}</td>
      <td>${p.usia} thn <span class="psub">/ ${p.jenisKelamin}</span></td>
      <td>${p.diagnosis}</td>
      <td><span class="dept-chip">${p.departemen}</span></td>
      <td class="mono">${p.ruangan}</td>
      <td>${p.dokter}</td>
      <td><span class="badge ${kelasBadgeStatus(p.status)}">${p.status}</span></td>
      <td class="mono">${formatTanggal(p.tanggal)}</td>
    </tr>
  `).join('') || `<tr><td colspan="9" style="text-align:center;color:var(--muted-2);padding:28px;">Tidak ada pasien yang cocok dengan pencarian.</td></tr>`;

  jumlahDitampilkanTeks.textContent = `Menampilkan ${dataHalamanIni.length} dari ${dataTerfilter.length} pasien`;
  infoHalaman.textContent = `Halaman ${halamanSekarang} dari ${totalHalaman}`;

  elemenPaginasi.innerHTML = `
    <button id="prevBtn" ${halamanSekarang===1?'disabled':''} aria-label="Halaman sebelumnya">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
    </button>
    <span class="pnum">${halamanSekarang} / ${totalHalaman}</span>
    <button id="nextBtn" ${halamanSekarang===totalHalaman?'disabled':''} aria-label="Halaman berikutnya">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
    </button>
  `;
  document.getElementById('prevBtn').onclick = ()=>{ halamanSekarang--; tampilkanTabel(); };
  document.getElementById('nextBtn').onclick = ()=>{ halamanSekarang++; tampilkanTabel(); };
}

inputPencarian.addEventListener('input', ()=>{ halamanSekarang=1; tampilkanTabel(); });
elemenFilterStatus.addEventListener('change', ()=>{ halamanSekarang=1; tampilkanTabel(); });
elemenFilterDepartemen.addEventListener('change', ()=>{ halamanSekarang=1; tampilkanTabel(); });

tampilkanTabel();

/* ================= NAVIGASI ANTAR HALAMAN ================= */
const PASSWORD_DATA_PASIEN = "uniba2026"; // ganti kata sandi di sini jika perlu
let AUTO_LOCK_PASIEN = true;
let pasienTerbuka = false;

function gantiTampilan(namaView){
  document.querySelectorAll('.view').forEach(v=>v.classList.remove('active'));
  document.getElementById('view-'+namaView).classList.add('active');
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.toggle('active', n.dataset.view===namaView));

  // Mengunci kembali halaman Data Pasien setiap kali berpindah menu (jika opsi aktif)
  if(namaView !== 'pasien' && AUTO_LOCK_PASIEN && pasienTerbuka){
    kunciKembaliPasien();
  }
  // Memuat/menyegarkan isi halaman saat pertama kali dibuka
  if(namaView === 'rekam-medis') tampilkanRekamMedis();
  if(namaView === 'jadwal') tampilkanJadwalDokter();
  if(namaView === 'ruang') tampilkanRuangBed();
  if(namaView === 'statistik') tampilkanStatistik();
  if(namaView === 'pengaturan') tampilkanPengaturan();

  window.scrollTo({top:0, behavior:'instant'});
}
// Tampilkan halaman Dashboard sebagai halaman awal
gantiTampilan('dashboard');

/* ================= HALAMAN: DATA PASIEN (TERKUNCI PASSWORD) ================= */
function bukaKunciPasien(){
  const input = document.getElementById('inputPasswordPasien');
  const pesanError = document.getElementById('pesanErrorPasien');
  if(input.value === PASSWORD_DATA_PASIEN){
    pasienTerbuka = true;
    document.getElementById('lockScreenPasien').style.display = 'none';
    document.getElementById('kontenPasien').style.display = 'block';
    pesanError.textContent = '';
    input.value = '';
    inisialisasiTabelPasien();
  } else {
    pesanError.textContent = 'Kata sandi salah. Silakan coba lagi.';
    input.value = '';
    input.focus();
  }
}
function kunciKembaliPasien(){
  pasienTerbuka = false;
  document.getElementById('lockScreenPasien').style.display = 'block';
  document.getElementById('kontenPasien').style.display = 'none';
  document.getElementById('pesanErrorPasien').textContent = '';
}

let halamanPasien = 1;
const PER_HALAMAN_PASIEN = 8;
let tabelPasienSiap = false;

function inisialisasiTabelPasien(){
  if(tabelPasienSiap) { tampilkanTabelPasien(); return; }
  tabelPasienSiap = true;

  const elemenDeptFilterPasien = document.getElementById('deptFilterPasien');
  daftarDepartemen.forEach(d=>{
    const opsi = document.createElement('option');
    opsi.value = d.nama; opsi.textContent = d.nama;
    elemenDeptFilterPasien.appendChild(opsi);
  });

  document.getElementById('searchInputPasien').addEventListener('input', ()=>{ halamanPasien=1; tampilkanTabelPasien(); });
  document.getElementById('statusFilterPasien').addEventListener('change', ()=>{ halamanPasien=1; tampilkanTabelPasien(); });
  document.getElementById('deptFilterPasien').addEventListener('change', ()=>{ halamanPasien=1; tampilkanTabelPasien(); });

  tampilkanTabelPasien();
}

function ambilDataPasienTerfilter(){
  const kataKunci = document.getElementById('searchInputPasien').value.trim().toLowerCase();
  const statusTerpilih = document.getElementById('statusFilterPasien').value;
  const departemenTerpilih = document.getElementById('deptFilterPasien').value;
  return dataPasien.filter(p=>{
    const cocokPencarian = !kataKunci || p.nama.toLowerCase().includes(kataKunci) || p.diagnosis.toLowerCase().includes(kataKunci);
    const cocokStatus = statusTerpilih==="Semua" || p.status===statusTerpilih;
    const cocokDepartemen = departemenTerpilih==="Semua" || p.departemen===departemenTerpilih;
    return cocokPencarian && cocokStatus && cocokDepartemen;
  });
}

function tampilkanTabelPasien(){
  const dataTerfilter = ambilDataPasienTerfilter();
  const totalHalaman = Math.max(1, Math.ceil(dataTerfilter.length / PER_HALAMAN_PASIEN));
  if(halamanPasien > totalHalaman) halamanPasien = totalHalaman;
  const awal = (halamanPasien-1)*PER_HALAMAN_PASIEN;
  const dataHalamanIni = dataTerfilter.slice(awal, awal+PER_HALAMAN_PASIEN);

  document.getElementById('tableBodyPasien').innerHTML = dataHalamanIni.map(p=>`
    <tr>
      <td class="mono" style="color:var(--muted-2)">${p.no}</td>
      <td class="mono">${p.noRM}</td>
      <td class="mono">${p.nikSamar}</td>
      <td class="pname">${p.nama}</td>
      <td>${p.usia} thn <span class="psub">/ ${p.jenisKelamin}</span></td>
      <td>${p.golDarah}</td>
      <td>${p.beratBadan}kg / ${p.tinggiBadan}cm</td>
      <td>${p.alamat}</td>
      <td class="mono">${p.telepon}</td>
      <td>${p.penjamin}</td>
      <td>${p.diagnosis}</td>
      <td><span class="dept-chip">${p.departemen}</span></td>
      <td class="mono">${p.ruangan}</td>
      <td>${p.dokter}</td>
      <td><span class="badge ${kelasBadgeStatus(p.status)}">${p.status}</span></td>
      <td class="mono">${formatTanggal(p.tanggal)}</td>
    </tr>
  `).join('') || `<tr><td colspan="16" style="text-align:center;color:var(--muted-2);padding:28px;">Tidak ada pasien yang cocok dengan pencarian.</td></tr>`;

  document.getElementById('tableCountPasien').textContent = `Menampilkan ${dataHalamanIni.length} dari ${dataTerfilter.length} pasien`;
  document.getElementById('pageInfoPasien').textContent = `Halaman ${halamanPasien} dari ${totalHalaman}`;

  document.getElementById('pagerPasien').innerHTML = `
    <button id="prevBtnPasien" ${halamanPasien===1?'disabled':''} aria-label="Halaman sebelumnya">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
    </button>
    <span class="pnum">${halamanPasien} / ${totalHalaman}</span>
    <button id="nextBtnPasien" ${halamanPasien===totalHalaman?'disabled':''} aria-label="Halaman berikutnya">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
    </button>
  `;
  document.getElementById('prevBtnPasien').onclick = ()=>{ halamanPasien--; tampilkanTabelPasien(); };
  document.getElementById('nextBtnPasien').onclick = ()=>{ halamanPasien++; tampilkanTabelPasien(); };
}

/* ================= HALAMAN: REKAM MEDIS ================= */
let halamanRekam = 1;
const PER_HALAMAN_REKAM = 10;
let rekamSiap = false;

function tampilkanRekamMedis(){
  if(!rekamSiap){
    rekamSiap = true;
    document.getElementById('searchInputRekam').addEventListener('input', ()=>{ halamanRekam=1; renderRekamMedis(); });
  }
  renderRekamMedis();
}

function renderRekamMedis(){
  const kataKunci = document.getElementById('searchInputRekam').value.trim().toLowerCase();
  const dataTerfilter = dataPasien.filter(p=> !kataKunci || p.nama.toLowerCase().includes(kataKunci) || p.diagnosis.toLowerCase().includes(kataKunci));
  const totalHalaman = Math.max(1, Math.ceil(dataTerfilter.length / PER_HALAMAN_REKAM));
  if(halamanRekam > totalHalaman) halamanRekam = totalHalaman;
  const awal = (halamanRekam-1)*PER_HALAMAN_REKAM;
  const dataHalamanIni = dataTerfilter.slice(awal, awal+PER_HALAMAN_REKAM);

  document.getElementById('tableBodyRekam').innerHTML = dataHalamanIni.map(p=>`
    <tr>
      <td class="mono" style="color:var(--muted-2)">${p.no}</td>
      <td class="pname">${p.nama}</td>
      <td>${p.diagnosis}</td>
      <td><span class="dept-chip">${p.departemen}</span></td>
      <td>${p.dokter}</td>
      <td><span class="badge ${kelasBadgeStatus(p.status)}">${p.status}</span></td>
      <td class="mono">${formatTanggal(p.tanggal)}</td>
    </tr>
  `).join('') || `<tr><td colspan="7" style="text-align:center;color:var(--muted-2);padding:28px;">Tidak ada catatan yang cocok.</td></tr>`;

  document.getElementById('tableCountRekam').textContent = `Menampilkan ${dataHalamanIni.length} dari ${dataTerfilter.length} catatan`;
  document.getElementById('pageInfoRekam').textContent = `Halaman ${halamanRekam} dari ${totalHalaman}`;
  document.getElementById('pagerRekam').innerHTML = `
    <button id="prevBtnRekam" ${halamanRekam===1?'disabled':''} aria-label="Halaman sebelumnya">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
    </button>
    <span class="pnum">${halamanRekam} / ${totalHalaman}</span>
    <button id="nextBtnRekam" ${halamanRekam===totalHalaman?'disabled':''} aria-label="Halaman berikutnya">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
    </button>
  `;
  document.getElementById('prevBtnRekam').onclick = ()=>{ halamanRekam--; renderRekamMedis(); };
  document.getElementById('nextBtnRekam').onclick = ()=>{ halamanRekam++; renderRekamMedis(); };
}

/* ================= HALAMAN: JADWAL DOKTER ================= */
const HARI_PRAKTIK = ["Senin, Rabu, Jumat 08:00–14:00", "Selasa, Kamis, Sabtu 08:00–14:00", "Senin, Kamis 14:00–20:00", "Selasa, Jumat 14:00–20:00"];
let jadwalSiap = false;

function tampilkanJadwalDokter(){
  if(jadwalSiap) return;
  jadwalSiap = true;

  const barisJadwal = daftarDokter.map((dokter, i)=>{
    const pasienDokterIni = dataPasien.filter(p=>p.dokter===dokter);
    // Departemen utama = departemen tempat dokter paling banyak menangani pasien saat ini
    const hitungDept = {};
    pasienDokterIni.forEach(p=> hitungDept[p.departemen] = (hitungDept[p.departemen]||0)+1);
    const deptUtama = Object.keys(hitungDept).sort((a,b)=>hitungDept[b]-hitungDept[a])[0] || "-";
    const spesialisasi = dokter.includes(',') ? dokter.split(',')[1].trim() : "Umum";
    return {dokter, deptUtama, spesialisasi, jadwal: HARI_PRAKTIK[i % HARI_PRAKTIK.length], jumlahPasien: pasienDokterIni.length};
  }).sort((a,b)=>b.jumlahPasien - a.jumlahPasien);

  document.getElementById('tableBodyJadwal').innerHTML = barisJadwal.map(d=>`
    <tr>
      <td class="pname">${d.dokter}</td>
      <td>${d.spesialisasi}</td>
      <td><span class="dept-chip">${d.deptUtama}</span></td>
      <td>${d.jadwal}</td>
      <td class="mono">${d.jumlahPasien} pasien</td>
    </tr>
  `).join('');
}

/* ================= HALAMAN: RUANG & BED ================= */
const KAPASITAS_DEPARTEMEN = {
  "IGD": 20, "Poli Umum": 24, "Poli Anak": 16, "Poli Penyakit Dalam": 20,
  "Poli Bedah": 18, "ICU": 12, "Rawat Inap": 40,
  "Poli Mata": 12, "Poli Gigi": 12, "Poli THT": 12,
};
let ruangSiap = false;

function tampilkanRuangBed(){
  if(ruangSiap) return;
  ruangSiap = true;

  const html = daftarDepartemen.map(d=>{
    const terisi = dataPasien.filter(p=>p.departemen===d.nama).length;
    const kapasitas = KAPASITAS_DEPARTEMEN[d.nama] || 20;
    const persen = Math.min(100, Math.round((terisi/kapasitas)*100));
    const warna = persen >= 90 ? 'var(--danger)' : persen >= 70 ? 'var(--warning)' : 'var(--success)';
    return `
      <div class="bed-card">
        <div class="bed-top">
          <span class="bed-name">${d.nama}</span>
          <span class="bed-count">${terisi} / ${kapasitas}</span>
        </div>
        <div class="bar-track"><div class="bar-fill" style="width:${persen}%;background:${warna}"></div></div>
        <div class="bed-note">Okupansi ${persen}%</div>
      </div>
    `;
  }).join('');
  document.getElementById('bedGrid').innerHTML = html;
}

/* ================= HALAMAN: STATISTIK ================= */
let statistikSiap = false;

function tampilkanStatistik(){
  if(statistikSiap) return;
  statistikSiap = true;

  // Jenis kelamin
  const jumlahL = dataPasien.filter(p=>p.jenisKelamin==="L").length;
  const jumlahP = dataPasien.filter(p=>p.jenisKelamin==="P").length;
  new Chart(document.getElementById('genderChart'), {
    type:'doughnut',
    data:{ labels:['Laki-laki','Perempuan'], datasets:[{ data:[jumlahL,jumlahP], backgroundColor:['#14677A','#DD8A1F'], borderWidth:2, borderColor:'#fff' }] },
    options:{ responsive:true, maintainAspectRatio:false, cutout:'62%', plugins:{ legend:{position:'bottom', labels:{boxWidth:10, font:{size:11}}} } }
  });

  // Golongan darah
  const daftarGolDarah = [...new Set(dataPasien.map(p=>p.golDarah))].sort();
  const jumlahGolDarah = daftarGolDarah.map(g=>dataPasien.filter(p=>p.golDarah===g).length);
  new Chart(document.getElementById('golDarahChart'), {
    type:'bar',
    data:{ labels:daftarGolDarah, datasets:[{ data:jumlahGolDarah, backgroundColor:'#25966B', borderRadius:4, maxBarThickness:30 }] },
    options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{ y:{beginAtZero:true, ticks:{stepSize:5, precision:0}, grid:{color:'#EEF2F2'}}, x:{grid:{display:false}} } }
  });

  // 5 diagnosis terbanyak
  const hitungDiagnosis = {};
  dataPasien.forEach(p=> hitungDiagnosis[p.diagnosis] = (hitungDiagnosis[p.diagnosis]||0)+1);
  const top5Diagnosis = Object.entries(hitungDiagnosis).sort((a,b)=>b[1]-a[1]).slice(0,5);
  new Chart(document.getElementById('diagnosisChart'), {
    type:'bar',
    data:{ labels:top5Diagnosis.map(d=>d[0]), datasets:[{ data:top5Diagnosis.map(d=>d[1]), backgroundColor:'#2B6D9E', borderRadius:4 }] },
    options:{ indexAxis:'y', responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{ x:{beginAtZero:true, ticks:{stepSize:1, precision:0}, grid:{color:'#EEF2F2'}}, y:{grid:{display:false}, ticks:{font:{size:11}}} } }
  });

  // Distribusi penjamin / asuransi
  const hitungPenjamin = {};
  dataPasien.forEach(p=> hitungPenjamin[p.penjamin] = (hitungPenjamin[p.penjamin]||0)+1);
  const labelPenjamin = Object.keys(hitungPenjamin);
  const warnaPenjamin = ['#14677A','#DD8A1F','#25966B','#2B6D9E','#CF4B41','#8A9AA0'];
  new Chart(document.getElementById('penjaminChart'), {
    type:'doughnut',
    data:{ labels:labelPenjamin, datasets:[{ data:Object.values(hitungPenjamin), backgroundColor:warnaPenjamin, borderWidth:2, borderColor:'#fff' }] },
    options:{ responsive:true, maintainAspectRatio:false, cutout:'62%', plugins:{legend:{display:false}} }
  });
  document.getElementById('penjaminLegend').innerHTML = labelPenjamin.map((label,i)=>{
    const persen = Math.round((hitungPenjamin[label]/totalPasien)*100);
    return `<span><i style="background:${warnaPenjamin[i % warnaPenjamin.length]}"></i>${label} — ${persen}%</span>`;
  }).join('');
}

/* ================= HALAMAN: PENGATURAN ================= */
let pengaturanSiap = false;

function tampilkanPengaturan(){
  if(pengaturanSiap) return;
  pengaturanSiap = true;

  const info = [
    {k:"Nama Sistem", v:"ARS — Aplikasi Rumah Sakit"},
    {k:"Rumah Sakit", v:"RS Nusantara Medika Husada"},
    {k:"Versi", v:"1.0.0"},
    {k:"Total Data Pasien Terhubung", v:`${totalPasien} pasien`},
    {k:"Sumber Data", v:"Excel — Data_Pasien_100_Lengkap_Vitals_RS_Nusantara.xlsx"},
    {k:"Terakhir Diperbarui", v: formatTanggal(TANGGAL_HARI_INI)},
    {k:"Admin Aktif", v:"M. Ibrahim (Baim)"},
  ];
  document.getElementById('infoSistemList').innerHTML = info.map(i=>`
    <div class="settings-kv"><span class="k">${i.k}</span><span class="v">${i.v}</span></div>
  `).join('');
}
</script>
</body>
</html>