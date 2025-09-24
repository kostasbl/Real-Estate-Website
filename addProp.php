<?php 
require "db_params.php";
if(isset($_POST['userid'],$_POST['businessTitle'],$_POST['address'],$_POST['phone'],$_POST['latitude'],$_POST['longitude'],$_POST['rating'])){
    try{
        $pdoObject= new PDO("mysql:host=$dbhost;dbname=$dbname;", $dbuser, $dbpass);
        $pdoObject->exec("set names utf8");
        $userid = $_POST['userid'];
        $btitle = $_POST['businessTitle'];
        $addr = $_POST['address'];
        $phone = $_POST['phone'];
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $rating = $_POST['rating'];
        $sql='INSERT INTO businesses (idusers,businessTitle,address,phone,geoWidth,geoLength,rating) 
                VALUES (:idusers,:businessTitle,:address,:phone,:geoWidth,:geoLength,:rating)';
        $statement = $pdoObject->prepare($sql);
        $myResult = $statement->execute(array(':idusers'=> $userid,':businessTitle'=> $btitle,
                    ':address'=> $addr,':phone'=>$phone,':geoWidth'=>$latitude,':geoLength'=>$longitude,':rating'=>$rating));
        if($myResult){
            header("Location:userpage.php");
        }else{
            header("Location:userpage.php");
        }
    }catch(Exception $e){
        header("Location:index.php");
    }
}else{
    header("Location:index.php");
}
?>