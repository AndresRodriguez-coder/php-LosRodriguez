<?php
// backend/services/MailService.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../libs/phpmailer/src/Exception.php';
require_once __DIR__ . '/../libs/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../libs/phpmailer/src/SMTP.php';

class MailService {
    private $mail;
    public function __construct(){
        $this->mail = new PHPMailer(true);
        // Configuración SMTP (ajusta a tu proveedor)
        try {
            $this->mail->isSMTP();
            $this->mail->Host = 'smtp.example.com';
            $this->mail->SMTPAuth = true;
            $this->mail->Username = 'tu@correo.com';
            $this->mail->Password = 'tu_password';
            $this->mail->SMTPSecure = 'tls';
            $this->mail->Port = 587;
            $this->mail->setFrom('no-reply@tienda.local', 'Tienda Orgánica');
            $this->mail->isHTML(true);
        } catch (Exception $e) {
            // manejar error (localmente puedes usar sendmail o no enviar)
        }
    }

    public function send($to, $toName, $subject, $body){
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to, $toName);
            $this->mail->Subject = $subject;
            $this->mail->Body = $body;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            // registrar error en log si lo deseas
            return false;
        }
    }
}
?>
