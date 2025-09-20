<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body{
            background-image: url('./Img/bg.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            min-height: 100vh;

        }
        .login-container{
            background-color: rgba(255, 255, 255, 0.36);
            padding: 2rem;
            border-radius: 20px; /*redondea contenedor del formulario*/
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            /* width: 35%;*/
        }
        h2{
            color: white;
        }
    </style>
    <title>Centro de atención y Soporte de Informática</title>
</head>
<body>
    <div class="container d-flex flex-column justify-content-center align-items-center min-vh-100">
        <h2 class="mb-4 text-center">
            Centro de atención y Soporte de Informática
        </h2>
        <div class="login-container">
            <h4 class="mb-4 text-center">
                Inicio de sesión
            </h4>
            <form action="validation.php" method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">
                        Usuario
                    </label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Ingrese su usuario" required autofocus>
                    </input>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Ingrese su contraseña" required autofocus>
                    </input>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        Iniciar sesión
                    </button>
                </div>
            </form>
            <hr>
        </div>
    </div>
</body>
</html>