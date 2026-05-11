@extends('layouts.app')

@section('content')
<div class="container animate-up">
    <div style="max-width: 800px; margin: 0 auto; background: var(--bg-surface); padding: 2.5rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
        <h1 class="section-title" style="margin-bottom: 2rem; font-size: 2rem; border-bottom: 2px solid rgba(255,255,255,0.05); padding-bottom: 1rem;">Editar Motocicleta</h1>

        <form action="{{ route('inventory.update', $motorcycle) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <!-- Marca -->
                <div>
                    <label for="brand" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #ccc;">Marca *</label>
                    <input type="text" id="brand" name="brand" value="{{ old('brand', $motorcycle->brand) }}" required 
                        style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.2); color: #fff;">
                    @error('brand') <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span> @enderror
                </div>

                <!-- Modelo -->
                <div>
                    <label for="model" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #ccc;">Modelo *</label>
                    <input type="text" id="model" name="model" value="{{ old('model', $motorcycle->model) }}" required 
                        style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.2); color: #fff;">
                    @error('model') <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <!-- Motor CC -->
                <div>
                    <label for="engine_cc" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #ccc;">Cilindrada (CC) *</label>
                    <input type="text" id="engine_cc" name="engine_cc" value="{{ old('engine_cc', $motorcycle->engine_cc) }}" required 
                        style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.2); color: #fff;" placeholder="ej: 600cc">
                    @error('engine_cc') <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span> @enderror
                </div>

                <!-- Placa -->
                <div>
                    <label for="license_plate" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #ccc;">Placa / Matrícula *</label>
                    <input type="text" id="license_plate" name="license_plate" value="{{ old('license_plate', $motorcycle->license_plate) }}" required 
                        style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.2); color: #fff;">
                    @error('license_plate') <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="margin-bottom: 2.5rem;">
                <!-- Precio por Día -->
                <label for="price_per_day" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #ccc;">Precio de Renta por Día ($) *</label>
                <div style="position: relative;">
                    <span style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #888;">$</span>
                    <input type="number" id="price_per_day" name="price_per_day" value="{{ old('price_per_day', $motorcycle->price_per_day) }}" required min="0" step="0.01"
                        style="width: 100%; padding: 0.8rem 1rem 0.8rem 2rem; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.2); color: #fff; font-size: 1.1rem; font-weight: 600;">
                </div>
                @error('price_per_day') <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 1.5rem;">
                <a href="{{ route('inventory.index') }}" class="btn-primary" style="background: transparent; border: 1px solid rgba(255,255,255,0.2); color: #ccc;">Cancelar</a>
                <button type="submit" class="btn-primary">Actualizar Motocicleta</button>
            </div>
        </form>
    </div>
</div>
@endsection
