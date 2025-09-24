<?php
session_start();
require 'db_params.php';
if(isset($_GET['id'],$_SESSION['business_whitelist'])&&in_array($_GET['id'],$_SESSION['business_whitelist'])){
    try{
        $id = htmlspecialchars($_GET['id']);
        $pdoObject = new PDO("mysql:host=$dbhost;dbname=$dbname", $dbuser, $dbpass);
        $pdoObject->exec("set names utf8");
        $sql = "DELETE FROM businesses WHERE idbusinesses = :idbusinesses";
        $statement= $pdoObject->prepare($sql);
        if($statement->execute(array(":idbusinesses"=> $id))){
            header('Location:userpage.php');
        }else{
            header('Location:userpage.php');
        }
    }catch(Exception $e){
        echo ''.$e->getMessage().'';
    }
}else if(isset($_GET['id2'],$_SESSION['business_whitelist'])&&in_array($_GET['id2'],$_SESSION['business_whitelist'])){
    try{
        $flag=false;
        $id = htmlspecialchars($_GET['id2']);
        $pdoObject = new PDO("mysql:host=$dbhost;dbname=$dbname", $dbuser, $dbpass);
        $pdoObject->exec("set names utf8");
        $sql = "SELECT * FROM images WHERE idbusinesses = :idbusinesses";
        $statement= $pdoObject->prepare($sql);
        $statement->execute(array(":idbusinesses"=> $id));
        while($record=$statement->fetch()){
            $fileName = $record['filename'];
            $filePath = 'imagesystem/'.$fileName;
            if(file_exists($filePath)){
                unlink($filePath);
                $flag=true;
            }
        }
        if($flag){
            $sql = "DELETE FROM images WHERE idbusinesses = :idbusinesses";
            $statement= $pdoObject->prepare($sql);
            if($statement->execute(array(":idbusinesses"=> $id))){
                header('Location:userpage.php');
            }else{
                header('Location:userpage.php');
            }
        }else{
            header('Location:index.php');
        }
    }catch(Exception $e){
        header('Location:index.php');
    }
} 
?>