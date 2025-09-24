<?php 
require 'mailrequires.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require "db_params.php";
session_start();
if(isset( $_POST["username"],$_POST["password"],$_POST["email"])&&!isset( $_GET['page']) ){
    $username=htmlspecialchars(trim($_POST["username"]));
    $password=htmlspecialchars($_POST["password"]);
    $email=htmlspecialchars(trim($_POST["email"]));
    $_SESSION['username']= $username;
    $_SESSION['password']=$password;
    $_SESSION['email']=$email;

    $verification_code = rand(10000, 99999);
    $mail = new PHPMailer(true);

try {
    
    $mail->isSMTP();                                      
    $mail->Host = 'smtp.gmail.com';                        
    $mail->SMTPAuth = true;                               
    $mail->Username = 'kostasmplantas1@gmail.com';             
    $mail->Password = 'ghow tlhr klah kxla';              
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;   
    $mail->Port = 587;                                    

    
    $mail->setFrom('kostasmplantas1@gmail.com', "WebVillas");
    $mail->addAddress($email);           

    
    $mail->isHTML(true);                                  
    $mail->Subject = 'User Authentication';
    $mail->Body    = 'Your verification code is: '.$verification_code.'';
    $mail->AltBody = '';
    $mail->send();
    error_log("Session code set to: " . $_SESSION['code']);
    $_SESSION['code']=$verification_code;
    $_SESSION['val']='y';
    header('Location:index.php?page=doit');
    exit();
} catch (Exception $e) {
    echo ''.$e->getMessage().'';
}
}
?>