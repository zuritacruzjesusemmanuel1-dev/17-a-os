<!DOCTYPE html>
<html lang="en">
<head>
    <!-- HTML document configuration -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Registration page title -->
    <title>User Registration</title>

    <!-- Bootstrap connection -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Custom stylesheet connection -->
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <!-- Main registration form container -->
    <div class="login-card">

        <h2>Create Account</h2>

        <!-- Form where students enter their information -->
        <form id="registroForm">

            <!-- Field to enter the full name -->
            <div class="mb-3">
                <label for="nombre" class="form-label">
                    Full Name
                </label>
                <input type="text"
                    class="form-control"
                    id="nombre"
                    required>
            </div>

            <!-- Field to enter the student's control number -->
            <div class="mb-3">
                <label for="control" class="form-label">
                    Control Number
                </label>
                <input type="text"
                    class="form-control"
                    id="control"
                    required>
            </div>

            <!-- List to select the student's semester -->
            <div class="mb-3">
                <label for="semestre" class="form-label">
                    Semester
                </label>
                <select class="form-control"
                    id="semestre"
                    required>
                    <option value="">Select your semester</option>
                    <option value="1">1st Semester</option>
                    <option value="2">2nd Semester</option>
                    <option value="3">3rd Semester</option>
                    <option value="4">4th Semester</option>
                    <option value="5">5th Semester</option>
                    <option value="6">6th Semester</option>
                </select>
            </div>

            <!-- Field to enter the student's specialty -->
            <div class="mb-3">
                <label for="especialidad" class="form-label">
                    Specialty
                </label>
                <input type="text"
                    class="form-control"
                    id="especialidad"
                    required>
            </div>

            <!-- List to select the school shift -->
            <div class="mb-3">
                <label for="turno" class="form-label">
                    School Shift
                </label>
                <select class="form-control"
                    id="turno"
                    required>
                    <option value="">Select your school shift</option>
                    <option value="Matutino">Morning</option>
                    <option value="Vespertino">Afternoon</option>
                </select>
            </div>

            <!-- Field to create a password with at least 8 characters -->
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

            <!-- Field to confirm the password -->
            <div class="mb-3">
                <label for="confirmar" class="form-label">
                    Confirm Password
                </label>

                <input type="password"
                    class="form-control"
                    id="confirmar"
                    minlength="8"
                    required>
            </div>

            <!-- Button to submit the registration information -->
            <button type="submit"
                class="btn btn-success btn-login">
                Register
            </button>

            <!-- Link to return to the login page -->
            <div class="text-center mt-3">
                <a href="login.html">
                    Already have an account? Log in
                </a>
            </div>

        </form>
    </div>

    <!-- Connects the JavaScript file that processes registration -->
    <script src="registro.js"></script>

</body>
</html>
