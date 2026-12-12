<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Nicanor_Bataluna')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { padding-bottom: 70px; }</style>
</head>
<body class="bg-light">
    @php $count = array_sum(session('cart', [])); @endphp

    <nav class="navbar bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('products.index') }}">Nicanor_Bataluna</a>
            <a href="{{ route('cart.index') }}" class="btn btn-success btn-sm">
                Cart <span class="badge bg-light text-dark">{{ $count }}</span>
            </a>
        </div>
    </nav>

    <main class="container py-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>

    <nav class="navbar bg-white border-top fixed-bottom">
        <div class="container d-flex justify-content-around">
            <a href="{{ route('products.index') }}" class="text-decoration-none">Shop</a>
            <a href="{{ route('products.create') }}" class="text-decoration-none">Add</a>
            <a href="{{ route('cart.index') }}" class="text-decoration-none">Cart ({{ $count }})</a>
        </div>
    </nav>
</body>
</html>