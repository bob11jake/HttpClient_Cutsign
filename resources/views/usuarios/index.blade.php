@extends('layouts.app')

@section('contenido')
<!DOCTYPE html>
<html>
<head>
    <title>Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>CRUD Usuarios</h2>

<!-- CREAR -->
<form action="{{ route('usuarios.store') }}" method="POST" class="row g-2 mb-3">
    @csrf
    <input type="text" name="nombre_usuario" placeholder="Nombre" class="form-control col" required>
    <button class="btn btn-primary col">Guardar</button>
</form>

<!-- TABLA -->
<table class="table table-bordered text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
    @foreach($usuarios as $u)
        <tr>

            <td>{{ $u['id_usuario'] }}</td>

            <!-- CAMPO EDITABLE -->
            <td>
                <input type="text" name="nombre_usuario" 
                       value="{{ $u['nombre_usuario'] }}" 
                       form="form{{ $u['id_usuario'] }}"
                       class="form-control">
            </td>

            <td class="d-flex gap-1 justify-content-center">

                <!-- BOTÓN MODIFICAR -->
                <form id="form{{ $u['id_usuario'] }}" 
                      action="{{ route('usuarios.update',$u['id_usuario']) }}" 
                      method="POST">
                    @csrf
                    @method('PUT')
                    <button class="btn btn-warning btn-sm">Modificar</button>
                </form>

                <!-- ELIMINAR -->
                <form action="{{ route('usuarios.destroy',$u['id_usuario']) }}" method="POST">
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