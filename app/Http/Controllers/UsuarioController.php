<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // <--- OJO: No olvides esta línea

class UsuarioController extends Controller
{
    protected $url = 'http://127.0.0.1:8000/api/usuarios';

    public function index() {
        $response = Http::get($this->url);
        $usuarios = $response->json();
        return view('usuarios.index', compact('usuarios'));
    }

    public function store(Request $request) {
        Http::post($this->url, $request->all());
        return redirect()->route('usuarios.index');
    }

    public function update(Request $request, $id) {
        Http::put($this->url . '/' . $id, $request->all());
        return redirect()->route('usuarios.index');
    }

    public function destroy($id) {
        Http::delete($this->url . '/' . $id);
        return redirect()->route('usuarios.index');
    }
}