<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journalist</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>

<body>
    @include("components.header")

    <h2>Journalists</h2>
    <p class="bg-info">Estos son los periodistas de mi base de datos</p>
    @if(session('deleted'))
    <div class="alert alert-success" role="alert">
        {{ session('deleted') }}
    </div>
    @endif
    <div class="container">
        <div class="row">
        @foreach ($journalists as $j)
        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title">{{ $j->name }} {{ $j->surname }}</h5>
                <p class="card-text">{{ $j->email }}</p>
                <div class="container">
                    <div class="row">
                        <a href="{{ route('journalist.edit', $j->id) }}" class="btn btn-primary">Editar</a>
                        <form method="post" action="{{ route('journalist.destroy', $j->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    </div>

</body>

</html>