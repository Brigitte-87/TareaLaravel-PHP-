@extends('layouts.app')

@section('titulo', 'Modificar empleado')

@section('contenido')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header bg-dark text-white">

                <h5 class="mb-0">
                    Modificar empleado
                </h5>

            </div>

            <div class="card-body">

                <form
                    action="{{ route('empleados.update', $empleado) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <!-- Código -->
                        <div class="col-md-4">

                            <label
                                for="codigo"
                                class="form-label"
                            >
                                Código
                            </label>

                            <input
                                type="text"
                                name="codigo"
                                id="codigo"
                                class="form-control @error('codigo') is-invalid @enderror"
                                value="{{ old('codigo', $empleado->codigo) }}"
                                maxlength="20"
                                required
                            >

                            @error('codigo')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Nombres -->
                        <div class="col-md-4">

                            <label
                                for="nombres"
                                class="form-label"
                            >
                                Nombres
                            </label>

                            <input
                                type="text"
                                name="nombres"
                                id="nombres"
                                class="form-control @error('nombres') is-invalid @enderror"
                                value="{{ old('nombres', $empleado->nombres) }}"
                                maxlength="60"
                                required
                            >

                            @error('nombres')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Apellidos -->
                        <div class="col-md-4">

                            <label
                                for="apellidos"
                                class="form-label"
                            >
                                Apellidos
                            </label>

                            <input
                                type="text"
                                name="apellidos"
                                id="apellidos"
                                class="form-control @error('apellidos') is-invalid @enderror"
                                value="{{ old('apellidos', $empleado->apellidos) }}"
                                maxlength="60"
                                required
                            >

                            @error('apellidos')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Dirección -->
                        <div class="col-md-6">

                            <label
                                for="direccion"
                                class="form-label"
                            >
                                Dirección
                            </label>

                            <input
                                type="text"
                                name="direccion"
                                id="direccion"
                                class="form-control @error('direccion') is-invalid @enderror"
                                value="{{ old('direccion', $empleado->direccion) }}"
                                maxlength="100"
                                required
                            >

                            @error('direccion')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Teléfono -->
                        <div class="col-md-6">

                            <label
                                for="telefono"
                                class="form-label"
                            >
                                Teléfono
                            </label>

                            <input
                                type="text"
                                name="telefono"
                                id="telefono"
                                class="form-control @error('telefono') is-invalid @enderror"
                                value="{{ old('telefono', $empleado->telefono) }}"
                                maxlength="12"
                                inputmode="numeric"
                                pattern="[0-9]{8,12}"
                                required
                            >

                            @error('telefono')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Fecha de nacimiento -->
                        <div class="col-md-6">

                            <label
                                for="fecha_nacimiento"
                                class="form-label"
                            >
                                Fecha de nacimiento
                            </label>

                            <input
                                type="date"
                                name="fecha_nacimiento"
                                id="fecha_nacimiento"
                                class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                                value="{{ old('fecha_nacimiento', $empleado->fecha_nacimiento) }}"
                                max="{{ now()->toDateString() }}"
                                required
                            >

                            @error('fecha_nacimiento')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Puesto -->
                        <div class="col-md-6">

                            <label
                                for="id_puesto"
                                class="form-label"
                            >
                                Puesto
                            </label>

                            <select
                                name="id_puesto"
                                id="id_puesto"
                                class="form-select @error('id_puesto') is-invalid @enderror"
                                required
                            >

                                <option value="">
                                    Seleccione un puesto
                                </option>

                                @foreach($puestos as $puesto)

                                    <option
                                        value="{{ $puesto->id }}"
                                        {{ old('id_puesto', $empleado->id_puesto) == $puesto->id ? 'selected' : '' }}
                                    >
                                        {{ $puesto->puesto }}
                                    </option>

                                @endforeach

                            </select>

                            @error('id_puesto')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    <div class="mt-4">

                        <button
                            type="submit"
                            class="btn btn-warning"
                        >
                            Modificar
                        </button>

                        <a
                            href="{{ route('empleados.index') }}"
                            class="btn btn-secondary"
                        >
                            Cancelar
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection