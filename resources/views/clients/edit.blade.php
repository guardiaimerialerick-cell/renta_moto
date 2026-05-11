@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
<div style="max-width: 600px; margin: 0 auto; padding: 2rem; background-color: var(--bg-surface); border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.3);">
    <h2 style="font-size: 2rem; margin-bottom: 2rem; text-align: center;">Editar Cliente</h2>

    <form action="{{ route('clients.update', $client) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 1.5rem;">
            <label for="name" style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Nombre Completo</label>
            <input type="text" id="name" name="name" value="{{ old('name', $client->name) }}" required 
                style="width: 100%; padding: 0.8rem; border-radius: 6px; border: 1px solid rgba(255,255,255,0.1); background-color: rgba(255,255,255,0.05); color: #fff;">
            @error('name') <span style="color: #ff6b6b; font-size: 0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="email" style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Correo Electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email', $client->email) }}" required
                style="width: 100%; padding: 0.8rem; border-radius: 6px; border: 1px solid rgba(255,255,255,0.1); background-color: rgba(255,255,255,0.05); color: #fff;">
            @error('email') <span style="color: #ff6b6b; font-size: 0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="phone" style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Teléfono</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $client->phone) }}"
                style="width: 100%; padding: 0.8rem; border-radius: 6px; border: 1px solid rgba(255,255,255,0.1); background-color: rgba(255,255,255,0.05); color: #fff;">
            @error('phone') <span style="color: #ff6b6b; font-size: 0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 2rem;">
            <label for="address" style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Dirección</label>
            <textarea id="address" name="address" rows="3"
                style="width: 100%; padding: 0.8rem; border-radius: 6px; border: 1px solid rgba(255,255,255,0.1); background-color: rgba(255,255,255,0.05); color: #fff;">{{ old('address', $client->address) }}</textarea>
            @error('address') <span style="color: #ff6b6b; font-size: 0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="{{ route('clients.index') }}" class="btn" style="background-color: transparent; border: 1px solid rgba(255,255,255,0.2);">Cancelar</a>
            <button type="submit" class="btn">Actualizar Cliente</button>
        </div>
    </form>
</div>
@endsection
