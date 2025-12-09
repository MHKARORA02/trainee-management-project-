<?php
ini_set('display_errors',0);
require_once("controls/clsLicense.php");
$permissions=explode('^',$_SESSION['LoginInfo']['Permissions']);
?>
<div id="sidebar" class="fixed">
  <div id="sidebar-shortcuts">
    <div id="sidebar-shortcuts-large">
      <button class="btn btn-small btn-success" title="Clients" onclick="window.location='ManageClients.php'"> <i class="icon-shopping-cart"></i> </button>
      <button class="btn btn-small btn-info" title="Email Templates" onclick="window.location='ManageTemplates.php'"> <i class="icon-envelope"></i> </button>
      <button class="btn btn-small btn-warning" title="Users" onclick="window.location='ManageUsers.php'"> <i class="icon-user"></i> </button>
      <button class="btn btn-small btn-danger" title="Roles" onclick="window.location='ManageRoles.php'"> <i class="icon-filter"></i> </button>
    </div>
    <div id="sidebar-shortcuts-mini"> <span class="btn btn-success"></span> <span class="btn btn-info"></span> <span class="btn btn-warning"></span> <span class="btn btn-danger"></span> </div>
  </div>
  <!--#sidebar-shortcuts-->
  <ul class="nav nav-list">
    <?php if(in_array('dashboard',$permissions)) { ?>
	<li <?php echo (basename($_SERVER['PHP_SELF'])=='dashboard.php'?"class=\"active\"":"") ?>> <a href="dashboard.php"> <i class="icon-dashboard"></i> <span>Dashboard</span> </a> </li>
	<?php } ?>
    <?php if(in_array('studycenter',$permissions)) { ?>
	<li <?php echo (basename($_SERVER['PHP_SELF'])=='StudyCenter.php'?"class=\"open active\"":"") ?>> <a href="#"> <i class="icon-shopping-cart"></i> <span>Add Study Center</span></a>
    </li>
	<?php } ?>
	<?php if(in_array('session',$permissions) || in_array('university',$permissions) || in_array('program',$permissions) || in_array('course',$permissions) || in_array('coursefee',$permissions) || in_array('subject',$permissions) || in_array('evaluator',$permissions)) { ?>
	<li <?php echo (basename($_SERVER['PHP_SELF'])=='Session.php'?"class=\"open active\"":(basename($_SERVER['PHP_SELF'])=='University.php'?"class=\"open active\"":(basename($_SERVER['PHP_SELF'])=='Program.php'?"class=\"open active\"":(basename($_SERVER['PHP_SELF'])=='Courses.php'?"class=\"open active\"":(basename($_SERVER['PHP_SELF'])=='CourseFee.php'?"class=\"open active\"":(basename($_SERVER['PHP_SELF'])=='Subject.php'?"class=\"open active\"":(basename($_SERVER['PHP_SELF'])=='Evaluator.php'?"class=\"open active\"":""))))))); ?>> <a href="#" class="dropdown-toggle"> <i class="icon-folder-open"></i> <span>Masters</span> <b class="arrow icon-angle-down"></b> </a>
      <ul class="submenu">
	  	<?php if(in_array('session',$permissions)) { ?>
	  	<li <?php echo (basename($_SERVER['PHP_SELF'])=='Session.php'?"class=\"active\"":""); ?>> <a href="Session.php"> <i class="icon-double-angle-right"></i> Session</a> </li>
		<?php } ?>
		<?php if(in_array('university',$permissions)) { ?>
		<li <?php echo (basename($_SERVER['PHP_SELF'])=='University.php'?"class=\"active\"":""); ?>> <a href="University.php"> <i class="icon-double-angle-right"></i> University</a> </li>
		<?php } ?>
		<?php if(in_array('program',$permissions)) { ?>
		<li <?php echo (basename($_SERVER['PHP_SELF'])=='Program.php'?"class=\"active\"":""); ?>> <a href="Program.php"> <i class="icon-double-angle-right"></i> Program</a> </li>
		<?php } ?>
		<?php if(in_array('course',$permissions)) { ?>
		<li <?php echo (basename($_SERVER['PHP_SELF'])=='Courses.php'?"class=\"active\"":""); ?>> <a href="Courses.php"> <i class="icon-double-angle-right"></i> Course</a> </li>
		<?php } ?>
		<?php if(in_array('coursefee',$permissions)) { ?>
		<li <?php echo (basename($_SERVER['PHP_SELF'])=='CourseFee.php'?"class=\"active\"":""); ?>> <a href="CourseFee.php"> <i class="icon-double-angle-right"></i> Course Fee</a> </li>
		<?php } ?>
		<?php if(in_array('subject',$permissions)) { ?>
		<li <?php echo (basename($_SERVER['PHP_SELF'])=='Subject.php'?"class=\"active\"":""); ?>> <a href="Subject.php"> <i class="icon-double-angle-right"></i> Subject</a> </li>
		<?php } ?>
		<?php if(in_array('evaluator',$permissions)) { ?>
		<li <?php echo (basename($_SERVER['PHP_SELF'])=='Evaluator.php'?"class=\"active\"":""); ?>> <a href="Evaluator.php"> <i class="icon-double-angle-right"></i> Exam Evaluator</a> </li>
		<?php } ?>
      </ul>
    </li>
	<?php } ?>
	<?php if(in_array('reportmanagement',$permissions)) { ?>
	<li <?php echo (basename($_SERVER['PHP_SELF'])=='ManageReports.php'?"class=\"open active\"":"") ?>> <a href="ManageReports.php"> <i class=" icon-print"></i> <span>Report Management</span></a>
    </li>
	<?php } ?>
	<?php if(in_array('usermanagement',$permissions)) { ?>
	<li <?php echo (basename($_SERVER['PHP_SELF'])=='ManageUsers.php'?"class=\"open active\"":"") ?>> <a href="ManageUsers.php"> <i class="icon-user"></i> <span>Manage Users</span></a></li>
	<?php } ?>
	<?php if(in_array('rolesmanagement',$permissions)) { ?>
	<li <?php echo (basename($_SERVER['PHP_SELF'])=='ManageRoles.php'?"class=\"open active\"":"") ?>> <a href="ManageRoles.php"> <i class="icon-filter"></i> <span>Manage Roles</span></a></li>
	<?php } ?>
	<?php if(in_array('forma',$permissions)) { ?>
	<li <?php echo (basename($_SERVER['PHP_SELF'])=='FormA.php'?"class=\"open active\"":"") ?>> <a href="#"> <i class="icon-file"></i> <span>Prepare Form A</span></a></li>
	<?php } ?>
	<?php if(in_array('advancesearch',$permissions)) { ?>
	<li <?php echo (basename($_SERVER['PHP_SELF'])=='AdvanceSearch.php'?"class=\"open active\"":"") ?>> <a href="#"> <i class="icon-search"></i> <span>Advance Search</span></a></li>
	<?php } ?>
  </ul>
  <!--/.nav-list-->
  <div id="sidebar-collapse"> <i class="icon-double-angle-left"></i> </div>
  <ul class="nav nav-list">
  	<li class="active"> <a href="#" class="dropdown-toggle"><i class="icon-info-sign"></i> <span>Info</span> </a>
		<ul class="submenu">
        <li > <a href="#"> <i class="icon-double-angle-right"></i> Version 1.0.1</a> </li>
		<li > <a href="#"> <i class="icon-double-angle-right"></i> Valid Upto <?php $objL=new License(); echo date('d M, Y',strtotime($objL->getValue('LicenseTo')));  ?></a> </li>
		</ul>
	</li>
  </ul>
</div>
