<!DOCTYPE html>
<html>
<head>
    <title>Create Category</title>
</head>
<body>

<h1>Create Category</h1>

<form action="/admin/categories" method="POST">

    @csrf

    <label>Nama Category</label>

    <br><br>

    <input type="text" name="name" required>

    <br><br>

    <button type="submit">
        Save Category
    </button>

</form>

</body>
</html>