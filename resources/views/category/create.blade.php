<!DOCTYPE html>
<html>
<head>
    <title>Tambah Category</title>
</head>
<body>

    <h2>ADD CATEGORY</h2>

    <form action="/categories" method="POST">
        @csrf

        <label>Nama Category</label><br>
        <input type="text" name="name" required>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

</body>
</html>
