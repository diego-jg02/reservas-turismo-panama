<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php';

class CorreoService
{
    public function enviarReserva(
        string $correoDestino,
        string $nombreCliente,
        string $contenido
    ): bool {

        $mail = new PHPMailer(true);

        try {

            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = getenv('SMTP_USER') ?: '';
            $mail->Password   = getenv('SMTP_PASSWORD') ?: '';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom(getenv('SMTP_USER') ?: 'no-responder@example.com', 'Panamá Turismo');
            $mail->addAddress($correoDestino, $nombreCliente);

            $mail->isHTML(true);
            $mail->CharSet  = 'UTF-8';
            $mail->Encoding = 'base64';
            $mail->Subject = '✈️ Confirmación de Reserva — Panamá Turismo';
            $mail->Body    = $this->templateReserva($nombreCliente, $contenido);

            return $mail->send();

        } catch (Exception $e) {
            error_log('CorreoService error: ' . $e->getMessage());
            return false;
        }
    }

    private function templateReserva(string $nombre, string $contenido): string
    {
        return "
    <div style='font-family:Arial,sans-serif; max-width:600px; margin:0 auto; background:#f4f6f9; padding:20px;'>

        <!-- HEADER AZUL -->
        <div style='background:linear-gradient(135deg, #081C32 0%, #0F3460 100%);
                    padding:36px 30px;
                    text-align:center;
                    border-radius:12px 12px 0 0;'>

            <h1 style='color:white; margin:0 0 6px; font-size:1.6rem; letter-spacing:1px;'>
                ✈️ Panamá Turismo
            </h1>
            <p style='color:#a8c4e0; margin:0; font-size:.9rem;'>
                Tu aventura comienza aquí
            </p>
        </div>

        <!-- CUERPO -->
        <div style='background:white;
                    padding:36px 32px;
                    border-left:1px solid #dce3ec;
                    border-right:1px solid #dce3ec;'>

            <p style='color:#081C32; font-size:1rem; margin:0 0 8px;'>
                Hola, <strong>{$nombre}</strong> 👋
            </p>
            <p style='color:#555; font-size:.95rem; line-height:1.6; margin:0 0 24px;'>
                ¡Gracias por reservar con nosotros! Tu reserva ha sido confirmada exitosamente.
                A continuación encontrarás los detalles de tu viaje:
            </p>

            <!-- DETALLE DE RESERVA -->
            <div style='background:#f0f5fb;
                        border-left:4px solid #0F3460;
                        padding:20px 24px;
                        border-radius:0 10px 10px 0;
                        margin-bottom:28px;'>
                " . nl2br(htmlspecialchars($contenido)) . "
            </div>

            <!-- AVISO -->
            <div style='background:#e8f0fb;
                        border-radius:10px;
                        padding:16px 20px;
                        margin-bottom:24px;'>
                <p style='margin:0; color:#0F3460; font-size:.875rem; line-height:1.6;'>
                    📌 <strong>Recuerda:</strong> Presentar este correo el día del tour.
                    Si tienes alguna duda contáctanos con anticipación.
                </p>
            </div>

            <a href='http://localhost/Proyecto_2.1/Proyecto_2/proyecto2DSVII/index.php?ruta=contacto'
               style='display:inline-block; background:#0f3460; color:white;
                      padding:12px 28px; border-radius:8px; text-decoration:none;
                      font-weight:600; margin-top:8px;'>
                Contáctanos de nuevo
            </a>
        </div>

        <!-- FOOTER -->
        <div style='background:#081C32;
                    padding:20px;
                    text-align:center;
                    border-radius:0 0 12px 12px;'>
            <p style='color:#a8c4e0; font-size:.8rem; margin:0 0 6px;'>
                © 2025 Panamá Turismo · Ciudad de Panamá
            </p>
            <p style='color:#6a8aab; font-size:.75rem; margin:0;'>
                Si no realizaste esta reserva, ignora este correo.
            </p>
        </div>

    </div>";
    }
    public function enviarRespuestaContacto(
        string $correoDestino,
        string $nombreCliente,
        string $asunto,
        string $respuesta
    ): bool {

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = getenv('SMTP_USER') ?: '';
            $mail->Password   = getenv('SMTP_PASSWORD') ?: '';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom(getenv('SMTP_USER') ?: 'no-responder@example.com', 'Panamá Turismo');
            $mail->addAddress($correoDestino, $nombreCliente);

            $mail->isHTML(true);
            $mail->CharSet  = 'UTF-8';
            $mail->Encoding = 'base64';
            $mail->Subject = 'Respuesta a tu consulta: ' . $asunto;
            $mail->Body    = $this->templateRespuesta($nombreCliente, $asunto, $respuesta);

            return $mail->send();

        } catch (Exception $e) {
            error_log('CorreoService error: ' . $e->getMessage());
            return false;
        }
    }

    private function templateRespuesta(
        string $nombre,
        string $asunto,
        string $respuesta
    ): string {
        return "
    <div style='font-family:Arial,sans-serif; max-width:600px; margin:0 auto;'>

        <div style='background:linear-gradient(135deg, #081C32, #0F3460);;
                    padding:30px; text-align:center; border-radius:12px 12px 0 0;'>
            <h1 style='color:white; margin:0; font-size:1.5rem;'>Panamá Turismo</h1>
        </div>

        <div style='background:white; padding:32px; border:1px solid #e5e7eb;'>
            <p style='color:#333; font-size:1rem;'>Hola, <strong>{$nombre}</strong></p>

            <p style='color:#555;'>Gracias por contactarnos. A continuación encontrarás
            nuestra respuesta a tu consulta sobre: <strong>{$asunto}</strong></p>

            <div style='background:#f0f5fb; border-left:4px solid rgb(8,28,50);
                        padding:16px 20px; border-radius:0 8px 8px 0; margin:24px 0;'>
                <p style='color:#333; margin:0; line-height:1.7;'>
                    " . nl2br(htmlspecialchars($respuesta)) . "
                </p>
            </div>

            <p style='color:#555;'>Si tienes más preguntas no dudes en escribirnos nuevamente.</p>

            <a href='http://localhost/Proyecto_2.1/Proyecto_2/proyecto2DSVII/index.php?ruta=contacto'
               style='display:inline-block; background:#0f3460; color:white;
                      padding:12px 28px; border-radius:8px; text-decoration:none;
                      font-weight:600; margin-top:8px;'>
                Contáctanos de nuevo
            </a>
        </div>

        <div style='background:#f9fafb; padding:16px; text-align:center;
                    border-radius:0 0 12px 12px; border:1px solid #e5e7eb; border-top:none;'>
            <p style='color:#9ca3af; font-size:.8rem; margin:0;'>
                © 2025 Panamá Turismo · Ciudad de Panamá
            </p>
        </div>

    </div>";
    }
}