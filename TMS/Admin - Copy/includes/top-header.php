<?php
 
//include 'controls\config.php';
	//session_start();
	//if(!$_SESSION['user'] and $_SESSION['user']==''){
		//header('location:index.php');
		//}
?>
<style>
/*header {
border-top: 3px solid #000000;
background-color: #000000 !important;
background-image: -webkit-gradient(linear,0 0,0 100%,from(#333),color-stop(95%,#262626),to(#0d0d0d));
background-image: -webkit-linear-gradient(#333,#262626 95%,#0d0d0d);
background-image: -moz-linear-gradient(top,#333,#262626 95%,#0d0d0d);
background-image: -o-linear-gradient(#333,#262626 95%,#0d0d0d);
background-image: linear-gradient(#000000,#000000 95%,#000000);
background-repeat: no-repeat;
height: 38px;
line-height: 38px;
vertical-align: middle;
width: 100%;
}*/
</style>
 <header>
 
      <center><a href="dashboard.php" class="logo"><!--<img src="images/marxlogo.jpg" style="height:40px;"/>--></a></center>
      <div id="mini-nav">
        <ul class="hidden-phone">
          <!--<li>
            <a href="#documentation" data-toggle="modal" data-original-title="">
              Documentation
            </a>
            <div id="documentation" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                  ×
                </button>
                <h4 id="myModalLabel1">
                  Full html documentation is available on purchase.
                </h4>
              </div>
              <div class="modal-body">
                <img src="img/documentation.png" />
              </div>
            </div>
          </li>-->
		  
          <!--<li class="dropdown">
            <a data-toggle="dropdown" class="dropdown-toggle" href="">
             User 
              <span class="caret icon-white"></span>
            </a>
            <ul class="dropdown-menu pull-right">
                            
              <li>
                <a href="ManageUsers.php" id="facebook">Manage Users</a>
              </li>
             <!-- <li>
                <a href="#" id="foursquare">Foursquare</a>
              </li>
              <li>
                <a href="#" id="google-plus">Google+</a>
              </li>
              <li>
                <a href="#" id="instagram">Instagram</a>
              </li>
              <li>
                <a href="#" id="whitesmoke">White Smoke</a>
              </li>
              <li>
                <a href="#" id="grey">Grey</a>
              </li>-->
          <!--  </ul>
          </li>-->
		  
		  
          <!--<li>
            <a href="Help.php"><span class="fs1" title="Help" aria-hidden="true" data-icon="&#xe03b;"></span></a>
          </li>-->
          <li>
          <a href="Change-Password.php">Welcome <?php echo $_SESSION['username']; ?></a>
          </li>
         <!-- <li>
            <a href="Change-Password.php"><span class="fs1" title="Change Password" aria-hidden="true" data-icon="&#xe090;"></span></a>
          </li>-->
          <li>
            <a href="logout.php?cmd=logout"><span class="fs1" title="Logout" aria-hidden="true" data-icon="&#xe0b1;"></span></a>
          </li>
        </ul>
        <div class="clearfix"></div>
      </div>
    </header>