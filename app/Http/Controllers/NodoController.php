<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NodoController extends Controller
{
    protected $url = 'http://127.0.0.1:8000/api/nodos';

    // LISTAR
    public function index() {
        $nodos = Http::get($this->url)->json();
        return view('nodos.index', compact('nodos'));
    }

    // CREAR
    public function store(Request $request) {
        Http::post($this->url, $request->all());
        return redirect()->route('nodos.index');
    }

    // ACTUALIZAR
    public function update(Request $request, $id) {
        Http::put($this->url.'/'.$id, $request->all());
        return redirect()->route('nodos.index');
    }

    // ELIMINAR
    public function destroy($id) {
        Http::delete($this->url.'/'.$id);
        return redirect()->route('nodos.index');
    }
}