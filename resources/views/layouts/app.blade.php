<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titre ?? 'Contact' }} | ED-SDI Contact Service</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{font-size:17px;font-family:'Figtree',sans-serif;background:#f4f7f2;color:#111827}
        body{min-height:100vh;display:flex;flex-direction:column}
        a{color:inherit;text-decoration:none}

        .nav{background:#fff;border-bottom:1px solid #dfe8dc;position:sticky;top:0;z-index:40}
        .nav-inner{max-width:1280px;margin:auto;padding:0 1.5rem;display:flex;align-items:center;justify-content:space-between;height:4rem;gap:1rem}
        .nav-brand{display:flex;align-items:center;gap:.75rem}
        .nav-brand img{height:2.5rem;width:2.5rem;border-radius:.375rem;object-fit:contain}
        .nav-brand-text{display:none}
        @media(min-width:640px){.nav-brand-text{display:block}}
        .nav-brand-text p:first-child{font-size:.75rem;font-weight:700;color:#388E24}
        .nav-brand-text p:last-child{font-size:.875rem;font-weight:700;color:#111827}
        .nav-links{display:none;gap:.25rem}
        @media(min-width:1024px){.nav-links{display:flex}}
        .nav-link{padding:.5rem .75rem;border-radius:.375rem;font-size:.9375rem;font-weight:600;color:#4b5563;transition:background .15s,color .15s}
        .nav-link:hover{background:#f4f7f2;color:#111827}
        .nav-link.active{background:#e8f5e3;color:#388E24}
        .nav-user{display:flex;align-items:center;gap:.75rem;font-size:.875rem}
        .btn-logout{border:1px solid #d1fae5;background:none;color:#dc2626;padding:.4rem .9rem;border-radius:.375rem;font-size:.8125rem;font-weight:600;cursor:pointer}
        .btn-logout:hover{background:#fee2e2}

        .page-header{background:#fff;border-bottom:1px solid #e1e8de;padding:1rem 0}
        .page-header-inner{max-width:1280px;margin:auto;padding:0 1.5rem}
        .page-header h1{font-size:1.375rem;font-weight:700;color:#111827}

        main{flex:1}
        .container{max-width:1280px;margin:auto;padding:2rem 1.5rem}

        .alert-ok{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:.75rem 1rem;border-radius:.5rem;font-size:.9375rem;font-weight:500;margin-bottom:1.25rem}
        .alert-err{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:.75rem 1rem;border-radius:.5rem;font-size:.9375rem;margin-bottom:.75rem}

        .card{background:#fff;border:1px solid #dfe8dc;border-radius:.75rem;box-shadow:0 1px 3px rgba(0,0,0,.06);overflow:hidden}
        .card-header{padding:1rem 1.25rem;border-bottom:1px solid #edf1eb;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap}
        .card-body{padding:1.25rem}

        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;text-align:left}
        thead{background:#f8faf7}
        th{padding:.75rem 1.25rem;font-size:.8125rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#6b7280;white-space:nowrap}
        td{padding:1rem 1.25rem;font-size:.9375rem;border-top:1px solid #edf1eb;vertical-align:middle}
        tr:hover td{background:#fbfcfa}
        .td-actions{text-align:right;white-space:nowrap}

        .badge{display:inline-flex;align-items:center;padding:.2rem .65rem;border-radius:999px;font-size:.75rem;font-weight:700}
        .badge-green{background:#dcfce7;color:#15803d}
        .badge-red{background:#fee2e2;color:#dc2626}
        .badge-amber{background:#fef3c7;color:#b45309}
        .badge-gray{background:#f3f4f6;color:#6b7280}
        .badge-blue{background:#dbeafe;color:#1d4ed8}

        .btn{display:inline-flex;align-items:center;gap:.4rem;padding:.5rem 1rem;border-radius:.5rem;font-size:.875rem;font-weight:600;cursor:pointer;border:none;transition:background .15s}
        .btn-primary{background:#388E24;color:#fff}
        .btn-primary:hover{background:#2E8B22}
        .btn-secondary{background:#fff;color:#374151;border:1px solid #d1d5db}
        .btn-secondary:hover{background:#f9fafb}
        .btn-danger{background:#dc2626;color:#fff}
        .btn-danger:hover{background:#b91c1c}
        .btn-sm{padding:.35rem .75rem;font-size:.8125rem}
        .btn-link{background:none;border:none;padding:0;font-size:.9375rem;font-weight:600;cursor:pointer;color:#388E24}
        .btn-link:hover{color:#2E8B22;text-decoration:underline}
        .btn-link-red{color:#dc2626}
        .btn-link-red:hover{color:#b91c1c}

        .form-group{display:flex;flex-direction:column;gap:.3rem}
        .form-label{font-size:.9375rem;font-weight:600;color:#374151}
        .form-label .req{color:#dc2626;margin-left:.2rem}
        .form-input{width:100%;padding:.625rem .875rem;border:1px solid #d1d5db;border-radius:.5rem;font-size:.9375rem;background:#fff;outline:none;transition:border .15s,box-shadow .15s}
        .form-input:focus{border-color:#388E24;box-shadow:0 0 0 3px rgba(56,142,36,.15)}
        .form-err{font-size:.8125rem;color:#dc2626}
        .grid-2{display:grid;gap:1rem}
        @media(min-width:640px){.grid-2{grid-template-columns:1fr 1fr}}
        @media(min-width:768px){.grid-3{grid-template-columns:1fr 1fr 1fr}}

        .tabs{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.25rem}
        .tab{padding:.4rem 1rem;border-radius:999px;font-size:.875rem;font-weight:600;border:1px solid #dfe8dc;color:#6b7280;background:#fff;cursor:pointer;transition:all .15s}
        .tab:hover{border-color:#388E24;color:#388E24}
        .tab.active{background:#388E24;color:#fff;border-color:#388E24}
        .tab-count{display:inline-flex;align-items:center;justify-content:center;padding:.1rem .45rem;border-radius:999px;font-size:.6875rem;font-weight:700;margin-left:.3rem;background:rgba(0,0,0,.12)}

        .modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:50;display:none;align-items:center;justify-content:center;padding:1rem}
        .modal-backdrop.open{display:flex}
        .modal{background:#fff;border-radius:.875rem;box-shadow:0 20px 60px rgba(0,0,0,.2);width:100%;max-width:30rem;overflow:hidden}
        .modal-header{display:flex;align-items:center;justify-content:space-between;padding:1.1rem 1.5rem;border-bottom:1px solid #edf1eb}
        .modal-header h2{font-size:1rem;font-weight:700;color:#111827}
        .modal-close{font-size:1.375rem;font-weight:700;color:#9ca3af;background:none;border:none;cursor:pointer;line-height:1}
        .modal-close:hover{color:#374151}
        .modal-body{padding:1.25rem 1.5rem}
        .modal-footer{padding:1rem 1.5rem;border-top:1px solid #edf1eb;display:flex;justify-content:flex-end;gap:.75rem}

        footer{border-top:1px solid #dfe8dc;background:#fff;padding:.875rem 1.5rem;text-align:center;font-size:.8125rem;color:#9ca3af}
    </style>
</head>
<body>
<nav class="nav">
    <div class="nav-inner">
        <a href="{{ route('dashboard') }}" class="nav-brand">
            <img src="https://service-attestation-ed-sdi.epac-uac-optica-chapter.bj/logo-edsi.png" alt="ED-SDI">
            <div class="nav-brand-text">
                <p>ED-SDI</p>
                <p>Contact Service</p>
            </div>
        </a>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Tableau de bord</a>
            <a href="{{ route('messages.index') }}" class="nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}">Messages</a>
            <a href="{{ route('membres.index') }}" class="nav-link {{ request()->routeIs('membres.*') ? 'active' : '' }}">Membres</a>
            <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">Notifications</a>
            @if(auth()->user()?->role === 'administrateur')
                <a href="{{ route('config.index') }}" class="nav-link {{ request()->routeIs('config.*') ? 'active' : '' }}">Configuration</a>
            @endif
        </div>
        <div class="nav-user">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Deconnexion</button>
            </form>
        </div>
    </div>
</nav>

<div class="page-header">
    <div class="page-header-inner">
        <h1>{{ $titre ?? 'Contact Service' }}</h1>
    </div>
</div>

<main>
    <div class="container">
        @if(session('ok'))
            <div class="alert-ok">{{ session('ok') }}</div>
        @endif
        @foreach($errors->all() as $err)
            <div class="alert-err">{{ $err }}</div>
        @endforeach
        {{ $slot }}
    </div>
</main>

<footer>
    &copy; {{ date('Y') }} Universite d'Abomey-Calavi - Ecole Doctorale des Sciences de l'Ingenieur
</footer>

<script>
function openModal(id){document.getElementById(id).classList.add('open')}
function closeModal(id){document.getElementById(id).classList.remove('open')}
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.modal-backdrop.open').forEach(m=>m.classList.remove('open'))})
document.querySelectorAll('.modal-backdrop').forEach(m=>{m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open')})})
</script>
</body>
</html>
