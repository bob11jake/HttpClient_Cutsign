@extends('layouts.app')

@section('titulo', 'CutSign - Contacto')

@section('estilos')
<style>
    .page-header {
        background: linear-gradient(135deg, #1a1a2e 0%, #0f3460 100%);
        color: white;
        padding: 60px 0;
        text-align: center;
    }
    .page-header h1 { font-weight: 700; font-size: 2.5rem; }
    .page-header .breadcrumb { justify-content: center; }
    .page-header .breadcrumb a { color: #e94560; text-decoration: none; }
    .page-header .breadcrumb-item.active { color: rgba(255,255,255,0.7); }
    .contact-section { padding: 80px 0; }
    .contact-form-card {
        background: white; border-radius: 15px; padding: 40px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    .contact-form-card h3 { font-weight: 700; color: #1a1a2e; margin-bottom: 25px; }
    .contact-form-card .form-control {
        border: 2px solid #e9ecef; border-radius: 10px; padding: 12px 15px;
        transition: border-color 0.3s;
    }
    .contact-form-card .form-control:focus {
        border-color: #e94560; box-shadow: 0 0 0 0.2rem rgba(233,69,96,0.15);
    }
    .btn-submit {
        background: #e94560; color: white; border: none; padding: 12px 35px;
        font-weight: 600; border-radius: 50px; transition: all 0.3s; width: 100%;
    }
    .btn-submit:hover {
        background: #c73652; transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(233,69,96,0.3); color: white;
    }
    .contact-info-card {
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        color: white; border-radius: 15px; padding: 40px; height: 100%;
    }
    .contact-info-card h3 { font-weight: 700; margin-bottom: 30px; }
    .contact-info-item { display: flex; align-items: flex-start; gap: 15px; margin-bottom: 25px; }
    .contact-info-item .icon-box {
        width: 50px; height: 50px; border-radius: 12px;
        background: rgba(233,69,96,0.2); display: flex; align-items: center;
        justify-content: center; font-size: 1.3rem; color: #e94560; flex-shrink: 0;
    }
    .contact-info-item h6 { font-weight: 600; margin-bottom: 3px; }
    .contact-info-item p { color: rgba(255,255,255,0.7); margin: 0; font-size: 0.95rem; }
    .social-links { margin-top: 30px; padding-top: 25px; border-top: 1px solid rgba(255,255,255,0.15); }
    .social-links a {
        display: inline-flex; width: 45px; height: 45px; border-radius: 50%;
        background: rgba(233,69,96,0.2); color: #e94560; align-items: center;
        justify-content: center; font-size: 1.2rem; margin-right: 10px;
        transition: all 0.3s; text-decoration: none;
    }
    .social-links a:hover { background: #e94560; color: white; transform: translateY(-3px); }
</style>
@endsection

@section('contenido')
    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-envelope"></i> Contacto</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">Contacto</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-7 fade-in">
                    <div class="contact-form-card">
                        <h3><i class="bi bi-send" style="color:#e94560;"></i> Envíanos un mensaje</h3>
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nombre</label>
                                    <input type="text" class="form-control" placeholder="Tu nombre completo">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control" placeholder="correo@ejemplo.com">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Asunto</label>
                                    <input type="text" class="form-control" placeholder="¿En qué podemos ayudarte?">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Mensaje</label>
                                    <textarea class="form-control" rows="5" placeholder="Escribe tu mensaje aquí..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="button" class="btn btn-submit" onclick="alert('¡Mensaje enviado! (Simulación)')">
                                        <i class="bi bi-send"></i> Enviar Mensaje
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-5 fade-in">
                    <div class="contact-info-card">
                        <h3>Información de Contacto</h3>
                        <div class="contact-info-item">
                            <div class="icon-box"><i class="bi bi-geo-alt"></i></div>
                            <div><h6>Dirección</h6><p>Universidad Tecnológica, Campus Principal, México</p></div>
                        </div>
                        <div class="contact-info-item">
                            <div class="icon-box"><i class="bi bi-envelope"></i></div>
                            <div><h6>Email</h6><p>info@cutsign.edu.mx</p></div>
                        </div>
                        <div class="contact-info-item">
                            <div class="icon-box"><i class="bi bi-telephone"></i></div>
                            <div><h6>Teléfono</h6><p>+52 (123) 456-7890</p></div>
                        </div>
                        <div class="contact-info-item">
                            <div class="icon-box"><i class="bi bi-clock"></i></div>
                            <div><h6>Horario</h6><p>Lunes a Viernes: 8:00 - 18:00</p></div>
                        </div>
                        <div class="social-links">
                            <h6 class="mb-3">Síguenos</h6>
                            <a href="#"><i class="bi bi-facebook"></i></a>
                            <a href="#"><i class="bi bi-twitter-x"></i></a>
                            <a href="#"><i class="bi bi-instagram"></i></a>
                            <a href="#"><i class="bi bi-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
