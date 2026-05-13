@extends('layouts.app')

@section('titulo', 'CutSign - Inicio')

@section('estilos')
<style>
    /* HERO SECTION */
    .hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 70%, #e94560 100%);
        color: white;
        padding: 100px 0 80px;
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 600px;
        height: 600px;
        background: rgba(233, 69, 96, 0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    .hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 400px;
        height: 400px;
        background: rgba(233, 69, 96, 0.08);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite reverse;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-30px); }
    }

    .hero h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }

    .hero h1 span {
        color: #e94560;
    }

    .hero p {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 600px;
        position: relative;
        z-index: 1;
    }

    .hero .btn-hero {
        background: #e94560;
        color: white;
        border: none;
        padding: 12px 35px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
    }

    .hero .btn-hero:hover {
        background: #c73652;
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(233, 69, 96, 0.4);
    }

    /* FEATURES */
    .features {
        padding: 80px 0;
    }

    .feature-card {
        text-align: center;
        padding: 40px 25px;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    .feature-card .icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e94560, #0f3460);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 2rem;
        color: white;
    }

    .feature-card h4 {
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 15px;
    }

    .feature-card p {
        color: #666;
    }

    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title h2 {
        font-weight: 700;
        color: #1a1a2e;
        font-size: 2.5rem;
    }

    .section-title p {
        color: #666;
        font-size: 1.1rem;
    }

    .section-title .divider {
        width: 60px;
        height: 4px;
        background: #e94560;
        margin: 15px auto;
        border-radius: 2px;
    }

    /* CTA SECTION */
    .cta-section {
        background: linear-gradient(135deg, #0f3460, #1a1a2e);
        color: white;
        padding: 60px 0;
        text-align: center;
    }

    .cta-section h3 {
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 15px;
    }

    .cta-section .btn-cta {
        background: #e94560;
        color: white;
        border: none;
        padding: 12px 35px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .cta-section .btn-cta:hover {
        background: #c73652;
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(233, 69, 96, 0.4);
    }
</style>
@endsection

@section('contenido')

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 fade-in">
                    <h1>Aprende <span>Lengua de Señas</span> de forma interactiva</h1>
                    <p class="mb-4">CutSign es tu plataforma educativa para aprender Lengua de Señas Mexicana (LSM) con contenido multimedia, ejercicios interactivos y seguimiento de progreso.</p>
                    <a href="{{ route('catalogo.index') }}" class="btn btn-hero">
                        <i class="bi bi-grid"></i> Ver Catálogo de Contenidos
                    </a>
                </div>
                <div class="col-lg-5 text-center fade-in">
                    <i class="bi bi-hand-index-thumb" style="font-size: 12rem; opacity: 0.3; color: #e94560;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>¿Por qué CutSign?</h2>
                <div class="divider"></div>
                <p>Nuestra plataforma ofrece herramientas únicas para el aprendizaje</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 fade-in">
                    <div class="feature-card">
                        <div class="icon"><i class="bi bi-collection-play"></i></div>
                        <h4>Contenido Multimedia</h4>
                        <p>Aprende con imágenes, GIFs animados y videos demostrativos de cada seña.</p>
                    </div>
                </div>
                <div class="col-md-4 fade-in">
                    <div class="feature-card">
                        <div class="icon"><i class="bi bi-diagram-3"></i></div>
                        <h4>Aprendizaje por Niveles</h4>
                        <p>Contenido organizado en temas y niveles progresivos para un aprendizaje estructurado.</p>
                    </div>
                </div>
                <div class="col-md-4 fade-in">
                    <div class="feature-card">
                        <div class="icon"><i class="bi bi-graph-up-arrow"></i></div>
                        <h4>Seguimiento de Progreso</h4>
                        <p>Monitorea tu avance y desbloquea nuevos contenidos a medida que aprendes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <h3>¿Listo para aprender?</h3>
            <p class="mb-4">Explora nuestro catálogo completo de contenidos de aprendizaje</p>
            <a href="{{ route('catalogo.index') }}" class="btn btn-cta">
                <i class="bi bi-arrow-right-circle"></i> Explorar Catálogo
            </a>
        </div>
    </section>

@endsection
