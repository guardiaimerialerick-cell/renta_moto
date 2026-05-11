@extends('layouts.app')

@section('title', 'Inicio de Sesión')

@section('content')
<div style="max-width: 450px; margin: 6rem auto;">
    <h2 style="font-size: 2.5rem; margin-bottom: 2rem; text-align: center;">Acceso</h2>
    
    <div class="card">
        <p style="color: var(--text-dim); text-align: center; margin-bottom: 2rem;">Ingresa tus credenciales para gestionar el sistema.</p>
        
        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <label>Correo Electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <span style="color: var(--primary); font-size: 0.8rem;">{{ $message }}</span>
            @enderror

            <label>Contraseña</label>
            <input type="password" name="password" required>
            @error('password')
                <span style="color: var(--primary); font-size: 0.8rem;">{{ $message }}</span>
            @enderror

            <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 1rem;">
                <input type="checkbox" name="remember" id="remember" style="width: auto;">
                <label for="remember" style="margin-bottom: 0;">Recordarme</label>
            </div>

            <button type="submit" class="btn" style="margin-top: 1.5rem;">Entrar al Sistema</button>
        </form>
        
        <p style="margin-top: 2rem; text-align: center; font-size: 0.9rem; color: var(--text-dim);">
            ¿No tienes una cuenta? <a href="{{ route('register') }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">Regístrate</a>
        </p>
    </div>
</div>
@endsection
