<?php
 include("admin/include/header.php"); 
 include('config/config.php'); 

 //fetch count supervisor 
 $fetchAllStudnets= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails"));

//fetch count Labour
 $fetchMales= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where gender='Male'"));

//fetch count sites 
 $fetchFemales= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where gender='Female'"));


//  Class Wise Count
$fetch_class_1= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where class='1'"));
$fetch_class_2= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where class='2'"));
$fetch_class_3= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where class='3'"));
$fetch_class_4= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where class='4'"));
$fetch_class_5= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where class='5'"));
$fetch_class_6= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where class='6'"));
$fetch_class_7= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where class='7'"));
$fetch_class_8= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where class='8'"));
$fetch_class_9= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where class='9'"));
$fetch_class_10= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where class='10'"));


//Caste Religion Data
$fetch_class_hindu= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where religion='Hindu'"));
$fetch_class_muslim= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where religion='Muslim'"));
$fetch_class_sikh= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where religion='Sikh'"));
$fetch_class_christian= mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from lcdetails where religion='Christian'"));


?>
<!-- End of Sidebar -->
<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <!-- Main Content -->
    <div id="content">
        <?php include("admin/include/topToolBar.php");?>
        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                <!-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                        class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> -->
            </div>
            <!-- Content Row -->
            <div class="row">
                <!-- Earnings (Monthly) Card Example -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">

                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total
                                        Students</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $fetchAllStudnets['count(*)'];?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Earnings (Monthly) Card Example -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Girls
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $fetchFemales['count(*)'];?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-female fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Boys
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $fetchMales['count(*)'];?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-male fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            

            
            </div>

            <!-- Content Row -->

            <!-- <div class="row">

                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                            <h6 class="m-0 font-weight-bold text-primary">Present Supervisors and Labour</h6>
                          
                        </div>
                        <div class="card-body">
                            <div class="chart-area">
                                <div class="table-responsive">
                                    <?php 
                                        $fetchSiteSupervisor=mysqli_query($connection,"SELECT attendance.supervisorId,attendance.siteId,sites.siteName,users.userName FROM `attendance` inner join sites on sites.id=attendance.siteId inner join users on users.id=attendance.supervisorId where userTypeId=1 and date=curdate()");
                                    ?>
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Site Name</th>
                                                <th>Supervisor Name</th>
                                                <th>Present Labour</th>

                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                    while($row=mysqli_fetch_assoc($fetchSiteSupervisor)) {
                                    
                                      $fetchPresentLabours=mysqli_query($connection,"SELECT attendance.userId,users.userName FROM `attendance` inner join users on users.id=attendance.userId where supervisorId='".$row['supervisorId']."' and siteId='".$row['siteId']."' and userTypeId=2 and date=curdate()");
                                      $numRows=mysqli_num_rows($fetchPresentLabours);
                                    if($numRows==0)
                                    {
                                      $numRows=1;
                                    }
                                      
                                    ?>
                                            <tr>
                                                <td rowspan='<?php echo $numRows;?>'><?php echo $row['siteName'];?></td>
                                                <td rowspan='<?php echo $numRows;?>'><?php echo $row['userName'];?></td>

                                                <?php
                                            while($row1=mysqli_fetch_assoc($fetchPresentLabours))
                                            {
                                              ?>

                                                <td><?php echo $row1['userName']?></td>

                                            </tr>
                                            <?php

                                            }
                                           
                                            if($numRows==0)
                                            {
                                              ?>

                                            <?php
                                            }
                                            
                                            ?>

                                            <?php
                    }
                      ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
            </div> -->

            <!--Absent labour and supervisor-->
            <div class="row">

<!-- Absent Supervisor -->
  <div class="col-xl-6 col-lg-6">
    <div class="card shadow mb-4">
        <!-- Card Header - Dropdown -->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Class Wise Report</h6>
            <!-- <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                </div>
            </div> -->
        </div>
        <!-- Card Body -->
        <div class="card-body">
            <div class="">
                <div class="table-responsive">
                    <?php 
                       $fetchAbsentSupervisor=mysqli_query($connection,"SELECT users.userName,users.typeId FROM `users` WHERE id not in (select userId from attendance where userTypeId=1 and date=curdate()) and typeId=1");
                   ?>
                    <table class="table table-bordered" id="dataTable1" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>No. of Student</th>
                                

                            </tr>
                        </thead>

                        <tbody>

                    
                    
                            <tr>
                                <td><?php echo "1";?></td>
                                <td ><?php echo $fetch_class_1['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "2";?></td>
                                <td ><?php echo $fetch_class_2['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "3";?></td>
                                <td ><?php echo $fetch_class_3['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "4";?></td>
                                <td ><?php echo $fetch_class_4['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "5";?></td>
                                <td ><?php echo $fetch_class_5['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "6";?></td>
                                <td ><?php echo $fetch_class_6['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "7";?></td>
                                <td ><?php echo $fetch_class_7['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "8";?></td>
                                <td ><?php echo $fetch_class_8['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "9";?></td>
                                <td ><?php echo $fetch_class_9['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "10";?></td>
                                <td ><?php echo $fetch_class_10['count(*)'];?></td>
                            </tr>


                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
  </div>
<!-- EndAbsent Supervisor -->
<!--Absent Labours-->
<div class="col-xl-6 col-lg-6">
    <div class="card shadow mb-4">
        <!-- Card Header - Dropdown -->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Religion Wise Report</h6>
            <!-- <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                </div>
            </div> -->
        </div>
        <!-- Card Body -->
        <div class="card-body">
            <div class="">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable2" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Religion</th>
                                <th>Number Of Students</th>
                                

                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td><?php echo "Hindu"?></td>
                                <td ><?php echo $fetch_class_hindu['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "Muslim"?></td>
                                <td ><?php echo $fetch_class_muslim['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "Sikh"?></td>
                                <td ><?php echo $fetch_class_sikh['count(*)'];?></td>
                            </tr>

                            <tr>
                                <td><?php echo "Christian"?></td>
                                <td ><?php echo $fetch_class_christian['count(*)'];?></td>
                            </tr>
                         
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
  </div>
<!--End absent labours-->


</div>
            <!-- End Absent labour and supervisor-->




            <!-- Footer -->
            <?php include("admin/include/footer.php");?>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
    <?php include("admin/include/footerInclude.php");?>

    <script>
    $(document).ready(function() {
        $('#dataTable1').DataTable();
        $('#dataTable2').DataTable();
    });
    </script>