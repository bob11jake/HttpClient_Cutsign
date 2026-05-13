<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ContenidoController extends Controller
{
    protected $url = 'http://127.0.0.1:8000/api/contenidos';

    public function index() {
        $contenidos = Http::get($this->url)->json();
        return view('contenidos.index', compact('contenidos'));
    }

    public function store(Request $request) {
        Http::post($this->url, $request->all());
        return redirect()->route('contenidos.index');
    }
    public function destroy($id) {
    Http::delete($this->url.'/'.$id);
    return redirect()->route('contenidos.index');
} 
public function update(Request $request, $id) {
    Http::put($this->url.'/'.$id, $request->all());
    return redirect()->route('contenidos.index');
}
}