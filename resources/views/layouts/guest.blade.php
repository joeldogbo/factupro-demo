<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'FactuPro Démo') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        body { margin: 0; padding: 0; min-height: 100vh; }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* Left panel — branding */
        .auth-left {
            flex: 0 0 42%;
            background: linear-gradient(160deg, #052e16 0%, #166534 50%, #15803d 100%);
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            padding: 48px 40px; position: relative; overflow: hidden;
        }
        .auth-left::before {
            content: '';
            position: absolute; top: -80px; right: -80px;
            width: 300px; height: 300px; border-radius: 50%;
            background: rgba(255,255,255,.04);
        }
        .auth-left::after {
            content: '';
            position: absolute; bottom: -100px; left: -60px;
            width: 250px; height: 250px; border-radius: 50%;
            background: rgba(255,255,255,.03);
        }
        .brand-logo-lg {
            width: 72px; height: 72px; border-radius: 20px;
            background: rgba(255,255,255,.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; font-weight: 800; color: #fff;
            margin-bottom: 28px;
            border: 2px solid rgba(255,255,255,.2);
        }
        .auth-left h1 {
            color: #fff; font-weight: 800; font-size: 1.75rem;
            text-align: center; margin-bottom: 12px; line-height: 1.2;
        }
        .auth-left p {
            color: rgba(255,255,255,.6); text-align: center;
            font-size: .9rem; line-height: 1.6; max-width: 280px;
        }
        .feature-list { margin-top: 40px; list-style: none; padding: 0; }
        .feature-list li {
            display: flex; align-items: center; gap: 10px;
            color: rgba(255,255,255,.75); font-size: .85rem;
            margin-bottom: 14px;
        }
        .feature-list li .fi {
            width: 28px; height: 28px; border-radius: 7px;
            background: rgba(255,255,255,.12);
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem; flex-shrink: 0;
        }

        /* Right panel — form */
        .auth-right {
            flex: 1;
            background: #f4f7f4;
            display: flex; align-items: center; justify-content: center;
            padding: 40px 24px;
        }
        .auth-card {
            width: 100%; max-width: 420px;
            background: #fff; border-radius: 16px;
            padding: 40px 36px;
            box-shadow: 0 4px 24px rgba(0,0,0,.08);
            border: 1px solid #e4ede4;
        }
        .auth-card h2 { font-weight: 700; font-size: 1.35rem; color: #0a1f0a; margin-bottom: 6px; }
        .auth-card .subtitle { font-size: .85rem; color: #6b8c6b; margin-bottom: 28px; }

        /* Form inputs */
        .auth-card .form-label { font-weight: 500; font-size: .85rem; color: #2d4a2d; }
        .auth-card .form-control {
            border-radius: 9px; border-color: #d4e8d4; font-size: .875rem; padding: 10px 14px;
        }
        .auth-card .form-control:focus {
            border-color: #16a34a; box-shadow: 0 0 0 3px rgba(34,197,94,.12);
        }
        .auth-card .input-group-text {
            background: #f0fdf4; border-color: #d4e8d4; color: #16a34a;
            border-radius: 9px 0 0 9px;
        }
        .btn-auth {
            width: 100%; padding: 12px; border-radius: 9px;
            background: #16a34a; color: #fff; border: none;
            font-weight: 600; font-size: .9rem; cursor: pointer;
            transition: all .2s;
        }
        .btn-auth:hover { background: #15803d; box-shadow: 0 4px 16px rgba(21,128,61,.3); }
        .auth-link { color: #16a34a; text-decoration: none; font-weight: 500; }
        .auth-link:hover { color: #15803d; text-decoration: underline; }

        /* Responsive */
        @media (max-width: 768px) {
            .auth-left { display: none; }
            .auth-right { background: #fff; }
            .auth-card { box-shadow: none; border: none; padding: 32px 20px; }
        }
    </style>
</head>
<body>
<div class="auth-wrapper">

    {{-- Left Branding Panel --}}
    <div class="auth-left">
        <div class="brand-logo-lg">F</div>
        <h1>FactuPro Démo</h1>
        <p>Application de démonstration</p>
        <ul class="feature-list">
            <li>
                <span class="fi"><i class="bi bi-receipt"></i></span>
                Gestion complète des factures
            </li>
            <li>
                <span class="fi"><i class="bi bi-people"></i></span>
                Suivi clientèle intégré
            </li>
            <li>
                <span class="fi"><i class="bi bi-file-pdf"></i></span>
                Export PDF professionnel
            </li>
            <li>
                <span class="fi"><i class="bi bi-graph-up"></i></span>
                Tableau de bord analytique
            </li>
        </ul>
    </div>

    {{-- Right Form Panel --}}
    <div class="auth-right">
        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
