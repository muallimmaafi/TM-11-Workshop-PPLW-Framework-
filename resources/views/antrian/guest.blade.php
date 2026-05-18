@extends('layouts.app')
@section('title', 'Daftar Antrian — RS Digital')

@push('styles')
<style>
    body {
        min-height: 100vh;
        background: linear-gradient(160deg, #0d1b3e 0%, #1a3a8f 50%, #0d1b3e 100%);
        display: flex; align-items: center; justify-content: center;
        padding: 2rem;
    }

    .guest-wrap { width: 100%; max-width: 440px; }

    .guest-header { text-align: center; margin-bottom: 1.8rem; }
    .guest-icon {
        width: 72px; height: 72px; border-radius: 20px;
        background: linear-gradient(135deg, #1565c0, #42a5f5);
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; margin: 0 auto 1rem;
        box-shadow: 0 8px 28px rgba(21,101,192,.45);
    }
    .guest-rs   { font-size: 1.9rem; font-weight: 900; color: #fff; letter-spacing: .01em; }
    .guest-sub  { font-size: .85rem; color: #90caf9; margin-top: .25rem; }

    .guest-card {
        background: rgba(255,255,255,.06);
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 18px;
        padding: 2rem;
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 32px rgba(0,0,0,.25);
    }

    .form-group { margin-bottom: 1.2rem; }
    .form-group label {
        display: block; font-size: .75rem; font-weight: 700;
        color: #90caf9; margin-bottom: .45rem;
        text-transform: uppercase; letter-spacing: .08em;
    }

    input[type="text"], select {
        width: 100%; padding: .75rem 1rem;
        background: rgba(255,255,255,.08);
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 10px; color: #e8f0fe;
        font-size: .95rem; outline: none;
        transition: border-color .2s, background .2s;
    }
    input::placeholder { color: rgba(255,255,255,.35); }
    input:focus, select:focus {
        border-color: #42a5f5;
        background: rgba(255,255,255,.12);
    }
    select option { background: #1a3a8f; color: #e8f0fe; }

    .btn-daftar {
        width: 100%; padding: .85rem;
        background: linear-gradient(135deg, #1565c0, #42a5f5);
        color: #fff; border: none; border-radius: 10px;
        font-size: .95rem; font-weight: 700; cursor: pointer;
        margin-top: .4rem;
        display: flex; align-items: center; justify-content: center; gap: .5rem;
        box-shadow: 0 4px 20px rgba(21,101,192,.4);
        transition: opacity .2s, transform .1s;
    }
    .btn-daftar:hover   { opacity: .9; }
    .btn-daftar:active  { transform: scale(.98); }
    .btn-daftar:disabled { opacity: .5; cursor: not-allowed; }

    .nav-links {
        display: flex; justify-content: center; gap: 1.5rem;
        margin-top: 1.2rem; font-size: .8rem;
    }
    .nav-links a { color: #90caf9; text-decoration: none; transition: color .2s; }
    .nav-links a:hover { color: #fff; }

    .spinner {
        display: none; width: 15px; height: 15px;
        border: 2px solid rgba(255,255,255,.3);
        border-top-color: #fff; border-radius: 50%;
        animation: spin .6s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    .toast {
        position: fixed; bottom: 1.2rem; right: 1.2rem;
        background: #112057; border: 1px solid #1a2f6e;
        border-radius: 8px; padding: .7rem 1rem;
        font-size: .85rem; color: #e8f0fe;
        box-shadow: 0 4px 20px rgba(0,0,0,.3);
        z-index: 9999; animation: slideIn .25s ease;
    }
    @keyframes slideIn {
        from { transform: translateY(12px); opacity: 0; }
        to   { transform: translateY(0); opacity: 1; }
    }
</style>
@endpush

@section('content')
<div class="guest-wrap">

    <div class="guest-header">
        <div class="guest-icon">🏥</div>
        <div class="guest-rs">RS Digital</div>
        <div class="guest-sub">Sistem Antrian Digital Terpadu</div>
    </div>

    <div class="guest-card">
        <div class="form-group">
            <label>Nama Pasien</label>
            <input type="text" id="nama" placeholder="Masukkan nama lengkap"
                autocomplete="off" autofocus maxlength="100">
        </div>

        <div class="form-group">
            <label>Poli / Layanan</label>
            <select id="poli">
                <option value="Umum">Umum</option>
                <option value="Poli Jantung">Poli Jantung</option>
                <option value="Poli Gigi">Poli Gigi</option>
                <option value="Poli Anak">Poli Anak</option>
                <option value="Poli Mata">Poli Mata</option>
                <option value="Poli THT">Poli THT</option>
                <option value="Poli Kandungan">Poli Kandungan</option>
                <option value="Poli Saraf">Poli Saraf</option>
                <option value="IGD">IGD</option>
            </select>
        </div>

        <button class="btn-daftar" id="btnDaftar" onclick="daftar()">
            <span class="spinner" id="spinner"></span>
            <span id="btnText">🎫 Ambil Nomor Antrian</span>
        </button>
    </div>

    <div class="nav-links">
        <a href="{{ route('antrian.admin') }}">🔧 Admin</a>
        <a href="{{ route('antrian.papan') }}" target="_blank">📺 Papan Antrian</a>
    </div>

</div>
@endsection

@push('scripts')
<script>
async function daftar() {
    const nama = document.getElementById('nama').value.trim();
    const poli = document.getElementById('poli').value;
    if (!nama) {
        showToast('⚠️ Nama tidak boleh kosong!', '#f57f17');
        document.getElementById('nama').focus();
        return;
    }
    setLoading(true);
    try {
        const res  = await fetch('{{ route("antrian.daftar") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ nama, poli }),
        });
        const data = await res.json();
        if (data.success) {
            window.open(data.tiket_url, '_blank');
            document.getElementById('nama').value = '';
            showToast(`✅ Nomor ${String(data.nomor).padStart(3,'0')} berhasil diambil!`, '#43a047');
        } else {
            showToast('❌ Gagal mendaftar. Coba lagi.', '#c62828');
        }
    } catch { showToast('❌ Gagal terhubung ke server.', '#c62828'); }
    setLoading(false);
}

document.getElementById('nama').addEventListener('keydown', e => { if (e.key === 'Enter') daftar(); });

function setLoading(on) {
    document.getElementById('btnDaftar').disabled = on;
    document.getElementById('spinner').style.display = on ? 'block' : 'none';
    document.getElementById('btnText').textContent   = on ? 'Memproses...' : '🎫 Ambil Nomor Antrian';
}

function showToast(msg, color = '#1565c0') {
    document.querySelectorAll('.toast').forEach(t => t.remove());
    const t = document.createElement('div');
    t.className = 'toast';
    t.style.borderLeft = `4px solid ${color}`;
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 3500);
}
</script>
@endpush