<?php 
session_start();
$style;
if(isset($_COOKIE["style"])){
    $style=$_COOKIE['style'];
}else{
    $style= 'style1';
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    if($_POST['toggle']==='on'){
        $style='style2';
    }else{
        $style= 'style1';
    }
    setcookie('style', $style, time() + (30 * 24 * 60 * 60), "/");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

?>
<html>
    <head>
        <meta charset="utf-8">
        <title><?php echo $title ?></title>
        <link rel="stylesheet" type="text/css" href="style.css">
        <link rel="stylesheet" type="text/css" href="<?php echo $style;?>.css">
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script>
function redirectToCancel(id) {
    document.getElementById(id).style.display='none';
}

function showAddPropform(id){
    const form=document.getElementById(id);
    form.style.display='block';
}
function deleteItem(id){
    if(confirm("Are you sure you want to delete this Property?")){
        window.location.href="delete.php?id="+id;
    }else{
        window.location.href='#';
    }
}
function deleteImages(id){
    if(confirm("Are you sure you want to delete this Property images?")){
        window.location.href="delete.php?id2="+id;
    }else{
        window.location.href='#';
    }
}
</script>
    </head>
    <body>
        <div id="container">
        <header id="header">
            <div>
                <?php if(!isset($_GET['id'])){?>
                <form method="POST" style="display:inline;">
                <label class="switch">
                    <input type="checkbox" name="toggle" onchange="this.form.submit()" <?php if($style=='style2'){
                        echo 'checked';
                    }else{
                        echo '';
                    }
                    ?>
                    value="<?php if($style=='style1'){ $style='on'; echo $style; }else{ $style='off'; echo $style;} ?>"
                    >
                    <span class="slider round"></span>
                </label>
                </form>
                <?php }?>
                <h1>WebVillas</h1>
                <p>Welcome - to our luxury villas .... treat yourself like you should!</p>
                <?php
                if(!isset($_GET['id'])){
                if(!isset($_SESSION['successLogin'])) {?>
                <a href="?page=login">&#x1F464;<br>Login</a>
                <?php }else{ ?>
                <p id="lp">&#x1F464;<br><?php echo $_SESSION["successLogin"]; ?></p>
                <?php }}?>
            </div>
        </header>