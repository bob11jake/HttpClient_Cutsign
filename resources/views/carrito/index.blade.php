@extends('layouts.app')

@section('titulo', 'CutSign - Carrito de Compras')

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

    .cart-section { padding: 60px 0; }

    .cart-table-card {
        background: white; border-radius: 15px; padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08); overflow-x: auto;
    }

    .cart-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .cart-table thead th {
        background: #1a1a2e; color: white; padding: 15px 20px;
        font-weight: 600; font-size: 0.9rem; text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .cart-table thead th:first-child { border-radius: 10px 0 0 0; }
    .cart-table thead th:last-child { border-radius: 0 10px 0 0; }
    .cart-table tbody td {
        padding: 20px; border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }
    .cart-table tbody tr:hover { background: #f8f9fa; }

    .cart-product-info { display: flex; align-items: center; gap: 15px; }
    .cart-product-img {
        width: 70px; height: 70px; border-radius: 10px; object-fit: cover;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .cart-product-placeholder {
        width: 70px; height: 70px; border-radius: 10px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex; align-items: center; justify-content: center;
        color: rgba(255,255,255,0.6); font-size: 1.5rem;
    }
    .cart-product-name { font-weight: 600; color: #1a1a2e; margin: 0; }
    .cart-product-desc { font-size: 0.85rem; color: #888; margin: 3px 0 0; }

    .qty-form { display: flex; align-items: center; gap: 8px; }
    .qty-input {
        width: 70px; text-align: center; border: 2px solid #e0e0e0;
        border-radius: 8px; padding: 6px; font-weight: 600;
        transition: border-color 0.3s;
    }
    .qty-input:focus { border-color: #e94560; outline: none; }
    .btn-qty-update {
        background: #0f3460; color: white; border: none;
        border-radius: 8px; padding: 6px 12px; font-size: 0.85rem;
        transition: all 0.3s; cursor: pointer;
    }
    .btn-qty-update:hover { background: #1a1a2e; transform: translateY(-1px); }

    .btn-remove {
        background: rgba(233,69,96,0.1); color: #e94560; border: none;
        border-radius: 8px; padding: 8px 14px; font-weight: 600;
        transition: all 0.3s; cursor: pointer;
    }
    .btn-remove:hover { background: #e94560; color: white; }

    .price-text { font-weight: 700; color: #0f3460; font-size: 1.1rem; }
    .subtotal-text { font-weight: 700; color: #e94560; font-size: 1.1rem; }

    .cart-summary {
        background: white; border-radius: 15px; padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    .cart-summary h4 { font-weight: 700; color: #1a1a2e; margin-bottom: 20px; }
    .summary-row {
        display: flex; justify-content: space-between; padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .summary-row:last-of-type { border-bottom: none; }
    .summary-row .label { color: #666; font-weight: 500; }
    .summary-row .value { font-weight: 700; color: #1a1a2e; }
    .summary-total {
        display: flex; justify-content: space-between; padding: 15px 0;
        border-top: 2px solid #1a1a2e; margin-top: 10px;
    }
    .summary-total .label { font-weight: 700; font-size: 1.2rem; color: #1a1a2e; }
    .summary-total .value { font-weight: 700; font-size: 1.4rem; color: #e94560; }

    .btn-empty-cart {
        background: rgba(233,69,96,0.1); color: #e94560; border: 2px solid #e94560;
        padding: 10px 25px; font-weight: 600; border-radius: 50px;
        transition: all 0.3s; width: 100%; cursor: pointer;
    }
    .btn-empty-cart:hover { background: #e94560; color: white; }

    .btn-continue {
        background: linear-gradient(135deg, #e94560, #0f3460);
        color: white; border: none; padding: 12px 25px;
        font-weight: 600; border-radius: 50px; transition: all 0.3s;
        text-decoration: none; display: block; text-align: center; width: 100%;
    }
    .btn-continue:hover {
        transform: translateY(-2px); box-shadow: 0 8px 25px rgba(233,69,96,0.3);
        color: white;
    }

    .empty-cart {
        text-align: center; padding: 80px 20px;
        background: white; border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    .empty-cart i { font-size: 5rem; color: #ddd; display: block; margin-bottom: 20px; }
    .empty-cart h3 { color: #666; font-weight: 600; }
    .empty-cart p { color: #999; }
    .empty-cart .btn-shop {
        background: #e94560; color: white; border: none;
        padding: 12px 35px; font-weight: 600; border-radius: 50px;
        transition: all 0.3s; text-decoration: none; display: inline-block;
        margin-top: 15px;
    }
    .empty-cart .btn-shop:hover {
        background: #c73652; transform: translateY(-2px); color: white;
    }

    .alert-cart {
        border-radius: 12px; border: none;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
</style>
@endsection

@section('contenido')
    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-cart3"></i> Carrito de Compras</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('catalogo.index') }}">Catálogo</a></li>
                    <li class="breadcrumb-item active">Carrito</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="cart-section">
        <div class="container">
            {{-- Mensajes de éxito --}}
            @if(session('success'))
                <div class="alert alert-success alert-cart alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-cart alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(empty($carrito))
                {{-- CARRITO VACÍO --}}
                <div class="empty-cart fade-in">
                    <i class="bi bi-cart-x"></i>
                    <h3>Tu carrito está vacío</h3>
                    <p>Agrega productos desde el catálogo para comenzar</p>
                    <a href="{{ route('catalogo.index') }}" class="btn-shop">
                        <i class="bi bi-grid"></i> Ir al Catálogo
                    </a>
                </div>
            @else
                <div class="row g-4">
                    {{-- TABLA DEL CARRITO --}}
                    <div class="col-lg-8 fade-in">
                        <div class="cart-table-card">
                            <table class="cart-table">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Precio</th>
                                        <th>Cantidad</th>
                                        <th>Subtotal</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($carrito as $id => $item)
                                        <tr>
                                            <td>
                                                <div class="cart-product-info">
                                                    @if($item['imagen'])
                                                        <img src="{{ $item['imagen'] }}" class="cart-product-img" alt="{{ $item['nombre'] }}">
                                                    @else
                                                        <div class="cart-product-placeholder">
                                                            <i class="bi bi-hand-index-thumb"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <p class="cart-product-name">{{ $item['nombre'] }}</p>
                                                        <p class="cart-product-desc">{{ Str::limit($item['descripcion'] ?? '', 40) }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="price-text">Nv. {{ $item['precio'] }}</span>
                                            </td>
                                            <td>
                                                <form action="{{ route('carrito.actualizar', $id) }}" method="POST" class="qty-form">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" max="99" class="qty-input">
                                                    <button type="submit" class="btn-qty-update" title="Actualizar cantidad">
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td>
                                                <span class="subtotal-text">Nv. {{ $item['precio'] * $item['cantidad'] }}</span>
                                            </td>
                                            <td>
                                                <form action="{{ route('carrito.eliminar', $id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-remove" title="Eliminar producto">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- RESUMEN DEL CARRITO --}}
                    <div class="col-lg-4 fade-in">
                        <div class="cart-summary">
                            <h4><i class="bi bi-receipt" style="color:#e94560;"></i> Resumen</h4>

                            <div class="summary-row">
                                <span class="label">Productos</span>
                                <span class="value">{{ count($carrito) }}</span>
                            </div>
                            <div class="summary-row">
                                <span class="label">Artículos totales</span>
                                <span class="value">{{ array_sum(array_column($carrito, 'cantidad')) }}</span>
                            </div>
                            <div class="summary-total">
                                <span class="label">Total</span>
                                <span class="value">Nivel {{ $total }}</span>
                            </div>

                            <div class="d-grid gap-2 mt-3">
                                @if(session('auth_token'))
                                    <form action="{{ route('pedidos.store') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-continue" style="border:none; cursor:pointer; width:100%;" onclick="return confirm('¿Confirmas realizar este pedido?')">
                                            <i class="bi bi-bag-check"></i> Realizar Pedido
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('auth.login.form') }}" class="btn-continue" style="background: linear-gradient(135deg, #00b894, #00cec9);">
                                        <i class="bi bi-box-arrow-in-right"></i> Inicia sesión para comprar
                                    </a>
                                @endif
                                <a href="{{ route('catalogo.index') }}" class="btn-continue" style="background: linear-gradient(135deg, #0f3460, #1a1a2e);">
                                    <i class="bi bi-grid"></i> Seguir Comprando
                                </a>
                                <form action="{{ route('carrito.vaciar') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-empty-cart" onclick="return confirm('¿Estás seguro de vaciar el carrito?')" style="width:100%;">
                                        <i class="bi bi-trash3"></i> Vaciar Carrito
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
