<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion | ED-SDI Contact Service</title>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{font-size:17px;font-family:'Figtree',sans-serif;background:#f4f7f2;color:#111827}
        body{min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:1.5rem}
        .card{background:#fff;border:1px solid #dfe8dc;border-radius:.875rem;box-shadow:0 4px 24px rgba(0,0,0,.07);width:100%;max-width:26rem;padding:2.5rem 2rem}
        .brand{display:flex;align-items:center;gap:.875rem;margin-bottom:2rem}
        .brand img{height:3rem;width:3rem;border-radius:.5rem;object-fit:contain}
        .brand-text p:first-child{font-size:.75rem;font-weight:700;color:#388E24}
        .brand-text p:last-child{font-size:1rem;font-weight:700;color:#111827}
        h1{font-size:1.375rem;font-weight:700;color:#111827;margin-bottom:.5rem}
        .sub{font-size:.9375rem;color:#6b7280;margin-bottom:1.75rem}
        .form-group{margin-bottom:1.1rem}
        label{display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.35rem}
        input[type=email],input[type=password]{width:100%;padding:.65rem .875rem;border:1px solid #d1d5db;border-radius:.5rem;font-size:.9375rem;outline:none;transition:border .15s,box-shadow .15s}
        input:focus{border-color:#388E24;box-shadow:0 0 0 3px rgba(56,142,36,.15)}
        .err{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:.65rem .875rem;border-radius:.5rem;font-size:.875rem;margin-bottom:1.1rem}
        .remember{display:flex;align-items:center;gap:.5rem;font-size:.875rem;color:#6b7280;margin-bottom:1.5rem}
        .remember input{width:1rem;height:1rem;accent-color:#388E24}
        button[type=submit]{width:100%;padding:.75rem;background:#388E24;color:#fff;border:none;border-radius:.5rem;font-size:1rem;font-weight:700;cursor:pointer;transition:background .15s}
        button[type=submit]:hover{background:#2E8B22}
        footer{margin-top:2rem;font-size:.8125rem;color:#9ca3af;text-align:center}
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <img src="https://service-attestation-ed-sdi.epac-uac-optica-chapter.bj/logo-edsi.png" alt="ED-SDI">
            <div class="brand-text">
                <p>ED-SDI</p>
                <p>Contact Service</p>
            </div>
        </div>
        <h1>Connexion</h1>
        <p class="sub">Gestion des notifications et messages.</p>
        @if($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="remember">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin:0">Se souvenir de moi</label>
            </div>
            <button type="submit">Se connecter</button>
        </form>
    </div>
    <footer>Universite d'Abomey-Calavi - Ecole Doctorale des Sciences de l'Ingenieur</footer>
</body>
</html>
