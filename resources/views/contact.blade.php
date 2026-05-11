@extends('layouts.app')

@section('content')
<section class="dark-bg">
    <div class="form-card animate-up">
        <h1 class="section-title" style="color:#fff;">Contáctanos</h1>

        <form action="#" onsubmit="alert('¡Mensaje enviado (simulado)!'); return false;">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="name" class="form-control" placeholder="Escribe tu nombre" required>
            </div>

            <div class="form-group">
                <label>Correo</label>
                <input type="email" name="email" class="form-control" placeholder="tu@correo.com" required>
            </div>

            <div class="form-group">
                <label>Asunto</label>
                <input type="text" name="subject" class="form-control" placeholder="Asunto del mensaje" required>
            </div>

            <div class="form-group">
                <label>Mensaje</label>
                <textarea name="message" class="form-control" placeholder="Escribe tu mensaje aquí..." style="height:120px; resize:none;" required></textarea>
            </div>

            <button type="submit" class="btn-submit">Enviar Mensaje</button>
        </form>
    </div>
</section>
@endsection
