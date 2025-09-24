<div id="formContainer">
            <?php 
                require "function.php";
                echo_msg();
                invalidauth_msg();
                if(!isset($_SESSION['logedup'])&&!isset($_SESSION['msg'])&&!isset($_SESSION['val'])){ 
            ?>
            <?php if(isset($_GET['page'])&&$_GET['page']==='doit'){?>
            <form id="userdata" name="userdata" action="sentemail.php" method="POST" onsubmit="return validate_form();">
            <?php }else{?>
            <form id="userdata" name="userdata" action="register.php?page=login" method="POST" onsubmit="return validate_form();">
            <?php } ?>
                <table >
                    <tbody>
                        <tr>
                            <td></td>
                            <td style="padding-left: 80px; padding-top: 20px; padding-bottom: 20px;">
                                <?php if($_GET['page']==='login') {?>
                                <em>LOGIN<Im>
                                <?php }else{ ?>
                                <em>SIGN IN</em>
                                <?php } ?>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">
                                <strong>username</strong>:
                            </td>
                            <td>
                                <input type="text" name="username" id="username" size="35" maxlength="20" onfocus="handlefocus('username')" onblur="handleblur('username')">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;"><strong>password</strong>:</td>
                            <td>
                                <input type="password" name="password" id="password" maxlength="20" size="35" onfocus="handlefocus('password')" onblur="handleblur('password')">
                            </td>
                        </tr>
                        <?php if(isset($_SESSION['failLogin'])&&$_SESSION['failLogin']=='y'){ $_SESSION['failLogin']='n'?>
                        <tr>
                            <td colspan="3"><p style="text-align:center; color:red;">Invalid User</p></td>
                        </tr>
                        <?php }?>
                        <?php if($_GET['page']!='login'){ ?>
                        <tr>
                            <td style="text-align: center;"><strong>e-mail</strong>:</td>
                            <td>
                                <input type="text" name="email" id="email" size="35" maxlength="100" onfocus="handlefocus('email')" onblur="handleblur('email')">
                            </td>
                        </tr>
                        
                        <tr> <td colspan="3" style="padding-left:40px;  ">
                        <div  id="recap" class="g-recaptcha" data-sitekey="6LdjhLYqAAAAACvsCMo7DAojlpWzMFvDAKPR_0kW"></div>
                        </td>
                        </tr>
                        <?php } ?>
                        <tr>
                            <td>&nbsp;</td>
                            <td>
                                <button style="float: right;" id="reset" name="reset" type="reset" value="Επαναφορά">Επαναφορά</button>     
                                <button style="float: right;" name="submit" type="submit" id="submit" value="Αποστολή">Αποστολή</button>                  
                            </td>
                        </tr>
                        <tr><td><a href="#" onclick="redirectToCancel('formContainer');">Cancel</a></td>
                        </tr>
                    </tbody>
                </table>
            </form>
            <?php }else{
                if(isset($_SESSION['val'])&&$_SESSION['val']==='y'){
                    echo '<form action="verify_code.php" method="POST" style="margin:25px">
                        <label for="code" >Verification Code:</label>
                    <input type="text" name="code" id="code" maxlength="5" required>
                    <input type="submit" value="Verify">
                </form>';
                }else if(isset($_SESSION['val'])&&$_SESSION['val']=='n'){
                    unset($_SESSION['val']);
                echo '<p style="text-align:center;"><a href="index.php?page=doit">OK</a></p>';
                }else{
                $_SESSION['logedup']=null;
                $_SESSION['msg']=null;
                session_destroy();
                echo '<p style="text-align:center;"><a href="index.php">OK</a></p>';
                }
            } ?>
</div>