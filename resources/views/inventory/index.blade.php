@extends('layouts.app')

@section('content')
<div class="container animate-up">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 class="section-title" style="margin-bottom: 0; text-align: left;">Control de Inventario</h1>
        <a href="{{ route('inventory.create') }}" class="btn-primary">+ Agregar Nueva Moto</a>
    </div>

    @if(session('success'))
        <div style="background: #22c55e; color: #fff; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Motocicleta</th>
                    <th>Motor</th>
                    <th>Precio / Día</th>
                    <th>Estado de Disponibilidad</th>
                    <th style="text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($motos as $moto)
                <tr>
                    <td style="font-family: monospace; font-weight: 700; color: var(--primary); font-size: 1.1rem;">{{ $moto->license_plate }}</td>
                    <td style="font-weight: 600; color: #111;">{{ $moto->brand }} {{ $moto->model }}</td>
                    <td style="color: #666;">{{ $moto->engine_cc ?? 'Desconocido' }}</td>
                    <td style="font-weight: 700;">${{ number_format($moto->price_per_day, 0) }}</td>
                    <td>
                        @if($moto->is_available)
                            <span style="background: rgba(34, 197, 94, 0.1); color: #16a34a; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">Activo - Disponible</span>
                        @else
                            <span style="background: rgba(239, 68, 68, 0.1); color: #dc2626; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">En Renta - Ocupada</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <div style="display: flex; justify-content: center; gap: 0.5rem;">
                            <a href="{{ route('inventory.edit', $moto) }}" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.9rem;">Editar</a>
                            <form action="{{ route('inventory.destroy', $moto) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar permanentemente esta motocicleta?');" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background-color: transparent; border: 1px solid #ef4444; color: #ef4444; padding: 0.4rem 0.8rem; border-radius: 6px; cursor: pointer; transition: all 0.3s ease; font-weight: 600; font-size: 0.9rem;" onmouseover="this.style.backgroundColor='#ef4444'; this.style.color='#fff';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#ef4444';">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                @if($motos->isEmpty())
                <tr>
                    <td colspan="6" style="text-align: center; padding: 4rem; color: #999;">
                        <i class="fa-solid fa-motorcycle" style="display: block; font-size: 3rem; margin-bottom: 1rem; opacity: 0.1;"></i>
                        No hay motocicletas en el sistema.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
