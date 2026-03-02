<?php
// Habilitar visualización de errores para depuración (desactivar en producción)
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 1. CONFIGURACIÓN ---
    // <<<--- ACTUALIZA ESTE EMAIL CON EL CORRECTO ---
    $destinatario = "jeffersondiazlozanoxd@gmail.com"; // Usamos el mismo que en tu JS
    $asunto = "Nuevo mensaje desde la web de Electrofix";

    // --- 2. RECOGER, LIMPIAR Y VALIDAR DATOS ---
    $nombre = isset($_POST['nombre']) ? trim(htmlspecialchars($_POST['nombre'])) : '';
    $email = isset($_POST['email']) ? trim(htmlspecialchars($_POST['email'])) : '';
    $mensaje = isset($_POST['mensaje']) ? trim(htmlspecialchars($_POST['mensaje'])) : '';

    $errores = [];

    // Validación básica
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no es válido.";
    }
    if (empty($mensaje)) {
        $errores[] = "El mensaje es obligatorio.";
    }

    // Si hay errores, los devolvemos
    if (!empty($errores)) {
        // Devolvemos los errores como JSON para que el JS los pueda leer
        echo json_encode(["status" => "error", "messages" => $errores]);
        exit;
    }

    // --- 3. CONSTRUIR EL CUERPO DEL MENSAJE ---
    $cuerpo = "Has recibido un nuevo mensaje desde tu sitio web:\n\n";
    $cuerpo .= "Nombre: " . $nombre . "\n";
    $cuerpo .= "Email: " . $email . "\n";
    $cuerpo .= "Mensaje:\n" . $mensaje . "\n";

    // --- 4. CABECERAS DEL EMAIL ---
    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    // Es buena práctica añadir siempre un Content-Type
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // --- 5. ENVIAR EMAIL ---
    if (mail($destinatario, $asunto, $cuerpo, $headers)) {
        // Éxito: Devolvemos un JSON de éxito
        echo json_encode(["status" => "success", "message" => "¡Mensaje enviado correctamente!"]);
    } else {
        // Error: Devolvemos un JSON de error
        // En un entorno real, loguearías este error: error_log("Error al enviar mail desde contact.php");
        echo json_encode(["status" => "error", "messages" => ["Hubo un problema al enviar el mensaje. Inténtalo de nuevo más tarde."]]);
    }

} else {
    // Si no es una petición POST, mostrar un error 405
    http_response_code(405);
    echo json_encode(["status" => "error", "messages" => ["Método no permitido"]]);
}
?>