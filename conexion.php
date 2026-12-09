<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Basic document configuration -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Login page title -->
    <title>Login</title>

    <!-- Bootstrap connection -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Project custom styles -->
    <link rel="stylesheet" href="estilo.css">

</head>

<body>

    <!-- Main login container -->
    <div class="login-card">

        <!-- Welcome title -->
        <h2>WELCOME</h2>

        <!-- Form to access an existing account -->
        <form id="loginForm">

            <!-- Control number field -->
            <div class="mb-3">

                <label for="control" class="form-label">
                    Control Number
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="control"
                    placeholder="Enter your control number"
                    required
                >

            </div>

            <!-- Password field -->
            <div class="mb-3">

                <label for="password" class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    class="form-control"
                    id="password"
                    placeholder="Enter your password"
                    required
                >

            </div>

            <!-- Login button -->
            <button type="submit" class="btn btn-primary w-100">
                Log In
            </button>

        </form>

        <!-- Registration link -->
        <p class="mt-3">
            Don't have an account?
            <a href="registro.html">Register here</a>
        </p>

    </div>

    <!-- JavaScript -->
    <script>

        // Get the login form
        const formulario = document.getElementById("loginForm");

        // Execute when the form is submitted
        formulario.addEventListener("submit", function(event) {

            event.preventDefault();

            // Get the entered information
            const control = document.getElementById("control").value.trim();
            const password = document.getElementById("password").value;

            // Get registered users
            const usuarios = JSON.parse(
                localStorage.getItem("usuariosRegistrados") || "[]"
            );

            // Find the user with matching information
            const usuario = usuarios.find(function(user) {
                return user.control === control &&
                       user.password === password;
            });

            // Check if the account exists
            if (usuario) {

                // Save the current user
                localStorage.setItem(
                    "usuarioActual",
                    JSON.stringify(usuario)
                );

                // Go to the bookstore
                window.location.href = "tienda.html";

            } else {

                // Show an error message
                alert("Incorrect control number or password.");

            }

        });

    </script>

</body>
</html>
