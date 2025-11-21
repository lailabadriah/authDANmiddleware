<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
</head>
<body>

<h2>Login Admin</h2>

<form method="POST" action="{{ route('admin.login') }}">
    @csrf

    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Password:</label>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

@if(session('error'))
    <p style="color:red;">{{ session('error') }}</p>
@endif

</body>
</html>
