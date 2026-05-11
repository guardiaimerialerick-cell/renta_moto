@extends('layouts.app')

@section('title', 'Bienvenido')

@section('content')
<div class="hero">
    <h1 style="font-size: 4rem; margin-bottom: 2rem;">Vive la Aventura en Dos Ruedas</h1>
    <p style="font-size: 1.4rem; color: var(--text-dim); margin-bottom: 3rem;">Explora nuestra selección exclusiva de motocicletas y siente la potencia bajo tu control.</p>
    <div style="display: flex; gap: 2rem; justify-content: center;">
        <a href="{{ route('motos.index') }}" class="btn">Explorar Flota</a>
        <a href="{{ route('rentar.create') }}" class="btn btn-outline">Rentar Ahora</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; margin-top: 6rem;">
    <div class="card" style="text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">🏁</div>
        <h3 style="margin-bottom: 1rem; color: var(--primary);">Rendimiento Extremo</h3>
        <p style="color: var(--text-dim);">Motocicletas de alta cilindrada mantenidas a la perfección para tu seguridad y diversión.</p>
    </div>
    <div class="card" style="text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">🛡️</div>
        <h3 style="margin-bottom: 1rem; color: var(--primary);">Seguridad Garantizada</h3>
        <p style="color: var(--text-dim);">Incluimos casco, guantes y seguro completo en todas nuestras rentas sin costo adicional.</p>
    </div>
    <div class="card" style="text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">⚡</div>
        <h3 style="margin-bottom: 1rem; color: var(--primary);">Alquiler Rápido</h3>
        <p style="color: var(--text-dim);">Proceso de reserva simplificado. Regístrate, elige tu moto y prepárate para rodar.</p>
    </div>
</div>
@endsection