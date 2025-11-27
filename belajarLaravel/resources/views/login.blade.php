<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form method="POST" action="/login">
        @csrf
        <h1>Halaman Login</h1>
        <div class="" style="margin-bottom: 20px">
            <input type="text" name="username" placeholder="Masukan Nama Anda" required><br>
            <input type="password" name="password" placeholder="Masukkan Password Anda" required><br>
            <button type="submit">Login</button>
        </div>
    </form>

    <p>Belum punya akun? <a href="/register">Buat Akun</a></p>
</body>
</html>


