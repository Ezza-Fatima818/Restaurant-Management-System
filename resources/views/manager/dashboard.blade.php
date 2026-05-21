<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="{{ route('menuitems.list') }}">list</a>
    <a href="{{ route('menuitems.view') }}">form</a>
    <h2>Manager Dashboard</h2>
<p>Welcome, {{ $user->name }} ({{ $user->role }})</p>
<a href="{{ route('logout') }}">Logout</a>

</body>
</html>