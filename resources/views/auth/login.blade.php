<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Financer</title>
    <link rel="icon" type="image/png" href="{{ asset('logo/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.15), transparent 40%), var(--bg-primary);
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
        }
        .auth-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="auth-logo">
        <img src="{{ asset('logo/logo_white.png') }}" alt="Kash" class="brand-logo-img dark-logo" style="height: 48px;">
        <img src="{{ asset('logo/logo_black.png') }}" alt="Kash" class="brand-logo-img light-logo" style="height: 48px;">
    </div>

    <h2 style="font-size: 1.35rem; font-weight: 700; margin-bottom: 0.25rem;">Iniciar Sesión</h2>
    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.75rem;">Ingresa tus credenciales para acceder a tu panel financiero</p>

    @if(session('error'))
        <x-alert type="error" :message="session('error')" />
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <x-input label="Correo electrónico" name="email" type="email" placeholder="tu@ejemplo.com" required value="demo@example.com" />
        <x-input label="Contraseña" name="password" type="password" placeholder="••••••••" required value="password" />

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; font-size: 0.85rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-secondary); cursor: pointer;">
                <input type="checkbox" name="remember" style="accent-color: var(--brand-primary);">
                <span>Recordarme</span>
            </label>
        </div>

        <x-button type="submit" variant="primary" style="width: 100%; padding: 0.75rem;">
            Entrar a la plataforma
        </x-button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted);">
        ¿No tienes una cuenta? <a href="{{ route('register') }}" style="color: var(--brand-primary); font-weight: 600;">Regístrate aquí</a>
    </div>
</div>

</body>
</html>
