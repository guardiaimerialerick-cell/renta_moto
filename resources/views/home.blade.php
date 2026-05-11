@extends('layouts.app')

@section('content')
<main>
    <div style="padding: 10rem 0; text-align: center; background: radial-gradient(circle at center, rgba(239, 68, 68, 0.08) 0%, transparent 70%);">
        <div class="container animate-up">
            <h1 style="font-size: 5.5rem; font-weight: 800; line-height: 1.1; margin-bottom: 2rem; letter-spacing: -2px;">
                Domina la <span style="color: var(--primary);">Carretera</span><br>con MotoRent
            </h1>
            <p style="font-size: 1.25rem; color: var(--text-dim); max-width: 600px; margin: 0 auto 3.5rem; font-weight: 400;">
                Alquiler de motocicletas de alta gama para los que buscan libertad, potencia y una experiencia inolvidable.
            </p>
            <div style="display: flex; gap: 1.5rem; justify-content: center;">
                <a href="{{ route('rentar') }}" class="btn btn-primary">Rentar Ahora</a>
                <a href="{{ route('motos.public') }}" class="btn btn-outline">Ver Catálogo</a>
            </div>
        </div>
    </div>

    <div class="container" style="padding-bottom: 10rem;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div style="background: var(--card-bg); padding: 3rem; border-radius: 32px; border: 1px solid var(--border);">
                <i class="fa-solid fa-bolt" style="color: var(--primary); font-size: 2rem; margin-bottom: 1.5rem;"></i>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Potencia Máxima</h3>
                <p style="color: var(--text-dim);">Flota renovada cada temporada con los modelos más potentes del mercado.</p>
            </div>
            <div style="background: var(--card-bg); padding: 3rem; border-radius: 32px; border: 1px solid var(--border);">
                <i class="fa-solid fa-shield-halved" style="color: var(--primary); font-size: 2rem; margin-bottom: 1.5rem;"></i>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Seguro Total</h3>
                <p style="color: var(--text-dim);">Viaja tranquilo con nuestra cobertura premium incluida en cada renta.</p>
            </div>
            <div style="background: var(--card-bg); padding: 3rem; border-radius: 32px; border: 1px solid var(--border);">
                <i class="fa-solid fa-headset" style="color: var(--primary); font-size: 2rem; margin-bottom: 1.5rem;"></i>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Soporte 24/7</h3>
                <p style="color: var(--text-dim);">Nuestro equipo está siempre listo para asistirte en cualquier ruta.</p>
            </div>
        </div>
    </div>
</main>
@endsection
