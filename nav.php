<nav id="menu">
            <ul>
                <?php if(!isset($_SESSION['successLogin'])){ ?>
                <li><a href="?page=doit">Sign In</a></li>
                <?php }else{ ?>
                <li><a href="logout.php" >Logout &#x1F519</a></li>
                <?php } ?>
                <?php if(!isset($_SESSION['successLogin'])){?>
                <li><a href="index.php">Home</a></li>
                <?php }else {?> 
                <li><a href="finduserpage.php">My Page</a></li>
                <?php }?>
                <li><a href="page_availablevillas.php">Available Villas</a></li>
                <!--<li><a href=""></a>Login</li>
                <li style="margin-right: 0;"><a href="me.html">About Me&#x1F60E;</a></li> -->
            </ul>
    </nav>  