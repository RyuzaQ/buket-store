<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
</head>
<body>

<h1>Create Product</h1>

<form action="/admin/products" method="POST" enctype="multipart/form-data">

    @csrf

    <label>Category</label>

    <br><br>

    <select name="category_id" required>

        <option value="">-- Pilih Category --</option>

        @foreach($categories as $category)

            <option value="{{ $category->id }}">

                {{ $category->name }}

            </option>

        @endforeach

    </select>

    <br><br>

    <label>Nama Product</label>

    <br><br>

    <input type="text" name="name" required>

    <br><br>

    <label>Description</label>

    <br><br>

    <textarea name="description"></textarea>

    <br><br>

    <label>Price</label>
    
    <br><br>

    <input type="number" name="price" required>

    <br><br>

    <label>Stock</label>

    <br><br>

    <input type="number" name="stock">

    <br><br>

    <label>Image</label>

    <br><br>

    <input type="file" name="image">

    <br><br>

    <button type="submit">
        Save Product
    </button>

</form>

</body>
</html>