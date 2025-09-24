
<div id="EditCon">
<?php if(isset($_GET['page'],$_GET['id'])&&$_GET['page']=='doit3'&&in_array($_GET['id'],$_SESSION['business_whitelist'])){
    $id=$_GET['id'];
    try{
    $pdoObject= new PDO("mysql:host=$dbhost;dbname=$dbname;", $dbuser, $dbpass);
    $pdoObject->exec("set names utf8");
    $sql="SELECT * from businesses where idbusinesses=:id";
    $statement=$pdoObject->prepare($sql);
    $statement->execute(array(":id"=>$id));

    while($record=$statement->fetch()){
        $businessesTitle = htmlspecialchars($record["businessTitle"]);
        $address = htmlspecialchars($record["address"]);
        $phone= htmlspecialchars($record["phone"]);
        $geoWidth = htmlspecialchars($record["geoWidth"]);
        $geoLength = htmlspecialchars($record["geoLength"]);
        $rating = htmlspecialchars($record["rating"]);
    }
    }catch(PDOException $e){
    }
    ?> 
<form id="EditPropform" name="EditPropfomr" action="editProp_con.php" method="POST"> 
                <table >
                    <tbody>
                        <tr>
                            
                            <td colspan="3" style="padding-left: 80px; padding-top: 20px; padding-bottom: 20px;">
                                <p> Bellow you can change <br>
                                    your property details</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">
                                <strong>Business id</strong>:
                            </td>
                            <td>
                                <input type="text" name="idbusinesses" id="idbusinesses" size="35" maxlength="20" readonly="readonly" value=" <?php echo $id ?> ">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Business Title</strong>:</td>
                            <td>
                                <input type="text" name="businessTitle" id="businessTitle" value="<?php echo $businessesTitle ?>" maxlength="20" size="35" onfocus="handlefocus('businessTitle')" onblur="handleblur('businessTitle')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Address</strong>:</td>
                            <td>
                                <input type="text" name="address" id="address" size="35" value="<?php echo $address ?> " maxlength="100" onfocus="handlefocus('address')" onblur="handleblur('address')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Phone</strong>:</td>
                            <td>
                                <input type="text" name="phone" id="phone" size="35" value="<?php echo $phone ?>" maxlength="100" onfocus="handlefocus('phone')" onblur="handleblur('phone')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Latitude</strong>:</td>
                            <td>
                                <input type="text" name="latitude" id="latitude" size="35" value="<?php  echo $geoWidth ?> " maxlength="100" onfocus="handlefocus('latitude')" onblur="handleblur('latitude')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Longitude</strong>:</td>
                            <td>
                                <input type="text" name="longitude" id="longitude" size="35" value="<?php echo $geoLength ?> " maxlength="100" onfocus="handlefocus('longitude')" onblur="handleblur('longitude')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>Rating(0.0 - 5.0)</strong>:</td>
                            <td>
                                <input type="text" name="rating" id="rating" size="35" value="<?php echo $rating ?> " maxlength="100" onfocus="handlefocus('rating')" onblur="handleblur('rating')">
                            </td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td>
                                <button style="float: right;" id="reset" name="reset" type="reset" value="Επαναφορά">Επαναφορά</button>     
                                <button style="float: right;" name="submit" type="submit" id="submit" value="Αποστολή">Αποστολή</button>                  
                            </td>
                        </tr>
                        <tr><td><a href="userpage.php?page=">Cancel</a></td>
                        </tr>
                    </tbody>
                </table>
            </form>
<?php
 }else if(isset($_SESSION['edit'])&& ($_SESSION['edit']=='success' || $_SESSION['edit']=='fail')){
    edit_msg();
    echo '<a style="display:block; text-align:center; text-decoration:none; margin-bottom:30px; " href="userpage.php">OK</a>';
}
?>
</div>