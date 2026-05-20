@extends('layouts.app')

@section('titulo', 'CutSign - ' . ($producto['nombre_nodo'] ?? 'Detalle'))

@section('estilos')
<style>
    .page-header {
        background: linear-gradient(135deg, #1a1a2e 0%, #0f3460 100%);
        color: white; padding: 60px 0; text-align: center;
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

    .detail-section { 
        padding: 60px 0; 
    }

    .detail-card {
        background: white; 
        border-radius: 15px; 
        padding: 40px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .detail-card h2 { 
        font-weight: 700; 
        color: #1a1a2e; 
        margin-bottom: 5px; 
    }

    .detail-card .category-badge {
        display: inline-block; 
        background: rgba(233,69,96,0.1);
        color: #e94560; 
        padding: 5px 15px; 
        border-radius: 20px;
        font-weight: 600; 
        font-size: 0.9rem; 
        margin-bottom: 20px;
    }

    .detail-card .info-list { 
        list-style: none; 
        padding: 0; 
    }

    .detail-card .info-list li {
        padding: 12px 0; 
        border-bottom: 1px solid #f0f0f0;
        display: flex; 
        justify-content: space-between; 
        align-items: center;
    }

    .detail-card .info-list li:last-child { 
        border-bottom: none; 
    }

    .detail-card .info-list .label {
        font-weight: 600; 
        color: #555;
    }

    .detail-card .info-list .value {
        font-weight: 700; 
        color: #1a1a2e; 
        font-size: 1.1rem;
    }

    .gallery-title {
        font-weight: 700; 
        color: #1a1a2e; 
        margin: 30px 0 20px;
    }

    .gallery-card {
        border-radius: 12px; 
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s; 
        height: 100%;
    }

    .gallery-card:hover { 
        transform: scale(1.03); 
    }

    .gallery-img-wrapper {
        height: 250px; 
        overflow: hidden;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex; 
        align-items: center; 
        justify-content: center;
    }

    .gallery-img-wrapper img { 
        width: 100%; 
        height: 100%; 
        object-fit: cover; 
    }

    .gallery-img-wrapper .placeholder-icon {
        font-size: 3rem; 
        color: rgba(255,255,255,0.5);
    }

    .gallery-card .card-body { 
        padding: 15px; 
        background: white; 
    }

    .gallery-card .card-body .badge-type {
        padding: 4px 12px; 
        border-radius: 15px; 
        font-size: 0.8rem; 
        font-weight: 600;
    }

    .badge-imagen { 
        background: #d4edda; 
        color: #155724; 
    }

    .badge-gif { 
        background: #fff3cd; 
        color: #856404; 
    }

    .badge-video { 
        background: #cce5ff; 
        color: #004085; 
    }

    .btn-back {
        background: linear-gradient(135deg, #e94560, #0f3460);
        color: white; 
        border: none; 
        padding: 10px 30px;
        font-weight: 600; 
        border-radius: 50px; 
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-back:hover {
        transform: translateY(-2px); 
        box-shadow: 0 8px 25px rgba(233,69,96,0.3);
        color: white;
    }

    .main-image-wrapper {
        border-radius: 15px; 
        overflow: hidden; 
        height: 350px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex; 
        align-items: center; 
        justify-content: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .main-image-wrapper img { 
        width: 100%; 
        height: 100%; 
        object-fit: cover; 
    }

    .main-image-wrapper .placeholder-icon {
        font-size: 5rem; 
        color: rgba(255,255,255,0.4);
    }
</style>
@endsection

@section('contenido')

    @php
        /*
            Imágenes forzadas según id_nodo.
            Deben estar en:
            public/img_catalogo
        */

        $imagenesDetalle = [
            1 => '/img_catalogo/abc.jpg',
            2 => '/img_catalogo/def.png',
            3 => '/img_catalogo/123.jpg',
            4 => '/img_catalogo/saludos.jpg',
            5 => '/img_catalogo/colores.jpg',
        ];

        $idNodo = $producto['id_nodo'] ?? null;

        $imagenPrincipal = $imagenesDetalle[$idNodo] ?? null;

        $rutaImagenPrincipal = $imagenPrincipal 
            ? asset(ltrim($imagenPrincipal, '/')) 
            : null;

        $ext = strtolower(pathinfo($imagenPrincipal ?? '', PATHINFO_EXTENSION));
    @endphp

    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-box-seam"></i> Detalle del Producto</h1>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('inicio') }}">Inicio</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('catalogo.index') }}">Catálogo</a>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ $producto['nombre_nodo'] }}
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="detail-section">
        <div class="container">
            <div class="row g-4">

                <!-- IMAGEN PRINCIPAL -->
                <div class="col-lg-5 fade-in">
                    <div class="main-image-wrapper">
                        @if($rutaImagenPrincipal)
                            @if(in_array($ext, ['mp4', 'webm', 'ogg']))
                                <video controls style="width:100%; height:100%; object-fit:cover;">
                                    <source src="{{ $rutaImagenPrincipal }}" type="video/{{ $ext }}">
                                    Tu navegador no soporta el elemento de video.
                                </video>
                            @else
                                <img src="{{ $rutaImagenPrincipal }}" alt="{{ $producto['nombre_nodo'] }}">
                            @endif
                        @else
                            <i class="bi bi-hand-index-thumb placeholder-icon"></i>
                        @endif
                    </div>
                </div>

                <!-- INFORMACIÓN -->
                <div class="col-lg-7 fade-in">
                    <div class="detail-card">
                        <span class="category-badge">
                            <i class="bi bi-bookmark"></i>
                            {{ $producto['tema']['nombre_tema'] ?? 'Sin categoría' }}
                        </span>

                        <h2>{{ $producto['nombre_nodo'] }}</h2>

                        <p class="text-muted mt-2 mb-4">
                            {{ $producto['tema']['descripcion'] ?? 'Contenido educativo de lengua de señas mexicana' }}
                        </p>

                        <ul class="info-list">
                            <li>
                                <span class="label">
                                    <i class="bi bi-tag"></i> Nombre
                                </span>
                                <span class="value">
                                    {{ $producto['nombre_nodo'] }}
                                </span>
                            </li>

                            <li>
                                <span class="label">
                                    <i class="bi bi-card-text"></i> Descripción
                                </span>
                                <span class="value">
                                    {{ $producto['tema']['descripcion'] ?? 'N/A' }}
                                </span>
                            </li>

                            <li>
                                <span class="label">
                                    <i class="bi bi-currency-dollar"></i> Nivel (Precio)
                                </span>
                                <span class="value text-success">
                                    Nivel {{ $producto['nivel'] }}
                                </span>
                            </li>

                            <li>
                                <span class="label">
                                    <i class="bi bi-box"></i> Existencia (Orden)
                                </span>
                                <span class="value">
                                    {{ $producto['orden_nodo'] }} disponible(s)
                                </span>
                            </li>
                        </ul>

                        <!-- BOTÓN AGREGAR AL CARRITO -->
                        <form action="{{ route('carrito.agregar') }}" method="POST" class="mt-3 mb-3 p-3" style="background:rgba(233,69,96,0.05); border-radius:12px; border:1px dashed #e94560;">
                            @csrf

                            <input type="hidden" name="id" value="{{ $producto['id_nodo'] }}">
                            <input type="hidden" name="nombre" value="{{ $producto['nombre_nodo'] }}">
                            <input type="hidden" name="precio" value="{{ $producto['nivel'] }}">
                            <input type="hidden" name="imagen" value="{{ $imagenPrincipal ?? '' }}">
                            <input type="hidden" name="descripcion" value="{{ $producto['tema']['descripcion'] ?? '' }}">

                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <label class="form-label fw-semibold mb-1" style="font-size:0.85rem; color:#555;">
                                        Cantidad
                                    </label>

                                    <input type="number" name="cantidad" value="1" min="1" max="99" class="form-control" style="width:80px; border:2px solid #e0e0e0; border-radius:8px; text-align:center; font-weight:600;">
                                </div>

                                <button type="submit" class="btn" style="background:#e94560; color:white; border:none; padding:12px 30px; font-weight:600; border-radius:50px; transition:all 0.3s; flex:1;">
                                    <i class="bi bi-cart-plus" style="font-size:1.1rem;"></i> 
                                    Agregar al Carrito
                                </button>
                            </div>
                        </form>

                        <a href="{{ route('catalogo.index') }}" class="btn-back mt-3 d-inline-block">
                            <i class="bi bi-arrow-left"></i> Volver al Catálogo
                        </a>
                    </div>
                </div>
            </div>

            <!-- GALERÍA DE IMÁGENES -->
            <h3 class="gallery-title">
                <i class="bi bi-images" style="color:#e94560;"></i>
                Imágenes del Producto
            </h3>

            @if($rutaImagenPrincipal)
                <div class="row g-4">
                    <div class="col-md-4 fade-in">
                        <div class="gallery-card">
                            <div class="gallery-img-wrapper">
                                <img src="{{ $rutaImagenPrincipal }}" alt="{{ $producto['nombre_nodo'] }}">
                            </div>

                            <div class="card-body text-center">
                                <span class="badge-type badge-imagen">
                                    <i class="bi bi-image"></i>
                                    Imagen
                                </span>

                                <p class="mt-2 mb-0 text-muted small">
                                    {{ $imagenPrincipal }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> 
                    No hay imágenes disponibles para este producto.
                </div>
            @endif
        </div>
    </section>
@endsection