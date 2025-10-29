<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Datos de configuración
    $destinatario = "tuemail@electrofix.com";
    $asunto = "Nuevo mensaje desde la web de Electrofix";
    
    // Recoger datos del formulario
    $nombre = htmlspecialchars($_POST['nombre']);
    $email = htmlspecialchars($_POST['email']);
    $mensaje = htmlspecialchars($_POST['mensaje']);
    
    // Construir el cuerpo del mensaje
    $cuerpo = "Has recibido un nuevo mensaje desde tu sitio web:\n\n";
    $cuerpo .= "Nombre: " . $nombre . "\n";
    $cuerpo .= "Email: " . $email . "\n";
    $cuerpo .= "Mensaje:\n" . $mensaje . "\n";
    
    // Cabeceras del email
    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Enviar email
    if (mail($destinatario, $asunto, $cuerpo, $headers)) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "Método no permitido";
}
?>