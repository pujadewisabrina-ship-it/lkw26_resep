<!DOCTYPE html>
<html>
<head>
    <title>Edit Resep</title>
</head>
<body>

<h2>EDIT RESEP</h2>

<a href="/recipes">
<button type="button">back >_0 </button>
</a>
<br><br>

<form action="/recipes/{{ $recipe->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Kategori</label><br>
    <select name="category_id" required>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ $recipe->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <br><br>

    <label>Judul Resep</label><br>
    <input type="text" name="title" value="{{ $recipe->title }}" required>
    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="description" required>{{ $recipe->description }}</textarea>
    <br><br>

    <button type="submit">Update</button>
</form>


</body>
</html>
