<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register</h2>


<form action="/register" method="POST">
    @csrf

    <label>Nama</label><br>
    <input type="text" name="name" value="{{ old('name') }}"><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="{{ old('email') }}"><br><br>

    <label>Password</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Register</button>
</form>

<p>Sudah punya akun? <a href="/login">
<button type="button">Login</button>
</a></p>

</body>
</html>
