<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarritoController extends Controller
{
    /**
     * Mostrar el carrito de compras
     */
    public function index(Request $request)
    {
        $carrito = $request->session()->get('carrito', []);
        $total = 0;

        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        return view('carrito.index', compact('carrito', 'total'));
    }

    /**
     * Agregar un producto al carrito
     */
    public function agregar(Request $request)
    {
        $carrito = $request->session()->get('carrito', []);

        $id = $request->input('id');
        $nombre = $request->input('nombre');
        $precio = $request->input('precio');
        $imagen = $request->input('imagen');
        $descripcion = $request->input('descripcion');
        $cantidad = $request->input('cantidad', 1);

        // Si el producto ya existe en el carrito, incrementar cantidad
        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad'] += $cantidad;
        } else {
            $carrito[$id] = [
                'id' => $id,
                'nombre' => $nombre,
                'precio' => $precio,
                'imagen' => $imagen,
                'descripcion' => $descripcion,
                'cantidad' => $cantidad,
            ];
        }

        $request->session()->put('carrito', $carrito);

        return redirect()->route('carrito.index')->with('success', '¡Producto agregado al carrito!');
    }

    /**
     * Actualizar la cantidad de un producto en el carrito
     */
    public function actualizar(Request $request, $id)
    {
        $carrito = $request->session()->get('carrito', []);

        if (isset($carrito[$id])) {
            $cantidad = max(1, intval($request->input('cantidad', 1)));
            $carrito[$id]['cantidad'] = $cantidad;
            $request->session()->put('carrito', $carrito);
        }

        return redirect()->route('carrito.index')->with('success', 'Cantidad actualizada.');
    }

    /**
     * Eliminar un producto del carrito
     */
    public function eliminar(Request $request, $id)
    {
        $carrito = $request->session()->get('carrito', []);

        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            $request->session()->put('carrito', $carrito);
        }

        return redirect()->route('carrito.index')->with('success', 'Producto eliminado del carrito.');
    }

    /**
     * Vaciar completamente el carrito
     */
    public function vaciar(Request $request)
    {
        $request->session()->forget('carrito');

        return redirect()->route('carrito.index')->with('success', 'El carrito ha sido vaciado.');
    }
}
