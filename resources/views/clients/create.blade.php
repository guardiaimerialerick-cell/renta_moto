@extends('layouts.app')

@section('title', 'Agregar Cliente')

@section('content')
<div style="max-width: 600px; margin: 4rem auto;">
    <h2 style="font-size: 2.5rem; margin-bottom: 2rem; text-align: center;">Agregar Nuevo Cliente</h2>
    
    <div class="card">
        <form action="{{ route('clients.store') }}" method="POST">
            @csrf
            
            <label>Nombre Completo</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus>
            @error('name')
                <span style="color: var(--primary); font-size: 0.8rem;">{{ $message }}</span>
            @enderror

            <label>Correo Electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <span style="color: var(--primary); font-size: 0.8rem;">{{ $message }}</span>
            @enderror

            <label>Teléfono (Opcional)</label>
            <input type="tel" name="phone" value="{{ old('phone') }}">
            @error('phone')
                <span style="color: var(--primary); font-size: 0.8rem;">{{ $message }}</span>
            @enderror

            <label>Dirección (Opcional)</label>
            <textarea name="address" rows="3">{{ old('address') }}</textarea>
            @error('address')
                <span style="color: var(--primary); font-size: 0.8rem;">{{ $message }}</span>
            @enderror

            <div style="display: flex; gap: 1.5rem; margin-top: 1.5rem;">
                <button type="submit" class="btn">Guardar Cliente</button>
                <a href="{{ route('clients.index') }}" class="btn btn-outline" style="text-align: center;">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
