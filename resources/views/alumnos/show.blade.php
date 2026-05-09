@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Detalle Alumno
</h1>

<div class="card">

    <div class="card-body">

        <h3>
            {{ $alumno->nombre }}
            {{ $alumno->paterno }}
            {{ $alumno->materno }}
        </h3>

        <hr>

        <p>
            <strong>Matrícula:</strong>
            {{ $alumno->matricula }}
        </p>

        <p>
            <strong>Centro:</strong>
            {{ $alumno->centro?->telebachillerato }}
        </p>

        <p>
            <strong>Estatus:</strong>
            {{ $alumno->estatus }}
        </p>

        <p>
            <strong>Género:</strong>
            {{ $alumno->genero }}
        </p>

        <p>
            <strong>Generación:</strong>
            {{ $alumno->generacion }}
        </p>

        <a href="/alumnos" class="btn btn-secondary">
            Regresar
        </a>

    </div>

</div>

@endsection