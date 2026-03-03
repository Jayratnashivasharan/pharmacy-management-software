<?php session_start();

if(isset($_SESSION['USERID']))
{

 $userTypeId=$_SESSION['USERTYPEID'];
 $userId=$_SESSION['USERID'];
 if($userTypeId == 3) {
   $user = $_SESSION['FULLNAME'];
 }else if($userTypeId == 1) {
   $user =$_SESSION['FULLNAME'];
 }else if($userTypeId == 4) {
  $user = $_SESSION['FULLNAME'];
}
 ?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>School</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
  <style>
body {font-family: Arial, Helvetica, sans-serif;}

<style>
.space {
    letter-spacing: 3px;
}
hr{
    border-top: 2px solid rgb(0, 0, 0);
    padding: 0px 20px;
}
.box {
    border: 2px solid rgb(0, 0, 0);
}

.all-data {
    padding-left:75px;
    padding-right:10px;
}
.certificate-body {
    margin-top: 30px;
    /* background-color:white; */
    color:black;
}
</style>


</style>
</head>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="viewLC.php">
        <div class="sidebar-brand-icon">
          <!-- <i class="fas fa-laugh-wink"></i> -->
          <img src="./img/logo.png" alt="" height="60px">
        </div>
        <!-- <div class="sidebar-brand-text mx-3">Admin</div> -->
      </a>
      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <?php 
       if($userTypeId==4)
       {
         ?>
        <li class="nav-item active">
        <a class="nav-link" href="addVehicalReading.php">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span></a>
      </li>
      <?php
       }
       else if($userTypeId==1)
       {
      ?>
      <li class="nav-item active">
        <a class="nav-link" href="dashboardSupervisor.php">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span></a>
      </li>
      <?php
       }
       else{
      ?>
      <li class="nav-item active">
        <a class="nav-link" href="dashboard.php">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span></a>
      </li>
      <?php

       }
      ?>

      <!-- Divider -->
      <hr class="sidebar-divider">
      <!-- Heading -->
      <!-- <div class="sidebar-heading">
        Attendance
      </div> -->

      <!-- Nav Item - Pages Collapse Menu -->
      <?php if(($userTypeId == 3) || ($userTypeId == 1)) { ?>
      
      <?php } ?>

      <?php if(($userTypeId == 4) || ($userTypeId == 3))  { ?>
     
      <?php }?>  
      <?php if(($userTypeId == 3) || ($userTypeId == 1))  { ?>
     
      <?php }?>  
      <?php if($userTypeId == 3 ){ ?>
      <!-- Divider -->
     

      <!--LC Form-->
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#LCPages" aria-expanded="true" aria-controls="collapsePages">
          <i class="fas fa-certificate"></i>
          <span>Certificate</span>
        </a>
        <div id="LCPages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="viewLC.php">Leaving Certificate</a>
            <a class="collapse-item" href="viewLC.php">Bonafide Certificate</a>
          </div>
        </div>
      </li>
      <!--End Lc form-->
      
      <!--LC Form-->
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#studentDrop" aria-expanded="true" aria-controls="collapsePages">
          <i class="fas fa-fw fa-user"></i>
          <span>Stundent</span>
        </a>
        <div id="studentDrop" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="addLc.php">Add</a>
            <a class="collapse-item" href="viewAllStudent.php">All student</a>
          </div>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#studentReport" aria-expanded="true" aria-controls="collapsePages">
          <i class="fa fa-file"></i>
          <span>Report</span>
        </a>
        <div id="studentReport" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="studentReport.php">Student Report</a>
            
          </div>
        </div>
      </li>
      <!--End Lc form-->
      <?php } ?>

        

      <hr class="sidebar-divider d-none d-md-block">

    
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <?php
}
else{
  header("Location:./index.php");
}
    ?>