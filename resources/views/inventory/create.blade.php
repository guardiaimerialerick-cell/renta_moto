@extends('layouts.app')

@section('content')
<div class="container animate-up">
    <div style="max-width: 600px; margin: 0 auto;">
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 3rem;">
            <a href="{{ route('inventory.index') }}" style="color: #666; text-decoration: none; font-weight: 600;">← Regresar al inventario</a>
            <h1 class="section-title" style="margin-bottom: 0;">Agregar Nueva Motocicleta</h1>
        </div>

        <div class="card">
            <form action="{{ route('inventory.store') }}" method="POST">
                @csrf
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; margin-bottom: 0.5rem; color: #111;">Placa de la Moto</label>
                    <input type="text" name="license_plate" class="form-control" style="background: #f9f9f9; border: 1px solid #ddd; font-family: monospace; font-weight: 700; color: var(--primary);" value="{{ old('license_plate') }}" placeholder="ABC-123" required>
                    @error('license_plate') <p style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; margin-bottom: 0.5rem; color: #111;">Marca</label>
                        <input type="text" name="brand" class="form-control" style="background: #f9f9f9; border: 1px solid #ddd;" value="{{ old('brand') }}" placeholder="Yamaha, Honda..." required>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; margin-bottom: 0.5rem; color: #111;">Modelo</label>
                        <input type="text" name="model" class="form-control" style="background: #f9f9f9; border: 1px solid #ddd;" value="{{ old('model') }}" placeholder="R1, Ninja..." required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; margin-bottom: 0.5rem; color: #111;">Motor (CC)</label>
                        <input type="text" name="engine_cc" class="form-control" style="background: #f9f9f9; border: 1px solid #ddd;" value="{{ old('engine_cc') }}" placeholder="600cc">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; margin-bottom: 0.5rem; color: #111;">Precio Mensual / Día</label>
                        <input type="number" step="0.01" name="price_per_day" class="form-control" style="background: #f9f9f9; border: 1px solid #ddd;" value="{{ old('price_per_day') }}" placeholder="0.00" required>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn-primary" style="padding: 1rem 3rem;">Registrar en Inventario</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
