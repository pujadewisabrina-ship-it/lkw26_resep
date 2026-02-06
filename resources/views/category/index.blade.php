<!DOCTYPE html>
<html>
<head>
    <title>Data Category</title>
</head>
<body>

    <h2>DATA CATEGORY</h2>

    <a href="/categories/create">
    <button type="submit">Add Category >_0 </button>
    </a>
    <br><br>

    <a href="/recipes">
    <button type="button">Data Recipe</button>
    </a>
    <br><br>


    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th width="20">No</th>
            <th width="200">Judul Kategori</th>
            <th width="100">>_<</th>
        </tr>


        @forelse ($categories as $index => $category)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $category->name }}</td>
            <td>

                <form action="/categories/{{ $category->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('reli mw hps?')">
                        Hapus
                    </button>
                     <a href="{{ route('categories.edit', $category->id) }}">
                     <button type="button">Edit</button>
                     </a>
                </form>
            </td>
        </tr>
        @empty
        @endforelse
    </table>

</body>
</html>
