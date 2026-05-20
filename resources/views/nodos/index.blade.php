@extends('layouts.app')

@section('contenido')
<!DOCTYPE html>
<html>
<head>
    <title>Nodos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>CRUD Nodos</h2>

<!-- CREAR -->
<form action="{{ route('nodos.store') }}" method="POST" class="row g-2 mb-3">
    @csrf
    <input type="number" name="id_tema" placeholder="ID Tema" class="form-control col" required>
    <input type="text" name="nombre_nodo" placeholder="Nombre Nodo" class="form-control col" required>
    <input type="number" name="nivel" placeholder="Nivel" class="form-control col" required>
    <input type="number" name="orden_nodo" placeholder="Orden" class="form-control col" required>
    <input type="number" name="stock" placeholder="Cupos" class="form-control col" required>
    <button class="btn btn-primary col">Guardar</button>
</form>

<!-- TABLA -->
<table class="table table-bordered text-center">
    <tr>
        <th>ID</th>
        <th>ID Tema</th>
        <th>Nombre</th>
        <th>Nivel</th>
        <th>Orden</th>
        <th>Cupos</th>
        <th>Acciones</th>
    </tr>

    @foreach($nodos as $n)
    <tr>

        <td>{{ $n['id_nodo'] }}</td>

        <td>
            <input type="number" name="id_tema" 
                   value="{{ $n['id_tema'] }}" 
                   form="form{{ $n['id_nodo'] }}" 
                   class="form-control">
        </td>

        <td>
            <input type="text" name="nombre_nodo" 
                   value="{{ $n['nombre_nodo'] }}" 
                   form="form{{ $n['id_nodo'] }}" 
                   class="form-control">
        </td>

        <td>
            <input type="number" name="nivel" 
                   value="{{ $n['nivel'] }}" 
                   form="form{{ $n['id_nodo'] }}" 
                   class="form-control">
        </td>

        <td>
            <input type="number" name="orden_nodo" 
                   value="{{ $n['orden_nodo'] }}" 
                   form="form{{ $n['id_nodo'] }}" 
                   class="form-control">
        </td>

        <td>
            <input type="number" name="stock" 
                   value="{{ $n['stock'] ?? 0 }}" 
                   form="form{{ $n['id_nodo'] }}" 
                   class="form-control">
        </td>

        <td class="d-flex gap-1 justify-content-center">

            <!-- MODIFICAR -->
            <form id="form{{ $n['id_nodo'] }}" 
                  action="{{ route('nodos.update',$n['id_nodo']) }}" 
                  method="POST">
                @csrf
                @method('PUT')
                <button class="btn btn-warning btn-sm">Modificar</button>
            </form>

            <!-- ELIMINAR -->
            <form action="{{ route('nodos.destroy',$n['id_nodo']) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Eliminar</button>
            </form>

        </td>

    </tr>
    @endforeach

</table>
</body>
</html>
@endsection
