@extends('layouts.app')

@section('content')

<h1 class="mb-4 text-center">
    Sistema Gestión TBC
</h1>

<div class="row">

    <div class="col-md-4 mb-4">
        <a href="/centros" class="text-decoration-none">

            <div class="card menu-card">

                <img
                    src="{{ asset('img/centros.png') }}"
                    class="card-img-top menu-img"
                    alt="Centros">

                <div class="card-body text-center">
                    <h3>Centros</h3>
                </div>

            </div>

        </a>
    </div>

    <div class="col-md-4 mb-4">
        <a href="/alumnos" class="text-decoration-none">

            <div class="card menu-card">

                <img
                    src="{{ asset('img/alumnos.png') }}"
                    class="card-img-top menu-img"
                    alt="Alumnos">

                <div class="card-body text-center">
                    <h3>Alumnos</h3>
                </div>

            </div>

        </a>
    </div>

    <div class="col-md-4 mb-4">
        <a href="/calificaciones" class="text-decoration-none">

            <div class="card menu-card">

                <img
                    src="{{ asset('img/calificaciones.png') }}"
                    class="card-img-top menu-img"
                    alt="Calificaciones">

                <div class="card-body text-center">
                    <h3>Calificaciones</h3>
                </div>

            </div>

        </a>
    </div>

</div>

@endsection