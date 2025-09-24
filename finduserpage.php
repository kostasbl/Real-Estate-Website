
<?php 
session_start();
require "db_params.php";
if(isset($_SESSION["successLogin"])){
try{
    $username=$_SESSION['successLogin'];
    $pdoObject= new PDO("mysql:host=$dbhost;dbname=$dbname;", $dbuser, $dbpass);
    $pdoObject->exec("set names utf8");
    $sql="SELECT idusers,email from users where username=:username";
    $statement=$pdoObject->prepare($sql);
    $statement->execute(array(":username"=>$username));
    if($record=$statement->fetch(PDO::FETCH_ASSOC)){
        $_SESSION['idusers']=$record["idusers"];
        $_SESSION['email']=$record["email"];
        header('Location:userpage.php');
        exit();
    }else{
        header("Location:index.php");
    }
}catch(PDOException $e){
    echo $e->getMessage();
}
}else{
    header("Location:index.php");
}
?>
