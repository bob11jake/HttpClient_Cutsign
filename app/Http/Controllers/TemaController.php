<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TemaController extends Controller
{
    protected $url = 'http://127.0.0.1:8000/api/temas';

    public function index() {
        $temas = Http::get($this->url)->json();
        return view('temas.index', compact('temas'));
    }

    public function store(Request $request) {
        Http::post($this->url, $request->all());
        return redirect()->route('temas.index');
    }

    public function destroy($id) {
        Http::delete($this->url . '/' . $id);
        return redirect()->route('temas.index');
    }
    public function edit($id) {
    $tema = Http::get($this->url . '/' . $id)->json();
    return view('temas.edit', compact('tema'));
}

public function update(Request $request, $id) {
    Http::put($this->url . '/' . $id, $request->all());
    return redirect()->route('temas.index');
}
}