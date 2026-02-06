<!DOCTYPE html>
<html>
<head>
    <title>Comment</title>
</head>
<body>

<h3>Komentar</h3>

@auth
<form action="/comments" method="POST">
    @csrf
    <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">

    <textarea name="comment" rows="3" placeholder="tulis komentar u y"></textarea>
    <br>
    <button type="submit">Kirim</button>
</form>
@endauth

@guest
<p>Silakan <a href="/login">login</a> untuk memberi komentar</p>
@endguest

@forelse ($recipe->comments as $comment)
    <p>
        <strong>{{ $comment->user->name }}</strong><br>
        {{ $comment->comment }}
    </p>
@endforelse



</body>
</html>
