<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('empresa.nombre') . ' | ' . config('empresa.slogan'))</title>
    <meta name="description" content="@yield('description', 'Mantenimiento preventivo y correctivo de maquinaria industrial: diagnóstico de fallas, motores eléctricos, sistemas hidráulicos y neumáticos, lubricación y calibración.')">
    <link rel="icon" type="image/png" href="{{ asset('img/maquinaria-industrial-logo.png') }}">

    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet">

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

   <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    {{-- Cada sección puede agregar su propio JS con @push('scripts') --}}
    @stack('scripts')
</body>
</html>