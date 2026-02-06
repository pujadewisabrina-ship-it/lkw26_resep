<!DOCTYPE html>
<html>
<head>
    <title>Tambah Resep</title>
</head>
<body>

<h2>TAMBAH RESEP</h2>

<a href="/recipes">
 <button type="button">back >_0 </button>
</a>
<br><br>


<form action="/recipes" method="POST">
    @csrf

    <label>Judul Resep</label><br>
    <input type="text" name="title" required>
    <br><br>

    <label>Slug</label><br>
    <input type="text" name="slug" placeholder="contoh: ya-begitulah"><br><br>

    <label>Kategori</label><br>
    <select name="category_id" required>
        <option value=""> Pilih Kategori </option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
    <br><br>

    <label>Ingredients</label><br>
    <textarea name="ingredients" required></textarea>
    <br><br>

    <label>Method</label><br>
    <textarea name="method" required></textarea>
    <br><br>

    <label>Tips<label><br>
    <textarea name="tips" required></textarea>
    <br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>
