@extends('layouts.app')

@section('titulo', 'CutSign - Mi Perfil')

@section('estilos')
<style>
    .page-header {
        background: linear-gradient(135deg, #1a1a2e 0%, #0f3460 100%);
        color: white; padding: 60px 0; text-align: center;
    }
    .page-header h1 { font-weight: 700; font-size: 2.5rem; }
    .page-header .breadcrumb { justify-content: center; }
    .page-header .breadcrumb a { color: #e94560; text-decoration: none; }
    .page-header .breadcrumb-item.active { color: rgba(255,255,255,0.7); }
    .profile-section { padding: 60px 0; }

    .profile-sidebar {
        background: white; border-radius: 15px; padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08); text-align: center;
    }
    .profile-avatar {
        width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 15px;
        overflow: hidden; border: 4px solid #e94560;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #667eea, #764ba2);
    }
    .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .profile-avatar .avatar-icon { font-size: 3rem; color: rgba(255,255,255,0.7); }
    .profile-name { font-weight: 700; color: #1a1a2e; font-size: 1.3rem; }
    .profile-email { color: #888; font-size: 0.9rem; }

    .profile-card {
        background: white; border-radius: 15px; padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08); margin-bottom: 20px;
    }
    .profile-card h4 {
        font-weight: 700; color: #1a1a2e; margin-bottom: 20px;
        padding-bottom: 15px; border-bottom: 2px solid #f0f0f0;
    }
    .profile-card h4 i { color: #e94560; }
    .profile-card .form-control {
        border: 2px solid #e9ecef; border-radius: 10px; padding: 10px 15px;
        transition: border-color 0.3s;
    }
    .profile-card .form-control:focus {
        border-color: #e94560; box-shadow: 0 0 0 0.2rem rgba(233,69,96,0.15);
    }
    .profile-card .form-label { font-weight: 600; color: #555; font-size: 0.9rem; }

    .btn-save {
        background: #e94560; color: white; border: none;
        padding: 10px 30px; font-weight: 600; border-radius: 50px;
        transition: all 0.3s;
    }
    .btn-save:hover {
        background: #c73652; transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(233,69,96,0.3); color: white;
    }

    .info-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
    .info-row:last-child { border-bottom: none; }
    .info-row .info-label { font-weight: 600; color: #555; }
    .info-row .info-value { font-weight: 500; color: #1a1a2e; }

    .alert-profile { border-radius: 10px; border: none; }
</style>
@endsection

@section('contenido')
    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-person-circle"></i> Mi Perfil</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">Mi Perfil</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="profile-section">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-profile alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-profile alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-profile">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="row g-4">
                {{-- SIDEBAR --}}
                <div class="col-lg-4 fade-in">
                    <div class="profile-sidebar">
                        <div class="profile-avatar">
                            @if(isset($user['imagen_perfil']) && $user['imagen_perfil'])
                                <img src="{{ $user['imagen_perfil'] }}" alt="Avatar">
                            @else
                                <i class="bi bi-person avatar-icon"></i>
                            @endif
                        </div>
                        <h5 class="profile-name">{{ $user['name'] ?? 'Usuario' }}</h5>
                        <p class="profile-email">{{ $user['email'] ?? '' }}</p>
                        <hr>
                        <div class="info-row">
                            <span class="info-label">ID</span>
                            <span class="info-value">#{{ $user['id'] ?? 'N/A' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Miembro desde</span>
                            <span class="info-value">{{ isset($user['created_at']) ? \Carbon\Carbon::parse($user['created_at'])->format('d/m/Y') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                {{-- FORMULARIOS --}}
                <div class="col-lg-8">
                    {{-- DATOS GENERALES --}}
                    <div class="profile-card fade-in">
                        <h4><i class="bi bi-person-gear"></i> Datos Generales</h4>
                        <form action="{{ route('perfil.actualizar') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="name" class="form-control" value="{{ $user['name'] ?? '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Correo Electrónico</label>
                                    <input type="email" name="email" class="form-control" value="{{ $user['email'] ?? '' }}" required>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-save">
                                        <i class="bi bi-check-lg"></i> Guardar Cambios
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- IMAGEN DE PERFIL --}}
                    <div class="profile-card fade-in">
                        <h4><i class="bi bi-camera"></i> Imagen de Perfil</h4>
                        <form action="{{ route('perfil.imagen') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">URL de la imagen</label>
                                <input type="url" name="imagen_url" class="form-control" placeholder="https://ejemplo.com/mi-foto.jpg" value="{{ $user['imagen_perfil'] ?? '' }}">
                                <small class="text-muted">Ingresa la URL pública de tu imagen de perfil</small>
                            </div>
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-upload"></i> Actualizar Imagen
                            </button>
                        </form>
                    </div>

                    {{-- CONTRASEÑA --}}
                    <div class="profile-card fade-in">
                        <h4><i class="bi bi-shield-lock"></i> Cambiar Contraseña</h4>
                        <form action="{{ route('perfil.password') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nueva Contraseña</label>
                                    <input type="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirmar Contraseña</label>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Repite la contraseña" required>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-save">
                                        <i class="bi bi-key"></i> Cambiar Contraseña
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
