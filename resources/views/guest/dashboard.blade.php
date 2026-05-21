<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Guest Dashboard</h2>
<p>Welcome, {{ $user->name }} ({{ $user->role }})</p>
<p>You can browse the menu and place orders here.</p>
<a href="{{ route('logout') }}">Logout</a>

</body>
</html>