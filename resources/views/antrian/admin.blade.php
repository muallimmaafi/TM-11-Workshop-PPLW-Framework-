@extends('layouts.app')
@section('title', 'Admin — Antrian RS Digital')

@push('styles')
<style>
    body { background: #f0f2f5; color: #1a1a2e; }

    .topbar {
        background: #fff;
        border-bottom: 1px solid #e0e0e0;
        padding: .7rem 1.5rem;
        display: flex; align-items: center;
        justify-content: space-between; gap: 1rem; flex-wrap: wrap;
        box-shadow: 0 1px 4px #0001;
    }
    .topbar-left { display: flex; align-items: center; gap: .7rem; }
    .topbar-logo {
        width: 36px; height: 36px; border-radius: 8px;
        background: linear-gradient(135deg, #1565c0, #42a5f5);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
    }
    .topbar-title { font-size: .95rem; font-weight: 800; color: #1a1a2e; }
    .topbar-sub   { font-size: .72rem; color: #888; }
    .topbar-right { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

    .sse-pill {
        display: flex; align-items: center; gap: .35rem;
        background: #f5f5f5; border: 1px solid #e0e0e0;
        padding: .25rem .65rem; border-radius: 999px;
        font-size: .75rem; color: #666;
    }
    .sse-dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: #bbb; transition: background .4s;
    }
    .sse-dot.ok { background: #43a047; animation: blink 2s infinite; }
    @keyframes blink { 50% { opacity: .35; } }

    .ruangan-wrap { display: flex; align-items: center; gap: .4rem; }
    .ruangan-wrap label { font-size: .78rem; color: #666; }
    .ruangan-input {
        width: 55px; padding: .35rem .5rem; text-align: center;
        border: 1px solid #ddd; border-radius: 6px;
        font-size: .85rem; outline: none; background: #fafafa;
    }
    .ruangan-input:focus { border-color: #1976d2; }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        padding: 1.2rem 1.5rem .6rem;
    }
    @media (max-width: 640px) { .stat-grid { grid-template-columns: repeat(2,1fr); } }

    .stat-card {
        border-radius: 12px;
        padding: 1.1rem 1.3rem;
        display: flex; align-items: center; gap: 1rem;
        box-shadow: 0 2px 8px #0001;
    }
    .stat-card.blue   { background: #e3f2fd; border: 1px solid #90caf9; }
    .stat-card.yellow { background: #fffde7; border: 1px solid #ffe082; }
    .stat-card.red    { background: #ffebee; border: 1px solid #ef9a9a; }
    .stat-card.green  { background: #e8f5e9; border: 1px solid #a5d6a7; }

    .stat-icon-wrap {
        width: 46px; height: 46px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem;
    }
    .blue   .stat-icon-wrap { background: #bbdefb; }
    .yellow .stat-icon-wrap { background: #fff9c4; }
    .red    .stat-icon-wrap { background: #ffcdd2; }
    .green  .stat-icon-wrap { background: #c8e6c9; }

    .stat-num { font-size: 2rem; font-weight: 900; line-height: 1; }
    .stat-lbl { font-size: .75rem; color: #666; margin-top: .2rem; font-weight: 600; }
    .blue   .stat-num { color: #1565c0; }
    .yellow .stat-num { color: #f57f17; }
    .red    .stat-num { color: #c62828; }
    .green  .stat-num { color: #2e7d32; }

    .dipanggil-banner {
        display: none; margin: 0 1.5rem .8rem;
        background: #fff8e1; border: 1px solid #ffe082;
        border-radius: 10px; padding: .8rem 1.2rem;
        align-items: center; gap: 1rem; flex-wrap: wrap;
    }
    .dipanggil-banner.show { display: flex; }
    .banner-tag {
        background: #f9a825; color: #000;
        font-weight: 800; font-size: .8rem;
        padding: .25rem .7rem; border-radius: 6px;
    }
    .banner-nomor { font-size: 1.5rem; font-weight: 900; color: #e65100; }
    .banner-nama  { font-size: .95rem; font-weight: 700; }
    .banner-poli  { font-size: .78rem; color: #888; }
    .banner-acts  { margin-left: auto; display: flex; gap: .4rem; }

    .table-wrap { padding: 0 1.5rem 1.5rem; }
    .table-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
        overflow: hidden;
        box-shadow: 0 1px 4px #0001;
    }
    .table-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: .85rem 1.2rem; border-bottom: 1px solid #f0f0f0;
    }
    .table-head h3 { font-size: .9rem; font-weight: 800; }
    .table-head h3 span { color: #999; font-weight: 400; font-size: .82rem; margin-left: .4rem; }

    table { width: 100%; border-collapse: collapse; }
    thead th {
        background: #fafafa;
        padding: .6rem 1rem;
        text-align: left;
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #888;
        font-weight: 700;
        border-bottom: 1px solid #f0f0f0;
    }
    tbody tr { border-bottom: 1px solid #f7f7f7; transition: background .15s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #fafafa; }
    tbody td { padding: .7rem 1rem; vertical-align: middle; }

    .col-nomor { font-weight: 800; color: #1565c0; font-size: .95rem; }
    .col-waktu { color: #999; font-size: .8rem; }
    .col-poli  { color: #555; }

    .badge {
        display: inline-block; padding: .22rem .65rem;
        border-radius: 999px; font-size: .72rem; font-weight: 700;
    }
    .badge-menunggu  { background: #e3f2fd; color: #1565c0; }
    .badge-dipanggil { background: #fff8e1; color: #e65100; border: 1px solid #ffe082; }
    .badge-terlambat { background: #ffebee; color: #c62828; }
    .badge-selesai   { background: #e8f5e9; color: #2e7d32; }

    .btn-icon {
        width: 30px; height: 30px; border-radius: 6px; border: none;
        cursor: pointer; font-size: .85rem;
        display: inline-flex; align-items: center; justify-content: center;
        transition: filter .15s;
    }
    .btn-icon:hover    { filter: brightness(.88); }
    .btn-icon:disabled { opacity: .3; cursor: not-allowed; }
    .icon-panggil   { background: #e3f2fd; color: #1565c0; }
    .icon-selesai   { background: #e8f5e9; color: #2e7d32; }
    .icon-terlambat { background: #ffebee; color: #c62828; }

    .empty-row td { text-align: center; color: #bbb; padding: 2.5rem; }
</style>
@endpush

@section('content')

{{-- Topbar --}}
<div class="topbar">
    <div class="topbar-left">
        <div class="topbar-logo">🏥</div>
        <div>
            <div class="topbar-title">RS Digital — Admin</div>
            <div class="topbar-sub">Sistem Antrian Real-Time</div>
        </div>
    </div>
    <div class="topbar-right">
        <div class="sse-pill">
            <span class="sse-dot" id="sseDot"></span>
            <span id="sseLabel">Connecting...</span>
        </div>
        <div class="ruangan-wrap">
            <label>Ruangan:</label>
            <input type="number" class="ruangan-input" id="ruangan" value="1" min="1" max="20">
        </div>
        <button class="btn btn-primary" onclick="panggil()">📣 Panggil Berikutnya</button>
        <a href="{{ route('antrian.papan') }}" target="_blank" class="btn btn-ghost">📺 Papan</a>
        <button class="btn btn-ghost" style="color:#c62828" onclick="konfirmasiReset()">🔄 Reset</button>
    </div>
</div>

{{-- Stat Cards --}}
<div class="stat-grid">
    <div class="stat-card blue">
        <div class="stat-icon-wrap">⏳</div>
        <div><div class="stat-num" id="statMenunggu">0</div><div class="stat-lbl">Menunggu</div></div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-icon-wrap">📣</div>
        <div><div class="stat-num" id="statDipanggil">0</div><div class="stat-lbl">Dipanggil</div></div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon-wrap">🕐</div>
        <div><div class="stat-num" id="statTerlambat">0</div><div class="stat-lbl">Terlambat</div></div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon-wrap">✅</div>
        <div><div class="stat-num" id="statSelesai">0</div><div class="stat-lbl">Selesai</div></div>
    </div>
</div>

{{-- Banner Dipanggil --}}
<div class="dipanggil-banner" id="dipanggilBanner">
    <span class="banner-tag">Dipanggil</span>
    <span class="banner-nomor" id="bannerNomor">—</span>
    <div>
        <div class="banner-nama" id="bannerNama">—</div>
        <div class="banner-poli" id="bannerPoli">—</div>
    </div>
    <div class="banner-acts">
        <button class="btn btn-success" id="btnSelesai"   onclick="">✅ Selesai</button>
        <button class="btn btn-warning" id="btnTerlambat" onclick="">⚠️ Tidak Hadir</button>
    </div>
</div>

{{-- Tabel --}}
<div class="table-wrap">
    <div class="table-card">
        <div class="table-head">
            <h3>Daftar Antrian Hari Ini <span id="totalLabel">0 antrian</span></h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pasien</th>
                    <th>Poli / Layanan</th>
                    <th>Jam Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tabelBody">
                <tr class="empty-row"><td colspan="6">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

const source = new EventSource('{{ route("antrian.stream") }}');

source.addEventListener('queue-update', e => {
    const s = JSON.parse(e.data);
    updateStats(s.stats);
    updateBanner(s.dipanggil);
    renderTabel(s.semua);
});
source.onopen  = () => { document.getElementById('sseDot').className = 'sse-dot ok'; document.getElementById('sseLabel').textContent = 'Live'; };
source.onerror = () => { document.getElementById('sseDot').className = 'sse-dot'; document.getElementById('sseLabel').textContent = 'Reconnecting...'; };

function updateStats(s) {
    if (!s) return;
    document.getElementById('statMenunggu').textContent  = s.menunggu;
    document.getElementById('statDipanggil').textContent = s.dipanggil;
    document.getElementById('statTerlambat').textContent = s.terlambat;
    document.getElementById('statSelesai').textContent   = s.selesai;
}

function updateBanner(item) {
    const banner = document.getElementById('dipanggilBanner');
    if (!item) { banner.classList.remove('show'); return; }
    banner.classList.add('show');
    document.getElementById('bannerNomor').textContent = String(item.nomor).padStart(3,'0');
    document.getElementById('bannerNama').textContent  = item.nama;
    document.getElementById('bannerPoli').textContent  = `${item.poli} — Ruangan ${item.ruangan ?? '—'}`;
    document.getElementById('btnSelesai').onclick   = () => doPost(`/antrian/${item.id}/selesai`);
    document.getElementById('btnTerlambat').onclick = () => doPost(`/antrian/${item.id}/terlambat`);
}

function renderTabel(rows) {
    document.getElementById('totalLabel').textContent = `${rows.length} antrian`;
    const tbody = document.getElementById('tabelBody');
    if (!rows.length) {
        tbody.innerHTML = '<tr class="empty-row"><td colspan="6">Belum ada antrian hari ini.</td></tr>';
        return;
    }
    tbody.innerHTML = rows.map(a => {
        const nomor = String(a.nomor).padStart(3,'0');
        const jam   = new Date(a.created_at).toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'});
        const badges = { menunggu:'badge-menunggu', dipanggil:'badge-dipanggil', terlambat:'badge-terlambat', selesai:'badge-selesai' };
        const labels = { menunggu:'Menunggu', dipanggil:'Dipanggil', terlambat:'Terlambat', selesai:'Selesai' };

        let aksi = '';
        if (a.status === 'menunggu') {
            aksi = `<button class="btn-icon icon-panggil" title="Panggil" onclick="panggilById(${a.id})">📣</button>`;
        } else if (a.status === 'dipanggil') {
            aksi = `<button class="btn-icon icon-panggil" title="Panggil" disabled>📣</button>
                    <button class="btn-icon icon-selesai"   title="Selesai"     onclick="doPost('/antrian/${a.id}/selesai')">✅</button>
                    <button class="btn-icon icon-terlambat" title="Tidak Hadir" onclick="doPost('/antrian/${a.id}/terlambat')">🚫</button>`;
        } else if (a.status === 'terlambat') {
            aksi = `<button class="btn-icon icon-panggil" title="Panggil Ulang (double-click)"
                        ondblclick="doPost('/antrian/${a.id}/panggil-terlambat',{ruangan:document.getElementById('ruangan').value})"
                        onclick="showToast('Double-click untuk panggil ulang','#f57f17')">🔁</button>`;
        } else {
            aksi = `<button class="btn-icon icon-panggil" disabled title="Selesai">📣</button>`;
        }

        return `<tr>
            <td class="col-nomor">${nomor}</td>
            <td>${a.nama}</td>
            <td class="col-poli">${a.poli}</td>
            <td class="col-waktu">${jam}</td>
            <td><span class="badge ${badges[a.status]}">${labels[a.status]}</span></td>
            <td style="display:flex;gap:.3rem;align-items:center">${aksi}</td>
        </tr>`;
    }).join('');
}

async function panggil()        { await doPost('{{ route("antrian.panggil") }}', { ruangan: document.getElementById('ruangan').value }); }
async function panggilById(id)  { await doPost(`/antrian/${id}/panggil-terlambat`, { ruangan: document.getElementById('ruangan').value }); }
async function konfirmasiReset(){ if (!confirm('Reset semua antrian hari ini?')) return; await doPost('{{ route("antrian.reset") }}'); }

async function doPost(url, body = {}) {
    try {
        const res  = await fetch(url, { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF}, body:JSON.stringify(body) });
        const data = await res.json();
        if (!data.success) showToast(data.message ?? 'Tidak ada antrian!', '#f57f17');
    } catch { showToast('Gagal terhubung ke server.', '#c62828'); }
}
</script>
@endpush