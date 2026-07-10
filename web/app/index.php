<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #b99274;
        }

        header {
            background-color: #b45924;
            color: #fff;
            padding: 1em;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 0;
        }

        #logocomarca,
        #logocompost {
            width: 30%;
            max-width: 100%;
        }

        form {
            color: #402606;
            max-width: 70%;
            margin: 20px auto 20px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #f2d6b3;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            background-color: #f7ebdf;
            border-radius: 7px;
            box-sizing: border-box;
        }

        button {
            background-color: transparent;
            color: #402606;
            padding: 10px 15px;
            border: 2px solid #fff;
            border-radius: 4px;
            cursor: pointer;
            margin: 20px auto 0;
            display: block;
        }

        button:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .g-recaptcha {
            margin-bottom: 16px;
        }

        .register-link {
            text-align: center;
            margin-top: 10px;
            color: #5c3c22;
            text-decoration: none;
        }

        .register-link a:hover {
            color: #b99274;
        }

        h1 {
            text-align: center;
            color: #402606;
            margin: 0;
        }
    </style>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <header>
        <img src="imagenes/logo.png" alt="logo comarca bajo aragon " id="logocomarca">
        <img src="imagenes/logo-compost.png" alt="logo presume de compost" id="logocompost">
    </header>

    <form method="post" action="validar.php">
        <h1>Inicio de Sesión</h1>
        <label for="username">NOMBRE</label>
        <input type="text" id="username" name="nombre_usuario" placeholder="Introduce tu nombre de usuario" required>

        <label for="password">CONTRASEÑA</label>
        <input type="password" id="password" name="clave" placeholder="Introduce tu contraseña" required>
        
        <?php
        session_start();
        if (isset($_SESSION['intentos_fallidos']) && $_SESSION['intentos_fallidos'] >= 5) {
            echo '<div class="g-recaptcha" data-sitekey="REPLACE_WITH_RECAPTCHA_SITE_KEY"></div>';
        }
        ?>
        <button type="submit">Iniciar Sesión</button>
    </form>

</body>

</html>
