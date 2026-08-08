@extends('layouts.app')

@section('titulo', 'Detalle del empleado')

@section('contenido')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header bg-dark text-white">

                <h5 class="mb-0">
                    Detalle del empleado
                </h5>

            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>ID</th>
                        <td>{{ $empleado->id }}</td>
                    </tr>

                    <tr>
                        <th>Código</th>
                        <td>{{ $empleado->codigo }}</td>
                    </tr>

                    <tr>
                        <th>Nombres</th>
                        <td>{{ $empleado->nombres }}</td>
                    </tr>

                    <tr>
                        <th>Apellidos</th>
                        <td>{{ $empleado->apellidos }}</td>
                    </tr>

                    <tr>
                        <th>Dirección</th>
                        <td>{{ $empleado->direccion ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Teléfono</th>
                        <td>{{ $empleado->telefono ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Fecha de nacimiento</th>
                        <td>{{ $empleado->fecha_nacimiento }}</td>
                    </tr>

                    <tr>
                        <th>Puesto</th>
                        <td>{{ $empleado->puesto->puesto }}</td>
                    </tr>

                    <tr>
                        <th>Fecha de creación</th>
                        <td>{{ $empleado->created_at }}</td>
                    </tr>

                    <tr>
                        <th>Última modificación</th>
                        <td>{{ $empleado->updated_at }}</td>
                    </tr>

                </table>

                <a
                    href="{{ route('empleados.edit', $empleado) }}"
                    class="btn btn-warning"
                >
                    Editar
                </a>

                <a
                    href="{{ route('empleados.index') }}"
                    class="btn btn-secondary"
                >
                    Regresar
                </a>

            </div>

        </div>

    </div>

</div>

@endsection