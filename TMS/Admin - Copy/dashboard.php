   <?php
   session_start();

   if (!isset($_SESSION['username'])) {
   header('Location: ../index.php');
   
    }

?>
<html lang="en">
    <head>
<meta charset="utf-8" />
<meta name="author" content="Srinu Basava" />
<meta content="width=device-width, initial-scale=1.0, user-scalable=no" name="viewport" />
<meta name="description" content="StartUp Admin UI" />
<meta name="keywords" content="StartUp Admin UI, Admin UI, Admin Dashboard, Srinu Basava, Best admin UI, Best backend UI, Best Dashboard, Responsive admin UI, Responsive dashboard, Responsive Backend, Mobile admin, Mobile Backend, Mobile Dashboard" />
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
<link href="icomoon/style.css" rel="stylesheet" />


<link href="css/nvd-charts.css" rel="stylesheet" />


<link href="css/main.css" rel="stylesheet" />


<link href='css/fullcalendar/fullcalendar.css' rel='stylesheet' />
<link href='css/fullcalendar/fullcalendar.print.css' rel='stylesheet' media='print' />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" /></head>
<body>
<?php include('includes\top-header.php'); ?>
<div class="container-fluid">
    <?php include('includes\left-menu.php'); ?>
   <div class="dashboard-wrapper">
   <?php include('includes\header.php');  ?>

<div class="main-container">
<div class="navbar hidden-desktop">
<div class="navbar-inner">
<div class="container">
<a data-target=".navbar-responsive-collapse" data-toggle="collapse" class="btn btn-navbar">
  <span class="icon-bar"></span>
  <span class="icon-bar"></span>
  <span class="icon-bar"></span>
</a>
</div>
</div>
</div>
<form name="loginform" id="loginform" method="post" action="">
<div class="page-header">

              <div class="row-fluid" >

<div class="span12" style="margin-left:0;">

               
<div class="row" style="text-align:center;">
<div class="span12">
<div class="controls">
<label class="control-label">&nbsp;</label>
<div class="control-group">

</div>
</div>	
</div>
</div>

</div>
<div class="span12" style="text-align:center; min-height:350px;">
 <h2 style="text-align:center;width:100%;">Welcome to the Admin Dashboard !</h2>
</div>
</div>


<div class="hr hr32 hr-dotted"></div>
<div style="text-align:center;">Design & Developed By <a href="http://www.intouchgroup.in" target="_blank">Intouch Quality Services Pvt. Ltd.</a></div>
    <div class="clearfix"></div>
  </div>



</div>
</div><!-- dashboard-container -->
</div><!-- container-fluid -->

<script src="js/jquery.min.js"></script>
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

<script>
(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
})(window,document,'script','http://www.google-analytics.com/analytics.js','ga');

ga('create', 'UA-41161221-1', 'srinu.me');
ga('send', 'pageview');

</script>
<link rel="stylesheet" href="css/validationEngine.jquery.css" type="text/css"/>
<script src="js/jquery-ui-1.10.3.custom.js"></script>
<script src="js/languages/jquery.validationEngine-en.js" type="text/javascript" charset="utf-8"></script>
<script src="js/jquery.validationEngine.js" type="text/javascript" charset="utf-8"></script>
<script type="text/javascript">
        $(document).ready(function(){
                $("#loginform").validationEngine('attach');
        });

        function validate()
        {
                if($("#loginform").validationEngine('validate'))
                {
                        var sccode=$("#sccode").val();
                        $.post("ajax/ajax_login.php",{
                                q:'sclogin',
                                sccode:sccode,
                                },function(data){
                                window.location.href=data;
                        });
                }
        }
</script>

</body>
</html>