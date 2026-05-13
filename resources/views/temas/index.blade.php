@extends('layouts.app')

@section('contenido')
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Temas - Cutsign</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary mb-3">Ir a Usuarios</a>

    <h1>Administración de Temas</h1>

    <!-- 🔹 FORMULARIO AGREGAR -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('temas.store') }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="text" name="nombre_tema" class="form-control" placeholder="Nombre del tema" required>
                <input type="text" name="descripcion" class="form-control" placeholder="Descripción">
                <button type="submit" class="btn btn-success">Agregar</button>
            </form>
        </div>
    </div>

    <!-- 🔹 TABLA -->
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre del Tema</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($temas as $t)
            <tr>
                <td>{{ $t['id_tema'] }}</td>
                <td>{{ $t['nombre_tema'] }}</td>
                <td class="d-flex gap-2">

                    <!-- 🔹 BOTÓN MODIFICAR -->
                    <a href="{{ route('temas.edit', $t['id_tema']) }}" class="btn btn-warning btn-sm">
                        Modificar
                    </a>

                    <!-- 🔹 BOTÓN ELIMINAR -->
                    <form action="{{ route('temas.destroy', $t['id_tema']) }}" method="POST">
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