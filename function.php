<?php 
function invalidauth_msg(): void{
    if(isset($_SESSION['invalidauth'])&&$_SESSION['invalidauth']=='error'){
        echo '<p class="msg" style="color:red">Incorrect Validation Code! Try Again!!</p>';
        $_SESSION['invalidauth']='';
        $_SESSION['val']='n';
    }
}
function echo_msg(): void{
    if(isset($_SESSION['logedup'])){
        echo '<p class="msg" style="color:green">You created your account succesfully !!!<br> Try to login now!</p>';
    }else if(isset($_SESSION['msg'])&& $_SESSION['msg']=='1'){
        echo '<p class="msg" style="color:red">The username or the email already exists!<br> Try a different one</p>';
        $_SESSION['msg']='';
    }
}

function img_msg(): void{
    if(isset($_SESSION['img'])&&$_SESSION['img']==='success'){
        echo '<p class="msg" style="text-align:center; color:green; width:325px; padding-top:70px; padding-bottom:70px">Your image(s) uploaded succefully !!</p>';
        $_SESSION['img']='';
        unset($_SESSION['idbus']);
    }else if(isset($_SESSION['img'])&&$_SESSION['img']==='fail'){
        echo '<p class="msg" style="color:red">Your image(s) have not been uploaded succesfully !!</p>';
        $_SESSION['img']= '';
    }
}
function edit_msg(): void{
    if(isset($_SESSION['edit'])&&$_SESSION['edit']==='success'){
        echo '<p class="msg" style="text-align:center; color:green; width:325px; padding-top:70px; padding-bottom:70px">Your Property details updated successfully</p>';
        $_SESSION['edit']='';
    }else if(isset($_SESSION['edit'])&&$_SESSION['edit']==='fail'){
        echo '<p class="msg" style="color:red">Error during sumbit ( check your details !)</p>';
        $_SESSION['edit']= '';
    }
}
?>