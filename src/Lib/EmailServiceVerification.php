<?php

namespace App\Scoleton\Lib;

use PHPMailer\PHPMailer\PHPMailer;
class EmailServiceVerification
{

    public static function envoyerVerificationEmail(string $email, string $token, string $classeCible, int $id): void
    {
        $lienVerification = "http://localhost/sae3a-base/web/controleurFrontal.php?action=verifierEmail&classe=" . urlencode($classeCible) . "&token=" . urlencode($token);

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'icivotreecole@gmail.com';
            $mail->Password = 'klnn sqdv rzqn tlkf';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->CharSet = 'UTF-8';
            $mail->setFrom('icivotreecole@gmail.com', 'Votre Application Scoleton');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Vérification de votre email';
            $mail->Body = "Cliquez sur le lien suivant pour vérifier votre email : <a href='$lienVerification' style='color: blue; text-decoration: underline;'>Cliquez ici pour vérifier votre email</a><br>";
            $mail->Body .= "Voici votre login d'authentification : $id";



            $mail->send();
        } catch (\Exception $e) {
            echo $email;
            MessageFlash::ajouter('danger', "Le mail n'a pas pu être envoyé veuillez réessayer ultérieurement");

        }
    }
}