<?php 
$title = "Webvillas - Published Villas Page";
require "header.php";
require "nav.php";
require "signinpop.php";
?>

<div id="AVmain">
    <section id="h2">
        <h2>Available Villas</h2>
        <table>
            <tbody>
                <tr>
                    <th colspan="3">
                        <p>Choose your way to go ... like you should!</p>
                    </th>
                </tr>
                <tr>
                    <?php 
                    require "db_params.php";
                    try {
                        $pdoObject = new PDO("mysql:host=$dbhost; dbname=$dbname", $dbuser, $dbpass);
                        $pdoObject->exec("set names utf8");
                        /*$sql = "SELECT * FROM businesses ORDER BY businessTitle ASC";*/
                        $sql="SELECT b.*, i.filename, i.caption FROM businesses b LEFT JOIN  images i ON  b.idbusinesses = i.idbusinesses GROUP BY b.idbusinesses ORDER BY  b.businessTitle ASC";
                        $statement = $pdoObject->query($sql);

                        $mapData = []; 
                        $mapIndex = 0;

                        while ($record = $statement->fetch()) {
                            $id=htmlspecialchars($record["idbusinesses"]);
                            $businessesTitle = htmlspecialchars($record["businessTitle"]);
                            $address = htmlspecialchars($record["address"]);
                            $phone = htmlspecialchars($record["phone"]);
                            $geoWidth = htmlspecialchars($record["geoWidth"]);
                            $geoLength = htmlspecialchars($record["geoLength"]);
                            $rating = htmlspecialchars($record["rating"]);
                            $publisged=htmlspecialchars($record["published"]);
                            $filename=htmlspecialchars($record["filename"]);
                            $caption=htmlspecialchars($record["caption"]);
                            $mapId = "map-" . $mapIndex;

                            
                            $mapData[] = [
                                "id" => $mapId,
                                "lat" => $geoWidth,
                                "lng" => $geoLength
                            ];

                            echo '
                            <td>
                                
                                    <a href="PropDetails.php?id='.$id.'" target="_blank"> 
                                        <img class="newsImg" src="imagesystem/'.$filename.'" alt="'.$caption.'">
                                    </a>
                                        <p>&#x1F4BC; ' . $businessesTitle . '<br> &#x1F4DE;' . $phone . ' &nbsp;&nbsp;&nbsp;&nbsp; &#x1F4CC;' . $address . '<br> Rating: ' . $rating . '&#x1F31F;<br>Published: '.$publisged.'</p>
                                        <div id="' . $mapId . '" style="width: 100%; height: 200px;"></div>
                                
                            </td>';
                            $mapIndex++;
                        }
                    } catch (PDOException $e) {
                        echo $e->getMessage();
                    }
                    ?>
                </tr>
            </tbody>
        </table>
    </section>
</div>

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

<?php require "footer.php"; ?>