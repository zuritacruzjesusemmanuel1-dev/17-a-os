<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Configuración básica del documento -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título de la página de inicio de sesión -->
    <title>Iniciar sesión</title>

    <!-- Conexión con Bootstrap para utilizar sus componentes y estilos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Conexión con los estilos personalizados del proyecto -->
    <link rel="stylesheet" href="estilo.css">

</head>

<body>

    <!-- Contenedor principal del inicio de sesión -->
    <div class="login-card">

        <!-- Título de bienvenida -->
        <h2>B I E N V E N I D O S </h2>

        <!-- Formulario para ingresar a una cuenta existente -->
        <form id="loginForm">

            <!-- Campo para escribir el número de control -->
            <div class="mb-3">
                <label for="control" class="form-label">
                    Número de control
                </label>

                <input type="text"
                    class="form-control"
                    id="control"
                    required>
            </div>

            <!-- Campo para ingresar la contraseña de la cuenta -->
            <div class="mb-3">
                <label for="password" class="form-label">
                    Contraseña
                </label>

                <input type="password"
                    class="form-control"
                    id="password"
                    required>
            </div>

            <!-- Botón que envía los datos para iniciar sesión -->
            <button type="submit"
                class="btn btn-success btn-login">
                Iniciar sesión
            </button>

            <!-- Enlace que dirige al formulario de registro -->
            <div class="text-center mt-3">
                <a href="registro.html">
                    ¿No tienes cuenta? Regístrate
                </a>
            </div>

        </form>

    </div>

    <!-- Conecta el archivo JavaScript que comprueba los datos del usuario -->
    <script src="login.js"></script>

</body>
</html>
