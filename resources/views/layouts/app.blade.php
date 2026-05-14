<!DOCTYPE html>
<html>
<head>
    <title>My App</title>
</head>
<body>

<nav>
    <a href="{{ route('dashboard') }}">Dashboard</a> |
    <a href="{{ route('products.index') }}">Products</a> |
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</nav>

<hr>

@yield('content')

</body>
</html>
