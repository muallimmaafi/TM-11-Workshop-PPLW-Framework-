@extends('layouts.app')
@section('title', 'Papan Antrian — RS Digital')

@push('styles')
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        overflow: hidden;
        background: #0d1b3e;
        color: #e8f0fe;
        font-family: 'Segoe UI', system-ui, sans-serif;
    }

    .papan-root {
        display: grid;
        grid-template-rows: auto 1fr auto;
        height: 100vh;
    }

    .papan-header {
        background: linear-gradient(135deg, #1a3a8f 0%, #1565c0 100%);
        padding: .9rem 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 12px #0003;
    }

    .header-left { display: flex; align-items: center; gap: .9rem; }
    .header-icon {
        width: 42px; height: 42px; border-radius: 10px;
        background: rgba(255,255,255,.18);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem;
    }
    .header-rs-name { font-size: 1.35rem; font-weight: 900; color: #fff; letter-spacing: .01em; }
    .header-rs-sub  { font-size: .75rem; color: #90caf9; margin-top: .1rem; }

    .header-right { text-align: right; }
    .header-clock { font-size: 1.5rem; font-weight: 800; color: #fff; font-variant-numeric: tabular-nums; }
    .header-date  { font-size: .75rem; color: #90caf9; margin-top: .1rem; }
    .live-badge {
        display: inline-flex; align-items: center; gap: .3rem;
        background: rgba(76,175,80,.2); border: 1px solid rgba(76,175,80,.4);
        padding: .15rem .55rem; border-radius: 999px;
        font-size: .7rem; color: #69f0ae; font-weight: 700;
        margin-top: .3rem;
    }
    .live-dot {
        width: 6px; height: 6px; border-radius: 50%;
        background: #69f0ae; animation: liveblink 1.5s infinite;
    }
    @keyframes liveblink { 50% { opacity: .25; } }

    .papan-body {
        display: grid;
        grid-template-columns: 1fr 320px;
        overflow: hidden;
    }
    @media (max-width: 800px) {
        .papan-body { grid-template-columns: 1fr; }
        .papan-sidebar { display: none; }
    }

    .papan-main {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        background: #0f2057;
        position: relative;
        overflow: hidden;
    }

    .papan-main::before {
        content: '';
        position: absolute;
        width: 520px; height: 520px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(21,101,192,.25) 0%, transparent 70%);
        top: 50%; left: 50%; transform: translate(-50%,-50%);
        pointer-events: none;
    }

    .main-label {
        font-size: .72rem;
        letter-spacing: .25em;
        text-transform: uppercase;
        color: #90caf9;
        font-weight: 700;
        margin-bottom: 1.2rem;
        position: relative;
    }

    .main-nomor {
        font-size: clamp(8rem, 22vw, 13rem);
        font-weight: 900;
        line-height: 1;
        color: #ffd600;
        letter-spacing: -4px;
        font-variant-numeric: tabular-nums;
        text-shadow: 0 0 80px rgba(255,214,0,.3);
        position: relative;
        transition: color .3s;
    }
    .main-nomor.flash {
        animation: numflash .7s ease;
    }
    @keyframes numflash {
        0%,100% { color: #ffd600; text-shadow: 0 0 80px rgba(255,214,0,.3); }
        40%      { color: #fff;   text-shadow: 0 0 120px rgba(255,255,255,.5); }
    }

    .main-nama {
        font-size: clamp(1.3rem, 3.5vw, 2.2rem);
        font-weight: 700;
        color: #e8f0fe;
        margin-top: .6rem;
        text-align: center;
        position: relative;
    }

    .main-poli {
        font-size: 1rem;
        color: #90caf9;
        margin-top: .3rem;
        position: relative;
    }

    .btn-silakan {
        margin-top: 1.6rem;
        padding: .65rem 2rem;
        background: #ffd600;
        color: #1a1a2e;
        border: none;
        border-radius: 999px;
        font-size: .95rem;
        font-weight: 800;
        cursor: default;
        display: none;
        position: relative;
        box-shadow: 0 4px 20px rgba(255,214,0,.3);
    }

    .main-idle {
        color: #37474f;
        font-size: 1.1rem;
    }

    .papan-sidebar {
        background: #0d1b3e;
        border-left: 1px solid #1a2f6e;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .sidebar-head {
        padding: .9rem 1.2rem .7rem;
        border-bottom: 1px solid #1a2f6e;
        display: flex; align-items: center; gap: .5rem;
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .1em;
        color: #90caf9;
        font-weight: 700;
    }
    .sidebar-count {
        background: #1a3a8f;
        color: #90caf9;
        padding: .1rem .5rem;
        border-radius: 999px;
        font-size: .7rem; font-weight: 700;
    }

    .sidebar-list {
        flex: 1; overflow-y: auto; padding: .6rem;
    }
    .sidebar-list::-webkit-scrollbar { width: 3px; }
    .sidebar-list::-webkit-scrollbar-thumb { background: #1a2f6e; border-radius: 2px; }

    .sidebar-item {
        display: flex; align-items: center; gap: .7rem;
        padding: .7rem .9rem;
        border-radius: 10px;
        margin-bottom: .4rem;
        background: #112057;
        border: 1px solid #1a2f6e;
        transition: background .2s;
    }
    .sidebar-item:hover { background: #1a3a8f22; }

    .item-nomor {
        font-size: 1.3rem; font-weight: 900;
        color: #64b5f6;
        min-width: 3rem; text-align: center;
        font-variant-numeric: tabular-nums;
    }
    .item-nama { font-size: .88rem; font-weight: 600; color: #e8f0fe; }
    .item-poli { font-size: .75rem; color: #90caf9; margin-top: .1rem; }

    .sidebar-empty {
        text-align: center; color: #37474f;
        font-size: .82rem; padding: 1.5rem;
    }

    .papan-footer {
        background: #091530;
        border-top: 1px solid #1a2f6e;
        padding: .55rem 2rem;
        display: flex; align-items: center; justify-content: space-between;
        font-size: .78rem; color: #546e7a;
    }
    .papan-footer b { color: #90caf9; }

    .overlay {
        position: fixed; inset: 0;
        background: #0d1b3eee;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        z-index: 100; gap: 1rem; text-align: center; padding: 2rem;
    }
    .overlay .o-icon { font-size: 4rem; }
    .overlay h2 { font-size: 1.5rem; font-weight: 900; color: #e8f0fe; }
    .overlay p  { color: #90caf9; font-size: .9rem; }
    .btn-aktivasi {
        margin-top: .5rem;
        padding: .8rem 2.5rem;
        background: linear-gradient(135deg, #1565c0, #42a5f5);
        color: #fff; border: none; border-radius: 12px;
        font-size: 1rem; font-weight: 700; cursor: pointer;
        box-shadow: 0 4px 20px rgba(21,101,192,.4);
        transition: opacity .2s;
    }
    .btn-aktivasi:hover { opacity: .9; }
</style>
@endpush

@section('content')

{{-- Overlay aktivasi --}}
<div class="overlay" id="overlay">
    <div class="o-icon">📺</div>
    <h2>Papan Antrian RS Digital</h2>
    <p>Klik tombol di bawah untuk mengaktifkan tampilan dan notifikasi suara</p>
    <button class="btn-aktivasi" onclick="aktivasi()">🔊 Aktifkan Papan Antrian</button>
</div>

<div class="papan-root">

    {{-- Header --}}
    <div class="papan-header">
        <div class="header-left">
            <div class="header-icon">🏥</div>
            <div>
                <div class="header-rs-name">RS Digital</div>
                <div class="header-rs-sub">Sistem Antrian Digital</div>
            </div>
        </div>
        <div class="header-right">
            <div class="header-clock" id="clock">00:00:00</div>
            <div class="header-date"  id="tgl"></div>
            <div class="live-badge"><span class="live-dot"></span> Live</div>
        </div>
    </div>

    {{-- Body --}}
    <div class="papan-body">

        {{-- Nomor Besar --}}
        <div class="papan-main">
            <div class="main-label">Nomor Dipanggil</div>
            <div class="main-nomor" id="mainNomor">—</div>
            <div class="main-nama"  id="mainNama"></div>
            <div class="main-poli"  id="mainPoli"></div>
            <button class="btn-silakan" id="btnSilakan">📣 Silakan Menuju Poli</button>
        </div>

        {{-- Sidebar --}}
        <div class="papan-sidebar">
            <div class="sidebar-head">
                ⏳ Antrian Menunggu
                <span class="sidebar-count" id="jmlMenunggu">0</span>
            </div>
            <div class="sidebar-list" id="sidebarList">
                <div class="sidebar-empty">Tidak ada antrian</div>
            </div>
        </div>

    </div>

    {{-- Footer --}}
    <div class="papan-footer">
        <span>RS Digital — Antrian Digital Terpadu © {{ date('Y') }}</span>
        <span>Total hari ini: <b id="totalHariIni">0</b> antrian</span>
    </div>

</div>

<audio id="audioDingdong" src="{{ asset('audio/dingdong.mp3') }}" preload="auto"></audio>

@endsection

@push('scripts')
<script>
let sudahAktif      = false;
let nomorSebelumnya = null;

function updateClock() {
    const now = new Date();
    document.getElementById('clock').textContent =
        [now.getHours(), now.getMinutes(), now.getSeconds()]
        .map(n => String(n).padStart(2,'0')).join(':');
    document.getElementById('tgl').textContent =
        now.toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' });
}
setInterval(updateClock, 1000);
updateClock();

function aktivasi() {
    sudahAktif = true;
    document.getElementById('overlay').style.display = 'none';
    sambungSSE();
}

function sambungSSE() {
    const source = new EventSource('{{ route("antrian.stream") }}');
    source.addEventListener('queue-update', e => {
        const state = JSON.parse(e.data);
        renderPapan(state);
    });
    source.onerror = () => setTimeout(sambungSSE, 3000);
}

function renderPapan(state) {
    const { dipanggil, menunggu, total_hari_ini } = state;

    document.getElementById('jmlMenunggu').textContent  = menunggu.length;
    document.getElementById('totalHariIni').textContent = total_hari_ini ?? 0;

    const list = document.getElementById('sidebarList');
    list.innerHTML = menunggu.length
        ? menunggu.map(a => `
            <div class="sidebar-item">
                <div class="item-nomor">${String(a.nomor).padStart(3,'0')}</div>
                <div>
                    <div class="item-nama">${a.nama}</div>
                    <div class="item-poli">${a.poli ?? 'Umum'}</div>
                </div>
            </div>`).join('')
        : '<div class="sidebar-empty">Tidak ada antrian menunggu</div>';

    const nomorEl = document.getElementById('mainNomor');
    const namaEl  = document.getElementById('mainNama');
    const poliEl  = document.getElementById('mainPoli');
    const btnEl   = document.getElementById('btnSilakan');

    if (!dipanggil) {
        nomorEl.textContent     = '—';
        namaEl.textContent      = '';
        poliEl.textContent      = '';
        btnEl.style.display     = 'none';
        nomorSebelumnya         = null;
        return;
    }

    if (dipanggil.nomor !== nomorSebelumnya) {
        nomorSebelumnya = dipanggil.nomor;

        nomorEl.classList.remove('flash');
        void nomorEl.offsetWidth;
        nomorEl.classList.add('flash');

        if (sudahAktif) playPanggilan(dipanggil);
    }

    nomorEl.textContent     = String(dipanggil.nomor).padStart(3,'0');
    namaEl.textContent      = dipanggil.nama;
    poliEl.textContent      = dipanggil.poli ?? '';
    btnEl.textContent       = `📣 Silakan Menuju ${dipanggil.poli ?? 'Poli'}`;
    btnEl.style.display     = 'inline-block';
}

function playPanggilan(a) {
    if (!('speechSynthesis' in window)) return;
    window.speechSynthesis.cancel();

    const audio = document.getElementById('audioDingdong');
    audio.currentTime = 0;
    audio.play().catch(() => {});

    const teks  = `Nomor antrian ${a.nomor}. ${a.nama}. Silakan masuk ke ${a.poli ?? 'poli'}.`;
    const pesan = new SpeechSynthesisUtterance(teks);
    pesan.lang = 'id-ID'; pesan.rate = 0.85; pesan.pitch = 1; pesan.volume = 1;

    audio.onended = () => { window.speechSynthesis.speak(pesan); audio.onended = null; };
}
</script>
@endpush