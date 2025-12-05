<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ASTRO-Cuts | Estilo Celestial')</title>
    <style>
        /* Mismos estilos CSS que arriba... */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        
        body {
            background: #87ceeb;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            background: #1e3a8a;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        
        .nav-logo {
            color: white;
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
        }
        
        .nav-menu {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .nav-btn {
            background: white;
            color: black;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .nav-btn:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
        }
        
        .main-content {
            flex: 1;
            width: 100%;
        }
        
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-menu {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ route('homepage') ?? url('/') }}" class="nav-logo">ASTRO-Cuts</a>
            <div class="nav-menu">
                <a href="{{ route('homepage') ?? url('/') }}" class="nav-btn">Inicio</a>
                <a href="#" class="nav-btn" id="contacto-btn">Contacto</a>
                
                <!-- Laravel Breeze authentication links -->
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="nav-btn">Dashboard</a>
                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-btn" style="background: #ff4444; color: white;">
                                {{ __('Cerrar Sesión') }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-btn">Log In</a>
                        
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="nav-btn">Registrarse</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>
    
    <main class="main-content">
        @yield('content')
    </main>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const contactBtn = document.getElementById('contacto-btn');
            if (contactBtn) {
                contactBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    alert('Contacto ASTRO-Cuts');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>