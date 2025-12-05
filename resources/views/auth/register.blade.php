@extends('layouts.app')

@section('title', 'Registrarse - ASTRO-Cuts')

@push('styles')
<style>
    .register-page {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 70px);
        padding: 40px 20px;
    }
    
    .register-container {
        width: 100%;
        max-width: 400px;
    }
    
    .register-box {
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
    
    .btn-register {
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
    
    .btn-register:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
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
        .register-box {
            padding: 30px 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="register-page">
    <div class="register-container">
        <div class="register-box">
            <div class="logo">
                <h1>Únete a ASTRO-Cuts</h1>
                <p>Crea tu cuenta para comenzar</p>
            </div>
            
            @if($errors->any())
                <div class="error-message show">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="input-group">
                    <label for="name">Nombre</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           placeholder="Tu nombre completo"
                           autocomplete="name"
                           autofocus>
                </div>
                
                <div class="input-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           placeholder="tu@email.com"
                           autocomplete="email">
                </div>
                
                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="••••••••"
                           autocomplete="new-password">
                </div>
                
                <div class="input-group">
                    <label for="password-confirm">Confirmar Contraseña</label>
                    <input type="password" 
                           id="password-confirm" 
                           name="password_confirmation" 
                           required 
                           placeholder="••••••••"
                           autocomplete="new-password">
                </div>
                
                <button type="submit" class="btn-register">Registrarse</button>
                
                <div class="footer-links">
                    ¿Ya tienes una cuenta? 
                    <a href="{{ route('login') }}">Inicia sesión aquí</a>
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
    
    // Validación de contraseñas coincidentes
    document.querySelector('form').addEventListener('submit', function(e) {
        const password = document.getElementById('password');
        const passwordConfirm = document.getElementById('password-confirm');
        const errorDiv = document.querySelector('.error-message');
        
        // Validar que las contraseñas coincidan
        if (password.value !== passwordConfirm.value) {
            e.preventDefault();
            if (!errorDiv) {
                const newError = document.createElement('div');
                newError.className = 'error-message show';
                newError.textContent = 'Las contraseñas no coinciden';
                document.querySelector('.logo').after(newError);
            } else {
                errorDiv.textContent = 'Las contraseñas no coinciden';
                errorDiv.classList.add('show');
            }
            password.focus();
            return;
        }
        
        // Validar longitud de contraseña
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