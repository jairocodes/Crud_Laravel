<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Estudiante</title>
    <link rel="stylesheet" href="{{ asset('css/materialize.css') }}">
</head>
<body>

    <nav>
        <div class="nav-wrapper blue darken-3">
            <a href="#" class="brand-logo center">Editar Estudiante</a>
        </div>
    </nav>

    <div class="container">
        <h4 class="center-align">Editar Estudiante</h4>

        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="input-field">
                <input type="text" name="name" id="name" value="{{ $student->name }}" required>
                <label for="name" class="active">Nombre</label>
            </div>

            <div class="input-field">
                <input type="email" name="email" id="email" value="{{ $student->email }}" required>
                <label for="email" class="active">Email</label>
            </div>

            <div class="input-field">
                <input type="text" name="phone" id="phone" value="{{ $student->phone }}" required>
                <label for="phone" class="active">Teléfono</label>
            </div>

            <div class="input-field">
                <input type="text" name="address" id="address" value="{{ $student->address }}" required>
                <label for="address" class="active">Dirección</label>
            </div>

            <div class="center-align">
                <button type="submit" class="btn blue">Actualizar</button>
                <a href="{{ route('students.index') }}" class="btn grey">Cancelar</a>
            </div>
        </form>
    </div>

    <script src="{{ asset('js/materialize.js') }}"></script>
</body>
</html>
