
<div id="AddImgDiv">
<?php 
require 'function.php';
if(isset($_SESSION["idusers"],$_GET['page'],$_GET['id'])&&$_GET['page']==='doit2'){
$_SESSION['idbus']=$_GET['id'];
?>
<form id="imgform" name="imgform" action="addimg_con.php" method="POST" enctype="multipart/form-data" onsubmit="return imageValid();"> 
                <table >
                    <tbody>
                        <tr>
                            
                            <td  style="padding-left: 80px; padding-top: 20px; padding-bottom: 20px;">
                                <p>Add your images below<br>
                                (only JPG and < 500 MB)</p>
                            </td>
                            <td>&nbsp; &nbsp; &nbsp; </td>
                        </tr>
                        <tr>
                            <td> <input type="file" id="image" name="images[]" multiple ></td>
                        </tr>
                        <td  style="padding-left: 120px; padding-top: 20px; padding-bottom: 20px;">
                                <p>Caption:</p>
                            </td>
                            <td>&nbsp; &nbsp; &nbsp; </td>
                        </tr>
                        <tr>
                            <td> <input type="text" id="caption" name="caption" size="35" maxlength="60" multiple ></td>
                        </tr>
                        
                        <tr> <td><button type="submit">Ανέβασμα</button></td>
                            <td><a href="userpage.php?page=">Cancel</a></td>
                        </tr>
                    </tbody>
                </table>
</form>
<?php
}else if(isset($_GET['page'],$_SESSION['img'])&&$_GET['page']=== 'success'&&($_SESSION['img']==='success'||$_SESSION['img']==='fail')){
    img_msg();
    echo '<a style="display:block; text-align:center; text-decoration:none; " href="userpage.php">OK</a>';
}
?>
</div>

