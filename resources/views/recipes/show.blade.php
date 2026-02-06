</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Resep</title>
</head>
<body>

    <h2>{{ $recipe->title }}</h2>

    <p>
        <strong>Kategori:</strong> {{ $recipe->category->name }} <br>
        <strong>Dibuat oleh:</strong> {{ $recipe->user->name }}
    </p>

    <hr>

    <h3>Bahan-bahan</h3>
    <p>{{ $recipe->ingredients }}</p>

    <h3>Cara Memasak</h3>
    <p>{{ $recipe->method }}</p>

    @if ($recipe->tips)
        <h3>Tips</h3>
        <p>{{ $recipe->tips }}</p>
    @endif

    <hr>

    <h3>Komentar</h3>

    @auth
        <form action="/comments" method="POST">
            @csrf
            <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">

            <textarea name="comment" rows="3" placeholder="Tulis komentar"></textarea>
            <br>
            <button type="submit">Kirim</button>
        </form>
    @endauth

    @guest
        <p>Silakan <a href="/login">login</a> untuk menulis komentar</p>
    @endguest

    <br>

    @forelse ($recipe->comments as $comment)
        <p>
            <strong>{{ $comment->user->name }}</strong><br>
            {{ $comment->comment }}
        </p>
        <hr>
        @empty
        <p>Belum ada komentar</p>
    @endforelse

    <a href="/recipes">
    <button type="button">back 0_<</button>
    </a>

</body>
</html>


