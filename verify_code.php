<?php 
session_start();
$_SESSION['val']='';
if (isset($_POST["code"])) {
    $code = $_POST['code'];

    if (isset($_SESSION['code'])) {
        if (trim($_SESSION['code']) === trim($code)) {
            $_SESSION['val']='';
            header('Location: register.php');
            exit();
        } else {
            $_SESSION['val']='n';
            $_SESSION['invalidauth']='error';
            header('Location: index.php?page=doit');
            exit();
        }
    } else {
        header('Location: index.php');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>