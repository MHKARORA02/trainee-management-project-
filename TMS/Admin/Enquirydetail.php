<?php
include 'controls\config.php';
session_start();

   if (!isset($_SESSION['username'])) 
       {
            header('Location: ../index.php');
   
       }
?>
<html>
    <head>
       <meta charset="utf-8" />
    <title>Enquiry Details</title>
    <script src="js/html5-trunk.js"></script>
<link href="icomoon/style.css" rel="stylesheet" />
<link rel="stylesheet" href="css/bootstrap.css">

<!-- NVD graphs css -->
<link href="css/nvd-charts.css" rel="stylesheet" />

<!-- Bootstrap css -->
<link href="css/main.css" rel="stylesheet" />
<link href="css/responsive.css" rel="stylesheet" />
<link rel="stylesheet" href="css/menu.css">

<!-- fullcalendar css -->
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
                <li> <a href="dashboard.html">Dashboard</a> </li>
                
               
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="page-header">
        <div class="pull-left">
            <h2>Enquiry Details </h2>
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
            <div class="widget no-margin">
                <div class="widget-header">
                  <div class="title">
                    <span class="fs1" aria-hidden="true" data-icon="&#xe14a;"></span> Enquiry Table
                  </div>
                    <div class="add_enquiry"><a href="Add New Enquiry.php">Add New Enquiry</a></div>
                </div>
                <div class="widget-body">
                  <div id="dt_example" class="example_alt_pagination">
                    <table class="table table-condensed table-striped table-hover table-bordered pull-left" id="data-table">    
                      <thead>
                        <tr>
                          <th style="width:15%">Trainee Name</th>
                          <th style="width:10%">F.Name</th>
                          <th style="width:10%" class="hidden-phone">DOB</th>
                          <th style="width:10%" class="hidden-phone">Gender</th>
                          <th style="width:10%" class="hidden-phone">Mobile</th>
                          <th style="width:15%" class="hidden-phone">Email</th>
                          <th style="width:10%" class="hidden-phone">Address</th>
                          <th style="width:15%" class="hidden-phone">Course</th>
                          <th style="width:15%" class="hidden-phone">Ask</th>
                          <th style="width:15%" class="hidden-phone">Actions</th>
                        </tr>
                      </thead>
                      <?php
                            $query = "select * from enquiry";
                            $row =mysqli_query($link,$query);
                            while ($row1 = mysqli_fetch_array($row)) {
                                                                           
                      ?>
                        
                      <tbody>
                            <tr class="gradeX">
                            <td><?php echo $row1["name"]; ?> </td>
                            <td><?php echo $row1["fname"]; ?></td>
                            <td class="hidden-phone"><?php echo $row1["dob"]; ?></td>
                            <td class="hidden-phone"><?php echo $row1["gender"]; ?></td>
                            <td class="hidden-phone"><?php echo $row1["mobile"]; ?></td>
                            <td class="hidden-phone"><?php echo $row1["email"]; ?></td>
                            <td class="hidden-phone"><?php echo $row1["address"]; ?></td>
                            <td class="hidden-phone"><?php echo $row1["course"]; ?></td>
                            <td class="hidden-phone"><?php echo $row1["ask"]; ?></td>
                            <td class="hidden-phone">
                                <a href= "enquirydelete.php?id=<?php echo $row1['id'];?>" class="btn btn-small btn-primary hidden-tablet hidden-phone" data-toggle="modal" data-original-title="">
                            Delete
                            </a>
                            <div id="accSettings1" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                            <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                            ×
                            </button>
                            <h4 id="myModalLabel1">
                            Edit client details
                            </h4>
                            </div>
                            <div class="modal-body">
                            <div class="row-fluid">  
                            <div class="span4">
                            <input type="text" class="span12" placeholder="Frist name" />
                            </div>
                            <div class="span4">
                            <input type="text" class="span12" placeholder="Last name" />
                            </div>
                            <div class="span4">
                            <input type="text" class="span12" placeholder="email" />
                            </div>
                            </div>
                            <div class="row-fluid">  
                            <div class="span4">
                            <input type="text" class="span12" placeholder="Contact" />
                            </div>
                            <div class="span8">
                            <input type="text" class="span12" placeholder="Address" />
                            </div>
                            </div>
                            </div>
                            <div class="modal-footer">
                            <button class="btn" data-dismiss="modal" aria-hidden="true">
                            Close
                            </button>
                            <button class="btn btn-primary">
                            Save changes
                            </button>
                            </div>
                            </div>
                            </td>
                            </tr>
                            <?php } ?>
                      </tbody>
                    </table>
                    <div class="clearfix"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
    </div>
    <script src="js/jquery-1.9.1.min.js" type="text/javascript"></script> 
<script src="js/jquery.nicescroll.min.js"></script>
<!-- Custom JQuery --> 
<script src="js/custom1.js" type="text/javascript"></script> 
<!--<script src="js/jquery.min.js"></script> -->
<script src="js/bootstrap.js"></script> 
<script src="js/moment.js"></script> 

<!-- Flot charts --> 
<script src="js/flot/jquery.flot.js"></script> 
<script src="js/flot/jquery.flot.selection.js"></script> 
<script src="js/flot/jquery.flot.pie.js"></script> 
<script src="js/flot/jquery.flot.tooltip.js"></script> 

<!-- Google Visualization JS --> 
<script type="text/javascript" src="https://www.google.com/jsapi"></script> 

<!-- Easy Pie Chart JS --> 
<script src="js/pie-charts/jquery.easy-pie-chart.js"></script> 

<!-- Tiny scrollbar js --> 
<script src="js/tiny-scrollbar.js"></script> 

<!-- Sparkline charts --> 
<script src="js/sparkline.js"></script> 

<!-- Datatables JS --> 
<script src="js/jquery.dataTables.js"></script> 

<!-- Calendar Js --> 
<script src='js/fullcalendar/jquery-ui-1.10.2.custom.min.js'></script> 
<script src='js/fullcalendar/fullcalendar.min.js'></script> 

<!-- Custom Js --> 
<script src="js/custom-index.js"></script> 
<script src="js/custom-calendar.js"></script> 
<script src="js/theming.js"></script> 
<script src="js/custom.js"></script> 
<script type="text/javascript">
      //Data Tables
      $(document).ready(function () {
        $('#data-table').dataTable({
          "sPaginationType": "full_numbers"
        });
      });
    </script>
  </div>
    </body>
</html>
