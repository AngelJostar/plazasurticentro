<!-- resources/views/layouts/base.blade.php -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Título por defecto')</title>
    <meta name="description" content="@yield('meta_description', 'Plaza surticentro es un centro mayorista de productos de importación.')">

    <!-- Etiquetas Open Graph para Facebook -->
    <meta property="og:title" content="@yield('title', 'Título por defecto')">
    <meta property="og:description" content="@yield('meta_description', 'Plaza surticentro es un centro mayorista de productos de importación.')">
    <meta property="og:image" content="@yield('og_image', asset('img/banners/PORTADA-SURTICENTRO.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_ES">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cardo:ital,wght@0,400;0,700;1,400&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <!-- Pantalla de carga -->
    <div id="loader">
        <div class="spinner-container">
            <img src="{{ asset('img/Logo_plaza_surticentro.svg') }}" alt="Logo Plaza Surticentro" class="logo-loader">
            <div class="spinner"></div>
        </div>
    </div>

    @include('layouts.includes.header')
    @yield('content')
    @include('layouts.includes.footer')

    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('loader');
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
            }, 500); // Tiempo para que se vea la transición
        });
    </script>
    @stack('scripts')
</body>

</html>
