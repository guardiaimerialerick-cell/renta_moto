@extends('layouts.app')

@section('content')
<div class="container" style="padding: 10rem 0;">
    <div style="text-align: center; margin-bottom: 6rem;">
        <h2 style="font-size: 4rem; font-weight: 800; margin-bottom: 1.5rem;">Nuestro <span style="color: var(--primary);">Garaje</span></h2>
        <p style="color: var(--text-dim); font-size: 1.2rem; max-width: 700px; margin: 0 auto;">Explora nuestra selección exclusiva de motocicletas preparadas para cualquier desafío.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 3rem;">
        @foreach($motos as $index => $moto)
        <div style="background: var(--card-bg); border-radius: 40px; overflow: hidden; border: 1px solid var(--border); transition: 0.4s;">
            <div style="height: 250px; position: relative;">
                @php
                    $images = [
                        'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&q=80&w=800
', // Yamaha
                        'https://images.unsplash.com/photo-1598209279122-8541213a0387?q=80&w=1000&auto=format&fit=crop', // Kawasaki
                        'https://images.unsplash.com/photo-1558981359-219d6364c9c8?q=80&w=1000&auto=format&fit=crop', // BMW
                        'https://images.unsplash.com/photo-1558981806-ec527fa84c39'  // Ducati
                    ];
                    $img = $images[$index % count($images)];
                @endphp
                <img src="{{ $img }}" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 20px; right: 20px; background: var(--primary); padding: 0.5rem 1.5rem; border-radius: 50px; font-weight: 800; font-size: 1.1rem; box-shadow: 0 10px 20px rgba(0,0,0,0.3);">
                    ${{ number_format($moto->price_per_day, 0) }} / dia
                </div>
            </div>
            <div style="padding: 3rem;">
                <h3 style="font-size: 2rem; margin-bottom: 0.5rem;">{{ $moto->brand }}</h3>
                <p style="color: var(--primary); font-weight: 700; font-size: 1.2rem; margin-bottom: 1.5rem;">{{ $moto->model }}</p>
                
                <div style="display: flex; gap: 1.5rem; color: var(--text-dim); margin-bottom: 2.5rem; font-size: 0.95rem;">
                    <span><i class="fa-solid fa-gauge-high" style="margin-right: 8px;"></i> {{ $moto->engine_cc }}</span>
                    <span><i class="fa-solid fa-id-card" style="margin-right: 8px;"></i> {{ $moto->license_plate }}</span>
                </div>

                <a href="{{ route('rentar') }}" class="btn btn-primary" style="width: 100%;">Reservar Esta Moto</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
