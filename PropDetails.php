<?php 
$title = "Webvillas - Property Details";
require "header.php";
require "db_params.php";

if(isset($_GET['id'])){
try {
    $pdoObject = new PDO("mysql:host=$dbhost; dbname=$dbname", $dbuser, $dbpass);
    $pdoObject->exec("set names utf8");
    $pdoObject2 = new PDO("mysql:host=$dbhost; dbname=$dbname", $dbuser, $dbpass);
    $pdoObject2->exec("set names utf8");
    $id=$_GET['id'];
    $sql = "SELECT * FROM images,businesses where images.idbusinesses=businesses.idbusinesses and businesses.idbusinesses=:id";
    $sql2 = "SELECT * FROM businesses where idbusinesses=:id";
    $statement = $pdoObject->prepare($sql); 
    $statement->execute(array(":id"=>$id));
    $statement2 = $pdoObject2->prepare($sql2); 
    $statement2->execute(array(":id"=>$id));
    $record = $statement->fetch();
    $record2 = $statement2->fetch();
    $title=$record2['businessTitle'];
    $address=$record2['address'];
    $phone=$record2['phone'];
    $latitude=$record2['geoLength'];
    $longitude=$record2['geoWidth'];
    $rating=$record2['rating'];
    echo'
    <div id="DForm" style="width:fit-content; margin: 0 auto;">
        <form id="Sform" name="Sform" action=""> 
                <table >
                    <tbody>
                        <tr>
                            <td colspan="3" style="padding-left: 80px; padding-top: 20px; padding-bottom: 20px;">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">
                                <strong>Business id</strong>:
                            </td>
                        </tr>
                        <tr><td>
                            <input type="text" name="userid" id="userid" size="35" maxlength="20" readonly="readonly" value="'.$id.'" style="text-align:center;" readonly="readonly">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Business Title</strong>:</td>
                        </tr>
                        <tr><td>
                                <input type="text" name="businessTitle" id="businessTitle" maxlength="20" size="35" style="text-align:center;" value="'.$title.'" readonly="readonly">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Address</strong>:</td>
                        </tr>
                        <tr>    <td>
                                <input type="text" name="address" id="address" size="35" maxlength="100" style="text-align:center;"  value="'.$address.'" readonly="readonly">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Phone</strong>:</td>
                        </tr>
                        <tr><td>
                                <input type="text" name="phone" id="phone" size="35" maxlength="100" style="text-align:center;"  value="'.$phone.'" readonly="readonly">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Latitude</strong>:</td>
                        </tr>
                        <tr><td>
                                <input type="text" name="latitude" id="latitude" size="35" maxlength="100" style="text-align:center;"  value="'.$latitude.'" readonly="readonly">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Longitude</strong>:</td>
                        </tr>
                        <tr><td>
                                <input type="text" name="longitude" id="longitude" size="35" maxlength="100" style="text-align:center;"  value="'.$longitude.'" readonly="readonly">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Rating(0.0 - 5.0)</strong>:</td>
                        </tr>
                        <tr><td>
                                <input type="text" name="rating" id="rating" size="35" maxlength="100" style="text-align:center;"  value="'.$rating.'" readonly="readonly">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        </div><div id="DForm2">';
        echo '<h2 style="margin:50px; padding:0">Uploaded Property Images</h2>';
    $statement->execute(array(":id" => $id));
    $images = $statement->fetchAll(PDO::FETCH_ASSOC);
    if (count($images) > 0) {
        foreach ($images as $image) {
            $filename = htmlspecialchars($image["filename"]);
            $caption = htmlspecialchars($image["caption"]);
            echo "<img class='newsImg' src='imagesystem/$filename' alt='$caption' style='float:left; margin-left:10%; margin-top:40px; margin-bottom: 40px;' />";
        }
        echo "</div>";
    } else {
        echo "<p class='NoProp'>This property has no images uploaded.</p></div>";
    }
} catch (PDOException $e) {
    header("Location:index.php");
    exit();
}
}else{
    header("Location:index.php");
}
require "footer.php";
?>