<?php
 include("admin/include/header.php"); 
 include('config/config.php');
?>
<!--<style>
label{
    padding: 10px;
    background: red; 
    display: table;
    color: #fff;
     }



input[type="file"] {
    display: none;
}
</style>-->
<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <!-- Main Content -->
    <div id="content">
        <?php include("admin/include/topToolBar.php");?>
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Attendance</h1>
                <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                        class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
            </div>
        

            <!-- ++++++++++++++++++++++ Start attendance +++++++++++++++++++++++ -->
            <!-- start supervisor attendance -->
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Supervisor Attendance -
                                <?php echo date("d-M-Y")?></h6>
                            <div class="dropdown no-arrow">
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
                            </div>
                        </div>
                        <?php  $isAttendance=mysqli_query($connection,"select count(*) as count,siteId from attendance where userId =$userId and date = curdate()");
                                                        
                                                        while($row = mysqli_fetch_assoc($isAttendance)) {
                                                           $attendanceCount= $row['count'];
                                                           $supervisorSite=$row['siteId'];
                                                         } ?>
                        <div class="card-body">
                            <div class="col-md-8 offset-md-2">
                                <form class="user" name="attendace" id="attendace">
                                    <div class="form-group row">
                                        <div class="col-sm-6 mb-3 mb-sm-0">

                                            <?php if($userTypeId == 3) { 
                                                $fetchSupervisor=mysqli_query($connection,"select * from users where typeId=1 and isActive=0");
                                            ?>
                                            <select name="userId" id="userId" class="form-control">
                                                <option value="0">-- Select Supervisor --</option>
                                                <?php
                                                  while($row=mysqli_fetch_assoc($fetchSupervisor)) { ?>
                                                <option value="<?php echo $row['id'];?>"><?php echo $row['userName'];?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                                  <?php }else if($userTypeId == 1) {
                                                    $fetchSupervisor=mysqli_query($connection,"select * from users where typeId=1 and id=$userId and isActive=0");
                                                    ?>
                                                    <select name="userId" id="userId" class="form-control">
                                                        <?php
                                                        while($row=mysqli_fetch_assoc($fetchSupervisor)) { ?>
                                                        <option value="<?php echo $row['id'];?>"><?php echo $row['userName'];?>
                                                        </option>
                                                        <?php } ?>
                                                    </select>
                                                        <?php }?>
                                        </div>
                                        <div class="col-sm-6 mb-3 ">
                                            <?php 
                                                $fetchSite=mysqli_query($connection,"select * from sites where active=0");
                                              ?>
                                            <select name="siteId" id="siteId" class="form-control">
                                                <option value="0">-- Select Site --</option>
                                                <?php while($row=mysqli_fetch_assoc($fetchSite)) {?>
                                                <option readonly value="<?php echo $row['id'];?>"><?php echo $row['siteName'];?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                            <input type="file" name="fileToUpload" id="fileToUpload"
                                                class="form-control">
                                        </div>
                                        <input type="hidden" id="lattitude" name="lattitude" />
                                        <input type="hidden" id="longitude" name="longitude" />
                                        <input type="hidden" id="hiddenSupervisor" name="hiddenSupervisor" />
                                    </div>
                                    <p id="loc"></p>
                                    <div id="result"></div>
                                    <?php if($attendanceCount == 1){?>
                                    <input type="submit" disabled class="btn btn-primary btn-user btn-block"
                                         value="Add"></input>
                                    <?php } else { ?>
                                        <input type="submit" class="btn btn-primary btn-user btn-block"
                                        value="Add"></input>
                                    <?php } ?>
                                </form>
                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end supervisor attendance -->
            
            <!--start Labour Attendance -->
            <!--start Supervisor -->
            <?php if( $attendanceCount == 1 && $userTypeId == 1){ ?>
                <div class="row">
                    <div class="col-xl-12 col-lg-12">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Labour Details - <?php echo date('d-M-Y')?></h6>
                            </div>
                            <?php $fetchLabourInfo=mysqli_query($connection,"Select * from users u Where u.id not in ( select a.userid from attendance a where date = curdate() ) and typeId = 2"); ?>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Labour</th>
                                                <th>Site</th>
                                                <th>Expenses</th>
                                                <th>Present</th>
                                                <th>Absent</th>
                                                <!-- <th>Edit</th> -->
                                            </tr>
                                        </thead>
                                    
                                        <tbody>
                                            <?php
                                                    $count=1;
                                                    while($labourData=mysqli_fetch_assoc($fetchLabourInfo)) {
                                                    ?>
                                            <tr>
                                                <td><?php echo $labourData['userName'];?></td>
                                                <td><?php if($userTypeId == 3) {
                                                        $fetchSite=mysqli_query($connection,"select * from sites");
                                                    ?>
                                                    <select name="siteName_<?php echo $count;?>" id="siteName_<?php echo $count;?>" class="form-control" onchange="funChangeFields('<?php echo $count;?>');">
                                                        <option value="0">-- Select Site --</option>
                                                        <?php
                                                            while($row=mysqli_fetch_assoc($fetchSite)) {
                                                        ?>
                                                        <option value="<?php echo $row['id'];?>"><?php echo $row['siteName'];?>
                                                        </option>
                                                        <?php } ?>
                                                    </select>
                                                        <?php } else if($userTypeId == 1) {
                                                        
                                                            if($attendanceCount == 1) { 
                                                                    $fetchSite=mysqli_query($connection,"select * from sites where id=$supervisorSite");
                                                                ?>
                                                                    <select name="siteName_<?php echo $count;?>" id="siteName_<?php echo $count;?>" class="form-control" onchange="funChangeFields('<?php echo $count;?>');">
                                                                    <?php
                                                                        while($row=mysqli_fetch_assoc($fetchSite)) {
                                                                    ?>
                                                                    <option value="<?php echo $row['id'];?>"><?php echo $row['siteName'];?>
                                                                    </option>
                                                                    <?php } ?>
                                                                </select>
                                                            <?php }
                                                            }
                                                        ?>
                                                </td>
                                                <td>
                                                <input type="text" id="expenses_<?php echo $count;?>" name="expenses_<?php echo $count;?>"  class="form-control">
                                                </td>
                                                <td>
                                                    <input type="button" id="edit" name="present" value="Present"
                                                        onclick="onAttendanceLabour('<?php echo $labourData['id']; ?>',1,<?php echo $count;?>)"
                                                        data-target="#supervisorEditModal"
                                                        class="btn btn-success btn-user btn-block">
                                                </td>
                                                <td>
                                                    <input type="button" id="edit" name="present" value="Absent"
                                                        onclick="onAttendanceLabour('<?php echo $labourData['id']; ?>',0,<?php echo $count;?>)"
                                                        data-target="#supervisorEditModal"
                                                        class="btn btn-danger btn-user btn-block">
                                                </td>
                                                <!-- <td>
                                                    <input type="button" id="edit" name="Edit" value="Edit" data-toggle="modal"
                                                        onclick="onEditUser('<?php echo $row['id']; ?>',2)"
                                                        data-target="#supervisorEditModal"
                                                        class="btn btn-primary btn-user btn-block" />
                                                </td> -->
                                            </tr>
                                            <?php 
                                                $count++;
                                                } ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- End labour attendance -->
                                <!-- /.container-fluid -->
                            </div>
                            <!-- End of Main Content -->
                            <!-- Footer -->
                            <?php include("admin/include/footer.php");?>
                            <!-- End of Footer -->
                        </div>
                    </div>
                </div>
            <?php } ?>
            <!--End Supervisor -->
            <!--Start admin -->
            <?php if( $userTypeId == 3 ){ ?>
                <div class="row">
                    <div class="col-xl-12 col-lg-12">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Labour Details - <?php echo date('d-M-Y')?></h6>
                            </div>
                            <?php $fetchLabourInfo=mysqli_query($connection,"Select * from users u Where u.id not in ( select a.userid from attendance a where date = curdate() ) and typeId = 2"); ?>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Labour</th>
                                                <th>Site</th>
                                                <th>Expenses</th>
                                                <th>Present</th>
                                                <th>Absent</th>
                                                <!-- <th>Edit</th> -->
                                            </tr>
                                        </thead>
                                    
                                        <tbody>
                                            <?php
                                                    $count=1;
                                                    while($labourData=mysqli_fetch_assoc($fetchLabourInfo)) {
                                                    ?>
                                            <tr>
                                                <td><?php echo $labourData['userName'];?></td>
                                                <td><?php if($userTypeId == 3) {
                                                        $fetchSite=mysqli_query($connection,"select * from sites");
                                                    ?>
                                                    <select name="siteName_<?php echo $count;?>" id="siteName_<?php echo $count;?>" class="form-control" onchange="funChangeFields('<?php echo $count;?>');">
                                                        <option value="0">-- Select Site --</option>
                                                        <?php
                                                            while($row=mysqli_fetch_assoc($fetchSite)) {
                                                        ?>
                                                        <option value="<?php echo $row['id'];?>"><?php echo $row['siteName'];?>
                                                        </option>
                                                        <?php } ?>
                                                    </select>
                                                        <?php } else if($userTypeId == 1) {
                                                        
                                                            if($attendanceCount == 1) { 
                                                                    $fetchSite=mysqli_query($connection,"select * from sites where id=$supervisorSite");
                                                                ?>
                                                                    <select name="siteName_<?php echo $count;?>" id="siteName_<?php echo $count;?>" class="form-control" onchange="funChangeFields('<?php echo $count;?>');">
                                                                    <?php
                                                                        while($row=mysqli_fetch_assoc($fetchSite)) {
                                                                    ?>
                                                                    <option value="<?php echo $row['id'];?>"><?php echo $row['siteName'];?>
                                                                    </option>
                                                                    <?php } ?>
                                                                </select>
                                                            <?php }
                                                            }
                                                        ?>
                                                </td>
                                                <td>
                                                <input type="text" id="expenses_<?php echo $count;?>" name="expenses_<?php echo $count;?>"  class="form-control">
                                                </td>
                                                <td>
                                                    <input type="button" id="edit" name="present" value="Present"
                                                        onclick="onAttendanceLabour('<?php echo $labourData['id']; ?>',1,<?php echo $count;?>)"
                                                        data-target="#supervisorEditModal"
                                                        class="btn btn-success btn-user btn-block">
                                                </td>
                                                <td>
                                                    <input type="button" id="edit" name="present" value="Absent"
                                                        onclick="onAttendanceLabour('<?php echo $labourData['id']; ?>',0,<?php echo $count;?>)"
                                                        data-target="#supervisorEditModal"
                                                        class="btn btn-danger btn-user btn-block">
                                                </td>
                                                <!-- <td>
                                                    <input type="button" id="edit" name="Edit" value="Edit" data-toggle="modal"
                                                        onclick="onEditUser('<?php echo $row['id']; ?>',2)"
                                                        data-target="#supervisorEditModal"
                                                        class="btn btn-primary btn-user btn-block" />
                                                </td> -->
                                            </tr>
                                            <?php 
                                                $count++;
                                                } ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- End labour attendance -->
                                <!-- /.container-fluid -->
                            </div>
                            <!-- End of Main Content -->
                            <!-- Footer -->
                            <?php include("admin/include/footer.php");?>
                            <!-- End of Footer -->
                        </div>
                    </div>
                </div>
            <?php } ?>
            <!--End admin -->
            <!--start Labour Attendance -->
            <!-- ++++++++++++++++++++++ End attendance +++++++++++++++++++++++ -->    
</div>
        <!-- End of Page Wrapper -->
        <?php include("admin/include/footerInclude.php");?>
        <script>
        
        // labour data table
        $(document).ready(function() {
            $('#labourAttedanceTable').DataTable();
            showPosition();
        });

        // submit attendance function for the supervisor
        $(document).ready(function() {
            

            $("#attendace").submit(function(event) {
                event.preventDefault();
                var userId = $("#userId").val();
                var siteId = $("#siteId").val();
                var amount = $("#amount").val();
                var amountInfo = $("#amountInfo").val();
                var lattitude = $("#lattitude").val();
                var longitude = $("#longitude").val();
                $("#hiddenSupervisor").val(siteId);
                $fileToUpload = $("#fileToUpload").val();
               // alert("fileToUpload = " + $fileToUpload);
                var val = "userId="+userId+"&siteId="+siteId+"&lattitude="+lattitude+"&longitude="+longitude+"&fileToUpload="+$fileToUpload;
               // alert(val);
               if(userId==0)
               {
                   alert("please select userId");
                   return false;
               }
               if(siteId==0)
               {
                   alert("please select siteId");
                   return false;
               }
               
                $.ajax({
                    url: 'include/function.php?action=addAttendance',
                    type: 'post',
                    data: new FormData( this ),
                    processData: false,
					contentType: false,
                   // cache: false,
                    success: function(data) {
                     //   alert(data);
                        $("p").append(
                            "<strong>Your today's attendance is recorded!!</strong>");
                        alert("Your today's attendance is recorded!!");
                        window.location.reload();
                    },
                    error: function() {
                        alert("error");
                    }
                });
            });
        });
        // End submit attendance function for the supervisor 
          
        // Start Show postion function
        function showPosition(labourId,present) {
          //  event.preventDefault();
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var positionInfo = "Your current position is (" + "Latitude: " + position.coords.latitude +
                        ", " +
                        "Longitude: " + position.coords.longitude + ")";
                    document.getElementById("result").innerHTML = positionInfo;
                    $("#lattitude").val(position.coords.latitude);
                    $("#longitude").val(position.coords.longitude);
                });
            } else {
                alert("Sorry, your browser does not support HTML5 geolocation.");
            }
        }
        // End Show postion function

         // Onchange function for site Id
         function funChangeFields(count){
          // alert("test");
         var idSiteName = $("#siteName_"+count).val();
         var val="siteId="+idSiteName;
          //alert(idSiteName);
          console.log(idSiteName);

          $.ajax({
        url: 'include/function.php?action=checkSupervisor',
        type: 'post',
        data: val,
        success: function(data) {
           // alert(data);
           
          //  alert("User inserted successfully");
            if (data == 1) {
              $("p").append("<strong>There is no any supervisor is present on this site today!!</strong>");
                alert("There is no any supervisor is present on this site today!!");
                window.location.reload();
            }
            else{
                $("#hiddenSupervisor").val(data);
                alert("supervisorId="+ $("#hiddenSupervisor").val());
            }
        },
        error: function() {
            alert("error");
        }
    });

         } 
         //End Onchange function for site Id

        // Start Onpresent Function 
        function onAttendanceLabour(labourId,presentStatus,count) {
          var idSiteName = $("#siteName_"+count).val();
          var expenses = $("#expenses_"+count).val();
          console.log('labourId -'+labourId);
          console.log('presentStatus -'+presentStatus);
          console.log('Site Id-'+idSiteName);
          var supervisorId=$("#hiddenSupervisor").val();
         // alert("supervisorId New="+supervisorId);
          var val="labourId="+labourId+"&presentStatus="+presentStatus+"&siteId="+idSiteName+"&supervisorId="+supervisorId+"&expenses="+expenses;
          $.ajax({
        url: 'include/function.php?action=onAttendanceLabour',
        type: 'post',
        data: val,
        success: function(data) {
         //   alert(data);
          // $("#testarea").val(data);
          //  alert("User inserted successfully");
            if (data == 1) {
              $("p").append("<strong>Data is updated successfully!!</strong>");
                alert("Data is updated successfully!!");
                window.location.reload();
            }
        },
        error: function() {
            alert("error");
        }
    });

        }
        // End Onpresent Function 
         
      
        //end absent labour

       

      

////////////////////////////////////////////////////////


        // var x = $("#loc").val();

        // function getLocation() {
        //   if (navigator.geolocation) {
        //     navigator.geolocation.getCurrentPosition(showPosition, showError);
        //   } else { 
        //   //  x.innerHTML = "Geolocation is not supported by this browser.";
        //     $("p").append("<strong>Geolocation is not supported by this browser.</strong>");
        //   }
        // }

        // function showPosition(position) {
        //  // x.innerHTML = "Latitude: " + position.coords.latitude + 
        //  // "<br>Longitude: " + position.coords.longitude;
        //   $("#lattitude").val(position.coords.latitude);
        //   $("#longitude").val(position.coords.longitude);
        //  //alert("lattitude="+position.coords.latitude+" & longitude="+position.coords.longitude)
        // }

        // function showError(error) {
        //   switch(error.code) {
        //     case error.PERMISSION_DENIED:
        //     //  x.innerHTML = "User denied the request for Geolocation."
        //       $("p").append("<strong>User denied the request for Geolocation.</strong>");
        //       break;
        //     case error.POSITION_UNAVAILABLE:
        //     //  x.innerHTML = "Location information is unavailable."
        //       $("p").append("<strong>Location information is unavailable.</strong>");
        //       break;
        //     case error.TIMEOUT:
        //      // x.innerHTML = "The request to get user location timed out."
        //       $("p").append("<strong>The request to get user location timed out.</strong>");
        //       break;
        //     case error.UNKNOWN_ERROR:
        //      // x.innerHTML = "An unknown error occurred."
        //       $("p").append("<strong>An unknown error occurred.</strong>");
        //       break;
        //   }
        // }
        </script>
