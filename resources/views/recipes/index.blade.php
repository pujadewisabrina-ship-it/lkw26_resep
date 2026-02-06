<!DOCTYPE html>
<html>
<head>
    <title>Data Resep</title>
</head>
<body>

<h2>DATA RESEP</h2>

<a href="/recipes/create">
    <button type="submit">Add Recipe</button>
</a>

<br><br>


<table border="1" cellpadding="8">
    <tr>
        <th width="50">No</th>
        <th width="100">Judul Resep</th>
        <th width="80">Slug</th>
        <th width="100">Kategori</th>
        <th width="150">Ingredients</th>
        <th width="50">Method</th>
        <th width="200">Tips</th>
        <th width="10">0_<</th>
        <th width="150">0_0</th>
    </tr>

    @forelse ($recipes as $i => $recipe)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $recipe->title }}</td>
        <td>{{ $recipe->slug }}</td>
        <td>{{ $recipe->category->name ?? '-' }}</td>
        <td>{{ $recipe->ingredients }}</td>
        <td>{{ $recipe->method }}</td>
        <td>{{ $recipe->tips }}</td>
        <td>{{ $recipe->user_id }}</td>
        <td>

            {{-- view --}}
            <a href="/recipes/{{ $recipe->id }}">
                <button type="button">View</button>
            </a>
            {{-- edit --}}
            <a href="/recipes/{{ $recipe->id }}/edit">
                <button type="button">Edit</button>
            </a>
            {{-- hapus --}}
            <form action="/recipes/{{ $recipe->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8">Data kosong</td>
    </tr>
    @endforelse

</table>

</body>
</html>
