@extends('layouts.app')

@section('titulo', 'CutSign - Detalle del Pedido #' . ($pedido['id_pedido'] ?? ''))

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

    .detalle-section { padding: 60px 0; }

    .info-card {
        background: white; border-radius: 15px; padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08); margin-bottom: 30px;
    }
    .info-card h4 {
        font-weight: 700; color: #1a1a2e; margin-bottom: 20px;
        padding-bottom: 15px; border-bottom: 2px solid #f0f0f0;
    }

    .info-row {
        display: flex; justify-content: space-between; padding: 12px 0;
        border-bottom: 1px solid #f8f8f8;
    }
    .info-row:last-child { border-bottom: none; }
    .info-label { color: #888; font-weight: 500; }
    .info-value { font-weight: 600; color: #1a1a2e; }

    .badge-activo {
        background: linear-gradient(135deg, #00b894, #00cec9);
        color: white; padding: 6px 20px; border-radius: 20px;
        font-weight: 600; font-size: 0.85rem;
    }
    .badge-cancelado {
        background: linear-gradient(135deg, #e94560, #c0392b);
        color: white; padding: 6px 20px; border-radius: 20px;
        font-weight: 600; font-size: 0.85rem;
    }
    .badge-pagado {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white; padding: 6px 20px; border-radius: 20px;
        font-weight: 600; font-size: 0.85rem;
    }

    .productos-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .productos-table thead th {
        background: #1a1a2e; color: white; padding: 15px 20px;
        font-weight: 600; font-size: 0.85rem; text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .productos-table thead th:first-child { border-radius: 10px 0 0 0; }
    .productos-table thead th:last-child { border-radius: 0 10px 0 0; }
    .productos-table tbody td {
        padding: 15px 20px; border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }
    .productos-table tbody tr { transition: background 0.2s; }
    .productos-table tbody tr:hover { background: #f8f9fa; }

    .producto-nombre { font-weight: 600; color: #1a1a2e; }
    .producto-precio { font-weight: 600; color: #0f3460; }
    .producto-subtotal { font-weight: 700; color: #e94560; }
    .producto-stock { font-size: 0.85rem; color: #888; }

    .total-row {
        display: flex; justify-content: space-between;
        padding: 20px; background: #f8f9fa; border-radius: 0 0 10px 10px;
        margin-top: -1px;
    }
    .total-label { font-weight: 700; font-size: 1.2rem; color: #1a1a2e; }
    .total-value { font-weight: 700; font-size: 1.4rem; color: #e94560; }

    .btn-volver {
        background: linear-gradient(135deg, #0f3460, #1a1a2e);
        color: white; border: none; padding: 12px 30px;
        font-weight: 600; border-radius: 50px; transition: all 0.3s;
        text-decoration: none; display: inline-block;
    }
    .btn-volver:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(15,52,96,0.3); color: white; }

    .btn-cancelar-pedido {
        background: linear-gradient(135deg, #e94560, #c0392b);
        color: white; border: none; padding: 12px 30px;
        font-weight: 600; border-radius: 50px; transition: all 0.3s;
        cursor: pointer;
    }
    .btn-cancelar-pedido:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(233,69,96,0.3); }

    .actions-bar {
        display: flex; gap: 15px; flex-wrap: wrap; margin-top: 30px;
    }
</style>
@endsection

@section('contenido')
    <section class="page-header">
        <div class="container">
            <h1><i class="bi bi-receipt"></i> Pedido #{{ $pedido['id'] }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('pedidos.index') }}">Mis Pedidos</a></li>
                    <li class="breadcrumb-item active">Pedido #{{ $pedido['id'] }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="detalle-section">
        <div class="container">
            <div class="row g-4">
                {{-- Información del pedido --}}
                <div class="col-lg-4 fade-in">
                    <div class="info-card">
                        <h4><i class="bi bi-info-circle" style="color:#e94560;"></i> Información del Pedido</h4>

                        <div class="info-row">
                            <span class="info-label">Número de Pedido</span>
                            <span class="info-value">#{{ $pedido['id'] }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Fecha</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($pedido['fecha'])->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Estado</span>
                            <span>
                                @if($pedido['estado'] === 'ACTIVO')
                                    <span class="badge-activo"><i class="bi bi-check-lg"></i> Activo</span>
                                @elseif($pedido['estado'] === 'PAGADO')
                                    <span class="badge-pagado"><i class="bi bi-currency-dollar"></i> Pagado</span>
                                @else
                                    <span class="badge-cancelado"><i class="bi bi-x-lg"></i> Cancelado</span>
                                @endif
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Total</span>
                            <span class="info-value" style="color:#e94560; font-size:1.2rem;">${{ number_format($pedido['total'], 2) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Productos</span>
                            <span class="info-value">{{ count($pedido['detalles'] ?? []) }} artículos</span>
                        </div>
                        @if($pedido['estado'] === 'PAGADO')
                            <div class="info-row">
                                <span class="info-label">Transacción PayPal</span>
                                <span class="info-value" style="font-family: monospace; color:#00b894;">{{ $pedido['transaccion_id'] }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Fecha de Pago</span>
                                <span class="info-value">{{ \Carbon\Carbon::parse($pedido['fecha_pago'])->format('d/m/Y H:i') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="actions-bar">
                        <a href="{{ route('pedidos.index') }}" class="btn-volver" style="width: 100%; text-align: center;">
                            <i class="bi bi-arrow-left"></i> Volver a Pedidos
                        </a>
                        @if($pedido['estado'] === 'ACTIVO')
                            <div style="width: 100%; margin-top: 20px;">
                                <h5><i class="bi bi-credit-card"></i> Pagar con PayPal</h5>
                                <div id="paypal-button-container"></div>
                            </div>
                            
                            <form action="{{ route('pedidos.cancelar', $pedido['id']) }}" method="POST" style="width: 100%;">
                                @csrf
                                <button type="submit" class="btn-cancelar-pedido" style="width: 100%;" onclick="return confirm('¿Estás seguro de cancelar este pedido? El stock de los productos será restaurado.')">
                                    <i class="bi bi-x-circle"></i> Cancelar Pedido
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Detalle de productos --}}
                <div class="col-lg-8 fade-in">
                    <div class="info-card" style="padding-bottom:0;">
                        <h4><i class="bi bi-box-seam" style="color:#e94560;"></i> Productos del Pedido</h4>

                        <table class="productos-table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio Unit.</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th>Stock Actual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pedido['detalles'] ?? [] as $detalle)
                                    <tr>
                                        <td>
                                            <span class="producto-nombre">
                                                <i class="bi bi-hand-index-thumb" style="color:#0f3460;"></i>
                                                {{ $detalle['nombre_producto'] ?? 'Producto #' . $detalle['producto_id'] }}
                                            </span>
                                        </td>
                                        <td><span class="producto-precio">${{ number_format($detalle['precio'], 2) }}</span></td>
                                        <td><span style="font-weight:600;">{{ $detalle['cantidad'] }}</span></td>
                                        <td><span class="producto-subtotal">${{ number_format($detalle['subtotal'], 2) }}</span></td>
                                        <td><span class="producto-stock"><i class="bi bi-box"></i> {{ $detalle['stock_actual'] ?? 'N/A' }} unidades</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align:center; padding:30px; color:#888;">
                                            No se encontraron productos en este pedido
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="total-row">
                            <span class="total-label">Total del Pedido</span>
                            <span class="total-value">${{ number_format($pedido['total'], 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($pedido['estado'] === 'ACTIVO')
        <!-- Incluir SDK de PayPal -->
        <script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_CLIENT_ID', 'test') }}&currency=MXN"></script>
        
        <script>
            paypal.Buttons({
                createOrder: function(data, actions) {
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: '{{ number_format($pedido["total"], 2, ".", "") }}'
                            },
                            description: 'Pedido #{{ $pedido["id"] }} - CutSign'
                        }]
                    });
                },
                onApprove: function(data, actions) {
                    return actions.order.capture().then(function(details) {
                        // El pago ha sido procesado exitosamente por PayPal
                        // Enviamos el transaction ID a nuestro servidor
                        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        
                        fetch('{{ route("pedidos.pagar", $pedido["id"]) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                transaccion_id: details.id
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if(data.success) {
                                // Recargar la página para mostrar el estado PAGADO
                                window.location.reload();
                            } else {
                                alert('Error al registrar el pago en el sistema: ' + data.mensaje);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Hubo un error de conexión al registrar tu pago.');
                        });
                    });
                },
                onCancel: function (data) {
                    alert('Has cancelado el proceso de pago.');
                },
                onError: function (err) {
                    console.error('PayPal Error:', err);
                    alert('Ocurrió un error en PayPal. Detalle: ' + err);
                }
            }).render('#paypal-button-container');
        </script>
    @endif

@endsection
