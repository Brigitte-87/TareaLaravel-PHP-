<!doctype html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        @yield('titulo', 'Gestión de empleados')
    </title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

    <!-- Encabezado -->
    <nav class="navbar navbar-dark bg-dark">

        <div class="container">

            <a
                class="navbar-brand"
                href="{{ route('empleados.index') }}"
            >
                Gestión de empleados
            </a>

        </div>

    </nav>

    <!-- Contenido principal -->
    <main class="container py-4">

        <!-- Mensajes correctos -->
        @if(session('success'))

            <div
                class="alert alert-success alert-dismissible fade show"
                role="alert"
            >

                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Cerrar"
                ></button>

            </div>

        @endif


        <!-- Mensajes de error del sistema -->
        @if(session('error'))

            <div
                class="alert alert-danger alert-dismissible fade show"
                role="alert"
            >

                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Cerrar"
                ></button>

            </div>

        @endif


        <!-- Errores de validación -->
        @if($errors->any())

            <div
                class="alert alert-danger alert-dismissible fade show"
                role="alert"
            >

                Los datos ingresados no son válidos.
                Revisa los campos marcados.

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Cerrar"
                ></button>

            </div>

        @endif


        @yield('contenido')

    </main>


    <!-- Pie de página -->
    <footer
        class="bg-dark text-white text-center py-3 mt-5"
    >

        <div class="container">
            Sistema de gestión de empleados
        </div>

    </footer>


    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    ></script>

</body>

</html>