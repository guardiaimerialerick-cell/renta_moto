@extends('layouts.app')

@section('title', 'Reservar Moto')

@section('content')
<div style="max-width: 600px; margin: 4rem auto;">
    <h2 style="font-size: 2.5rem; margin-bottom: 2rem; text-align: center;">Reservar Moto</h2>
    
    <div class="card">
        <form action="{{ route('rentar.store') }}" method="POST">
            @csrf
            
            <label>Nombre Completo</label>
            <input type="text" name="name" placeholder="Nombre completo" required>

            <label>Correo Electrónico</label>
            <input type="email" name="email" placeholder="Correo electrónico" required>

            <label>Teléfono</label>
            <input type="tel" name="phone" placeholder="Teléfono" required>

            <label>Fecha de Renta</label>
            <input type="date" name="start_date" required>

            <label>Fecha de Devolución</label>
            <input type="date" name="end_date" required>

            <label>Selecciona una Moto</label>
            <select name="motorcycle_id" required>
                <option value="">Selecciona una moto</option>
                <option value="1">Yamaha R6</option>
                <option value="2">Kawasaki Ninja</option>
                <option value="3">BMW S1000</option>
                <option value="4">Ducati Panigale</option>
            </select>

            <button type="submit" class="btn" style="margin-top: 1rem;">Reservar Ahora</button>
        </form>
    </div>
</div>
@endsection