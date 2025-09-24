<?php
require "db_params.php";
session_start();
if(isset($_SESSION["username"],$_SESSION['password'],$_SESSION['email'])){
    $username=$_SESSION['username'];
    $password=$_SESSION['password'];
    $email=$_SESSION['email'];
    try{
        $pdoObject = new PDO("mysql:host=$dbhost; dbname=$dbname", $dbuser, $dbpass);
        $pdoObject->exec("set names utf8");
        $password = password_hash($password, PASSWORD_BCRYPT);
        $sql="INSERT INTO users (username,password,email) values (:username,:password,:email)";
        $statement= $pdoObject->prepare($sql);
        if($statement->execute(array(':username'=>$username,':password'=>$password,':email'=>$email))){
            $_SESSION['logedup'] = $username;
            header('Location:index.php?page=doit');
            exit();
        }else{
            $_SESSION['msg']='1';
            //$_SESSION['logedup']=null;
            header('Location: index.php?page=doit');
            exit();
        }
    }catch(PDOException $e){
        $_SESSION['msg']='1';
        //$_SESSION['logedup']=null; 
        header('Location:index.php?page=doit');
        exit();
    }
}else if(isset( $_POST["username"],$_POST["password"],$_GET['page'])&&$_GET['page']==='login'){
    $username = htmlspecialchars(trim($_POST["username"]));
    $password = htmlspecialchars($_POST["password"]);

    try {
        $pdoObject = new PDO("mysql:host=$dbhost; dbname=$dbname", $dbuser, $dbpass);
        $pdoObject->exec("set names utf8");
        // Fetch user by username
        $sql = "SELECT * FROM users WHERE username = :username";
        $statement = $pdoObject->prepare($sql);
        $statement->execute(array(':username' => $username));
        // Check if a user exists
        $user = $statement->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            // Successful login
            $_SESSION['successLogin']=$username;
            header('Location: index.php');
            exit();
        } else {
            // Invalid credentials
            $_SESSION['failLogin']='y';
            header('Location: index.php?page=login');
            exit();
        }
    } catch (PDOException $e) {
        // Handle database connection errors
        $e ->getMessage();
        header("Location:index.php");
        exit();
    }
}else{
    header('Location:index.php');
}
?>
