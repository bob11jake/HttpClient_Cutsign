@extends('layouts.app')

@section('titulo', 'CutSign - Mis Pedidos')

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

    .pedidos-section { padding: 60px 0; }

    .pedidos-card {
        background: white; border-radius: 15px; padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08); overflow-x: auto;
    }

    .pedidos-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .pedidos-table thead th {
        background: #1a1a2e; color: white; padding: 15px 20px;
        font-weight: 600; font-size: 0.9rem; text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .pedidos-table thead th:first-child { border-radius: 10px 0 0 0; }
    .pedidos-table thead th:last-child { border-radius: 0 10px 0 0; }
    .pedidos-table tbody td {
        padding: 15px 20px; border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }
    .pedidos-table tbody tr { transition: background 0.2s; }
    .pedidos-table tbody tr:hover { background: #f8f9fa; }

    .badge-activo {
        background: linear-gradient(135deg, #00b894, #00cec9);
        color: white; padding: 6px 16px; border-radius: 20px;
        font-weight: 600; font-size: 0.8rem; display: inline-block;
    }
    .badge-cancelado {
        background: linear-gradient(135deg, #e94560, #c0392b);
        color: white; padding: 6px 16px; border-radius: 20px;
        font-weight: 600; font-size: 0.8rem; display: inline-block;
    }

    .pedido-id {
        font-weight: 700; color: #0f3460; font-size: 1.05rem;
    }
    .pedido-total {
        font-weight: 700; color: #e94560; font-size: 1.1rem;
    }
    .pedido-fecha {
        color: #666; font-size: 0.9rem;
    }

    .btn-ver {
        background: rgba(15,52,96,0.1); color: #0f3460; border: none;
        border-radius: 8px; padding: 8px 16px; font-weight: 600;
        transition: all 0.3s; cursor: pointer; text-decoration: none;
        display: inline-block; font-size: 0.85rem;
    }
    .btn-ver:hover { background: #0f3460; color: white; }

    .btn-cancelar {
        background: rgba(233,69,96,0.1); color: #e94560; border: none;
        border-radius: 8px; padding: 8px 16px; font-weight: 600;
        transition: all 0.3s; cursor: pointer; font-size: 0.85rem;
    }
    .btn-cancelar:hover { background: #e94560; color: white; }

    .empty-pedidos {
        text-align: center; padding: 80px 20px;
        background: white; border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    .empty-pedidos i { font-size: 5rem; color: #ddd; display: block; margin-bottom: 20px; }
    .empty-pedidos h3 { color: #666; font-weight: 600; }
    .empty-pedidos p { color: #999; }
    .empty-pedidos .btn-shop {
        background: #e94560; color: white; border: none;
        padding: 12px 35px; font-weight: 600; border-radius: 50px;
        transition: all 0.3s; text-decoration: none; display: inline-block;
        margin-top: 15px;
    }
    .empty-pedidos .btn-shop:hover { background: #c73652; color: white; transform: translateY(-2px); }

    .alert-pedidos {
        border-radius: 12px; border: none;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .stats-row {
        display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap;
    }
    .stat-card {
        flex: 1; min-width: 200px;
        background: white; border-radius: 15px; padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        display: flex; align-items: center; gap: 15px;
    }
    .stat-icon {
        width: 55px; height: 55px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; color: white;
    }
    .stat-icon.total { background: linear-gradient(135deg, #0f3460, #1a1a2e); }
    .stat-icon.activos { background: linear-gradient(135deg, #00b894, #00cec9); }
    .stat-icon.cancelados { background: linear-gradient(135deg, #e94560, #c0392b); }
    .stat-info h3 { font-size: 1.8rem; font-weight: 700; color: #1a1a2e; margin: 0; }
    .stat-info p { color: #888; font-size: 0.85rem; margin: 0; }
</style>
@endsection

@section('contenido')
    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-bag-check"></i> Mis Pedidos</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">Mis Pedidos</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="pedidos-section">
        <div class="container">
            {{-- Mensajes --}}
            @if(session('success'))
                <div class="alert alert-success alert-pedidos alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-pedidos alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(!empty($pedidos) && count($pedidos) > 0)
                {{-- Estadísticas --}}
                @php
                    $totalPedidos = count($pedidos);
                    $activos = collect($pedidos)->where('estado', 'ACTIVO')->count();
                    $cancelados = collect($pedidos)->where('estado', 'CANCELADO')->count();
                @endphp
                <div class="stats-row fade-in">
                    <div class="stat-card">
                        <div class="stat-icon total"><i class="bi bi-bag"></i></div>
                        <div class="stat-info">
                            <h3>{{ $totalPedidos }}</h3>
                            <p>Total Pedidos</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon activos"><i class="bi bi-check-circle"></i></div>
                        <div class="stat-info">
                            <h3>{{ $activos }}</h3>
                            <p>Activos</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon cancelados"><i class="bi bi-x-circle"></i></div>
                        <div class="stat-info">
                            <h3>{{ $cancelados }}</h3>
                            <p>Cancelados</p>
                        </div>
                    </div>
                </div>

                {{-- Tabla de pedidos --}}
                <div class="pedidos-card fade-in">
                    <table class="pedidos-table">
                        <thead>
                            <tr>
                                <th><i class="bi bi-hash"></i> # Pedido</th>
                                <th><i class="bi bi-calendar3"></i> Fecha</th>
                                <th><i class="bi bi-flag"></i> Estado</th>
                                <th><i class="bi bi-currency-dollar"></i> Total</th>
                                <th><i class="bi bi-gear"></i> Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pedidos as $pedido)
                                <tr>
                                    <td><span class="pedido-id">#{{ $pedido['id'] }}</span></td>
                                    <td>
                                        <span class="pedido-fecha">
                                            <i class="bi bi-clock" style="color:#0f3460;"></i>
                                            {{ \Carbon\Carbon::parse($pedido['fecha'])->format('d/m/Y H:i') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($pedido['estado'] === 'ACTIVO')
                                            <span class="badge-activo"><i class="bi bi-check-lg"></i> Activo</span>
                                        @elseif($pedido['estado'] === 'PAGADO')
                                            <span class="badge-pagado"><i class="bi bi-currency-dollar" style="color:white; padding: 6px 12px; background: linear-gradient(135deg, #27ae60, #2ecc71); border-radius: 20px;"></i> Pagado</span>
                                        @else
                                            <span class="badge-cancelado"><i class="bi bi-x-lg"></i> Cancelado</span>
                                        @endif
                                    </td>
                                    <td><span class="pedido-total">${{ number_format($pedido['total'], 2) }}</span></td>
                                    <td>
                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                            <a href="{{ route('pedidos.show', $pedido['id']) }}" class="btn-ver">
                                                <i class="bi bi-eye"></i> Ver Detalle
                                            </a>
                                            @if($pedido['estado'] === 'ACTIVO')
                                                <form action="{{ route('pedidos.cancelar', $pedido['id']) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn-cancelar" onclick="return confirm('¿Estás seguro de cancelar este pedido?')">
                                                        <i class="bi bi-x-circle"></i> Cancelar
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-pedidos fade-in">
                    <i class="bi bi-bag-x"></i>
                    <h3>No tienes pedidos aún</h3>
                    <p>Agrega productos al carrito y realiza tu primer pedido</p>
                    <a href="{{ route('catalogo.index') }}" class="btn-shop">
                        <i class="bi bi-grid"></i> Ir al Catálogo
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection