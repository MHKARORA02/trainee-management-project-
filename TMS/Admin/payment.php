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
    <title>Payment</title>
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
            <form class="form-horizontal no-margin" method="post"id="pay" >
            <div class="widget">
              <div class="widget-header">
                <div class="title"> <span class="fs1" aria-hidden="true" data-icon="&#xe14a;"></span>Full Details of Trainee</div>
                <!--<div class="add_enquiry"><a href="ManageTrainee.php">Back</a></div>-->
              </div>
              <div class="widget-body">
                <div class="control-group">
                  <div class="span4">
                      <div class="control-group">
                        <label class="control-label" for="your-name" ><b>Trainee id</b></label>
                      <div class="controls controls-row">
                          <input type="text" name="traineeid" value="<?php echo $row2["t_id"];?>" readonly/>
                      </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label" for="your-name" ><b>Trainee Name</b></label>
                      <div class="controls controls-row">
                        <label class="" for="your-name" ><?php echo $row2["name"];?></label>
                      </div>
                    </div>
                    <div class="control-group">
                        <label class="control-label" for="your-name"><b>F.Name</b></label>
                      <div class="controls controls-row">
                        <label class="" for="your-name" ><?php echo $row2["fname"];?></label>
                      </div>
                    </div>
                      <div class="control-group">
                      <div>
                          <label class="control-label" for="your-name"><b>DOJ</b></label>
                          <div class="controls controls-row">
                              <label class="" for="your-name" ><?php echo $row2["doj"];?></label> 
                      </div>
                      </div>
                      </div>
                    </div>
                   <div class="span4">
                    <div class="control-group">
                        <label class="control-label" for="your-name"><b>Email ID</b></label>
                      <div class="controls controls-row">
                         <label class="" for="your-name" ><?php echo $row2["email"];?></label>
                      </div>
                    </div>
                       <div class="control-group">
                          <label class="control-label" for="your-name"><b>Course Type</b></label>
                      <div class="controls controls-row">
                           <label class="" for="your-name" ><?php echo $row2["course_type"];?></label>
                      </div>
                    </div>
                      <div class="control-group">
                          <label class="control-label" for="your-name"><b>Duration</b></label>
                      <div class="controls controls-row">
                        <label class="" for="your-name" ><?php echo $row2["duration"];?></label>
                      </div>
                    </div>
                   </div>
                  <div class="span4">
                      <div class="control-group">
                      <div>
                          <label class="control-label" for="your-name">Date of Fee</label>
                          <div class="form-control  text-input controls controls-row">
                              <input type="date" name="dof" class="validate[required]">
                      </div>
                          
                       </div>
                      </div>
                      <div class="control-group">
                      <label class="control-label" for="your-name">Amount</label>
                      <div class="form-control text-input controls controls-row">
                        <input id="your-name" type="text" name="amount" class="span12  validate[required]">
                      </div>
                    </div>
                   </div>
                </div>
              </div>
            </div>
                <div class="form-actions no-margin span12 b_top">
            <div class="form-actions no-margin pull-right">
                     
                      <button type="submit" name="add" class="btn btn-success" onclick="return validatefrm();">Add Amount</button>
                      <div class="clearfix"></div>
                      </div>
                    </div>
          </form>
                  <?php
            if(isset($_POST['add']))
             {
                $traineeid=$_POST['traineeid'];
                $dateoffee=$_POST['dof'];
                $amount=$_POST['amount'];
                $query="insert into fee set t_id='$traineeid',date_of_fee='$dateoffee',amount='$amount'";
                $row=mysqli_query($link,$query);
                if($row>0)
                {
                    echo "<script>alert('Data Insert Sucessfully')</script>";
                }
                else 
                {
                    echo "<script>alert('Data  Not Insert Sucessfully')</script>";
                }
             }
            
            ?>
            <div class="span12">
            <form class="form-horizontal no-margin" method="post">
            <div class="widget">
              <div class="widget-header">
                <div class="title"> <span class="fs1" aria-hidden="true" data-icon="&#xe14a;"></span>Full Fee Structure</div>
                
              </div>
              <div class="widget-body">
                <div class="control-group">
                  <div class="span4">
                    <div class="control-group">
                        <label class="control-label" for="your-name"><b>Till Payment Received</b></label>
                      <div class="controls controls-row">
                        <label class="" for="your-name"></label>
                      </div>
                    </div>
                       <div class="span10">
                    <div class="control-group">
                      <div>
                         
                          <table border="1">
                              <tr>
                                  <th>Amount(Rs.)</th>
                                  <th>Date</th>
                                  <th>Action</th>
                              </tr>
                               <?php
                                    $traineeid=$_REQUEST['t_id'];
                                    $query="select * from fee where t_id='$traineeid'";
                                    $row=  mysqli_query($link,$query);
                                    while ($row1 = mysqli_fetch_array($row)) 
                                {
                                ?>
                                    <tr>
                                        <td><?php echo $row1["amount"];?></td>
                                        <td><?php echo $row1["date_of_fee"];?></td>
                                        <td>Delete</td>
                                    </tr>
                              <?php
                                }
                              ?>
                          </table>
                      </div>
                      </div>  
                  </div>
                  </div>
                   
                    
              </div>
            </div>
          
          </div>
    
             
             </form>   
                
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
		$("#pay").validationEngine('attach');
	});
	function validatefrm(){
		if($("#pay").validationEngine('validate'))
		{
                    return true;
		}
                else
                return false;
	}
</script>
    	
  </body>
</html>
