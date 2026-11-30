@extends('layouts.public')

@section('content')

    {{-- Y --}}
    @include('landing.hero')
    @include('landing.accesos')

    {{-- JP --}}
    @includeIf('landing.servicios')
    @includeIf('landing.paquetes')

    {{-- K --}}
    @includeIf('landing.galeria')

    {{-- K --}}
    @includeIf('landing.experiencia')

    {{-- JP --}}
    @includeIf('landing.testimonios')
    @includeIf('landing.contacto')
    @include('landing.servicios')
    @include('landing.paquetes')
    @include('landing.experiencia')

@endsection