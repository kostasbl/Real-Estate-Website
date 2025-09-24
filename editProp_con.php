<?php 
session_start();
require('db_params.php');
if(isset($_POST['idbusinesses'], $_POST["businessTitle"], $_POST['address'], $_POST['phone'], $_POST['latitude'], $_POST['longitude'], $_POST['rating'], $_SESSION['successLogin'])){
    try{
        $idbusinesses = htmlspecialchars($_POST['idbusinesses']);
        $businessTitle = htmlspecialchars($_POST['businessTitle']);
        $address = htmlspecialchars($_POST['address']);
        $phone = htmlspecialchars($_POST['phone']);
        $latitude = htmlspecialchars($_POST['latitude']);
        $longitude = htmlspecialchars($_POST['longitude']);
        $rating = htmlspecialchars($_POST['rating']);
        $_SESSION['edit'];
        
        $pdoObject = new PDO("mysql:host=$dbhost;dbname=$dbname;", $dbuser, $dbpass);
        $pdoObject->exec("set names utf8");

        $sql = 'UPDATE businesses SET businessTitle=:businessTitle, address=:address, phone=:phone, geoWidth=:latitude, geoLength=:longitude, rating=:rating WHERE idbusinesses=:idbusinesses';
        $statement = $pdoObject->prepare($sql);
        $statement->execute([":idbusinesses" => $idbusinesses,":businessTitle" => $businessTitle,":address" => $address,":phone" => $phone,":latitude" => $latitude,":longitude" => $longitude,":rating" => $rating]);
        $_SESSION['edit'] = 'success';
        header('Location: userpage.php');
        exit();
    }catch(PDOException $e){
        header('Location: userpage.php');
        exit();
    }
}else{
    $_SESSION['edit'] = 'fail';
    header('Location: userpage.php');
    exit();
}
?>