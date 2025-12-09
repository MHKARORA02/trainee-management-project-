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
    <title>Information</title>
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
	.wrapper
        {
              min-height: 473px;
  border-top: 5px solid steelblue;
  background: white;
  -webkit-border-radius: 0 3px 3px 3px;
  -moz-border-radius: 0 3px 3px 3px;
  border-radius: 0 3px 3px 3px;
  padding: 84px 15px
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
$id=$_GET['id'];
$query="select * from trainee where id='$id'";
$row=mysqli_query($link,$query);
$row2 = mysqli_fetch_array($row)
 ?>

<div class="dashboard-wrapper">
 <?php //include('includes/header.php');  ?>
	   
	  

<div class="wrapper">
  
<div id="page-content" class="clearfix">


<div class="row-fluid">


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
          <h2>Edit Form</h2>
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
            <form class="form-horizontal no-margin" method="post" id="edit" >
            <div class="widget">
              <div class="widget-header">
                <div class="title"> <span class="fs1" aria-hidden="true" data-icon="&#xe14a;"></span>Full Details of Trainee</div>
                <!--<div class="add_enquiry"><a href="ManageTrainee.php">Back</a></div>-->
              </div>
              <div class="widget-body">
                <div class="control-group">
                  <div class="span4">
                    <div class="control-group">
                        
                        <label class="control-label" for="your-name" ><b>Trainee Name</b></label>
                      <div class=" controls controls-row">
                          <input id="" type="text" name="trainee_name" value="<?php echo $row2["name"];?>" class=" form-control validate[required] text-input span12">
                      </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label" for="your-name"><b>F.Name</b></label>
                      <div class="controls controls-row">
                        <input id="" type="text" name="fname" value="<?php echo $row2["fname"];?>" class="form-control validate[required] text-input span12">
                      </div>
                    </div>
                      <div class="control-group">
                      <div>
                          <label class="control-label" for="your-name"><b>DOB</b></label>
                                <div class="controls controls-row">
                                    <input type="date" name="day" value="<?php echo $row2["dob"];?>" class="form-control validate[required] text-input span12">
                        
                       
                      </div>
                          
                       </div>
                      </div>
                       <div class="control-group">
                      <div>
                          <label class="control-label" for="your-name"><b>DOJ</b></label>
                          <div class="controls controls-row">
                              <input type="date" name="d" value="<?php echo $row2["doj"];?>" class="form-control validate[required] text-input span12">
                      </div>
                      </div>
                      </div>
                      <div class="control-group">
                          <label class="control-label" for="your-name"><b>Gender</b></label>
                      <div class="controls controls-row">
                          <?php
                          $gender=$row2["gender"];
                          if($gender=="male")
                          {
                                   echo' <input type="radio" name="gen" value="male" checked=true>Male';
                                   echo'<input type="radio" name="gen" value="female" >Female';
                          }
                          else {
                                  echo' <input type="radio" name="gen" value="male">Male';
                                  echo'<input type="radio" name="gen" value="female" checked=true>Female';
                               }
                          ?>
                         
                         
                      </div>
                          
                    </div>
                    </div>
                   <div class="span4">
                    <div class="control-group">
                        <label class="control-label" for="your-name"><b>Mobile No.</b></label>
                      <div class="controls controls-row">
                        <input id="" type="text" name="mobile" value="<?php echo $row2["mobile"];?>" class="form-control validate[required] text-input span12">
                      </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label" for="your-name"><b>Email ID</b></label>
                      <div class="controls controls-row">
                         <input id="" type="text" name="email" value="<?php echo $row2["email"];?>" class="form-control validate[required] text-input span12">
                      </div>
                    </div>
                      <div class="control-group">
                          <label class="control-label" for="your-name"><b>Address</b></label>
                      <div class="controls controls-row">
                        <textarea class="input-block-level no-margin" name="add" class="form-control validate[required] text-input"><?php echo $row2["address"];?></textarea>
                      </div>
                    </div>
                    
                    
                  </div>
                  <div class="span4">
                      <div class="control-group">
                          <label class="control-label" for="your-name"><b>Course Type</b></label>
                      <div class="controls controls-row">
                           <select class="form-control validate[required] text-input input-block-level" name="course">
                            <option value="<?php echo $row2["course_type"];?>"><?php echo $row2["course_type"];?></option>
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
                          <label class="control-label" for="your-name"><b>Duration</b></label>
                      <div class="controls controls-row">
                        <select class="form-control validate[required] text-input  input-block-level" name="duration">
                          <option value="<?php echo $row2["duration"];?>"><?php echo $row2["duration"];?></option>
                          <?php
                          $query="select * from duration";
                          $row=mysqli_query($link,$query);
                          while($row1 = mysqli_fetch_array($row)) {
                             ?>
                          <option value="<?php echo $row1["duration_name"];?>"><?php echo $row1["duration_name"];?></option>
                       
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
                     
                      <button type="submit" name="trainee" class="btn btn-success"onClick="return validatefrm();">Update</button>
                    
                      <button type="submit" class="btn  btn-danger"><a href="javascript:close_window();">Cancel</a></button>
                      
                                
                      <div class="clearfix"></div>
                      </div>
                    </div>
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
                $dob=$_POST['day'];
                $doj=$_POST['d'];
                $i = $_REQUEST['id'];
                $query="update trainee set name ='$trainee',fname='$fathername',dob='$dob',doj='$doj',gender='$gender',mobile='$mobile',email='$email',address='$address',course_type='$c_type',duration='$d_type 'where id ='$i'";
                $row=mysqli_query($link,$query);
              
                if($row>0)
                {
                   
                   echo "<script>alert('Data Insert Sucessfully')</script>";
                     echo("<script>location.href ='ManageTrainee.php';</script>");
                    // header('location:ManageTrainee.php');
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
		$("#edit").validationEngine('attach');
	});
	function validatefrm(){
		if($("#edit").validationEngine('validate'))
		{
                    return true;
		}
                else
                return false;
	}
</script>
<script type="text/javascript">
    function close_window() {
    if (confirm("Close Window?")) {
    close();
  }
}
</script>
</body>
</html>
