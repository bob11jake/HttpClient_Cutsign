<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Tema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1>Editar Tema</h1>

    <a href="{{ route('temas.index') }}" class="btn btn-secondary mb-3">← Volver</a>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('temas.update', $tema['id_tema']) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nombre del Tema</label>
                    <input type="text" name="nombre_tema" 
                        value="{{ $tema['nombre_tema'] }}" 
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Descripción</label>
                    <input type="text" name="descripcion" 
                        value="{{ $tema['descripcion'] ?? '' }}" 
                        class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Actualizar</button>
            </form>
        </div>
    </div>

</body>
</html>