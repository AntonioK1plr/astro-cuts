<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASTRO-Cuts | Estilo Celestial</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #87ceeb 0%, #a3d9ff 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #333;
        }
        
        /* Barra de navegación */
        .navbar {
            background: #1e3a8a;
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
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
            transition: transform 0.3s ease;
        }
        
        .nav-logo:hover {
            transform: scale(1.05);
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
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            display: inline-block;
            text-align: center;
            min-width: 100px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .nav-btn:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .logout-btn {
            background: #ff4444 !important;
            color: white !important;
        }
        
        .logout-btn:hover {
            background: #ff2222 !important;
        }
        
        /* Contenido principal */
        .hero-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            pointer-events: none;
        }
        
        /* Logo principal */
        /* Estilos para el logo con bordes achatados */
.main-logo-img.rounded-corners {
    max-width: 500px;
    height: auto;
    margin: 0 auto;
    display: block;
    filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.2));
    transition: transform 0.3s ease;
    border-radius: 15px; /* Bordes ligeramente redondeados */
    background: white; /* Fondo blanco por si el logo tiene transparencia */
    padding: 10px; /* Espacio interno */
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    border: 3px solid rgba(255, 255, 255, 0.3);
}

.main-logo-img.rounded-corners:hover {
    transform: scale(1.02);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    border-color: rgba(30, 58, 138, 0.3);
}
        .main-logo {
            font-size: 4.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: 1px;
            line-height: 1.1;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 5px 15px rgba(30, 58, 138, 0.1);
        }
        
        /* Logo como imagen */
        .logo-container {
        margin-bottom: 20px;
        text-align: center;
        }

    .main-logo-img {
        max-width: 500px;
        height: auto;
        margin: 0 auto;
        display: block;
        filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.2));
        transition: transform 0.3s ease;
    }

        .main-logo-img:hover {
        transform: scale(1.02);
}

/* Ajustes responsive para el logo */
@media (max-width: 768px) {
    .main-logo-img {
        max-width: 350px;
    }
}

@media (max-width: 480px) {
    .main-logo-img {
        max-width: 280px;
    }
}
        .logo-highlight {
            position: relative;
            display: inline-block;
        }
        
        .logo-highlight::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #1e3a8a, #ff6b35);
            border-radius: 2px;
        }
        
        .tagline {
            color: #1e3a8a;
            font-size: 1.5rem;
            margin-bottom: 40px;
            font-weight: 500;
            max-width: 600px;
            line-height: 1.4;
        }
        
        /* Descripción principal */
        .main-description {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 20px;
            max-width: 800px;
            margin: 0 auto 50px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .main-description h2 {
            color: #1e3a8a;
            font-size: 2rem;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .main-description p {
            color: #444;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        
        .main-description p:last-child {
            margin-bottom: 0;
        }
        
        /* Características */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #1e3a8a, #ff6b35);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            display: block;
        }
        
        .feature-title {
            color: #1e3a8a;
            font-size: 1.5rem;
            margin-bottom: 15px;
            font-weight: 700;
        }
        
        .feature-desc {
            color: #555;
            line-height: 1.6;
            font-size: 1rem;
        }
        
        .feature-divider {
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #1e3a8a, #ff6b35);
            margin: 20px 0;
            border-radius: 2px;
        }
        
        /* CTA Section */
        .cta-section {
            text-align: center;
            padding: 60px 20px;
            margin-top: 50px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 20px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-title {
            color: #1e3a8a;
            font-size: 2rem;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .cta-text {
            color: #555;
            font-size: 1.1rem;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .cta-btn {
            padding: 15px 30px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1rem;
            min-width: 180px;
            text-align: center;
        }
        
        .cta-btn-primary {
            background: #1e3a8a;
            color: white;
            border: 2px solid #1e3a8a;
        }
        
        .cta-btn-primary:hover {
            background: #2d4dbb;
            border-color: #2d4dbb;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 58, 138, 0.2);
        }
        
        .cta-btn-secondary {
            background: transparent;
            color: #1e3a8a;
            border: 2px solid #1e3a8a;
        }
        
        .cta-btn-secondary:hover {
            background: rgba(30, 58, 138, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* Footer */
        .footer {
            background: #1e3a8a;
            color: white;
            padding: 30px 20px;
            text-align: center;
            margin-top: 60px;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .footer-logo {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
        }
        
        .footer-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            line-height: 1.6;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-menu {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .nav-btn {
                padding: 8px 16px;
                min-width: 80px;
                font-size: 13px;
            }
            
            .main-logo {
                font-size: 3rem;
            }
            
            .tagline {
                font-size: 1.2rem;
            }
            
            .main-description {
                padding: 30px 20px;
                margin: 0 20px 40px;
            }
            
            .main-description h2 {
                font-size: 1.5rem;
            }
            
            .main-description p {
                font-size: 1rem;
            }
            
            .features {
                grid-template-columns: 1fr;
                padding: 0 20px;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .cta-btn {
                width: 100%;
                max-width: 300px;
            }
            
            .feature-card {
                padding: 25px;
            }
        }
        
        @media (max-width: 480px) {
            .nav-menu {
                flex-direction: column;
                align-items: stretch;
            }
            
            .nav-btn {
                width: 100%;
                margin-bottom: 5px;
            }
            
            .main-logo {
                font-size: 2.5rem;
            }
            
            .tagline {
                font-size: 1.1rem;
                padding: 0 10px;
            }
        }
        
        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in {
            animation: fadeInUp 0.8s ease forwards;
        }
        
        .delay-1 { animation-delay: 0.2s; opacity: 0; }
        .delay-2 { animation-delay: 0.4s; opacity: 0; }
        .delay-3 { animation-delay: 0.6s; opacity: 0; }
        .delay-4 { animation-delay: 0.8s; opacity: 0; }
    </style>
</head>
<body>
    <!-- Barra de navegación -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ url('/') }}" class="nav-logo">ASTRO-Cuts</a>
            <div class="nav-menu">
                <a href="{{ url('/') }}" class="nav-btn">Inicio</a>
                <a href="#" class="nav-btn" id="contacto-btn">Contacto</a>
                
                @auth
                    <!-- Usuario autenticado -->
                    @if(request()->route()->named('dashboard') || request()->is('dashboard') || request()->is('home'))
                        <!-- Ya está en dashboard -->
                    @else
                        <a href="{{ url('/dashboard') }}" class="nav-btn">Dashboard</a>
                    @endif
                    
                    <form method="POST" action="{{ url('/logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="nav-btn logout-btn">
                            Cerrar Sesión
                        </button>
                    </form>
                @else
                    <!-- Usuario NO autenticado -->
                    <a href="{{ url('/login') }}" class="nav-btn">Log In</a>
                    <a href="{{ url('/register') }}" class="nav-btn">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>
    
    <!-- En welcome.blade.php -->
<div class="logo-container fade-in">
    <img src="{{ asset('images/astro-cuts-logo.png') }}" 
         alt="ASTRO-Cuts Logo" 
         class="main-logo-img rounded-corners">
    
    <!-- Fallback en texto -->
    <h1 class="main-logo logo-fallback" style="display: none;">
        <span class="logo-highlight">ASTRO-Cuts</span>
    </h1>
</div>
       <!-- <p class="tagline fade-in delay-1">Estilo celestial para tu imagen</p> -->
        
        <!-- Descripción principal -->
        <div class="main-description fade-in delay-1">
            <h2>Bienvenido a ASTRO-Cuts</h2>
            <p>En ASTRO-Cuts, transformamos tu look en una declaración. Cortes de precisión, tendencia y un ambiente único. Olvídate del pelo "más o menos". Aquí, cada detalle cuenta. Agenda tu experiencia.</p>
            
            <div class="feature-divider"></div>
            
            <p>Déjanos llevarte a una experiencia celestial donde tu estilo se encuentra con la perfección. Nuestros expertos estilistas están listos para crear el look que siempre has soñado.</p>
        </div>
        
        <!-- Características -->
        <div class="features">
            <div class="feature-card fade-in delay-2">
                <div class="feature-icon">🚀</div>
                <h3 class="feature-title">Laravel Framework</h3>
                <p class="feature-desc">Desarrollado con el potente framework PHP Laravel para un rendimiento óptimo y experiencia de usuario fluida. Tecnología de vanguardia para tu comodidad.</p>
            </div>
            
            <div class="feature-card fade-in delay-3">
                <div class="feature-icon">🔒</div>
                <h3 class="feature-title">Seguridad Avanzada</h3>
                <p class="feature-desc">Protección avanzada contra vulnerabilidades web comunes. Tus datos personales y reservas están seguros con nuestro sistema encriptado de última generación.</p>
            </div>
            
            <div class="feature-card fade-in delay-4">
                <div class="feature-icon">⚡</div>
                <h3 class="feature-title">Rendimiento Óptimo</h3>
                <p class="feature-desc">Optimizado para cargar rápidamente y ofrecer una experiencia fluida. Reservas instantáneas, confirmaciones inmediatas y navegación sin interrupciones.</p>
            </div>
        </div>
        
        <!-- Call to Action -->
        <div class="cta-section fade-in delay-4">
            <h2 class="cta-title">¿Listo para tu transformación?</h2>
            <p class="cta-text">Únete a nuestra comunidad de clientes satisfechos y descubre por qué ASTRO-Cuts es la elección preferida para un estilo celestial.</p>
            
            <div class="cta-buttons">
                @auth
                    <a href="{{ url('/dashboard') }}" class="cta-btn cta-btn-primary">Ir al Dashboard</a>
                @else
                    <a href="{{ url('/register') }}" class="cta-btn cta-btn-primary">Crear Cuenta</a>
                    <a href="{{ url('/login') }}" class="cta-btn cta-btn-secondary">Iniciar Sesión</a>
                @endauth
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">ASTRO-Cuts</div>
            <p class="footer-text">
                © {{ date('Y') }} ASTRO-Cuts. Todos los derechos reservados.<br>
                Estilo celestial para tu imagen - Transformando looks, creando confianza.
            </p>
        </div>
    </footer>
    
    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Botón de contacto
            const contactBtn = document.getElementById('contacto-btn');
            if (contactBtn) {
                contactBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const contactoInfo = `
════════════════════════════════════════
              📞 CONTACTO ASTRO-CUTS
════════════════════════════════════════

📍 Dirección:
   Calle Estelar 123
   Ciudad Galáctica, CG 12345

📞 Teléfono:
   (555) 123-4567

📧 Email:
   info@astro-cuts.com
   reservas@astro-cuts.com

🕒 Horario de Atención:
   Lunes a Viernes: 9:00 AM - 8:00 PM
   Sábados: 10:00 AM - 6:00 PM
   Domingos: Cerrado

🌐 Redes Sociales:
   Instagram: @astro_cuts
   Facebook: /astro.cuts
   Twitter: @astro_cuts

💈 Servicios:
   • Cortes de cabello
   • Estilizado profesional
   • Tratamientos capilares
   • Asesoría de imagen

🎯 ¡Te esperamos para tu
   transformación celestial!
════════════════════════════════════════
`;
                    alert(contactoInfo);
                });
            }
            
            // Efecto scroll suave para enlaces internos
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Animación de elementos al hacer scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                    }
                });
            }, observerOptions);
            
            // Observar elementos para animaciones
            document.querySelectorAll('.feature-card, .cta-section').forEach(el => {
                observer.observe(el);
            });
            
            // Mostrar mensaje de bienvenida si es la primera visita
            if (!sessionStorage.getItem('astroCutsVisited')) {
                setTimeout(() => {
                    console.log('%c✨ Bienvenido a ASTRO-Cuts ✨', 'color: #1e3a8a; font-size: 18px; font-weight: bold;');
                    console.log('%cEstilo celestial para tu imagen', 'color: #ff6b35; font-size: 14px;');
                    sessionStorage.setItem('astroCutsVisited', 'true');
                }, 1000);
            }
            
            // Efecto parallax suave
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const heroSection = document.querySelector('.hero-section');
                if (heroSection) {
                    heroSection.style.backgroundPositionY = scrolled * 0.5 + 'px';
                }
            });
        });
    </script>
</body>
</html>