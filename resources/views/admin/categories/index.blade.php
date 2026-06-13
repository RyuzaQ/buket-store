<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
</head>
<body>

<h1>Data Categories</h1>

<a href="/admin/categories/create">
    Tambah Category
</a>

<hr>

@if(count($categories) > 0)

    @foreach($categories as $category)

        <p>{{ $category->name }}</p>

    @endforeach

@else

    <p>Belum ada category</p>

@endif

</body>
</html>