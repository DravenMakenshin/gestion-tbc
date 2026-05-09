@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Captura de Calificaciones
</h1>

<div class="card">

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">

                <label>
                    Alumno
                </label>

                <select id="alumno_id" class="form-control">

                    <option value="">
                        Seleccionar alumno
                    </option>

                    @foreach($alumnos as $alumno)

                        <option value="{{ $alumno->id }}">

                            {{ $alumno->matricula }}
                            -
                            {{ $alumno->nombre }}
                            {{ $alumno->paterno }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6 mb-3">

                <label>
                    Materia
                </label>

                <select id="materia_id" class="form-control">

                    <option value="">
                        Seleccionar materia
                    </option>

                    @foreach($materias as $materia)

                        <option value="{{ $materia->id }}">

                            {{ $materia->nombre }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>

        <div class="row">

            <div class="col-md-4 mb-3">

                <label>
                    Parcial 1
                </label>

                <input
                    type="number"
                    step="0.1"
                    min="0"
                    max="10"
                    id="parcial_1"
                    class="form-control">

            </div>

            <div class="col-md-4 mb-3">

                <label>
                    Parcial 2
                </label>

                <input
                    type="number"
                    step="0.1"
                    min="0"
                    max="10"
                    id="parcial_2"
                    class="form-control">

            </div>

            <div class="col-md-4 mb-3">

                <label>
                    Parcial 3
                </label>

                <input
                    type="number"
                    step="0.1"
                    min="0"
                    max="10"
                    id="parcial_3"
                    class="form-control">

            </div>

        </div>

        <div class="mb-3">

            <h3>
                Promedio:
                <span id="promedio">
                    0
                </span>
            </h3>

        </div>

        <button
            class="btn btn-success"
            onclick="guardarCalificacion()">

            Guardar Calificación

        </button>

        <div
            id="mensaje"
            class="mt-3">
        </div>

    </div>

</div>

<script>

function calcularPromedio()
{
    let p1 = parseFloat(document.getElementById('parcial_1').value) || 0;
    let p2 = parseFloat(document.getElementById('parcial_2').value) || 0;
    let p3 = parseFloat(document.getElementById('parcial_3').value) || 0;

    let promedio = ((p1 + p2 + p3) / 3).toFixed(2);

    document.getElementById('promedio').innerText = promedio;
}

document.getElementById('parcial_1')
    .addEventListener('input', calcularPromedio);

document.getElementById('parcial_2')
    .addEventListener('input', calcularPromedio);

document.getElementById('parcial_3')
    .addEventListener('input', calcularPromedio);

function guardarCalificacion()
{
    fetch('/calificaciones', {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',

            'Accept': 'application/json',

            'X-CSRF-TOKEN': '{{ csrf_token() }}'

        },

        body: JSON.stringify({

            alumno_id:
                document.getElementById('alumno_id').value,

            materia_id:
                document.getElementById('materia_id').value,

            parcial_1:
                document.getElementById('parcial_1').value,

            parcial_2:
                document.getElementById('parcial_2').value,

            parcial_3:
                document.getElementById('parcial_3').value,

        })

    })

    .then(async response => {

        if (!response.ok) {

            let errorText = await response.text();

            throw errorText;
        }

        return response.json();

    })

    .then(data => {

        document.getElementById('mensaje').innerHTML = `

            <div class="alert alert-success">

                ${data.message}

            </div>

        `;

    })

    .catch(error => {

        document.getElementById('mensaje').innerHTML = `

            <div class="alert alert-danger">

                ${error}

            </div>

        `;

        console.error(error);

    });
}

</script>

@endsection