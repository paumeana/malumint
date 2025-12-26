<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars($_POST['phone']);
    $subject = htmlspecialchars($_POST['subject']);
    $service = htmlspecialchars($_POST['service']);
    $message = htmlspecialchars($_POST['message']);

    $to = "info@malumint.com";
    $headers = "From: " . $email . "\r\n" .
               "Reply-To: " . $email . "\r\n" .
               "Content-Type: text/plain; charset=UTF-8";

    $body = "Nombre: $name\n";
    $body .= "Email: $email\n";
    $body .= "Teléfono: $phone\n"; // Línea agregada para el teléfono
    $body .= "Asunto: $subject\n";
    $body .= "Servicio seleccionado: $service\n";
    $body .= "Mensaje:\n$message\n";

    if (mail($to, $subject, $body, $headers)) {
        echo "OK";
    } else {
        echo "Error al enviar el mensaje.";
    }
}
?>
