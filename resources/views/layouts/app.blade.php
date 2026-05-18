<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Antrian')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            font-size: 14px;
        }

        .btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .45rem .9rem; border-radius: 6px; border: none;
            font-size: .82rem; font-weight: 600; cursor: pointer;
            transition: filter .15s, transform .1s; white-space: nowrap;
        }
        .btn:hover   { filter: brightness(.92); }
        .btn:active  { transform: scale(.97); }
        .btn:disabled { opacity: .45; cursor: not-allowed; }

        .btn-primary { background: #1976d2; color: #fff; }
        .btn-success { background: #2e7d32; color: #fff; }
        .btn-danger  { background: #c62828; color: #fff; }
        .btn-warning { background: #f9a825; color: #000; }
        .btn-ghost   { background: #e8eaf6; color: #333; border: 1px solid #ddd; }

        .toast {
            position: fixed; bottom: 1.2rem; right: 1.2rem;
            background: #fff; border: 1px solid #ddd;
            border-radius: 8px; padding: .7rem 1rem;
            font-size: .85rem; box-shadow: 0 4px 20px #0002;
            z-index: 9999; animation: slideIn .25s ease;
        }
        @keyframes slideIn {
            from { transform: translateY(12px); opacity: 0; }
            to   { transform: translateY(0); opacity: 1; }
        }

        .spinner {
            display: none; width: 15px; height: 15px;
            border: 2px solid #fff5; border-top-color: #fff;
            border-radius: 50%; animation: spin .6s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')

    <script>
    function showToast(msg, color = '#1976d2') {
        const t = document.createElement('div');
        t.className = 'toast';
        t.style.borderLeft = `4px solid ${color}`;
        t.textContent = msg;
        document.body.appendChild(t);
        setTimeout(() => t.remove(), 3500);
    }
    </script>
    @stack('scripts')
</body>
</html>