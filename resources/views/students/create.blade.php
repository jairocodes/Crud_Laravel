<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Estudiante</title>
    <link rel="stylesheet" href="{{ asset('css/materialize.css') }}">
</head>
<body>

    <nav>
        <div class="nav-wrapper blue darken-3">
            <a href="#" class="brand-logo center">Nuevo Estudiante</a>
        </div>
    </nav>

    <div class="container">
        <h4 class="center-align">Registrar Estudiante</h4>

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="input-field">
                <input type="text" name="name" id="name" required>
                <label for="name">Nombre</label>
            </div>

            <div class="input-field">
                <input type="email" name="email" id="email" required>
                <label for="email">Email</label>
            </div>

            <div class="input-field">
                <input type="text" name="phone" id="phone" required>
                <label for="phone">Teléfono</label>
            </div>

            <div class="input-field">
                <input type="text" name="address" id="address" required>
                <label for="address">Dirección</label>
            </div>

            <div class="center-align">
                <button type="submit" class="btn green">Guardar</button>
                <a href="{{ route('students.index') }}" class="btn grey">Cancelar</a>
            </div>
        </form>
    </div>

    <script src="{{ asset('js/materialize.js') }}"></script>
</body>
</html>
