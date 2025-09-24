
<?php 
$title = "Webvillas - User Page";
require "header.php" ;
require "nav.php";
require "signinpop.php";
require "db_params.php";
require "addimage.php";
require 'editProp.php';
?>
<main id="userpagemain">
    <h2>In this page you can add your properties or <br>delete the already published!</h2>
    <form id="finduserdata" name="finduserdata" action="" method="POST">
                <table >
                    <tbody>
                        <tr>
                            <td colspan="3" style="padding-top: 20px; padding-bottom: 20px; text-align:center; font-size:20px; color:green" >
                                <p><?php echo $_SESSION['successLogin']?><br> Details</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">
                                <strong>User ID</strong>:
                            </td>
                            <td>
                                <input type="text" name="userid" id="userid" value="<?php echo $_SESSION['idusers'] ?>" readonly="readonly" size="30">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Username</strong>:</td>
                            <td>
                                <input type="text" name="username" id="username" value="<?php echo $_SESSION['successLogin'] ?>" size="30" readonly="readonly">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>E-mail</strong>:</td>
                            <td>
                                <input type="text" name="email" id="email" value="<?php echo $_SESSION['email'] ?>" size="30" readonly="readonly">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
            <hr>
            <h3>Published Properties</h3>
<?php 
try{
    $id=$_SESSION['idusers'];
    $pdoObject= new PDO("mysql:host=$dbhost;dbname=$dbname;", $dbuser, $dbpass);
    $pdoObject->exec("set names utf8");
    $sql="SELECT * from businesses where idusers=:id";
    $statement=$pdoObject->prepare($sql);
    $statement->execute(array(":id"=>$id));
    if($record=$statement->fetch(PDO::FETCH_ASSOC)){
        try {
            $pdoObject2 = new PDO("mysql:host=$dbhost; dbname=$dbname", $dbuser, $dbpass);
            $pdoObject2->exec("set names utf8");
            $sql= "SELECT * from images right join businesses on images.idbusinesses=businesses.idbusinesses right join users on users.idusers=businesses.idusers where users.idusers=:id and businesses.idusers is not null group by businesses.idbusinesses;";
            $statement=$pdoObject2->prepare($sql);
            $statement->execute(array(":id"=>$id));
            $mapData = []; 
            $mapIndex = 0;

            while ($record = $statement->fetch()) {
                $businessId=htmlspecialchars($record['idbusinesses']);
                $businessesTitle = htmlspecialchars($record["businessTitle"]);
                $_SESSION['idbusinesses']=htmlspecialchars($record['idbusinesses']);
                $address = htmlspecialchars($record["address"]);
                $phone = htmlspecialchars($record["phone"]);
                $geoWidth = htmlspecialchars($record["geoWidth"]);
                $geoLength = htmlspecialchars($record["geoLength"]);
                $rating = htmlspecialchars($record["rating"]);
                $publisged=htmlspecialchars($record["published"]);
                $filename=htmlspecialchars($record["filename"]);
                $caption=htmlspecialchars($record["caption"]);
                $mapId = "map-" . $mapIndex;
                $_SESSION['business_whitelist'][] = $businessId;
                
                $mapData[] = [
                    "id" => $mapId,
                    "lat" => $geoWidth,
                    "lng" => $geoLength
                ];

                echo '
                <div id="subdiv">
                    <article>
                        <div id="mapdiv"><div id="' . $mapId . '" style="width: 100%; height: 200px;"></div></div> 
                            <img class="newsImg" src="imagesystem/'.$filename.'" alt="'.$caption.'">
                            <p>&#x1F4BC; ' . $businessesTitle . '<br> &#x1F4DE;' . $phone . ' &nbsp;&nbsp;&nbsp;&nbsp; &#x1F4CC;' . $address . '<br> Rating: ' . $rating . '&#x1F31F;<br>Published: '.$publisged.'</p>
                    </article>

                    <p style="float:left; width:fit-content; margin-left:30%"><a style="float:left" class="ab" href="userpage.php?page=doit2&id='.$businessId.'">Add Images</a></p>
                    <p style="float:right; width:fit-content; margin-right:30%"><a style="float:right" class="ab" href="userpage.php?page=doit3&id='.$businessId.'">Edit Property</a></p>
                    <p style="clear:both; width:fit-content; margin-left:42%"><a style="background-color: red;" class="ab" href="javascript:void(0);" onclick="deleteImages('.$businessId.');">Delete Images</a></p>
                    <p style="clear:both; width:fit-content; margin-left:42%"><a style="background-color: red;" class="ab" href="javascript:void(0);" onclick="deleteItem('.$businessId.');">Delete Property</a></p>
                </div>';
                $mapIndex++;
            }
        } catch (PDOException $e) {
            header("Location:index.php");
        }
    }else{
        echo '<p class="NoProp"> User does not have any properties uploaded....</p>';
    }
}catch(PDOException $e){
    header("Location:index.php");
}
?>
<button  id="addProp" name="addProp" type="button" onclick="showAddPropform('addCon');">Add Property</button> 
<div id="addCon">
<form id="addPropform" name="addPropform" action="addProp.php" method="POST"> 
                <table >
                    <tbody>
                        <tr>
                            
                            <td colspan="3" style="padding-left: 80px; padding-top: 20px; padding-bottom: 20px;">
                                <p>Fill your Property below</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">
                                <strong>User id</strong>:
                            </td>
                            <td>
                                <input type="text" name="userid" id="userid" size="35" maxlength="20" readonly="readonly" value="<?php echo $_SESSION['idusers'] ?>">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Business Title</strong>:</td>
                            <td>
                                <input type="text" name="businessTitle" id="businessTitle" maxlength="20" size="35" onfocus="handlefocus('businessTitle')" onblur="handleblur('businessTitle')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Address</strong>:</td>
                            <td>
                                <input type="text" name="address" id="address" size="35" maxlength="100" onfocus="handlefocus('address')" onblur="handleblur('address')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Phone</strong>:</td>
                            <td>
                                <input type="text" name="phone" id="phone" size="35" maxlength="100" onfocus="handlefocus('phone')" onblur="handleblur('phone')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Latitude</strong>:</td>
                            <td>
                                <input type="text" name="latitude" id="latitude" size="35" maxlength="100" onfocus="handlefocus('latitude')" onblur="handleblur('latitude')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Longitude</strong>:</td>
                            <td>
                                <input type="text" name="longitude" id="longitude" size="35" maxlength="100" onfocus="handlefocus('longitude')" onblur="handleblur('longitude')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Rating(0.0 - 5.0)</strong>:</td>
                            <td>
                                <input type="text" name="rating" id="rating" size="35" maxlength="100" onfocus="handlefocus('rating')" onblur="handleblur('rating')">
                            </td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td>
                                <button style="float: right;" id="reset" name="reset" type="reset" value="Επαναφορά">Επαναφορά</button>     
                                <button style="float: right;" name="submit" type="submit" id="submit" value="Αποστολή">Αποστολή</button>                  
                            </td>
                        </tr>
                        <tr><td><button id="can" name="can" type="button" onclick="redirectToCancel('addCon');">Cancel</></td>
                        </tr>
                    </tbody>
                </table>
            </form>
</div>
</main>
<script>
    
    const mapData = <?php echo json_encode($mapData); ?>;

    
    function initializeMaps() {
        mapData.forEach(({ id, lat, lng }) => {
            const location = { lat: parseFloat(lat), lng: parseFloat(lng) };
            const map = new google.maps.Map(document.getElementById(id), {
                zoom: 12,
                center: location,
            });
            new google.maps.Marker({
                position: location,
                map: map,
            });
        });
    }

    
    window.onload = initializeMaps;
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCepsYcw7d6Le_x2NwzfoS_5OUEbBxINE8"></script>
<?php
require "footer.php";
?>