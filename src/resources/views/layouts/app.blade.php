<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Bienvenido a Proyecto API Catálogo')</title>

    <!-- Estilos CSS (por ejemplo, Bootstrap) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Favicon (si tienes) -->
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    
    <!-- Estilos personalizados -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Cabecera (Header) -->
    <header class="bg-primary text-white py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <h1><a href
            ="{{ url('/') }}" class="text-white text-decoration-none">Proyecto API Catálogo</a></h1>
            <nav>
                <ul class="nav">
                    <li class="nav-item"><a href="{{ route('products.index') }}" class="nav-link text-white">Productos</a></li>
                        <li class="nav-item"><a href="/docs" target="_blank" class="nav-link text-white">Documentación API</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Cuerpo de la página (Content) -->
    <main class="py-5 hv-100">
        @yield('content')
    </main>

    <!-- Pie de página (Footer) -->
    <footer class="bg-dark text-white py-3">
        <div class="container text-center">
            <p>&copy; {{ date('Y') }} Proyecto API Catálogo. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Scripts JS (por ejemplo, Bootstrap JS) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personalizados -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
