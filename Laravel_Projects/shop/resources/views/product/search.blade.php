<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Shop | Product Search</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    @include('components.header')

    <div class="container mt-4">
        <h2>Search Products</h2>

        <form action="{{ route('product.search') }}" method="post" class="row g-3">
            @csrf
            <div class="col-md-3">
                <label for="price_min" class="form-label">Price min</label>
                <input type="number" step="0.01" name="price_min" id="price_min" class="form-control"
                    value="{{ old('price_min') }}">
            </div>
            <div class="col-md-3">
                <label for="price_max" class="form-label">Price max</label>
                <input type="number" step="0.01" name="price_max" id="price_max" class="form-control"
                    value="{{ old('price_max') }}">
            </div>
            <div class="col-md-3">
                <label for="size" class="form-label">Size</label>
                <input type="text" name="size" id="size" class="form-control" value="{{ old('size') }}">
            </div>
            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>

        <hr>

        <h3>Results</h3>
        @if($products->isEmpty())
            <p>No products found.</p>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Size</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>{{ $p->name }}</td>
                                <td>{{ $p->price }}</td>
                                <td>{{ $p->size }}</td>
                                <td>{{ $p->description }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>

</body>

</html>
