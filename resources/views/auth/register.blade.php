<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - Financer</title>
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

    <h2 style="font-size: 1.35rem; font-weight: 700; margin-bottom: 0.25rem;">Crear una Cuenta</h2>
    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.75rem;">Comienza a gestionar tus finanzas con asistencia de IA</p>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <x-input label="Nombre completo" name="name" type="text" placeholder="Ej. Carlos Mendoza" required />
        <x-input label="Correo electrónico" name="email" type="email" placeholder="tu@ejemplo.com" required />
        <x-input label="Contraseña" name="password" type="password" placeholder="••••••••" required />
        <x-input label="Confirmar contraseña" name="password_confirmation" type="password" placeholder="••••••••" required />

        <x-button type="submit" variant="primary" style="width: 100%; padding: 0.75rem; margin-top: 0.5rem;">
            Registrarme gratis
        </x-button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted);">
        ¿Ya tienes cuenta? <a href="{{ route('login') }}" style="color: var(--brand-primary); font-weight: 600;">Inicia sesión</a>
    </div>
</div>

</body>
</html>
