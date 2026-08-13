<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CRUD LARAVEL</title>

    <!-- Materialize CSS -->
    <link rel="stylesheet" href="{{ asset('css/materialize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav>
        <div class="nav-wrapper blue darken-3">
            <a href="#" class="brand-logo center">CRUD Laravel</a>
        </div>
    </nav>

    <div class="container">
        <h1 class="center-align">CRUD-LARAVEL</h1>

        <div class="row center-align">
            <div class="col s12">
                <a href="{{ route('students.create') }}" class="waves-effect waves-light btn green">Crear</a>
                <a href="{{ route('students.index') }}" class="waves-effect waves-light btn teal">Listar</a>
            </div>
        </div>
    </div>

    <!-- Materialize JavaScript -->
    <script src="{{ asset('js/materialize.js') }}"></script>
    <script src="{{ asset('js/init.js') }}"></script>

</body>
</html>
