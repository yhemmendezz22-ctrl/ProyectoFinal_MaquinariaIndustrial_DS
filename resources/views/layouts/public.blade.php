<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('empresa.nombre') . ' | ' . config('empresa.slogan'))</title>
    <meta name="description" content="@yield('description', 'Mantenimiento preventivo y correctivo de maquinaria industrial: diagnóstico de fallas, motores eléctricos, sistemas hidráulicos y neumáticos, lubricación y calibración.')">
    <link rel="icon" type="image/png" href="{{ asset('img/maquinaria-industrial-logo.png') }}">

    {{-- Tipografía (la misma del welcome) --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">

    {{-- Bootstrap 5 + íconos (al migrar a Vite solo se cambia aquí) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Estilos propios (van después de Bootstrap para poder ajustarlo) --}}
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
    @stack('styles')
</head>

{{-- ScrollSpy: resalta en el menú la sección que se está viendo --}}
<body data-bs-spy="scroll"
      data-bs-target="#navbarPublico"
      data-bs-root-margin="0px 0px -40%"
      data-bs-smooth-scroll="true"
      tabindex="0">

    @include('partials.public.topbar')
    @include('partials.public.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.public.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- Cada sección puede agregar su propio JS con @push('scripts') --}}
    @stack('scripts')
</body>
</html>