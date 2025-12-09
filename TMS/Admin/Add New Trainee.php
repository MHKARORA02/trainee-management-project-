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
    <title>Add New Training</title>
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
          <h2>Trainee Details</h2>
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
            <form class="form-horizontal no-margin" method="post" enctype="multipart/form-data" id="addnewtrainee">
            <div class="widget">
              <div class="widget-header">
                <div class="title"> <span class="fs1" aria-hidden="true" data-icon="&#xe14a;"></span> Manage Enquiry</div>
                <div class="add_enquiry"><a href="ManageTrainee.php">Back</a></div>
              </div>
              <div class="widget-body">
                <div class="control-group">
                  <div class="span4">
                    <div class="control-group">
                      <label class="control-label" for="your-name" >Trainee Name</label>
                      <div class="controls controls-row">
                        <input id="" type="text" name="trainee_name" class="form-control validate[required] text-input span12">
                      </div>
                    </div>
                    <div class="control-group">
                      <label class="control-label" for="your-name">F.Name</label>
                      <div class="controls controls-row">
                        <input id="" type="text" name="fname" class="form-control validate[required] text-input span12">
                      </div>
                    </div>
                      <div class="control-group">
                      <div>
                          <label class="control-label" for="your-name">DOB</label>
                          <div class="controls controls-row">
                              <input type="date" name="dob" class="form-control validate[required] text-input">
                      </div>
                          
                       </div>
                      </div>
                       <div class="control-group">
                      <div>
                          <label class="control-label" for="your-name">DOJ</label>
                          <div class="controls controls-row">
                              <input type="date" name="doj" class="form-control validate[required] text-input">
                        
                      </div>
                          
                       </div>
                      </div>
                      <div class="control-group">
                      <label class="control-label" for="your-name">Gender</label>
                      <div class="controls controls-row">
                        <input type="radio" name="gen" value="male" class="form-control validate[required] text-input">Male
                         <input type="radio" name="gen" value="female" class="form-control validate[required] text-input">Female
                      </div>
                    </div>
                    </div>
                   <div class="span4">
                    <div class="control-group">
                      <label class="control-label" for="your-name">Mobile No.</label>
                      <div class="controls controls-row">
                        <input id="" type="text" name="mobile" class="form-control validate[required] text-input span12">
                      </div>
                    </div>
                    <div class="control-group">
                      <label class="control-label" for="your-name">Email ID</label>
                      <div class="controls controls-row">
                        <input id="" type="text" name="email" class="form-control validate[required] text-input span12">
                      </div>
                    </div>
                      <div class="control-group">
                      <label class="control-label" for="your-name">Address</label>
                      <div class="controls controls-row">
                        <textarea class="form-control validate[required] text-input input-block-level no-margin" name="add"></textarea>
                      </div>
                    </div>
                    
                    
                  </div>
                  <div class="span4">
                      <div class="control-group">
                      <label class="control-label" for="your-name">Course Type</label>
                      <div class="controls controls-row">
                           <select class="form-control validate[required] input-block-level" name="course">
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
                      <label class="control-label" for="your-name">Duration</label>
                      <div class="controls controls-row">
                        <select class="form-control validate[required] text-input input-block-level" name="duration">
                          <option value="0">-Select Duration-</option>
                          <?php
                          $query="select * from duration";
                          $row=mysqli_query($link,$query);
                          while($row1 = mysqli_fetch_array($row)) {
                             ?>
                          <option value="<?php echo$row1["duration_name"];?>"><?php echo$row1["duration_name"];?></option>
                       
                          <?php 
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                           <div class="control-group">
                      <label class="control-label" for="your-name">Upload Trainee Photo</label>
                      <div class=" controls controls-row">
                          <input type="file" name="images" id="images">
                                 <?php
                                        if(!isset($_SESSION["img"])=="")
                                        {
                                            $imag=$_SESSION["img"];
                                     
                                            echo"<img src='upload_image/$imag' width='150' height='150'/>";
                                        }
                                        else 
                                        {
                                            echo"<img src='images/Dummy.jpg' width='150' height='150'/>";
                                        }
                                 ?>
                          <input type="submit" name="upload1" value="Upload" style="margin-top: 188px;margin-left: -104px;"/>
                      </div>
                      
                    </div>
                   </div>
                </div>
              </div>
            </div>
            <div class="form-actions no-margin span12 b_top">
            <div class="form-actions no-margin pull-right">
                     
                      <button type="submit" name="trainee" class="btn btn-success" onClick="return validatefrm();">Save</button>
                    
                      <button type="reset" class="btn  btn-danger">Clear</button>
                      <button type="submit" class="btn btn-warning2"><a href="ManageTrainee.php">Cancel</a></button>
                      <div class="clearfix"></div>
                      </div>
                    </div>
                 <?php
                    if(isset($_POST["upload1"]))
                    {
                        $image=$_FILES['images']['name'];
                        $tmp_image=$_FILES['images']['tmp_name'];
                        move_uploaded_file($tmp_image,'upload_image/'.$image);
                        $_SESSION["img"]=$image;
                        echo("<script>location.href = 'Add New Trainee.php';</script>");
                        //header('location:AddNewTrainee.php');
                        
                    }
                ?>
            
          </form>
            <?php
            if(isset($_POST['trainee']))
            {
                $trainee=$_POST['trainee_name'];
                $fathername=$_POST['fname'];
                $gender=$_POST['gen'];
                $mobile=$_POST['mobile'];
                $email=$_POST['email'];
                $address=$_POST['add'];
                $c_type=$_POST['course'];
                $d_type=$_POST['duration'];
               $doj=$_POST['doj'];
               $dob=$_POST['dob'];
               $img=$_SESSION["img"];
              
               $uid= rand();
               $query="insert into trainee set t_id='$uid', name ='$trainee',fname='$fathername',dob='$dob',doj='$doj',gender='$gender',mobile='$mobile',email='$email',address='$address',course_type='$c_type',duration='$d_type',image_name='$img'";
                $row=mysqli_query($link,$query);
              
                if($row>0)
                {
                    echo "<script>alert('Data Insert Sucessfully')</script>";
                     unset($_SESSION["img"]);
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
		$("#addnewtrainee").validationEngine('attach');
	});
	function validatefrm(){
		if($("#addnewtrainee").validationEngine('validate'))
		{
                    return true;
		}
                else
                return false;
	}
</script>
      
	
  </body>
</html>
