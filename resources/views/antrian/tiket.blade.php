<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Antrian #{{ str_pad($antrian->nomor, 3, '0', STR_PAD_LEFT) }} — RS Digital</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: linear-gradient(160deg, #0d1b3e 0%, #1a3a8f 50%, #0d1b3e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding: 2rem;
            color: #e8f0fe;
        }

        .tiket-wrap {
            width: 100%;
            max-width: 400px;
        }

        .tiket-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .tiket-header .rs-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #1565c0, #42a5f5);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem;
            margin: 0 auto .8rem;
            box-shadow: 0 8px 24px rgba(21,101,192,.4);
        }
        .tiket-header .rs-name { font-size: 1.2rem; font-weight: 800; color: #fff; }
        .tiket-header .rs-sub  { font-size: .78rem; color: #90caf9; margin-top: .15rem; }

        .tiket-card {
            background: #112057;
            border: 1px solid #1a2f6e;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0,0,0,.35);
            position: relative;
        }

        .tiket-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #1565c0, #42a5f5, #ffd600);
        }

        .tiket-top {
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            border-bottom: 2px dashed #1a2f6e;
        }

        .nomor-label {
            font-size: .7rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #90caf9;
            font-weight: 700;
            margin-bottom: .6rem;
        }

        .nomor-besar {
            font-size: 6.5rem;
            font-weight: 900;
            line-height: 1;
            color: #ffd600;
            letter-spacing: -4px;
            font-variant-numeric: tabular-nums;
            text-shadow: 0 0 60px rgba(255,214,0,.3);
        }

        .tiket-bottom {
            padding: 1.5rem 2rem 2rem;
        }

        .detail-row {
            margin-bottom: 1rem;
        }
        .detail-label {
            font-size: .7rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #90caf9;
            font-weight: 700;
            margin-bottom: .25rem;
        }
        .detail-value {
            font-size: 1.15rem;
            font-weight: 700;
            color: #e8f0fe;
        }
        .detail-value.small {
            font-size: .9rem;
            font-weight: 400;
            color: #90caf9;
        }

        .status-box {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-top: 1.2rem;
            padding: .75rem 1rem;
            background: rgba(21,101,192,.15);
            border: 1px solid rgba(21,101,192,.3);
            border-radius: 10px;
            font-size: .88rem;
            color: #90caf9;
            font-weight: 600;
        }
        .pulse-dot {
            width: 8px; height: 8px;
            background: #69f0ae;
            border-radius: 50%;
            flex-shrink: 0;
            animation: pulse 1.5s ease-in-out infinite;
        }
        @keyframes pulse {
            0%,100% { opacity: 1; transform: scale(1); }
            50%      { opacity: .3; transform: scale(.7); }
        }

        .tiket-tip {
            text-align: center;
            font-size: .78rem;
            color: #546e7a;
            margin-top: 1rem;
        }

        .btn-tutup {
            display: block;
            width: 100%;
            margin-top: 1.2rem;
            padding: .75rem;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 10px;
            color: #90caf9;
            font-size: .88rem;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            transition: background .2s;
        }
        .btn-tutup:hover { background: rgba(255,255,255,.1); }

        .tiket-divider {
            position: relative;
            display: flex;
            align-items: center;
        }
        .tiket-divider::before,
        .tiket-divider::after {
            content: '';
            position: absolute;
            width: 20px; height: 20px;
            background: #0d1b3e;
            border-radius: 50%;
            top: 50%; transform: translateY(-50%);
        }
        .tiket-divider::before { left: -10px; }
        .tiket-divider::after  { right: -10px; }
    </style>
</head>
<body>
<div class="tiket-wrap">

    {{-- Header RS --}}
    <div class="tiket-header">
        <div class="rs-icon">🏥</div>
        <div class="rs-name">RS Digital</div>
        <div class="rs-sub">Tiket Antrian Digital</div>
    </div>

    {{-- Kartu Tiket --}}
    <div class="tiket-card">

        {{-- Nomor --}}
        <div class="tiket-top">
            <div class="nomor-label">Nomor Antrian Anda</div>
            <div class="nomor-besar">{{ str_pad($antrian->nomor, 3, '0', STR_PAD_LEFT) }}</div>
        </div>

        {{-- Detail --}}
        <div class="tiket-bottom">
            <div class="detail-row">
                <div class="detail-label">Nama Pasien</div>
                <div class="detail-value">{{ $antrian->nama }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Poli / Layanan</div>
                <div class="detail-value">{{ $antrian->poli ?? 'Umum' }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Waktu Daftar</div>
                <div class="detail-value small">{{ $antrian->created_at->format('H:i') }} WIB — {{ $antrian->created_at->format('d M Y') }}</div>
            </div>

            <div class="status-box">
                <span class="pulse-dot"></span>
                Mohon menunggu, Anda akan dipanggil segera
            </div>

            <p class="tiket-tip">💡 Pantau papan antrian atau dengarkan pengumuman</p>
        </div>

    </div>

    <button class="btn-tutup" onclick="window.close()">← Tutup Tab Ini</button>

</div>
</body>
</html>