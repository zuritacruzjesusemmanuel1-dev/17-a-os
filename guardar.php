<!DOCTYPE html>
<html lang="en">
<head>
    <!-- esta es la Configuración del documento HTML -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- este es el Título de la página de registro -->
    <title>User registration</title>

    <!--  esta es una Conexión con Bootstrap para utilizar sus estilos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- esta es la Conexión con la hoja de estilos personalizada -->
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <!--este es el Contenedor principal del formulario de registro -->
    <div class="login-card">

        <h2>Create account</h2>

        <!-- este es un Formulario donde el alumno ingresa sus datos -->
        <form id="registroForm">

            <!-- Campo para ingresar el nombre completo -->
            <div class="mb-3">
                <label for="nombre" class="form-label">
                    Full name
                </label>
                <input type="text"
                    class="form-control"
                    id="nombre"
                    required>
            </div>

            <!--este es un Campo para ingresar el número de control del alumno -->
            <div class="mb-3">
                <label for="control" class="form-label">
                    Control number
                </label>
                <input type="text"
                    class="form-control"
                    id="control"
                    required>
            </div>

            <!--  la Lista para seleccionar el semestre que cursa el alumno -->
            <div class="mb-3">
                <label for="semestre" class="form-label">
                    Semester
                </label>
                <select class="form-control"
                    id="semestre"
                    required>
                    <option value="">Select your semester</option>
                    <option value="1">1st</option>
                    <option value="2">2nd</option>
                    <option value="3">3rd</option>
                    <option value="4">4th</option>
                    <option value="5">5th</option>
                    <option value="6">6th</option>
                </select>
            </div>

            <!-- otro Campo para escribir la especialidad del alumno -->
            <div class="mb-3">
                <label for="especialidad" class="form-label">
                    Major
                </label>
                <input type="text"
                    class="form-control"
                    id="especialidad"
                    required>
            </div>

            <!-- esta es la Lista para seleccionar el turno escolar -->
            <div class="mb-3">
                <label for="turno" class="form-label">
                    Shift
                </label>
                <select class="form-control"
                    id="turno"
                    required>
                    <option value="">Select your shift</option>
                    <option value="Matutino">Morning</option>
                    <option value="Vespertino">Afternoon</option>
                </select>
            </div>

            <!--un Campo para crear una contraseña de mínimo 8 caracteres -->
            <div class="mb-3">
                <label for="password" class="form-label">
                    Password
                </label>

                <input type="password"
                    class="form-control"
                    id="password"
                    minlength="8"
                    required>
            </div>

            <!--el Campo para confirmar que la contraseña sea correcta -->
            <div class="mb-3">
                <label for="confirmar" class="form-label">
                    Confirm password
                </label>

                <input type="password"
                    class="form-control"
                    id="confirmar"
                    minlength="8"
                    required>
            </div>

            <!-- Botón que envía los datos para crear la cuenta -->
            <button type="submit"
                class="btn btn-success btn-login">
                Sign up
            </button>

            <!-- Enlace para regresar al inicio de sesión -->
            <div class="text-center mt-3">
                <a href="login.html">
                    Already have an account? Log in
                </a>
            </div>

        </form>
    </div>

    <!-- Conecta el archivo JavaScript que procesa el registro -->
    <script src="registro.js"></script>

</body>
</html>
