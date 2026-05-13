<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PedidoController extends Controller
{
    protected $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('API_URL', 'http://127.0.0.1:8000/api');
    }

    /**
     * Listar pedidos del usuario autenticado
     */
    public function index(Request $request)
    {
        $token = $request->session()->get('auth_token');
        $user = $request->session()->get('auth_user');

        if (!$token) {
            return redirect()->route('auth.login.form')->with('error', 'Debes iniciar sesión para ver tus pedidos.');
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->get($this->apiUrl . '/cliente/pedidos/historial/' . $user['id']);

            $pedidos = $response->successful() ? $response->json() : [];

        } catch (\Exception $e) {
            $pedidos = [];
            return view('pedidos.index', compact('pedidos'))->with('error', 'No se pudo conectar con la API.');
        }

        return view('pedidos.index', compact('pedidos'));
    }

    /**
     * Ver detalle de un pedido
     */
    public function show(Request $request, $id)
    {
        $token = $request->session()->get('auth_token');

        if (!$token) {
            return redirect()->route('auth.login.form')->with('error', 'Debes iniciar sesión.');
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->get($this->apiUrl . '/cliente/pedidos/show/' . $id);

            if ($response->successful()) {
                $pedido = $response->json();
                return view('pedidos.show', compact('pedido'));
            }

            return redirect()->route('pedidos.index')->with('error', 'Pedido no encontrado.');

        } catch (\Exception $e) {
            return redirect()->route('pedidos.index')->with('error', 'No se pudo conectar con la API.');
        }
    }

    /**
     * Crear pedido a partir del carrito
     */
    public function store(Request $request)
    {
        $token = $request->session()->get('auth_token');
        $user = $request->session()->get('auth_user');

        if (!$token) {
            return redirect()->route('auth.login.form')->with('error', 'Debes iniciar sesión para realizar un pedido.');
        }

        $carrito = $request->session()->get('carrito', []);

        if (empty($carrito)) {
            return redirect()->route('carrito.index')->with('error', 'El carrito está vacío.');
        }

        // Preparar los productos del carrito para la API
        $productos = [];
        $total = 0;

        foreach ($carrito as $id => $item) {
            $subtotal = $item['precio'] * $item['cantidad'];
            $productos[] = [
                'producto_id' => $item['id'],
                'cantidad' => $item['cantidad'],
                'precio' => $item['precio'],
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->post($this->apiUrl . '/cliente/pedidos/store', [
                'usuario_id' => $user['id'],
                'total' => $total,
                'productos' => $productos,
            ]);

            $data = $response->json();

            if ($response->successful()) {
                // Vaciar el carrito después de crear el pedido
                $request->session()->forget('carrito');

                return redirect()->route('pedidos.index')->with('success', '¡Pedido creado exitosamente! Tu carrito ha sido vaciado.');
            }

            $mensaje = $data['mensaje'] ?? 'Error al crear el pedido.';
            return redirect()->route('carrito.index')->with('error', $mensaje);

        } catch (\Exception $e) {
            return redirect()->route('carrito.index')->with('error', 'No se pudo conectar con la API para crear el pedido.');
        }
    }

    /**
     * Cancelar un pedido
     */
    public function cancelar(Request $request, $id)
    {
        $token = $request->session()->get('auth_token');

        if (!$token) {
            return redirect()->route('auth.login.form')->with('error', 'Debes iniciar sesión.');
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->delete($this->apiUrl . '/cliente/pedidos/cancelar/' . $id);

            $data = $response->json();

            if ($response->successful()) {
                return redirect()->route('pedidos.index')->with('success', $data['mensaje'] ?? 'Pedido cancelado exitosamente.');
            }

            $mensaje = $data['mensaje'] ?? 'Error al cancelar el pedido.';
            return redirect()->route('pedidos.index')->with('error', $mensaje);

        } catch (\Exception $e) {
            return redirect()->route('pedidos.index')->with('error', 'No se pudo conectar con la API.');
        }
    }

    /**
     * Procesar pago exitoso desde PayPal
     */
    public function procesarPago(Request $request, $id)
    {
        $token = $request->session()->get('auth_token');
        $user = $request->session()->get('auth_user');

        if (!$token) {
            return response()->json(['success' => false, 'mensaje' => 'No autenticado'], 401);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->post($this->apiUrl . '/cliente/pedidos/pagar/' . $id, [
                'usuario_id' => $user['id'],
                'transaccion_id' => $request->transaccion_id
            ]);

            if ($response->successful()) {
                // Agregar mensaje a la sesión para que se muestre al recargar la página
                $request->session()->flash('success', '¡Pago procesado exitosamente! Número de transacción: ' . $request->transaccion_id);
                return response()->json(['success' => true]);
            }

            $errorData = $response->json();
            $mensajeApi = $errorData['mensaje'] ?? $response->body();
            return response()->json([
                'success' => false, 
                'mensaje' => 'Error en la API: ' . $mensajeApi
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'mensaje' => 'Error de conexión con la API backend: ' . $e->getMessage()
            ], 500);
        }
    }
}
