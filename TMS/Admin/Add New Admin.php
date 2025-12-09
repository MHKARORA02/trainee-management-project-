<?php
include 'controls\config.php';
session_start();

   if (!isset($_SESSION['username'])) 
       {
            header('Location: ../index.php');
   
       }
?>
    <html lang="en">
    <head>
    <meta charset="utf-8" />
    <title>Add New Admin</title>
    <script src="js/html5-trunk.js"></script>
<link href="icomoon/style.css" rel="stylesheet" />
<link rel="stylesheet" href="css/bootstrap.css">


<link href="css/nvd-charts.css" rel="stylesheet" />


<link href="css/main.css" rel="stylesheet" />
<link href="css/responsive.css" rel="stylesheet" />
<link rel="stylesheet" href="css/menu.css">


<link href='css/fullcalendar/fullcalendar.css' rel='stylesheet' />
<link href='css/fullcalendar/fullcalendar.print.css' rel='stylesheet' media='print' />

    <script src="js/html5-trunk.js"></script>
	<style>
	.hr-32, .hr32 {
margin: 32px 0;
}
.hr {
display: block;
height: 0;
overflow: hidden;
font-size: 0;
border-top: 1px solid #e3e3e3;
margin: 12px 0;
}
	
	</style>
	 <script type="text/javascript" src="ckeditor/ckeditor.js" ></script>
		<script type="text/javascript" src="ajax/ajax_package.js"></script>
    <link href="icomoon/style.css" rel="stylesheet" />
    
    <link href="css/nvd-charts.css" rel="stylesheet" />

    
    <link href="css/main.css" rel="stylesheet" />

    
   
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <link rel="stylesheet" href="css/validationEngine.jquery.css" type="text/css"/>
  <script type="text/javascript" src="js/jquery-1.8.2.min.js"></script>
  
  <style>
        .add_enquiry
      {float: right;
  margin: 7px 0 0 0px;
  line-height: 18px;
  color: #fff;}
      .add_enquiry a
      {
      color: #fff;
  background: #3a86c8;
  padding: 5px 12px;
  border-radius: 3px;
      }
  </style>
 
  </head>
  
  <body>
  



<?php


include('includes/top-header.php'); ?>
<div class="container-fluid">
<div class="dashboard-wrapper">
 <?php include('includes/header.php');  ?>
	   
	  

<div class="main-container">
  <div id="breadcrumbs">
<ul class="breadcrumb">
        <li>
                <i class="icon-home"></i>
                <a href="dashboard.php">Home</a>
                <span class="divider">
                        
                </span>
        </li>

       
</ul>
</div>
<div id="page-content" class="clearfix">


<div class="row-fluid">
<div class="space-6"></div>

        <div class="row-fluid">
        <div class="span12">
                <div class="widget-box transparent" id="recent-box">
                       <div class="main-container">
      <div class="navbar hidden-desktop">
        <div class="navbar-inner">
          <div class="container"> <a data-target=".navbar-responsive-collapse" data-toggle="collapse" class="btn btn-navbar"> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </a>
            <div class="nav-collapse collapse navbar-responsive-collapse">
              <ul class="nav">
                <li> <a href="dashboard.php">Dashboard</a> </li>
                
               
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="page-header">
        <div class="pull-left">
          <h2>Administration</h2>
        </div>
        <div class="pull-right">
          <ul class="stats">
            <li class="color-first hidden-phone"> <span class="fs1" aria-hidden="true" data-icon="&#xe052" style="float:left;"></span>
              <div class="details"> <span class="big">Session</span> <span>2014 - 2015</span> </div>
            </li>
            <li class="color-second"> <span class="fs1" aria-hidden="true" data-icon="&#xe052;" style="float:left;"></span>
              <div class="details" id="date-time"> <span>Date </span> <span>Day, Time</span> </div>
            </li>
          </ul>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="row-fluid">
        <div class="span12">
            <form class="form-horizontal no-margin" method="post" id="change" >
            <div class="widget">
              <div class="widget-header">
                <div class="title"> <span class="fs1" aria-hidden="true" data-icon="&#xe14a;"></span>User Admin</div>
                <div class="add_enquiry"><a href="userdetail.php">Back</a></div>
              </div>
              <div class="widget-body">
                <div class="control-group">
                  <div class="span4">
                    <div class="control-group">
                      <label class="control-label" for="your-name">User Name</label>
                      <div class="form-control text-input controls controls-row">
                        <input id="your-name" name="username" type="text" class="span12 validate[required]">
                      </div>
                    </div>
                    <div class="control-group">
                      <label class="control-label" for="your-name">Password</label>
                      <div class="form-control text-input controls controls-row">
                        <input id="your-name" name="userpass" type="text" class="span12 validate[required]">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-actions no-margin span12 b_top">
            <div class="form-actions no-margin pull-right">
                     
                <button type="submit" name="save" class="btn btn-success" onClick="return validatefrm();" >Save</button>
                    
                <button type="submit" class="btn  btn-danger"><a href="userdetail.php">Cancel</a></button>
                      <div class="clearfix"></div>
                      </div>
                    </div>
            
          </form>
            <?php
            if(isset($_POST['save']))
            {
                $username=$_POST['username'];
                $userpass=$_POST['userpass'];
               $query="insert into login set username='$username',password='$userpass'";
                $row=mysqli_query($link,$query);
              
                if($row>0)
                {
                    echo "<script>alert('Data Insert Sucessfully')</script>";
                }
                  else {
     echo "<script>alert('Data  Not Insert Sucessfully')</script>";
                        }
            }
            
            ?>
        </div>
      </div>
    </div> 
				</div>
        </div>
      </div>
    </div>
<script type="text/javascript" src="js/jquery-1.8.2.min.js"></script>  
<link rel="stylesheet" href="css/validationEngine.jquery.css" type="text/css"/>
<script src="js/languages/jquery.validationEngine-en.js" type="text/javascript" charset="utf-8"></script>
<script src="js/jquery.validationEngine.js" type="text/javascript" charset="utf-8"></script>
<script type="text/javascript">
	$(document).ready(function(){
		// binds form submission and fields to the validation engine
		$("#change").validationEngine('attach');
	});
	function validatefrm(){
		if($("#change").validationEngine('validate'))
		{
                    return true;
		}
                else
                return false;
	}
</script>


  </body>
</html>
