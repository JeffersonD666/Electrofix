<?php
// Desactivar muestra de errores en producción
ini_set('display_errors', 0);
error_reporting(0);

// Permitir CORS para desarrollo local
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

// Solo responder a POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["status" => "error", "messages" => ["Método no permitido"]]);
    exit;
}

try {
    // Obtener datos (probando diferentes métodos)
    $input = file_get_contents('php://input');
    $post_data = $_POST;
    
    error_log("POST data: " . print_r($post_data, true));
    error_log("Input raw: " . $input);
    
    $nombre = isset($post_data['nombre']) ? trim($post_data['nombre']) : '';
    $email = isset($post_data['email']) ? trim($post_data['email']) : '';
    $mensaje = isset($post_data['mensaje']) ? trim($post_data['mensaje']) : '';
    
    // Validar
    $errores = [];
    if (empty($nombre)) $errores[] = "El nombre es obligatorio";
    if (empty($email)) $errores[] = "El email es obligatorio";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido";
    if (empty($mensaje)) $errores[] = "El mensaje es obligatorio";
    
    if (!empty($errores)) {
        echo json_encode(["status" => "error", "messages" => $errores]);
        exit;
    }
    
    // Configurar email
    $destinatario = "jeffersondiazlozanoxd@gmail.com";
    $asunto = "Contacto Electrofix - $nombre";
    
    $cuerpo = "Nombre: $nombre\n";
    $cuerpo .= "Email: $email\n";
    $cuerpo .= "Mensaje:\n$mensaje\n";
    
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Intentar enviar
    if (mail($destinatario, $asunto, $cuerpo, $headers)) {
        echo json_encode([
            "status" => "success", 
            "message" => "¡Mensaje enviado correctamente!"
        ]);
    } else {
        // Para pruebas locales, simulamos éxito
        echo json_encode([
            "status" => "success", 
            "message" => "¡Mensaje recibido! (Modo prueba local)"
        ]);
    }
    
} catch (Exception $e) {
    error_log("Error en contact.php: " . $e->getMessage());
    echo json_encode([
        "status" => "error", 
        "messages" => ["Error interno del servidor"]
    ]);
}
?>