@extends('layouts.app')

@section('title', 'Iniciar Sesión - ASTRO-Cuts')

@push('styles')
<style>
    .login-page {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 70px);
        padding: 40px 20px;
    }
    
    .login-container {
        width: 100%;
        max-width: 400px;
    }
    
    .login-box {
        background: white;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .logo {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .logo h1 {
        color: #1e3a8a;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .logo p {
        color: #64748b;
        font-size: 14px;
    }
    
    .input-group {
        margin-bottom: 20px;
    }
    
    .input-group label {
        display: block;
        margin-bottom: 6px;
        color: #475569;
        font-weight: 500;
        font-size: 14px;
    }
    
    .input-group input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 16px;
        transition: all 0.3s;
    }
    
    .input-group input:focus {
        outline: none;
        border-color: #1e3a8a;
        box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
    }
    
    .btn-login {
        width: 100%;
        padding: 14px;
        background: #1e3a8a;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 10px;
    }
    
    .btn-login:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
    }
    
    .btn-login:active {
        transform: translateY(0);
    }
    
    .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    
    .remember {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .remember input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #1e3a8a;
    }
    
    .remember label {
        color: #64748b;
        font-size: 14px;
        cursor: pointer;
    }
    
    .forgot-password {
        font-size: 14px;
    }
    
    .forgot-password a {
        color: #1e3a8a;
        text-decoration: none;
        font-weight: 500;
    }
    
    .forgot-password a:hover {
        text-decoration: underline;
    }
    
    .error-message {
        background: #fee2e2;
        color: #dc2626;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
        display: none;
        border-left: 4px solid #dc2626;
    }
    
    .error-message.show {
        display: block;
    }
    
    .footer-links {
        text-align: center;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 14px;
    }
    
    .footer-links a {
        color: #1e3a8a;
        text-decoration: none;
        font-weight: 600;
        margin-left: 5px;
    }
    
    .footer-links a:hover {
        text-decoration: underline;
    }
    
    @media (max-width: 480px) {
        .login-box {
            padding: 30px 20px;
        }
        
        .remember-forgot {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')
<div class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <h1>Bienvenido a ASTRO-Cuts</h1>
                <p>Inicia sesión para continuar</p>
            </div>
            
            @if($errors->any())
                <div class="error-message show">
                    {{ $errors->first() }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="input-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           placeholder="tu@email.com"
                           autocomplete="email"
                           autofocus>
                </div>
                
                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="••••••••"
                           autocomplete="current-password">
                </div>
                
                <div class="remember-forgot">
                    <div class="remember">
                        <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember">Recordarme</label>
                    </div>
                    <div class="forgot-password">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                        @endif
                    </div>
                </div>
                
                <button type="submit" class="btn-login">Iniciar Sesión</button>
                
                <div class="footer-links">
                    ¿No tienes una cuenta? 
                    <a href="{{ route('register') }}">Regístrate aquí</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Animación sutil al enfocar los inputs
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });
    
    // Validación básica del formulario
    document.querySelector('form').addEventListener('submit', function(e) {
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        const errorDiv = document.querySelector('.error-message');
        
        // Limpiar errores previos
        if (errorDiv) errorDiv.classList.remove('show');
        
        // Validar email
        if (!email.value.includes('@')) {
            e.preventDefault();
            if (!errorDiv) {
                // Crear mensaje de error si no existe
                const newError = document.createElement('div');
                newError.className = 'error-message show';
                newError.textContent = 'Por favor, introduce un email válido';
                document.querySelector('.logo').after(newError);
            } else {
                errorDiv.textContent = 'Por favor, introduce un email válido';
                errorDiv.classList.add('show');
            }
            email.focus();
            return;
        }
        
        // Validar contraseña
        if (password.value.length < 6) {
            e.preventDefault();
            if (!errorDiv) {
                const newError = document.createElement('div');
                newError.className = 'error-message show';
                newError.textContent = 'La contraseña debe tener al menos 6 caracteres';
                document.querySelector('.logo').after(newError);
            } else {
                errorDiv.textContent = 'La contraseña debe tener al menos 6 caracteres';
                errorDiv.classList.add('show');
            }
            password.focus();
            return;
        }
    });
</script>
@endpush
