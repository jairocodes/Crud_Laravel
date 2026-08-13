{{-- resources/views/students/index.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Estudiantes</title>
    <link rel="stylesheet" href="{{ asset('css/materialize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav>
        <div class="nav-wrapper blue darken-3">
            <a href="#" class="brand-logo center">Estudiantes</a>
        </div>
    </nav>

    <div class="container">
        <h4 class="center-align">Listado de Estudiantes</h4>

        <a href="{{ route('students.create') }}" class="btn green right mb-2">Nuevo Estudiante</a>

        <table class="highlight responsive-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>
                            <a href="{{ route('students.edit', $student->id) }}" class="btn-small blue">Editar</a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-small red" onclick="return confirm('¿Eliminar este estudiante?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="center-align">No hay registros</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script src="{{ asset('js/materialize.js') }}"></script>
    <script src="{{ asset('js/init.js') }}"></script>
</body>
</html>
