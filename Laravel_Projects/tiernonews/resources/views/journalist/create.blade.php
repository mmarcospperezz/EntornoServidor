<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a new journalist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    @include("components.header")
    <!--Formulario de creación de journalist:
        - nombre
        - apellidos
        - email
        - contraseña
        - repite la contraseña
    -->
    <div class="container">
        @if($errors->any())
        @foreach($errors->all() as $error)
        <p class="text-danger">{{ $error }}</p>
        @endforeach
        @endif
        <div class="row">
            <div class="col">
                <form action="{{ route('journalist.store') }}" method="post">
                    @csrf
                    <!-- añade un campo hidden con un token imprescindible para que laravel le deje continuar -->
                    <div class="form-group">
                        <label for="name">Nombre</label>
                        <input name="name" type="text" id="name" placeholder="Enter name"
                            class=" form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}">
                        <!-- el value con old('name') hace que si el formulario se envía con errores, el campo se rellene con lo que el usuario había escrito -->
                        @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <label for="surname">Apellidos</label>
                        <input name="surname" type="text" class="form-control" id="surname" placeholder="Enter surname">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input name="email" type="email" class="form-control" id="email" placeholder="Enter email">
                    </div>
                    <div class="form-group">
                        <label for="pass1">Contraseña</label>
                        <input name="password" type="password" class="form-control" id="pass1" placeholder="Password">
                    </div>
                    <div class="form-group">
                        <label for="pass2">Repite la contraseña</label>
                        <input name="password2" type="password" class="form-control" id="pass2" placeholder="Password">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>



        </div>
    </div>
</body>

</html>