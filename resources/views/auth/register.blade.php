@extends('layouts.app')

@section('titulo', 'CutSign - Registro')

@section('estilos')
<style>
    .auth-section {
        min-height: 80vh; display: flex; align-items: center;
        padding: 60px 0;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
    .auth-card {
        background: white; border-radius: 20px; padding: 45px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1); max-width: 500px;
        margin: 0 auto; width: 100%;
    }
    .auth-card .logo { text-align: center; margin-bottom: 30px; }
    .auth-card .logo i { font-size: 3rem; color: #e94560; }
    .auth-card .logo h2 { font-weight: 700; color: #1a1a2e; margin-top: 10px; }
    .auth-card .logo p { color: #888; font-size: 0.95rem; }
    .auth-card .form-control {
        border: 2px solid #e9ecef; border-radius: 10px; padding: 12px 15px;
        transition: border-color 0.3s;
    }
    .auth-card .form-control:focus {
        border-color: #e94560; box-shadow: 0 0 0 0.2rem rgba(233,69,96,0.15);
    }
    .auth-card .form-label { font-weight: 600; color: #444; font-size: 0.9rem; }
    .btn-auth {
        background: linear-gradient(135deg, #e94560, #0f3460);
        color: white; border: none; padding: 12px; font-weight: 600;
        border-radius: 50px; transition: all 0.3s; width: 100%; font-size: 1rem;
    }
    .btn-auth:hover {
        transform: translateY(-2px); box-shadow: 0 8px 25px rgba(233,69,96,0.3);
        color: white;
    }
    .auth-link { text-align: center; margin-top: 20px; }
    .auth-link a { color: #e94560; font-weight: 600; text-decoration: none; }
    .auth-link a:hover { text-decoration: underline; }
    .alert-auth { border-radius: 10px; border: none; font-size: 0.9rem; }
</style>
@endsection

@section('contenido')
    <section class="auth-section">
        <div class="container">
            <div class="auth-card fade-in">
                <div class="logo">
                    <i class="bi bi-hand-index-thumb"></i>
                    <h2>Crear Cuenta</h2>
                    <p>Regístrate para acceder a todas las funciones</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger alert-auth"><i class="bi bi-exclamation-circle"></i> {{ session('error') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-auth">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('auth.register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-person"></i> Nombre</label>
                        <input type="text" name="name" class="form-control" placeholder="Tu nombre completo" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-envelope"></i> Correo Electrónico</label>
                        <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-lock"></i> Contraseña</label>
                        <input type="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-lock-fill"></i> Confirmar Contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Repite tu contraseña" required>
                    </div>
                    <button type="submit" class="btn btn-auth">
                        <i class="bi bi-person-plus"></i> Registrarse
                    </button>
                </form>

                <div class="auth-link">
                    <p>¿Ya tienes cuenta? <a href="{{ route('auth.login.form') }}">Iniciar Sesión</a></p>
                </div>
            </div>
        </div>
    </section>
@endsection
