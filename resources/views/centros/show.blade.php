@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Detalle del Centro
</h1>

<div class="card">

    <div class="card-body">

        <h3>
            {{ $centro->telebachillerato }}
        </h3>

        <hr>

        <p>
            <strong>Clave:</strong>
            {{ $centro->clave }}
        </p>

        <p>
            <strong>Clave Centro Trabajo:</strong>
            {{ $centro->clave_centro_trabajo }}
        </p>

        <p>
            <strong>Municipio:</strong>
            {{ $centro->municipio }}
        </p>

        <p>
            <strong>Encargado:</strong>
            {{ $centro->encargado }}
        </p>

        <p>
            <strong>Correo:</strong>
            {{ $centro->correo_encargado }}
        </p>

        <a href="/centros" class="btn btn-secondary">
            Regresar
        </a>

    </div>

</div>

@endsection