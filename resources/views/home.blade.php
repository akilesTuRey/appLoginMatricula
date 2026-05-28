@extends('layouts.app')

@section('content')
<div class="dashboard-wrapper">
    <div class="dashboard-inner">

        <div class="dashboard-header" style="margin-bottom: 1.5rem; text-align: left;">
            <h2 style="font-size: 1.75rem; font-weight: 800; color: #1a1a2e; margin: 0;">Dashboard</h2>
            <p style="color: #9999bb; margin: 4px 0 0; font-size: 0.9rem;">Bienvenido al panel de control</p>
        </div>

        <div class="dashboard-card" style="background: #ffffff; border: 1px solid #e0e4ef; border-radius: 20px; padding: 2rem;">

            @if (session('status'))
                <div class="alert-success" role="alert" style="background: #ecfdf5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 1rem;">
                    {{ session('status') }}
                </div>
            @endif

            <div class="welcome-banner" style="display: flex; align-items: center; gap: 1.25rem;">
                <div class="welcome-avatar" style="width: 56px; height: 56px; background: #1e62d0; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.25rem;">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="welcome-text">
                    <h3 style="margin: 0; color: #1a1a2e;">¡Hola, {{ Auth::user()->name ?? 'Usuario' }}! 👋</h3>
                    <p style="margin: 4px 0 0; color: #555577; font-size: 0.9rem;">Has iniciado sesión correctamente en el sistema mediante Google.</p>
                </div>
            </div>

            <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-top: 2rem;">
                <div class="stat-card" style="background: #f4f7ff; border-radius: 12px; padding: 1.25rem;">
                    <div style="font-size: 0.8rem; color: #9999bb; font-weight: 700; text-transform: uppercase;">Estado</div>
                    <div style="font-size: 1.25rem; font-weight: 700; color: #22c55e; margin-top: 4px;">Activo</div>
                    <div style="font-size: 0.75rem; color: #555577; margin-top: 4px;">✓ Sesión segura</div>
                </div>
                <div class="stat-card" style="background: #f4f7ff; border-radius: 12px; padding: 1.25rem;">
                    <div style="font-size: 0.8rem; color: #9999bb; font-weight: 700; text-transform: uppercase;">Cuenta Conectada</div>
                    <div style="font-size: 1rem; font-weight: 600; color: #1a1a2e; margin-top: 4px; word-break: break-all;">
                        {{ Auth::user()->email ?? '—' }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>



