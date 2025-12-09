<?php
 session_start();
//include 'controls\config.php';

$link= mysqli_connect('localhost','root','','bridge');


?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Trainee Management System</title>
<link href="main.css" rel="stylesheet"/>
<style>

/* LOGIN
*******************************************************************************/
body{margin:0px; padding:0px; font-family: Calibri; background:none;}
#page-login                             { background:url(images/bg.jpg) repeat; text-align:center; }
.login-container                        { width:940px; margin:0px auto; padding:0px;}
.login-form                             { padding:0 0px 20px 0px; float:left; background:#fff; border:#d1d1d1 solid 1px; border-radius:5px 0px 0 0px; text-align:left; height:260px;}
.login-form .input-left                 { float:left; width:100%; margin:0 0 0px 0px;}
.login-form .input-right                { float:left; width:100%; margin:0 0 0 0px;}
.login-form .input-box input.input-text { width:290px; border-radius:4px; border:#d1d1d1 solid 1px; padding:5px; height:23px; margin-top:4px;}
.login-form h2                          { font-size:1.7em; font-weight:normal; background:#f6f6f6; padding:0px 25px 3px 25px; margin:0px;}
.login-form label                       { font-weight:bold; }
.login-form .form-buttons               { margin:12px 0 0 0; clear:both; text-align:left; }
.login-form .form-buttons a{color:#C40C29;}
.login-box .bottom                      { width:581px; height:5px; background:url(images/login_box_bottom.jpg) no-repeat; overflow:hidden; }
.login-container .legal                 { margin:0; background:url(images/login_box_legal_bg.gif) no-repeat; padding:8px 8px 5px 8px; font-size:.95em; }
.login-form .validation-advice          { margin:3px 0 0 0; }
.login-form .forgot-link                { margin:0 17px 0 0; text-align:right; }
.login-form .captcha                    { padding:10px 0 0; }
.login-form .captcha-image              { border:1px solid #aaa; margin:1.5em 0 0; position:relative; }
.login-form .captcha-image img          { vertical-align:bottom; }
.login-form .captcha-reload             { cursor:pointer; position: absolute; top:2px; right:2px; }
.login-form .captcha-reload.refreshing  { animation:rotate 1.5s infinite linear; -webkit-animation:rotate 1.5s infinite linear; -moz-animation:rotate 1.5s infinite linear; }
.login-button{background:#C40C29; color:#fff; border:none; padding:5px 15px; margin:10px 0 0 0px; float:left; cursor:pointer;}
.main_header{width:100%; float:left; background:#efefef; height:80px; box-shadow:#969696 0 0 15px 0px; border-bottom: #fff solid 1px; margin-bottom:90px;}
.login_logo{width:1000px; margin:auto; text-align:center; padding:12px 0 0 0px; font-size:32px; color: #0764a9;}
.login-box{width:535px; float:left;}
.login_footer_main{width:100%; float:left; background:#fafafa; height:auto; padding:30px 0px; box-shadow:#e8e8e8 0 -8px 17px 0px; border-top: #fff solid 1px; margin-top:100px;}
.login_footer{width:1000px; margin:auto; text-align:left; padding:10px 0 0 0px;}
.support{float:left; background:#fff; height:240px; padding:20px; border:#d1d1d1 solid 1px; border-left:none; margin:0 0 0 0px; border-radius:0px 5px 0 0px;}

</style>
</head>

<body>
<!---header----->
<div class="main_header">
    <div class="login_logo"><h2> TRAINEE MANAGEMENT SYSTEM</h2></div>
</div>
<!---end header---->

<div class="login-container">
  <div class="login-box">
    <form method="post" id="loginform" >      
        <div class="login-form">
        <h2>Log in to Admin Panel</h2>
        <div id="messages" style="margin:10px; font-weight:bold;"> </div>
        <div style="float:left; margin:15px 0 0 15px;"><img src="img/login.png" alt=""/></div>
        <div style="float:left; margin-left:20px; width:62%;">
          <div class="input-box input-left">
            <label for="username" class="control-label">User Name:</label>
            <input type="text" id="username" name="username" class="form-control validate[required] text-input"/>
          </div>
          <div class="input-box input-right">
            <label for="login" class="control-label" >Password:</label>
            <input type="password" id="login" name="userpass" class="form-control validate[required] text-input control-label"/>
          </div>
          <div class="clear"></div>
          <div class="form-buttons">
            <div style="float:left; width:100%;"><a href="#">Forgot your password?</a></div>
            <input type="submit" name="Login" class="login-button" style="text-decoration:none; color:#fff;" value="Login" title="Login" onClick="return validatefrm();"/>
<!--            <a href="dashboard.html" class="login-button" style="text-decoration:none; color:#fff;">Login</a>-->
          </div>
        </div>
      </div>
    </form>
      <?php
   
      if(isset($_POST['Login']))
      {
          
      $username=$_POST['username'];
      $userpass=$_POST['userpass'];
      $query="select * from login where username='$username' and password='$userpass'";
      $row=mysqli_query($link,$query);
      $count=mysqli_num_rows($row);
      if($count)
      {
        
        $_SESSION['username']=$username;
        $_SESSION["pass"]=$userpass;
        //$_SESSION['username'] = true;
          $ADMIN_URL="Admin";
          echo("<script>location.href = '".$ADMIN_URL."/dashboard.php';</script>");
         //echo'<script> location.replace("Admin\dashboard.php"); </script>';
          //header('Location:/dashboard.php');
      }
      else 
          {
            echo "<script>alert('Sorry Wrong Username or Password')</script>";
          }
      }
      ?>
    <!--<div class="bottom"></div>--> 
   
  </div>
    <div class="support"><img src="img/main_logo.png" alt="" height="300" width="300"/></div>
</div>

<!-----footer---->
<div class="login_footer_main">
  <div class="login_footer">
    <div class="legal" style="float:left;">Copyright Trainee Management System. 2025. All Rights Reserved.</div>
    <div style="float:right;">Design & Developed by <a href="#" target="_blank" style="text-decoration:none; color:#000;">Mehak Arora</a></div>
  </div>
</div>
<!---end footer----->

<!--For Validation Code Start-->
<script type="text/javascript" src="js/jquery-1.8.2.min.js"></script>  
<link rel="stylesheet" href="css/validationEngine.jquery.css" type="text/css"/>
<script src="js/languages/jquery.validationEngine-en.js" type="text/javascript" charset="utf-8"></script>
<script src="js/jquery.validationEngine.js" type="text/javascript" charset="utf-8"></script>
<script type="text/javascript">
	$(document).ready(function(){
		// binds form submission and fields to the validation engine
		$("#loginform").validationEngine('attach');
	});
	function validatefrm(){
		if($("#loginform").validationEngine('validate'))
		{
                    return true;
		}
                else
                return false;
	}
</script>
  

<!--Validation Code End-->
</body>
</body>
</html>
