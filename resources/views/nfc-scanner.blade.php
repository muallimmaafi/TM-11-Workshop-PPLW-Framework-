<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sistem Absensi NFC</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --blue: #2563eb;
      --blue-light: #eff6ff;
      --blue-mid: #bfdbfe;
      --sidebar-w: 220px;
      --header-h: 60px;
      --gray-50: #f9fafb;
      --gray-100: #f3f4f6;
      --gray-200: #e5e7eb;
      --gray-400: #9ca3af;
      --gray-600: #4b5563;
      --gray-800: #1f2937;
      --success: #16a34a;
      --success-bg: #f0fdf4;
      --warning: #d97706;
      --warning-bg: #fffbeb;
      --danger: #dc2626;
      --danger-bg: #fef2f2;
      --purple: #7c3aed;
      --purple-bg: #f5f3ff;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--gray-50);
      color: var(--gray-800);
      display: flex;
      min-height: 100vh;
      font-size: 14px;
    }

    /* ── Sidebar ── */
    .sidebar {
      width: var(--sidebar-w);
      background: #fff;
      border-right: 1px solid var(--gray-200);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      z-index: 100;
    }

    .sidebar-brand {
      height: var(--header-h);
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 0 20px;
      border-bottom: 1px solid var(--gray-200);
    }

    .brand-icon {
      width: 32px;
      height: 32px;
      background: var(--blue);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 16px;
      font-weight: 700;
      flex-shrink: 0;
    }

    .brand-name {
      font-size: 14px;
      font-weight: 700;
      color: var(--gray-800);
      line-height: 1.2;
    }

    .brand-sub {
      font-size: 11px;
      color: var(--gray-400);
      font-weight: 400;
    }

    .sidebar-menu {
      padding: 16px 12px;
      display: flex;
      flex-direction: column;
      gap: 2px;
      flex: 1;
    }

    .menu-label {
      font-size: 10px;
      font-weight: 600;
      color: var(--gray-400);
      text-transform: uppercase;
      letter-spacing: .08em;
      padding: 8px 8px 4px;
    }

    .menu-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 9px 12px;
      border-radius: 8px;
      cursor: pointer;
      color: var(--gray-600);
      font-size: 13px;
      font-weight: 500;
      transition: all .15s;
      border: none;
      background: none;
      width: 100%;
      text-align: left;
    }

    .menu-item:hover {
      background: var(--gray-100);
      color: var(--gray-800);
    }

    .menu-item.active {
      background: var(--blue-light);
      color: var(--blue);
    }

    .menu-item .icon {
      width: 18px;
      height: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
    }

    .sidebar-footer {
      padding: 16px;
      border-top: 1px solid var(--gray-200);
    }

    .nfc-status {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 12px;
      background: var(--gray-50);
      border-radius: 8px;
      border: 1px solid var(--gray-200);
    }

    .status-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--gray-400);
      flex-shrink: 0;
    }

    .status-dot.active {
      background: var(--success);
      animation: blink 1.5s infinite;
    }

    @keyframes blink {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: .4;
      }
    }

    .status-text {
      font-size: 12px;
      color: var(--gray-600);
    }

    /* ── Main ── */
    .main {
      margin-left: var(--sidebar-w);
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .topbar {
      height: var(--header-h);
      background: #fff;
      border-bottom: 1px solid var(--gray-200);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 28px;
      position: sticky;
      top: 0;
      z-index: 50;
    }

    .page-title {
      font-size: 16px;
      font-weight: 600;
      color: var(--gray-800);
    }

    .page-sub {
      font-size: 12px;
      color: var(--gray-400);
      margin-top: 1px;
    }

    .topbar-right {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .date-badge {
      font-size: 12px;
      color: var(--gray-600);
      background: var(--gray-100);
      padding: 5px 10px;
      border-radius: 6px;
      border: 1px solid var(--gray-200);
    }

    .content {
      padding: 28px;
      flex: 1;
    }

    /* ── Panel ── */
    .panel {
      display: none;
    }

    .panel.active {
      display: block;
    }

    /* ── Stat cards ── */
    .stat-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      margin-bottom: 24px;
    }

    .stat-card {
      background: #fff;
      border: 1px solid var(--gray-200);
      border-radius: 12px;
      padding: 18px 20px;
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .stat-icon {
      width: 42px;
      height: 42px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }

    .stat-icon.blue {
      background: var(--blue-light);
    }

    .stat-icon.green {
      background: var(--success-bg);
    }

    .stat-icon.amber {
      background: var(--warning-bg);
    }

    .stat-val {
      font-size: 24px;
      font-weight: 700;
      line-height: 1;
      color: var(--gray-800);
    }

    .stat-lbl {
      font-size: 12px;
      color: var(--gray-400);
      margin-top: 3px;
    }

    /* ── Card ── */
    .card {
      background: #fff;
      border: 1px solid var(--gray-200);
      border-radius: 12px;
      overflow: hidden;
    }

    .card-header {
      padding: 16px 20px;
      border-bottom: 1px solid var(--gray-200);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .card-title {
      font-size: 14px;
      font-weight: 600;
      color: var(--gray-800);
    }

    .card-body {
      padding: 20px;
    }

    /* ── Scanner area ── */
    .scanner-layout {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .nfc-area {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 16px;
      padding: 40px 20px;
      border: 2px dashed var(--gray-200);
      border-radius: 12px;
      background: var(--gray-50);
      transition: all .3s;
      min-height: 260px;
    }

    .nfc-area.scanning {
      border-color: var(--blue);
      background: var(--blue-light);
    }

    .nfc-area.success {
      border-color: var(--success);
      background: var(--success-bg);
    }

    .nfc-area.warning {
      border-color: var(--warning);
      background: var(--warning-bg);
    }

    .nfc-area.error {
      border-color: var(--danger);
      background: var(--danger-bg);
    }

    .nfc-circle {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      background: #fff;
      border: 2px solid var(--gray-200);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 38px;
      transition: all .3s;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
    }

    .nfc-area.scanning .nfc-circle {
      border-color: var(--blue);
      animation: ring-pulse 1.5s ease-in-out infinite;
    }

    @keyframes ring-pulse {

      0%,
      100% {
        box-shadow: 0 0 0 0 rgba(37, 99, 235, .2);
      }

      50% {
        box-shadow: 0 0 0 14px rgba(37, 99, 235, 0);
      }
    }

    .nfc-hint {
      font-size: 13px;
      color: var(--gray-400);
      text-align: center;
      line-height: 1.6;
    }

    .nfc-area.scanning .nfc-hint {
      color: var(--blue);
    }

    /* ── Form ── */
    .form-group {
      display: flex;
      flex-direction: column;
      gap: 5px;
      margin-bottom: 14px;
    }

    .form-label {
      font-size: 12px;
      font-weight: 500;
      color: var(--gray-600);
    }

    .form-input {
      padding: 9px 12px;
      border: 1px solid var(--gray-200);
      border-radius: 8px;
      font-family: 'Inter', sans-serif;
      font-size: 13px;
      color: var(--gray-800);
      background: #fff;
      outline: none;
      transition: border-color .15s;
    }

    .form-input:focus {
      border-color: var(--blue);
    }

    .form-select {
      padding: 9px 12px;
      border: 1px solid var(--gray-200);
      border-radius: 8px;
      font-family: 'Inter', sans-serif;
      font-size: 13px;
      color: var(--gray-800);
      background: #fff;
      outline: none;
      transition: border-color .15s;
      width: 100%;
    }

    .form-select:focus {
      border-color: var(--blue);
    }

    /* ── Buttons ── */
    .btn {
      padding: 10px 18px;
      border-radius: 8px;
      font-family: 'Inter', sans-serif;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      border: none;
      transition: all .15s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      width: 100%;
      justify-content: center;
    }

    .btn-primary {
      background: var(--blue);
      color: #fff;
    }

    .btn-primary:hover:not(:disabled) {
      background: #1d4ed8;
    }

    .btn-primary:disabled {
      opacity: .5;
      cursor: not-allowed;
    }

    .btn-danger {
      background: var(--blue);
      color: #fff;
    }

    .btn-stop {
      background: #fff;
      color: var(--danger);
      border: 1px solid var(--danger);
    }

    .btn-stop:hover {
      background: var(--danger-bg);
    }

    .btn-outline {
      background: #fff;
      color: var(--gray-600);
      border: 1px solid var(--gray-200);
    }

    .btn-outline:hover {
      background: var(--gray-50);
    }

    .btn-purple {
      background: var(--purple);
      color: #fff;
    }

    .btn-purple:hover:not(:disabled) {
      background: #6d28d9;
    }

    .btn-purple:disabled {
      opacity: .5;
      cursor: not-allowed;
    }

    /* ── Result card ── */
    .result-info {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .result-header {
      display: flex;
      align-items: center;
      gap: 10px;
      padding-bottom: 14px;
      border-bottom: 1px solid var(--gray-100);
    }

    .avatar {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: var(--blue-light);
      color: var(--blue);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      font-weight: 700;
      flex-shrink: 0;
    }

    .result-name {
      font-size: 15px;
      font-weight: 600;
    }

    .result-nim {
      font-size: 12px;
      color: var(--gray-400);
      margin-top: 2px;
    }

    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .info-item {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    .info-label {
      font-size: 11px;
      color: var(--gray-400);
      text-transform: uppercase;
      letter-spacing: .05em;
    }

    .info-value {
      font-size: 13px;
      font-weight: 500;
      color: var(--gray-800);
    }

    .info-value.blue {
      color: var(--blue);
    }

    /* ── Badge / Pill ── */
    .badge {
      display: inline-flex;
      align-items: center;
      padding: 3px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 600;
    }

    .badge-success {
      background: var(--success-bg);
      color: var(--success);
    }

    .badge-warning {
      background: var(--warning-bg);
      color: var(--warning);
    }

    .badge-danger {
      background: var(--danger-bg);
      color: var(--danger);
    }

    .badge-purple {
      background: var(--purple-bg);
      color: var(--purple);
    }

    .badge-blue {
      background: var(--blue-light);
      color: var(--blue);
    }

    /* ── Log ── */
    .log-list {
      list-style: none;
    }

    .log-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 10px 20px;
      border-bottom: 1px solid var(--gray-100);
      font-size: 13px;
    }

    .log-item:last-child {
      border-bottom: none;
    }

    .log-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      flex-shrink: 0;
      margin-top: 4px;
    }

    .log-dot.ok {
      background: var(--success);
    }

    .log-dot.dup {
      background: var(--purple);
    }

    .log-dot.err {
      background: var(--danger);
    }

    .log-msg {
      flex: 1;
      color: var(--gray-800);
    }

    .log-time {
      font-size: 11px;
      color: var(--gray-400);
      flex-shrink: 0;
    }

    .log-empty {
      padding: 32px 20px;
      text-align: center;
      color: var(--gray-400);
      font-size: 13px;
    }

    /* ── Table ── */
    .table-wrap {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
    }

    thead th {
      padding: 10px 16px;
      text-align: left;
      font-size: 11px;
      font-weight: 600;
      color: var(--gray-400);
      text-transform: uppercase;
      letter-spacing: .06em;
      background: var(--gray-50);
      border-bottom: 1px solid var(--gray-200);
    }

    tbody td {
      padding: 12px 16px;
      border-bottom: 1px solid var(--gray-100);
      color: var(--gray-800);
    }

    tbody tr:last-child td {
      border-bottom: none;
    }

    tbody tr:hover td {
      background: var(--gray-50);
    }

    .td-name {
      font-weight: 500;
    }

    .td-mono {
      font-family: 'Courier New', monospace;
      font-size: 12px;
      color: var(--gray-600);
    }

    /* ── Serial preview ── */
    .serial-box {
      background: var(--gray-50);
      border: 1px dashed var(--gray-200);
      border-radius: 8px;
      padding: 10px 12px;
      font-family: 'Courier New', monospace;
      font-size: 12px;
      color: var(--gray-400);
      min-height: 38px;
      display: flex;
      align-items: center;
    }

    .serial-box.has-data {
      color: var(--blue);
      border-color: var(--blue);
      background: var(--blue-light);
    }

    /* ── Empty state ── */
    .empty-state {
      padding: 48px 20px;
      text-align: center;
    }

    .empty-icon {
      font-size: 36px;
      margin-bottom: 10px;
    }

    .empty-text {
      font-size: 13px;
      color: var(--gray-400);
    }

    /* ── Toast ── */
    .toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: var(--gray-800);
      color: #fff;
      padding: 12px 18px;
      border-radius: 10px;
      font-size: 13px;
      font-weight: 500;
      opacity: 0;
      pointer-events: none;
      transform: translateY(8px);
      transition: all .25s;
      z-index: 999;
      max-width: 300px;
    }

    .toast.show {
      opacity: 1;
      transform: translateY(0);
    }

    .mb-16 {
      margin-bottom: 16px;
    }

    .mb-20 {
      margin-bottom: 20px;
    }

    .flex-between {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .gap-8 {
      gap: 8px;
    }

    .flex {
      display: flex;
      align-items: center;
    }
  </style>
</head>

<body>

  <!-- ── Sidebar ─────────────────────────────────────────── -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon">N</div>
      <div>
        <div class="brand-name">NFC Absensi</div>
        <div class="brand-sub">Sistem Kehadiran</div>
      </div>
    </div>

    <nav class="sidebar-menu">
      <div class="menu-label">Menu</div>
      <button class="menu-item active" onclick="switchPage('scan')">
        <span class="icon">📡</span> Scan NFC
      </button>
      <button class="menu-item" onclick="switchPage('rekap')">
        <span class="icon">📊</span> Rekap Hari Ini
      </button>
      <button class="menu-item" onclick="switchPage('daftar')">
        <span class="icon">🪪</span> Daftar Kartu
      </button>
    </nav>

    <div class="sidebar-footer">
      <div class="nfc-status">
        <div class="status-dot" id="statusDot"></div>
        <span class="status-text" id="statusText">NFC tidak aktif</span>
      </div>
    </div>
  </aside>

  <!-- ── Main ────────────────────────────────────────────── -->
  <div class="main">

    <!-- Topbar -->
    <div class="topbar">
      <div>
        <div class="page-title" id="pageTitle">Scan NFC</div>
        <div class="page-sub" id="pageSub">Dekatkan kartu NFC untuk mencatat kehadiran</div>
      </div>
      <div class="topbar-right">
        <div class="date-badge" id="dateDisplay">—</div>
      </div>
    </div>

    <!-- Content -->
    <div class="content">

      <!-- ── Panel: Scan ──────────────────────────────── -->
      <div class="panel active" id="panel-scan">

        <!-- Stat row -->
        <div class="stat-row mb-20">
          <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div>
              <div class="stat-val" id="scanTotal">0</div>
              <div class="stat-lbl">Total Scan</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div>
              <div class="stat-val" id="scanHadir">0</div>
              <div class="stat-lbl">Hadir</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon amber">⚠️</div>
            <div>
              <div class="stat-val" id="scanTerlambat">0</div>
              <div class="stat-lbl">Terlambat</div>
            </div>
          </div>
        </div>

        <!-- Scanner + result -->
        <div class="scanner-layout mb-20">

          <!-- Kiri: area scan -->
          <div class="card">
            <div class="card-header">
              <span class="card-title">Scanner NFC</span>
            </div>
            <div class="card-body">
              <div class="nfc-area" id="nfcArea">
                <div class="nfc-circle" id="nfcCircle">📡</div>
                <div class="nfc-hint" id="nfcHint">Tekan tombol di bawah untuk<br>mengaktifkan NFC scanner</div>
              </div>

              <div class="form-group" style="margin-top:16px;">
                <label class="form-label">Mata Kuliah</label>
                <input class="form-input" id="subjectInput" type="text" placeholder="cth: Pemrograman Web Aplikasi" />
              </div>

              <button class="btn btn-primary" id="btnScan" onclick="toggleScan()">
                ▶ &nbsp;Mulai Scan
              </button>
            </div>
          </div>

          <!-- Kanan: hasil scan -->
          <div class="card">
            <div class="card-header flex-between">
              <span class="card-title">Hasil Scan</span>
              <span class="badge badge-blue" id="resultBadgeTop" style="display:none">—</span>
            </div>
            <div class="card-body">
              <div id="resultEmpty" class="empty-state">
                <div class="empty-icon">🪪</div>
                <div class="empty-text">Hasil scan akan muncul di sini</div>
              </div>
              <div class="result-info" id="resultInfo" style="display:none">
                <div class="result-header">
                  <div class="avatar" id="resultAvatar">?</div>
                  <div>
                    <div class="result-name" id="resultName">—</div>
                    <div class="result-nim" id="resultNim">—</div>
                  </div>
                  <div style="margin-left:auto">
                    <span class="badge" id="resultBadge">—</span>
                  </div>
                </div>
                <div class="info-grid">
                  <div class="info-item">
                    <span class="info-label">Kelas</span>
                    <span class="info-value" id="resultClass">—</span>
                  </div>
                  <div class="info-item">
                    <span class="info-label">Jam Masuk</span>
                    <span class="info-value blue" id="resultTimeIn">—</span>
                  </div>
                  <div class="info-item">
                    <span class="info-label">Mata Kuliah</span>
                    <span class="info-value" id="resultSubject">—</span>
                  </div>
                  <div class="info-item">
                    <span class="info-label">Tanggal</span>
                    <span class="info-value" id="resultDate">—</span>
                  </div>
                </div>
                <div class="serial-box has-data" id="resultSerial">—</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Log -->
        <div class="card">
          <div class="card-header flex-between">
            <span class="card-title">Log Aktivitas</span>
            <button class="btn btn-outline" style="width:auto;padding:6px 12px;font-size:12px" onclick="clearLog()">Bersihkan</button>
          </div>
          <ul class="log-list" id="logList">
            <li class="log-empty" id="logEmpty">Belum ada aktivitas</li>
          </ul>
        </div>

      </div>

      <!-- ── Panel: Rekap ─────────────────────────────── -->
      <div class="panel" id="panel-rekap">

        <div class="card mb-20">
          <div class="card-body" style="display:flex;gap:12px;align-items:flex-end">
            <div class="form-group" style="flex:1;margin-bottom:0">
              <label class="form-label">Filter Mata Kuliah</label>
              <input class="form-input" id="rekapSubject" placeholder="Kosongkan untuk semua" />
            </div>
            <button class="btn btn-primary" style="width:auto;padding:10px 16px" onclick="loadRekap()">
              🔄 &nbsp;Refresh
            </button>
          </div>
        </div>

        <div class="stat-row mb-20">
          <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div>
              <div class="stat-val" id="rekapTotal">0</div>
              <div class="stat-lbl">Total Absen</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div>
              <div class="stat-val" id="rekapHadir">0</div>
              <div class="stat-lbl">Hadir</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon amber">⚠️</div>
            <div>
              <div class="stat-val" id="rekapTerlambat">0</div>
              <div class="stat-lbl">Terlambat</div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <span class="card-title">Daftar Kehadiran</span>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nama Mahasiswa</th>
                  <th>NIM</th>
                  <th>Jam Masuk</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody id="rekapBody">
                <tr>
                  <td colspan="5" style="text-align:center;padding:32px;color:var(--gray-400)">
                    Tekan Refresh untuk memuat data
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>

      <!-- ── Panel: Daftar Kartu ──────────────────────── -->
      <div class="panel" id="panel-daftar">

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

          <div class="card">
            <div class="card-header">
              <span class="card-title">Daftarkan Kartu NFC</span>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label class="form-label">Serial Number (dari hasil scan)</label>
                <div class="serial-box" id="registerSerial">
                  Belum ada — scan kartu di halaman Scan dulu
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">Pilih Mahasiswa</label>
                <select class="form-select" id="studentSelect">
                  <option value="">— Pilih Mahasiswa —</option>
                </select>
              </div>
              <button class="btn btn-purple" id="btnRegister" onclick="registerCard()">
                🪪 &nbsp;Daftarkan Kartu
              </button>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <span class="card-title">Petunjuk</span>
            </div>
            <div class="card-body">
              <div style="display:flex;flex-direction:column;gap:14px">
                <div style="display:flex;gap:12px;align-items:flex-start">
                  <div style="width:24px;height:24px;border-radius:50%;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0">1</div>
                  <div>
                    <div style="font-weight:500;font-size:13px;margin-bottom:2px">Buka halaman Scan</div>
                    <div style="font-size:12px;color:var(--gray-400)">Aktifkan scanner dan dekatkan kartu NFC yang akan didaftarkan</div>
                  </div>
                </div>
                <div style="display:flex;gap:12px;align-items:flex-start">
                  <div style="width:24px;height:24px;border-radius:50%;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0">2</div>
                  <div>
                    <div style="font-weight:500;font-size:13px;margin-bottom:2px">Kembali ke halaman ini</div>
                    <div style="font-size:12px;color:var(--gray-400)">Serial number kartu akan otomatis muncul di form</div>
                  </div>
                </div>
                <div style="display:flex;gap:12px;align-items:flex-start">
                  <div style="width:24px;height:24px;border-radius:50%;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0">3</div>
                  <div>
                    <div style="font-weight:500;font-size:13px;margin-bottom:2px">Pilih mahasiswa & daftarkan</div>
                    <div style="font-size:12px;color:var(--gray-400)">Pilih nama mahasiswa pemilik kartu lalu klik tombol daftarkan</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>

    </div>
  </div>

  <div class="toast" id="toast"></div>

  <script>
    const BASE_URL = window.location.origin + '/api';

    let ndefReader = null;
    let scanning = false;
    let lastSerial = null;
    let scanCount = {
      total: 0,
      hadir: 0,
      terlambat: 0
    };

    // ── Date display ──────────────────────────────────────
    function updateDate() {
      const now = new Date();
      document.getElementById('dateDisplay').textContent =
        now.toLocaleDateString('id-ID', {
          weekday: 'long',
          day: 'numeric',
          month: 'long',
          year: 'numeric'
        });
    }
    updateDate();

    // ── Page switch ───────────────────────────────────────
    function switchPage(page) {
      const titles = {
        scan: ['Scan NFC', 'Dekatkan kartu NFC untuk mencatat kehadiran'],
        rekap: ['Rekap Hari Ini', 'Data kehadiran mahasiswa hari ini'],
        daftar: ['Daftar Kartu', 'Daftarkan kartu NFC ke data mahasiswa'],
      };
      document.querySelectorAll('.menu-item').forEach((el, i) => {
        el.classList.toggle('active', ['scan', 'rekap', 'daftar'][i] === page);
      });
      document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
      document.getElementById('panel-' + page).classList.add('active');
      document.getElementById('pageTitle').textContent = titles[page][0];
      document.getElementById('pageSub').textContent = titles[page][1];

      if (page === 'rekap') loadRekap();
      if (page === 'daftar') loadStudents();
    }

    // ── NFC ───────────────────────────────────────────────
    async function toggleScan() {
      if (scanning) {
        stopScan();
        return;
      }

      if (!('NDEFReader' in window)) {
        showToast('Browser tidak mendukung Web NFC. Gunakan Chrome Android.');
        return;
      }

      try {
        ndefReader = new NDEFReader();
        await ndefReader.scan();
        scanning = true;
        setUiScanning(true);

        ndefReader.addEventListener('reading', ({
          serialNumber,
          message
        }) => {
          lastSerial = serialNumber;
          const preview = document.getElementById('registerSerial');
          preview.textContent = serialNumber;
          preview.classList.add('has-data');

          let content = '';
          for (const rec of message.records) {
            try {
              content += new TextDecoder().decode(rec.data);
            } catch (_) {}
          }
          console.log('[NFC] Serial:', serialNumber, '| Content:', content);

          const subject = document.getElementById('subjectInput').value.trim() || 'Umum';
          sendAttendance(serialNumber, subject);
        });

        ndefReader.addEventListener('readingerror', () => addLog('Gagal membaca tag NFC', 'err'));

      } catch (err) {
        showToast('Error: ' + err.message);
        addLog('Error: ' + err.message, 'err');
        scanning = false;
        setUiScanning(false);
      }
    }

    function stopScan() {
      scanning = false;
      ndefReader = null;
      setUiScanning(false);
    }

    async function sendAttendance(serialNumber, subject) {
      setNfcArea('scanning');
      document.getElementById('nfcHint').textContent = 'Memproses...';

      try {
        const res = await fetch(`${BASE_URL}/attendance/scan`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            serial_number: serialNumber,
            subject
          }),
        });
        const data = await res.json();

        if (data.success) {
          const st = data.student.status;
          showResult(data.student, serialNumber, st === 'terlambat' ? 'warning' : 'success');
          addLog(`${data.student.name} — ${st}`, 'ok');
          showToast(st === 'terlambat' ? `⚠️ ${data.student.name} terlambat` : `✅ ${data.student.name} hadir`);
          scanCount.total++;
          if (st === 'terlambat') scanCount.terlambat++;
          else scanCount.hadir++;
          updateScanStats();

        } else if (data.duplicate) {
          showResult(data.student, serialNumber, 'dup');
          addLog(`${data.student.name} sudah absen hari ini`, 'dup');
          showToast(`🔁 ${data.student.name} sudah absen`);

        } else {
          setNfcArea('error');
          showResultError(data.message, serialNumber);
          addLog(data.message, 'err');
          showToast('❌ ' + data.message);
        }

      } catch {
        setNfcArea('error');
        addLog('Gagal menghubungi server', 'err');
        showToast('❌ Tidak dapat terhubung ke server');
      }

      if (scanning) {
        setTimeout(() => {
          setNfcArea('scanning');
          document.getElementById('nfcHint').textContent = 'Dekatkan kartu berikutnya...';
        }, 2000);
      }
    }

    function updateScanStats() {
      document.getElementById('scanTotal').textContent = scanCount.total;
      document.getElementById('scanHadir').textContent = scanCount.hadir;
      document.getElementById('scanTerlambat').textContent = scanCount.terlambat;
    }

    // ── UI ────────────────────────────────────────────────
    function setUiScanning(on) {
      const btn = document.getElementById('btnScan');
      const dot = document.getElementById('statusDot');
      const text = document.getElementById('statusText');

      if (on) {
        btn.textContent = '⏹  Stop Scan';
        btn.className = 'btn btn-stop';
        dot.classList.add('active');
        text.textContent = 'NFC aktif';
        setNfcArea('scanning');
        document.getElementById('nfcHint').textContent = 'Dekatkan kartu NFC ke HP...';
      } else {
        btn.innerHTML = '▶ &nbsp;Mulai Scan';
        btn.className = 'btn btn-primary';
        dot.classList.remove('active');
        text.textContent = 'NFC tidak aktif';
        setNfcArea('idle');
        document.getElementById('nfcCircle').textContent = '📡';
        document.getElementById('nfcHint').textContent = 'Tekan tombol di bawah untuk\nmengaktifkan NFC scanner';
      }
    }

    function setNfcArea(state) {
      const area = document.getElementById('nfcArea');
      const circle = document.getElementById('nfcCircle');
      area.className = 'nfc-area';
      const map = {
        scanning: ['scanning', '📡'],
        success: ['success', '✅'],
        warning: ['warning', '⚠️'],
        error: ['error', '❌'],
        dup: ['', '🔁'],
        idle: ['', '📡'],
      };
      const [cls, emoji] = map[state] || ['', '📡'];
      if (cls) area.classList.add(cls);
      circle.textContent = emoji;
    }

    function showResult(student, serial, state) {
      setNfcArea(state);
      document.getElementById('resultEmpty').style.display = 'none';
      document.getElementById('resultInfo').style.display = 'flex';

      const initials = student.name.split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
      document.getElementById('resultAvatar').textContent = initials;

      const badgeMap = {
        success: ['Hadir', 'badge-success'],
        warning: ['Terlambat', 'badge-warning'],
        dup: ['Sudah Absen', 'badge-purple'],
      };
      const [label, cls] = badgeMap[state] || ['Hadir', 'badge-success'];

      ['resultBadge', 'resultBadgeTop'].forEach(id => {
        const el = document.getElementById(id);
        el.textContent = label;
        el.className = 'badge ' + cls;
        el.style.display = '';
      });

      document.getElementById('resultName').textContent = student.name;
      document.getElementById('resultNim').textContent = student.nim;
      document.getElementById('resultClass').textContent = student.class;
      document.getElementById('resultTimeIn').textContent = student.time_in;
      document.getElementById('resultSubject').textContent = student.subject;
      document.getElementById('resultDate').textContent = student.date;
      document.getElementById('resultSerial').textContent = serial;
    }

    function showResultError(msg, serial) {
      document.getElementById('resultEmpty').style.display = 'none';
      document.getElementById('resultInfo').style.display = 'flex';
      document.getElementById('resultAvatar').textContent = '?';
      document.getElementById('resultName').textContent = msg;
      document.getElementById('resultNim').textContent = '—';
      document.getElementById('resultClass').textContent = '—';
      document.getElementById('resultTimeIn').textContent = '—';
      document.getElementById('resultSubject').textContent = '—';
      document.getElementById('resultDate').textContent = '—';
      document.getElementById('resultSerial').textContent = serial;
      ['resultBadge', 'resultBadgeTop'].forEach(id => {
        const el = document.getElementById(id);
        el.textContent = 'Tidak Dikenal';
        el.className = 'badge badge-danger';
        el.style.display = '';
      });
    }

    // ── Log ───────────────────────────────────────────────
    function addLog(msg, type = 'ok') {
      const list = document.getElementById('logList');
      const empty = document.getElementById('logEmpty');
      if (empty) empty.remove();

      const time = new Date().toLocaleTimeString('id-ID');
      const li = document.createElement('li');
      li.className = 'log-item';
      li.innerHTML = `
    <div class="log-dot ${type}"></div>
    <span class="log-msg">${msg}</span>
    <span class="log-time">${time}</span>
  `;
      list.prepend(li);
    }

    function clearLog() {
      document.getElementById('logList').innerHTML =
        '<li class="log-empty" id="logEmpty">Belum ada aktivitas</li>';
    }

    // ── Rekap ─────────────────────────────────────────────
    async function loadRekap() {
      const subject = document.getElementById('rekapSubject').value.trim();
      const url = `${BASE_URL}/attendance/today` + (subject ? `?subject=${encodeURIComponent(subject)}` : '');

      document.getElementById('rekapBody').innerHTML =
        '<tr><td colspan="5" style="text-align:center;padding:32px;color:var(--gray-400)">Memuat data...</td></tr>';

      try {
        const res = await fetch(url, {
          headers: {
            Accept: 'application/json'
          }
        });
        const data = await res.json();

        document.getElementById('rekapTotal').textContent = data.total;
        document.getElementById('rekapHadir').textContent = data.hadir;
        document.getElementById('rekapTerlambat').textContent = data.terlambat;

        if (!data.records.length) {
          document.getElementById('rekapBody').innerHTML =
            '<tr><td colspan="5" style="text-align:center;padding:32px;color:var(--gray-400)">Belum ada absensi hari ini</td></tr>';
          return;
        }

        document.getElementById('rekapBody').innerHTML = data.records.map((r, i) => `
      <tr>
        <td style="color:var(--gray-400)">${i + 1}</td>
        <td class="td-name">${r.name}</td>
        <td class="td-mono">${r.nim}</td>
        <td class="td-mono">${r.time_in}</td>
        <td><span class="badge badge-${r.status === 'hadir' ? 'success' : 'warning'}">${r.status}</span></td>
      </tr>
    `).join('');

      } catch {
        document.getElementById('rekapBody').innerHTML =
          '<tr><td colspan="5" style="text-align:center;padding:32px;color:var(--danger)">Gagal memuat data</td></tr>';
      }
    }

    // ── Daftar Kartu ──────────────────────────────────────
    async function loadStudents() {
      const sel = document.getElementById('studentSelect');
      sel.innerHTML = '<option value="">Memuat...</option>';
      try {
        const res = await fetch(`${BASE_URL}/students`, {
          headers: {
            Accept: 'application/json'
          }
        });
        const data = await res.json();
        sel.innerHTML = '<option value="">— Pilih Mahasiswa —</option>' +
          data.map(s =>
            `<option value="${s.id}" ${s.has_card ? 'disabled style="color:var(--gray-400)"' : ''}>
            ${s.name} (${s.nim})${s.has_card ? ' — sudah punya kartu' : ''}
          </option>`
          ).join('');
      } catch {
        sel.innerHTML = '<option value="">Gagal memuat</option>';
      }
    }

    async function registerCard() {
      if (!lastSerial) return showToast('Scan kartu NFC dulu di halaman Scan');
      const studentId = document.getElementById('studentSelect').value;
      if (!studentId) return showToast('Pilih mahasiswa terlebih dahulu');

      const btn = document.getElementById('btnRegister');
      btn.disabled = true;
      btn.textContent = 'Mendaftarkan...';

      try {
        const res = await fetch(`${BASE_URL}/attendance/register`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            serial_number: lastSerial,
            student_id: studentId
          }),
        });
        const data = await res.json();

        if (data.success) {
          showToast(`✅ Kartu berhasil didaftarkan ke ${data.card.student.name}`);
          lastSerial = null;
          const preview = document.getElementById('registerSerial');
          preview.textContent = 'Berhasil didaftarkan!';
          preview.classList.remove('has-data');
          loadStudents();
        } else {
          showToast('❌ ' + (data.message || 'Gagal mendaftarkan kartu'));
        }
      } catch {
        showToast('❌ Gagal menghubungi server');
      }

      btn.disabled = false;
      btn.innerHTML = '🪪 &nbsp;Daftarkan Kartu';
    }

    // ── Toast ─────────────────────────────────────────────
    let toastTimer;

    function showToast(msg) {
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => t.classList.remove('show'), 3000);
    }
  </script>
</body>

</html>