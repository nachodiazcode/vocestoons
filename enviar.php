<?php
// Mostrar errores si estás en desarrollo (comenta en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize y seguridad básica
    $nombre = strip_tags(trim($_POST["nombre"] ?? ''));
    $email = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);
    $mensaje = strip_tags(trim($_POST["mensaje"] ?? ''));

    // Validación mínima
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        echo json_encode(["success" => false, "error" => "Faltan datos obligatorios."]);
        exit;
    }

    // Destinatario
    $destino = "contacto@vocestoons.cl";
    $asunto = "🎤 Nuevo mensaje desde VocesToons.cl";

    // Datos adicionales
    $fecha = date("d/m/Y H:i");
    $ip = $_SERVER['REMOTE_ADDR'];

    // HTML bonito con animación
    $contenidoHTML = <<<HTML
<!DOCTYPE html>
<html lang="es" xml:lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fefefe;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .card {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.07);
            overflow: hidden;
            border-top: 6px solid #ec4899;
        }

        .header {
            background-color: #ec4899;
            color: white;
            padding: 20px 30px;
            font-size: 22px;
            font-weight: bold;
        }

        .content {
            padding: 30px;
        }

        .label {
            font-weight: 600;
            color: #ec4899;
        }

        .footer {
            padding: 20px 30px;
            font-size: 12px;
            color: #888;
            background: #f9f9f9;
            border-top: 1px solid #eee;
        }

        .highlight {
            background-color: #fef2f8;
            padding: 10px;
            border-radius: 8px;
            margin-top: 10px;
        }

        a {
            color: #ec4899;
            text-decoration: none;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(40px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate {
            animation: fadeInUp 0.8s ease-out both;
        }
    </style>
</head>
<body>
    <div class="card animate">
        <div class="header">📩 Nuevo mensaje desde VocesToons.cl</div>
        <div class="content">
            <p><span class="label">Nombre:</span><br>
                <span class="highlight">{$nombre}</span>
            </p>

            <p><span class="label">Correo:</span><br>
                <span class="highlight">{$email}</span>
            </p>

            <p><span class="label">Mensaje:</span><br>
                <span class="highlight">{$mensaje}</span>
            </p>
        </div>
        <div class="footer">
            Enviado el <strong>{$fecha}</strong> desde IP <strong>{$ip}</strong><br>
            Desde el formulario de <a href="https://vocestoons.cl">vocestoons.cl</a>
        </div>
    </div>
</body>
</html>
HTML;

    // Encabezados para enviar como HTML
    $headers = "From: VocesToons Contact <contacto@vocestoons.cl>\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    // Enviar
    if (mail($destino, $asunto, $contenidoHTML, $headers)) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => "No se pudo enviar el correo."]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Método no permitido."]);
}
?>
