<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoRent - @yield('title', 'Inicio')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    <style>
        :root {
            --primary: #ef4444; /* Rojo MotoRent */
            --bg-dark: #0f172a; /* Azul Marino Oscuro */
            --card-bg: #1e293b; 
            --text-main: #ffffff;
            --text-dim: #94a3b8;
            --border: rgba(255, 255, 255, 0.05);
        }

        * { margin:0; padding:0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body { background: var(--bg-dark); color: var(--text-main); line-height: 1.6; }

        header {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(20px);
            padding: 1.5rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border);
        }

        .logo { font-size: 2.2rem; font-weight: 800; color: var(--primary); text-decoration: none; letter-spacing: -1.5px; }
        
        nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 2.5rem;
            font-weight: 500;
            font-size: 0.95rem;
            transition: 0.3s;
            opacity: 0.9;
        }

        nav a:hover { color: var(--primary); opacity: 1; }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; }

        /* Premium Buttons */
        .btn {
            display: inline-block;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none;
            cursor: pointer;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-align: center;
        }

        .btn-primary { 
            background: var(--primary); 
            color: white; 
            box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(239, 68, 68, 0.4);
            background: #dc2626;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
            box-shadow: 0 15px 30px rgba(239, 68, 68, 0.2);
        }

        .animate-up { animation: up 0.8s ease-out; }
        @keyframes up { from { opacity:0; transform: translateY(30px); } to { opacity:1; transform: translateY(0); } }

        footer { text-align: center; padding: 6rem 0; color: var(--text-dim); border-top: 1px solid var(--border); font-size: 0.9rem; }
        footer span { color: var(--primary); font-weight: 600; }

        /* Global Form Styles */
        .card { background: var(--card-bg); padding: 3.5rem; border-radius: 40px; border: 1px solid var(--border); box-shadow: 0 30px 60px rgba(0,0,0,0.3); }
        label { display: block; margin-bottom: 0.8rem; color: var(--text-dim); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }
        input, select { 
            width: 100%; 
            background: rgba(15, 23, 42, 0.5); 
            border: 1px solid var(--border); 
            padding: 1.2rem; 
            border-radius: 16px; 
            color: #fff; 
            font-size: 1rem;
            transition: 0.3s;
            outline: none;
            margin-bottom: 1.5rem;
        }
        input:focus, select:focus { border-color: var(--primary); background: rgba(15, 23, 42, 0.8); box-shadow: 0 0 20px rgba(239, 68, 68, 0.1); }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="logo">MotoRent</a>
        <nav>
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('motos.public') }}">Motos</a>
            <a href="{{ route('rentar') }}">Rentar</a>
            @guest
                <a href="{{ route('login') }}">Panel Admin</a>
            @else
                <a href="{{ route('clients.index') }}">Clientes</a>
                <a href="{{ route('inventory.index') }}">Inventario</a>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar Sesión</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
            @endguest
        </nav>
    </header>

    @yield('content')

    <footer>
        <p>© {{ date('Y') }} <span>MotoRent</span> - Experiencia Premium de Renta</p>
    </footer>
</body>
</html>
