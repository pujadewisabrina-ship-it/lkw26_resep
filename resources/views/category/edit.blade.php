<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
</head>
<body>

    <h2>EDIT CATEGORY</h2>
    
    <form action="/categories/{{ $category->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Category</label><br>
        <input type="text" name="name" value="{{ $category->name }}" required>
        <br><br>

        <button type="submit">Update</button>
    </form>

</body>
</html>
