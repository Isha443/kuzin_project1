<?php

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';  
require 'PHPMailer/SMTP.php';

function sendOTP($email, $otp) {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        // Mailtrap SMTP Settings (FREE)
        $mail->isSMTP();
        $mail->Host       = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth   = true;
        $mail->Username   = '78b7a6a0964d08';  // From step 2
        $mail->Password   = '1191b2e89b074a';  // From step 2
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 2525;  // Mailtrap port

        // Email content
        $mail->setFrom('noreply@food2save.com', 'Food2Save');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Account - Food2Save';
        $mail->Body    = "
            <h2>🚀 Welcome to Food2Save!</h2>
            <p>Your OTP is: <strong style='font-size:28px;color:#f97316'>$otp</strong></p>
            <p>Valid for 10 minutes only.</p>
            <hr><p>Team Food2Save</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email error: {$mail->ErrorInfo}");
        return false;
    }
}
?>
