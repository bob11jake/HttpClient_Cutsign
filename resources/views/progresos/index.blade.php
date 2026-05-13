@extends('layouts.app')

@section('contenido')
<!DOCTYPE html>
<html>
<head>
    <title>Progresos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>CRUD Progresos</h2>

<!-- CREAR -->
<form action="{{ route('progresos.store') }}" method="POST" class="row g-2 mb-3">
    @csrf
    <input type="number" name="id_usuario" placeholder="ID Usuario" class="form-control col" required>
    <input type="number" name="id_nodo" placeholder="ID Nodo" class="form-control col" required>
    <button class="btn btn-primary col">Guardar</button>
</form>

<!-- TABLA -->
<table class="table table-bordered text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>ID Usuario</th>
            <th>ID Nodo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
    @foreach($progresos as $p)
        <tr>

            <td>{{ $p['id_progreso'] }}</td>

            <td>
                <input type="number" name="id_usuario" 
                       value="{{ $p['id_usuario'] }}" 
                       form="form{{ $p['id_progreso'] }}" 
                       class="form-control">
            </td>

            <td>
                <input type="number" name="id_nodo" 
                       value="{{ $p['id_nodo'] }}" 
                       form="form{{ $p['id_progreso'] }}" 
                       class="form-control">
            </td>

            <td class="d-flex gap-1 justify-content-center">

                <!-- MODIFICAR -->
                <form id="form{{ $p['id_progreso'] }}" 
                      action="{{ route('progresos.update',$p['id_progreso']) }}" 
                      method="POST">
                    @csrf
                    @method('PUT')
                    <button class="btn btn-warning btn-sm">Modificar</button>
                </form>

                <!-- ELIMINAR -->
                <form action="{{ route('progresos.destroy',$p['id_progreso']) }}" method="POST">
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