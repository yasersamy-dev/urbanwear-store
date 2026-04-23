<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UrbanWear</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('css/layouts.css')}}">

    <style>
        body {
    background: linear-gradient(135deg, #1e1e2f, #2c3e50);
    color: #fff;
}

.card {
    background: #fff;
    color: #000;
}

input {
    height: 45px;
    border-radius: 10px !important;
}

button {
    height: 45px;
}

    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg sticky-top main-navbar py-3">
    <div class="container">

        
        <a class="navbar-brand fw-bold fs-4" href="{{route('home.index')}}">
            UrbanWear
        </a>

        <!-- Menu -->
        <div class="mx-auto">
            <ul class="navbar-nav gap-4">
                <li class="nav-item"><a class="nav-link" href="{{route('home.index')}}">Home</a></li>
            </ul>
        </div>

        </div>
    </div>
</nav>

<main class="flex-grow-1">
    @yield('content')
</main>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>