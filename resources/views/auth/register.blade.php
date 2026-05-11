@extends('layouts.app')

@section('content')
<div style="max-width: 450px; margin: 6rem auto;">
    <h2 style="font-size: 2.5rem; margin-bottom: 2rem; text-align: center;">Crear Cuenta</h2>
    <div class="card">
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <label>Nombre Completo</label>
            <input type="text" name="name" required>
            
            <label>Email</label>
            <input type="email" name="email" required>
            
            <label>Contraseña</label>
            <input type="password" name="password" required>
            
            <label>Confirmar Contraseña</label>
            <input type="password" name="password_confirmation" required>
            
            <button type="submit" class="btn" style="margin-top: 1.5rem;">Registrarse</button>
        </form>
    </div>
</div>
@endsection
