<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h1>Data Products</h1>

<a href="/admin/products/create">
    Tambah Product
</a>

<hr>

@foreach($products as $product)

    <h3>{{ $product->name }}</h3>

    <p>{{ $product->description }}</p>

    <p>Rp. {{ $product->price }}</p>

    <p>Stock: {{ $product->stock }}</p>

    @if($product->image)

        <img src="{{ asset('storage/' . $product->image) }}" width="150">

    @endif

    <hr>

@endforeach

</body>
</html>