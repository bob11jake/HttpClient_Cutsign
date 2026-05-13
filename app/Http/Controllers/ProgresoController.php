<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProgresoController extends Controller
{
    protected $url = 'http://127.0.0.1:8000/api/progresos';

    // LISTAR
    public function index()
    {
        $progresos = Http::get($this->url)->json();
        return view('progresos.index', compact('progresos'));
    }

    // CREAR
    public function store(Request $request)
    {
        Http::post($this->url, $request->all());
        return redirect()->route('progresos.index');
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        Http::put($this->url.'/'.$id, $request->all());
        return redirect()->route('progresos.index');
    }

    // ELIMINAR
    public function destroy($id)
    {
        Http::delete($this->url.'/'.$id);
        return redirect()->route('progresos.index');
    }
}