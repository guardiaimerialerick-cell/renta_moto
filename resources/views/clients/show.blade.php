@extends('layouts.app')

@section('content')
<div class="container animate-up">
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 3rem;">
            <a href="{{ route('clients.index') }}" style="color: #666; text-decoration: none; font-weight: 600;">← Regresar al listado</a>
            <h1 class="section-title" style="margin-bottom: 0;">Detalles del Cliente</h1>
        </div>

        <div class="card" style="display: grid; grid-template-columns: 1fr 2fr; gap: 3rem; align-items: center;">
            <div style="text-align: center; border-right: 1px solid #f0f0f0; padding-right: 3rem;">
                <div style="width: 150px; height: 150px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 4rem; color: #fff; font-weight: 800; box-shadow: 0 10px 20px rgba(255, 69, 0, 0.3);">
                    {{ strtoupper(substr($client->name, 0, 1)) }}
                </div>
                <h2 style="font-size: 1.5rem; color: #111; margin-bottom: 0.5rem;">{{ $client->name }}</h2>
                <p style="color: #888; font-size: 0.9rem;">Cliente desde {{ $client->created_at->format('M Y') }}</p>
            </div>

            <div style="padding: 1rem;">
                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: #999; margin-bottom: 0.5rem; letter-spacing: 1px;">Correo Electrónico</label>
                    <p style="font-size: 1.25rem; font-weight: 600; color: var(--primary);">{{ $client->email }}</p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: #999; margin-bottom: 0.5rem; letter-spacing: 1px;">Teléfono</label>
                        <p style="font-size: 1.1rem; color: #333; font-weight: 500;">{{ $client->phone ?? 'No registrado' }}</p>
                    </div>
                </div>

                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: #999; margin-bottom: 0.5rem; letter-spacing: 1px;">Dirección de Domicilio</label>
                    <p style="font-size: 1.1rem; color: #333; font-weight: 500; line-height: 1.5;">{{ $client->address ?? 'No hay dirección registrada aún.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
