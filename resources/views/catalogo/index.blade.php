@extends('layouts.app')

@section('titulo', 'CutSign - Catálogo de Productos')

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
    .catalog-section { padding: 60px 0; }

    .product-card {
        background: white; border-radius: 15px; overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08); transition: all 0.3s ease;
        height: 100%; display: flex; flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-8px); box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    .product-img-wrapper {
        height: 200px; overflow: hidden; position: relative;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex; align-items: center; justify-content: center;
    }

    .product-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .product-img-wrapper .placeholder-icon {
        font-size: 4rem; color: rgba(255,255,255,0.5);
    }

    .product-badge {
        position: absolute; top: 15px; right: 15px;
        background: #e94560; color: white; padding: 5px 12px;
        border-radius: 20px; font-size: 0.8rem; font-weight: 600;
    }

    .product-body {
        padding: 25px; flex: 1; display: flex; flex-direction: column;
    }

    .product-body .category {
        color: #e94560; font-size: 0.85rem; font-weight: 600;
        text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;
    }

    .product-body h5 {
        font-weight: 700; color: #1a1a2e; margin-bottom: 10px;
    }

    .product-body .description {
        color: #666; font-size: 0.9rem; flex: 1; margin-bottom: 15px;
    }

    .product-body .price {
        font-size: 1.4rem; font-weight: 700; color: #0f3460; margin-bottom: 15px;
    }

    .btn-detail {
        background: linear-gradient(135deg, #e94560, #0f3460);
        color: white; border: none; padding: 10px 25px;
        font-weight: 600; border-radius: 50px; transition: all 0.3s;
        text-decoration: none; text-align: center; display: block;
    }

    .btn-detail:hover {
        transform: translateY(-2px); box-shadow: 0 8px 25px rgba(233,69,96,0.3);
        color: white;
    }

    .alert-api { border-radius: 12px; }

    .empty-state {
        text-align: center; padding: 60px 20px;
    }

    .empty-state i { font-size: 4rem; color: #ccc; margin-bottom: 20px; }
    .empty-state h4 { color: #666; }
</style>
@endsection

@section('contenido')
    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-grid"></i> Catálogo de Productos</h1>
            <p class="mb-0">Explora nuestro catálogo completo de contenidos educativos</p>

            <nav aria-label="breadcrumb" class="mt-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">Catálogo</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="catalog-section">
        <div class="container">
            @if(session('error'))
                <div class="alert alert-danger alert-api">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                </div>
            @endif

            @if(isset($error))
                <div class="alert alert-danger alert-api">
                    <i class="bi bi-exclamation-triangle"></i> {{ $error }}
                </div>
            @endif

            @if(empty($productos))
                <div class="empty-state">
                    <i class="bi bi-box-seam d-block"></i>
                    <h4>No hay productos disponibles</h4>
                    <p class="text-muted">Asegúrate de que la API esté corriendo en el puerto 8000</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($productos as $producto)
                        @php
                            /*
                                Imágenes forzadas según id_nodo.
                                Deben estar en:
                                public/img_catalogo
                            */

                            $imagenesCatalogo = [
                                1 => '/img_catalogo/abc.jpg',
                                2 => '/img_catalogo/def.png',
                                3 => '/img_catalogo/123.jpg',
                                4 => '/img_catalogo/saludos.jpg',
                                5 => '/img_catalogo/colores.jpg',
                            ];

                            $idNodo = $producto['id_nodo'] ?? null;

                            $imagenCatalogo = $imagenesCatalogo[$idNodo] ?? null;

                            $rutaImagenCatalogo = $imagenCatalogo
                                ? asset(ltrim($imagenCatalogo, '/'))
                                : null;

                            $ext = strtolower(pathinfo($imagenCatalogo ?? '', PATHINFO_EXTENSION));
                        @endphp

                        <div class="col-lg-4 col-md-6 fade-in">
                            <div class="product-card">
                                <div class="product-img-wrapper">
                                    @if($rutaImagenCatalogo)
                                        @if(in_array($ext, ['mp4', 'webm', 'ogg']))
                                            <i class="bi bi-play-circle-fill placeholder-icon" style="color:rgba(255,255,255,0.8);"></i>
                                        @else
                                            <img src="{{ $rutaImagenCatalogo }}"
                                                 alt="{{ $producto['nombre_nodo'] }}"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                                            <i class="bi bi-hand-index-thumb placeholder-icon" style="display:none;"></i>
                                        @endif
                                    @else
                                        <i class="bi bi-hand-index-thumb placeholder-icon"></i>
                                    @endif

                                    <span class="product-badge">Nivel {{ $producto['nivel'] }}</span>
                                </div>

                                <div class="product-body">
                                    <span class="category">
                                        {{ $producto['tema']['nombre_tema'] ?? 'Sin categoría' }}
                                    </span>

                                    <h5>{{ $producto['nombre_nodo'] }}</h5>

                                    <p class="description">
                                        {{ $producto['tema']['descripcion'] ?? 'Contenido educativo de lengua de señas' }}
                                    </p>

                                    <div class="price">
                                        Nivel: {{ $producto['nivel'] }} | Orden: {{ $producto['orden_nodo'] }}
                                    </div>

                                    <a href="{{ route('catalogo.show', $producto['id_nodo']) }}" class="btn-detail">
                                        <i class="bi bi-eye"></i> Ver Detalle
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection