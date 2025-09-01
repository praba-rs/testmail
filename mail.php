<?php
require("PHPMailer.php");
require("SMTP.php");
require("Exception.php");

class TicketOiocMailer
{
    
    public function sendMail()
    {

        $mail = new PHPMailer\PHPMailer\PHPMailer();
        $mail->CharSet="UTF-8";
        $mail->Host = "mail.privateemail.com";
        $mail->SMTPDebug = 0; 
        $mail->Port = 465 ; //465 or 587
        
        $mail->SMTPSecure = 'ssl';  
        $mail->SMTPAuth = true; 
        $mail->isHTML(true);
        
        //Authentication
        $mail->Username = "info@pencilwall.com";
        $mail->Password = "buycar57!";
        
        //Set Params
        $mail->setFrom("info@pencilwall.com","OjimaIndians Dandiya Masti 2025");
        $mail->AddAddress("praba_rs@yahoo.com");
        $mail->Subject = "OjimaIndians Dandiya Masti 2025";
        $mail->Body = "<br><b>Dear mail test</b><br><br>";
        
        $mail->Send();
        //echo $sql;
        //exit;
    }

}   
?>