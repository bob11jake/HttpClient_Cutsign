<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CatalogoController extends Controller
{
    protected $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('API_URL', 'http://127.0.0.1:8000/api');
    }

    /**
     * Mostrar el catálogo de productos (nodos con sus contenidos)
     */
    public function index()
    {
        try {
            // Obtener todos los nodos (productos)
            $nodos = Http::get($this->apiUrl . '/nodos')->json();

            // Obtener todos los temas (categorías)
            $temas = Http::get($this->apiUrl . '/temas')->json();

            // Obtener todos los contenidos (imágenes de productos)
            $contenidos = Http::get($this->apiUrl . '/contenidos')->json();

            // Crear un mapa de temas por ID para acceso rápido
            $temasMap = [];
            if (is_array($temas)) {
                foreach ($temas as $tema) {
                    $temasMap[$tema['id_tema']] = $tema;
                }
            }

            // Crear un mapa de contenidos por id_nodo
            $contenidosMap = [];
            if (is_array($contenidos)) {
                foreach ($contenidos as $contenido) {
                    $contenidosMap[$contenido['id_nodo']][] = $contenido;
                }
            }

            // Enriquecer cada nodo con su tema y contenidos
            $productos = [];
            if (is_array($nodos)) {
                foreach ($nodos as $nodo) {
                    $nodo['tema'] = $temasMap[$nodo['id_tema']] ?? null;
                    $nodo['contenidos'] = $contenidosMap[$nodo['id_nodo']] ?? [];
                    // Imagen principal: primer contenido de tipo imagen, o el primero disponible
                    $nodo['imagen_principal'] = null;
                    foreach ($nodo['contenidos'] as $c) {
                        if ($c['tipo_contenido'] === 'imagen') {
                            $nodo['imagen_principal'] = $c['url_contenido'];
                            break;
                        }
                    }
                    if (!$nodo['imagen_principal'] && !empty($nodo['contenidos'])) {
                        $nodo['imagen_principal'] = $nodo['contenidos'][0]['url_contenido'];
                    }
                    $productos[] = $nodo;
                }
            }

            return view('catalogo.index', compact('productos'));

        } catch (\Exception $e) {
            $productos = [];
            return view('catalogo.index', compact('productos'))->with('error', 'No se pudo conectar con la API. Asegúrate de que el servidor API esté corriendo en el puerto 8000.');
        }
    }

    /**
     * Mostrar el detalle de un producto (nodo) específico
     */
    public function show($id)
    {
        try {
            // Obtener el nodo específico
            $nodo = Http::get($this->apiUrl . '/nodos/' . $id)->json();

            if (!$nodo) {
                return redirect()->route('catalogo.index')->with('error', 'Producto no encontrado.');
            }

            // Obtener el tema del nodo
            $tema = Http::get($this->apiUrl . '/temas/' . $nodo['id_tema'])->json();
            $nodo['tema'] = $tema;

            // Obtener todos los contenidos y filtrar por este nodo
            $contenidos = Http::get($this->apiUrl . '/contenidos')->json();
            $nodo['contenidos'] = [];
            if (is_array($contenidos)) {
                foreach ($contenidos as $contenido) {
                    if ($contenido['id_nodo'] == $id) {
                        $nodo['contenidos'][] = $contenido;
                    }
                }
            }

            return view('catalogo.detalle', ['producto' => $nodo]);

        } catch (\Exception $e) {
            return redirect()->route('catalogo.index')->with('error', 'No se pudo conectar con la API.');
        }
    }
}
