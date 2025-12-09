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
    <title>Add New Enquiry</title>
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
                <li> <a href="dashboard.html">Dashboard</a> </li>
                
               
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="page-header">
        <div class="pull-left">
          <h2>Add Enquiry</h2>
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
            <form class="form-horizontal no-margin" method="post" id="addnewenquiry" >
            <div class="widget">
              <div class="widget-header">
                <div class="title"> <span class="fs1" aria-hidden="true" data-icon="&#xe14a;"></span> Manage Enquiry</div>
                <div class="add_enquiry"><a href="Enquirydetail.php">Back</a></div>
              </div>
              <div class="widget-body">
                <div class="control-group">
                  <div class="span4">
                    <div class="control-group">
                      <label class="control-label" for="your-name">Trainee Name</label>
                      <div class="form-control text-input controls controls-row">
                        <input id="your-name" type="text" name="trainee_name" class="span12  validate[required]">
                      </div>
                    </div>
                    <div class="control-group">
                      <label class="control-label" for="your-name">F.Name</label>
                      <div class="form-control text-input controls controls-row">
                          <input id="your-name" type="text" name="fname" class="span12  validate[required]">
                      </div>
                    </div>
                      <div class="control-group">
                      <div>
                          <label class="control-label" for="your-name">DOB</label>
                          <div class="form-control  text-input controls controls-row">
                              <input type="date" name="dob" class="validate[required]">
                      </div>
                          
                       </div>
                      </div>
                      <div class="control-group">
                      <label class="control-label" for="your-name">Gender</label>
                      <div class="form-control  text-input controls controls-row">
                        <input type="radio" name="gen1" value="male" class="validate[required]">Male
                         <input type="radio" name="gen1" value="female">Female
                      </div>
                    </div>
                    </div>
                   <div class="span4">
                    <div class="control-group">
                      <label class="control-label" for="your-name">Mobile No.</label>
                      <div class="form-control  text-input controls controls-row">
                        <input id="your-name" type="text" name="mobile" class="span12 validate[required]">
                      </div>
                    </div>
                    <div class="control-group">
                      <label class="control-label" for="your-name">Email ID</label>
                      <div class="form-control text-input controls controls-row">
                        <input id="your-name" type="text" name="email" class="span12 validate[required]">
                      </div>
                    </div>
                      <div class="control-group">
                      <label class="control-label" for="your-name">Address</label>
                      <div class="form-control  text-input controls controls-row">
                        <textarea class="input-block-level no-margin validate[required]" name="add"></textarea>
                      </div>
                    </div>
                    
                    
                  </div>
                  <div class="span4">
                      <div class="control-group">
                      <label class="control-label" for="your-name">Course Enquiry</label>
                      <div class="form-control text-input controls controls-row">
                        <select class="input-block-level validate[required]" name="course">
                            <option value="0">-Select Course-</option>
                          <?php
                          $query="select * from course";
                          $row=mysqli_query($link,$query);
                          while($row1 = mysqli_fetch_array($row)) {
                             ?>
                          <option value="<?php echo$row1["Course_Name"];?>"><?php echo$row1["Course_Name"];?></option>
                       
                          <?php 
                          }
                          ?>
                           </select>
                      </div>
                    </div>
                      <div class="control-group">
                      <label class="control-label" for="your-name">Ask</label>
                      <div class="form-control  text-input controls controls-row">
                        <select class="input-block-level validate[required]" name="ask">
                          <option value="0">-Select ask-</option>
                          <?php
                          $query="select * from ask";
                          $row=mysqli_query($link,$query);
                          while($row1 = mysqli_fetch_array($row)) {
                             ?>
                          <option value="<?php echo$row1["ask_name"];?>"><?php echo$row1["ask_name"];?></option>
                       
                          <?php 
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                   </div>
                </div>
              </div>
            </div>
            
            
            
            <div class="form-actions no-margin span12 b_top">
            <div class="form-actions no-margin pull-right">
                     
                      <button type="submit" name="new" class="btn btn-success" onClick="return validatefrm();" >Save</button>
                    
                      <button type="submit" class="btn  btn-danger">Clear</button>
                      <div class="clearfix"></div> 
                      </div>
                    </div>
            
          </form>
            <?php
            if(isset($_POST['new']))
            {
                $trainee=$_POST['trainee_name'];
                $fathername=$_POST['fname'];
                $gender=$_POST['gen1'];
                $mobile=$_POST['mobile'];
                $email=$_POST['email'];
                $address=$_POST['add'];
                $c_type=$_POST['course'];
                $a_type=$_POST['ask'];
                $day=$_POST['dob'];
                $query="insert into enquiry set name ='$trainee',fname='$fathername',dob='$day',gender='$gender',mobile='$mobile',email='$email',address='$address',course='$c_type',ask='$a_type'";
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
		$("#addnewenquiry").validationEngine('attach');
	});
	function validatefrm(){
		if($("#addnewenquiry").validationEngine('validate'))
		{
                    return true;
		}
                else
                return false;
	}
</script>	
  </body>
</html>
