@extends('layouts.app')

@section('content')
<div class="container" style="padding: 10rem 0;">
    <div style="text-align: center; margin-bottom: 6rem;">
        <h2 style="font-size: 4rem; font-weight: 800; margin-bottom: 1.5rem;">Reserva tu <span style="color: var(--primary);">Próxima Ruta</span></h2>
        <p style="color: var(--text-dim); font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Inicia tu proceso de alquiler. Solo necesitas un par de minutos para estar en la carretera.</p>
    </div>

    <div style="background: var(--card-bg); padding: 5rem; border-radius: 48px; border: 1px solid var(--border); max-width: 900px; margin: 0 auto; box-shadow: 0 40px 100px rgba(0,0,0,0.4);">
        <form action="{{ route('rentals.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; margin-bottom: 2.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 1rem; color: var(--text-dim); font-weight: 600;">Nombre Completo</label>
                    <input type="text" name="name" placeholder="Ej. Juan Pérez" required style="width: 100%; background: rgba(15,23,42,0.5); border: 1px solid var(--border); padding: 1.2rem; border-radius: 16px; color: #fff; font-size: 1rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 1rem; color: var(--text-dim); font-weight: 600;">Email de Contacto</label>
                    <input type="email" name="email" placeholder="juan@ejemplo.com" required style="width: 100%; background: rgba(15,23,42,0.5); border: 1px solid var(--border); padding: 1.2rem; border-radius: 16px; color: #fff; font-size: 1rem;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; margin-bottom: 2.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 1rem; color: var(--text-dim); font-weight: 600;">Teléfono</label>
                    <input type="text" name="phone" placeholder="+52 ..." required style="width: 100%; background: rgba(15,23,42,0.5); border: 1px solid var(--border); padding: 1.2rem; border-radius: 16px; color: #fff; font-size: 1rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 1rem; color: var(--text-dim); font-weight: 600;">Seleccionar Motocicleta</label>
                    <select name="motorcycle_id" required style="width: 100%; background: rgba(15,23,42,0.5); border: 1px solid var(--border); padding: 1.2rem; border-radius: 16px; color: #fff; font-size: 1rem;">
                        @foreach($motos as $moto)
                            <option value="{{ $moto->id }}">{{ $moto->brand }} {{ $moto->model }} - ${{ number_format($moto->price_per_day, 0) }}/Día</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; margin-bottom: 4rem;">
                <div>
                    <label style="display: block; margin-bottom: 1rem; color: var(--text-dim); font-weight: 600;">Fecha de Inicio</label>
                    <input type="date" name="start_date" required style="width: 100%; background: rgba(15,23,42,0.5); border: 1px solid var(--border); padding: 1.2rem; border-radius: 16px; color: #fff; font-size: 1rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 1rem; color: var(--text-dim); font-weight: 600;">Fecha de Fin</label>
                    <input type="date" name="end_date" required style="width: 100%; background: rgba(15,23,42,0.5); border: 1px solid var(--border); padding: 1.2rem; border-radius: 16px; color: #fff; font-size: 1rem;">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 1.5rem;">Confirmar Reserva Premium</button>
        </form>
    </div>
</div>
@endsection
