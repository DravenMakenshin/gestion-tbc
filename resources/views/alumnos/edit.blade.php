@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Editar Alumno
</h1>

<div class="card">

    <div class="card-body">

        <form method="POST" action="/alumnos/{{ $alumno->id }}">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>
                    Nombre
                </label>

                <input
                    type="text"
                    name="nombre"
                    class="form-control"
                    value="{{ $alumno->nombre }}">

            </div>

            <div class="mb-3">

                <label>
                    Paterno
                </label>

                <input
                    type="text"
                    name="paterno"
                    class="form-control"
                    value="{{ $alumno->paterno }}">

            </div>

            <div class="mb-3">

                <label>
                    Materno
                </label>

                <input
                    type="text"
                    name="materno"
                    class="form-control"
                    value="{{ $alumno->materno }}">

            </div>

            <div class="mb-3">

                <label>
                    Estatus
                </label>

                <input
                    type="text"
                    name="estatus"
                    class="form-control"
                    value="{{ $alumno->estatus }}">

            </div>

            <div class="mb-3">

                <label>
                    Género
                </label>

                <input
                    type="text"
                    name="genero"
                    class="form-control"
                    value="{{ $alumno->genero }}">

            </div>

            <button class="btn btn-success">
                Guardar
            </button>

            <a href="/alumnos" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>

</div>

@endsection