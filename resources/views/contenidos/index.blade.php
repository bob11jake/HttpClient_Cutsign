@extends('layouts.app')

@section('contenido')
<!DOCTYPE html>
<html>
<head>
    <title>Contenidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>CRUD Contenidos</h2>

<!-- FORMULARIO CREAR -->
<form action="{{ route('contenidos.store') }}" method="POST" class="row g-2 mb-3">
    @csrf
    <input type="number" name="id_nodo" placeholder="ID Nodo" class="form-control col" required>
    <input type="text" name="tipo_contenido" placeholder="Tipo" class="form-control col" required>
    <input type="text" name="url_contenido" placeholder="Archivo" class="form-control col" required>
    <button class="btn btn-primary col">Guardar</button>
</form>

<!-- TABLA -->
<table class="table table-bordered text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>ID Nodo</th>
            <th>Tipo</th>
            <th>Archivo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
    @foreach($contenidos as $c)
        <tr>

            <td>{{ $c['id_contenido'] }}</td>

            <!-- CAMPOS EDITABLES -->
            <td>
                <input type="number" name="id_nodo" value="{{ $c['id_nodo'] }}" 
                       form="form{{ $c['id_contenido'] }}" 
                       class="form-control form-control-sm">
            </td>

            <td>
                <input type="text" name="tipo_contenido" value="{{ $c['tipo_contenido'] }}" 
                       form="form{{ $c['id_contenido'] }}" 
                       class="form-control form-control-sm">
            </td>

            <td>
                <input type="text" name="url_contenido" value="{{ $c['url_contenido'] }}" 
                       form="form{{ $c['id_contenido'] }}" 
                       class="form-control form-control-sm">
            </td>

            <!-- ACCIONES -->
            <td class="d-flex gap-1 justify-content-center">

                <!-- ACTUALIZAR -->
                <form id="form{{ $c['id_contenido'] }}" 
                      action="{{ route('contenidos.update', $c['id_contenido']) }}" 
                      method="POST">
                    @csrf
                    @method('PUT')
                    <button class="btn btn-warning btn-sm">Actualizar</button>
                </form>

                <!-- ELIMINAR -->
                <form action="{{ route('contenidos.destroy',$c['id_contenido']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>

            </td>

        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>
@endsection