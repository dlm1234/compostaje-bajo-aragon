<?php
session_start();
include("conexion.php");

// Verificar si se han realizado varios intentos fallidos de inicio de sesión
if (isset($_SESSION['intentos_fallidos']) && $_SESSION['intentos_fallidos'] >= 5) {
    // Verificar si se ha enviado el captcha y si es válido
    $captcha_response = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';

    if (empty($captcha_response)) {
        // Si no se envió el captcha, redirigir de vuelta al formulario con un mensaje de error
        $_SESSION['error'] = "Por favor, completa el captcha.";
        header("Location: index.php");
        exit;
    } else {
        // Verificar la validez del captcha
        $secret_key = "REPLACE_WITH_RECAPTCHA_SECRET"; // Reemplaza "TU_SECRET_KEY" con tu clave secreta de reCAPTCHA
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => $secret_key,
            'response' => $captcha_response
        ];

        $options = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
            ]
        ];

        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        $result_json = json_decode($result, true);

        if (!$result_json['success']) {
            // Si la validación del captcha falla, redirigir de vuelta al formulario con un mensaje de error
            $_SESSION['error'] = "Captcha no válido. Por favor, inténtalo de nuevo.";
            header("Location: index.php");
            exit;
        }
    }
}

// Procesar el inicio de sesión
$usuario = isset($_POST['nombre_usuario']) ? mysqli_real_escape_string($conexion, $_POST['nombre_usuario']) : "";
$contraseña = isset($_POST['clave']) ? mysqli_real_escape_string($conexion, $_POST['clave']) : "";

$consulta = "SELECT * FROM `usuario` WHERE nombre_usuario='$usuario'";
$resultado = mysqli_query($conexion, $consulta);

if ($resultado) {
    $fila = mysqli_fetch_assoc($resultado);
    if ($fila && password_verify($contraseña, $fila['clave'])) {
        $_SESSION['nombre_usuario'] = $usuario;
        $_SESSION['rol_tipo_rol'] = $fila['rol_tipo_rol']; // Se establece el rol del usuario en la sesión

        // Reiniciar el contador de intentos fallidos después de un inicio de sesión exitoso
        unset($_SESSION['intentos_fallidos']);

        // Redireccionar a la página de opciones.php
        header("Location: opciones.php");
        exit(); // Es importante terminar la ejecución del script después de la redirección
    } else {
        // Incrementar el contador de intentos fallidos
        if (isset($_SESSION['intentos_fallidos'])) {
            $_SESSION['intentos_fallidos']++;
        } else {
            $_SESSION['intentos_fallidos'] = 1;
        }
        // Redirigir de vuelta al formulario de inicio de sesión
        header("Location: index.php");
        exit;
    }
} else {
    echo "Error en la consulta: " . mysqli_error($conexion);
}

mysqli_free_result($resultado);
mysqli_close($conexion);
?>
