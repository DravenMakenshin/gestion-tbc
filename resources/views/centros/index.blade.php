@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Centros TBC
</h1>

<form method="GET" action="/centros" class="mb-4">

    <div class="row">

        <div class="col-md-4">
            <input
                type="text"
                name="buscar"
                class="form-control"
                placeholder="Buscar centro o municipio">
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
                    <th>Clave</th>
                    <th>Centro</th>
                    <th>Municipio</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @foreach($centros as $centro)

                    <tr>

                        <td>
                            {{ $centro->clave }}
                        </td>

                        <td>
                            {{ $centro->telebachillerato }}
                        </td>

                        <td>
                            {{ $centro->municipio }}
                        </td>

                        <td>

                            <a
                                href="/centros/{{ $centro->id }}"
                                class="btn btn-info btn-sm">

                                Ver detalle

                            </a>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

        {{ $centros->links() }}

    </div>

</div>

@endsection