@extends('layouts.app')

@section('titulo', 'CutSign - Nosotros')

@section('estilos')
<style>
    .page-header {
        background: linear-gradient(135deg, #1a1a2e 0%, #0f3460 100%);
        color: white;
        padding: 60px 0;
        text-align: center;
    }

    .page-header h1 {
        font-weight: 700;
        font-size: 2.5rem;
    }

    .page-header .breadcrumb {
        justify-content: center;
    }

    .page-header .breadcrumb a {
        color: #e94560;
        text-decoration: none;
    }

    .page-header .breadcrumb-item.active {
        color: rgba(255,255,255,0.7);
    }

    .about-section {
        padding: 80px 0;
    }

    .about-card {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        height: 100%;
    }

    .about-card h3 {
        color: #1a1a2e;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .about-card h3 i {
        color: #e94560;
    }

    .about-card p {
        color: #555;
        line-height: 1.8;
    }

    .team-section {
        padding: 60px 0;
        background: #f0f2f5;
    }

    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title h2 {
        font-weight: 700;
        color: #1a1a2e;
    }

    .section-title .divider {
        width: 60px;
        height: 4px;
        background: #e94560;
        margin: 15px auto;
        border-radius: 2px;
    }

    .value-card {
        text-align: center;
        padding: 30px 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        transition: transform 0.3s ease;
        height: 100%;
    }

    .value-card:hover {
        transform: translateY(-5px);
    }

    .value-card .icon-circle {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e94560, #0f3460);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 1.8rem;
        color: white;
    }

    .value-card h5 {
        font-weight: 600;
        color: #1a1a2e;
    }

    .value-card p {
        color: #666;
        font-size: 0.95rem;
    }
</style>
@endsection

@section('contenido')

    <!-- HEADER -->
    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-people"></i> Nosotros</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">Nosotros</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 fade-in">
                    <div class="about-card">
                        <h3><i class="bi bi-bullseye"></i> Nuestra Misión</h3>
                        <p>En CutSign nos dedicamos a facilitar el aprendizaje de la Lengua de Señas Mexicana (LSM) a través de tecnología innovadora y contenido multimedia de alta calidad. Creemos que la comunicación inclusiva es un derecho fundamental y trabajamos para derribar las barreras comunicativas entre la comunidad sorda y oyente.</p>
                        <p>Nuestro objetivo es crear una plataforma accesible, interactiva y eficaz que permita a cualquier persona aprender LSM desde cualquier lugar y a su propio ritmo.</p>
                    </div>
                </div>
                <div class="col-md-6 fade-in">
                    <div class="about-card">
                        <h3><i class="bi bi-eye"></i> Nuestra Visión</h3>
                        <p>Ser la plataforma líder en educación de Lengua de Señas en México y Latinoamérica, contribuyendo a una sociedad más inclusiva y accesible para todas las personas.</p>
                        <p>Visualizamos un futuro donde la Lengua de Señas sea ampliamente conocida y utilizada, promoviendo la inclusión real y el respeto a la diversidad comunicativa. Cada contenido que creamos es un paso hacia ese mundo más inclusivo.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- VALORES -->
    <section class="team-section">
        <div class="container">
            <div class="section-title">
                <h2>Nuestros Valores</h2>
                <div class="divider"></div>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-6 fade-in">
                    <div class="value-card">
                        <div class="icon-circle"><i class="bi bi-heart"></i></div>
                        <h5>Inclusión</h5>
                        <p>Promovemos la igualdad de oportunidades comunicativas para todos.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 fade-in">
                    <div class="value-card">
                        <div class="icon-circle"><i class="bi bi-lightbulb"></i></div>
                        <h5>Innovación</h5>
                        <p>Utilizamos tecnología de vanguardia para el aprendizaje.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 fade-in">
                    <div class="value-card">
                        <div class="icon-circle"><i class="bi bi-star"></i></div>
                        <h5>Calidad</h5>
                        <p>Contenido educativo riguroso y de excelencia.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 fade-in">
                    <div class="value-card">
                        <div class="icon-circle"><i class="bi bi-people"></i></div>
                        <h5>Comunidad</h5>
                        <p>Construimos puentes entre la comunidad sorda y oyente.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
