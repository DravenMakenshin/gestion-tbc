@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Alumnos
</h1>

<form method="GET" action="/alumnos" class="mb-4">

    <div class="row">

        <div class="col-md-4">

            <input
                type="text"
                name="buscar"
                class="form-control"
                placeholder="Buscar alumno">

        </div>

        <div class="col-md-2">

            <button class="btn btn-primary">
                Buscar
            </button>

        </div>

    </div>

</form>

<div class="card">

    <div class="card-body">

        <table class="table table-hover">

            <thead>

                <tr>
                    <th>Matrícula</th>
                    <th>Nombre</th>
                    <th>Centro</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>

                @foreach($alumnos as $alumno)

                    <tr>

                        <td>
                            {{ $alumno->matricula }}
                        </td>

                        <td>
                            {{ $alumno->nombre }}
                            {{ $alumno->paterno }}
                            {{ $alumno->materno }}
                        </td>

                        <td>
                            {{ $alumno->centro?->telebachillerato }}
                        </td>

                        <td>

                            <a
                                href="/alumnos/{{ $alumno->id }}"
                                class="btn btn-info btn-sm">

                                Ver

                            </a>

                            <a
                                href="/alumnos/{{ $alumno->id }}/edit"
                                class="btn btn-warning btn-sm">

                                Editar

                            </a>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

        {{ $alumnos->links() }}

    </div>

</div>

@endsection