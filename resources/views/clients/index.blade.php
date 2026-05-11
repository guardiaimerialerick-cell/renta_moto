@extends('layouts.app')

@section('title', 'Gestión de Clientes')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
    <h2 style="font-size: 2.5rem;">Gestión de Clientes</h2>
    <a href="{{ route('clients.create') }}" class="btn">Agregar Cliente</a>
</div>

<div class="card">
    @if($clients->isEmpty())
        <p style="text-align: center; color: var(--text-dim); padding: 4rem 0;">No hay clientes registrados en el sistema.</p>
    @else
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid rgba(255, 255, 255, 0.1);">Id</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid rgba(255, 255, 255, 0.1);">Nombre</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid rgba(255, 255, 255, 0.1);">Email</th>
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid rgba(255, 255, 255, 0.1);">Teléfono</th>
                    <th style="padding: 1rem; text-align: center; border-bottom: 2px solid rgba(255, 255, 255, 0.1);">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $client)
                <tr>
                    <td style="padding: 1rem; border-bottom: 1px solid rgba(255, 255, 255, 0.05);">{{ $client->id }}</td>
                    <td style="padding: 1rem; border-bottom: 1px solid rgba(255, 255, 255, 0.05); font-weight: 500;">{{ $client->name }}</td>
                    <td style="padding: 1rem; border-bottom: 1px solid rgba(255, 255, 255, 0.05);">{{ $client->email }}</td>
                    <td style="padding: 1rem; border-bottom: 1px solid rgba(255, 255, 255, 0.05); color: var(--text-dim);">{{ $client->phone ?? 'N/A' }}</td>
                    <td style="padding: 1rem; border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
                        <div style="display: flex; justify-content: center; gap: 0.5rem;">
                            <a href="{{ route('clients.edit', $client) }}" class="btn" style="background-color: var(--primary); padding: 0.4rem 0.8rem; font-size: 0.9rem;">Editar</a>
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar permanentemente a este cliente?');" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn" style="padding: 0.4rem 0.8rem; font-size: 0.9rem;">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
