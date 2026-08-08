@extends('layouts.app')

@section('titulo', 'Empleados')

@section('contenido')

    <!-- Encabezado -->
    <div class="row align-items-center mb-4">

        <div class="col-md-8">
            <h1 class="mb-0">
                Administración de empleados
            </h1>
        </div>

        <div class="col-md-4 text-md-end mt-3 mt-md-0">

            <a
                href="{{ route('empleados.create') }}"
                class="btn btn-primary"
            >
                Agregar empleado
            </a>

        </div>

    </div>


    <!-- Tarjeta principal -->
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">
                Empleados registrados
            </h5>

        </div>

        <div class="card-body">

            <!-- Buscador -->
            <form
                action="{{ route('empleados.index') }}"
                method="GET"
                class="row g-2 mb-4"
            >

                <div class="col-md-8">

                    <label
                        for="buscar"
                        class="form-label"
                    >
                        Buscar empleado
                    </label>

                    <input
                        type="text"
                        name="buscar"
                        id="buscar"
                        class="form-control"
                        placeholder="Código, nombres, apellidos o puesto"
                        value="{{ $buscar }}"
                    >

                </div>

                <div class="col-md-4 d-flex align-items-end">

                    <button
                        type="submit"
                        class="btn btn-primary me-2"
                    >
                        Buscar
                    </button>

                    <a
                        href="{{ route('empleados.index') }}"
                        class="btn btn-secondary"
                    >
                        Limpiar
                    </a>

                </div>

            </form>


            <!-- Tabla -->
            <div class="table-responsive">

                <table class="table table-striped table-bordered align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Código</th>
                            <th>Nombres</th>
                            <th>Apellidos</th>
                            <th>Teléfono</th>
                            <th>Fecha de nacimiento</th>
                            <th>Puesto</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($empleados as $empleado)

                            <tr>

                                <td>
                                    {{ $empleado->id }}
                                </td>

                                <td>
                                    {{ $empleado->codigo }}
                                </td>

                                <td>
                                    {{ $empleado->nombres }}
                                </td>

                                <td>
                                    {{ $empleado->apellidos }}
                                </td>

                                <td>
                                    {{ $empleado->telefono ?? '-' }}
                                </td>

                                <td>
                                    {{ $empleado->fecha_nacimiento }}
                                </td>

                                <td>
                                    {{ $empleado->puesto->puesto }}
                                </td>

                                <td class="text-nowrap">

                                    <!-- Ver detalle -->
                                    <a
                                        href="{{ route('empleados.show', $empleado) }}"
                                        class="btn btn-info btn-sm"
                                    >
                                        Ver
                                    </a>

                                    <!-- Editar -->
                                    <a
                                        href="{{ route('empleados.edit', $empleado) }}"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Editar
                                    </a>

                                    <!-- Eliminar -->
                                    <form
                                        action="{{ route('empleados.destroy', $empleado) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('¿Está seguro de eliminar este empleado?');"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                        >
                                            Eliminar
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="8"
                                    class="text-center"
                                >
                                    No se encontraron empleados.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- Información de paginación -->
            <div
                class="d-flex flex-column flex-md-row
                       justify-content-between
                       align-items-md-center mt-3"
            >

                <div class="mb-3 mb-md-0">

                    <strong>
                        Página {{ $empleados->currentPage() }}
                        de {{ $empleados->lastPage() }}
                    </strong>

                    <div class="text-muted">

                        Total de registros:
                        {{ $empleados->total() }}

                        <br>

                        Registros mostrados:
                        {{ $empleados->count() }}

                    </div>

                </div>


                <!-- Enlaces de paginación -->
                <div>

                    {{ $empleados->links() }}

                </div>

            </div>

        </div>

    </div>

@endsection