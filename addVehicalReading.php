<?php
 include("admin/include/header.php"); 
 include('config/config.php');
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
          <div class="d-sm-flex align-items-right justify-content-between mb-4">
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
          </div>
  
           <!-- start vehical -->
           <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Vehicle Reading -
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
                        
                        <div class="card-body">
                            <div class="col-md-8 offset-md-2">
                                <form class="user" name="vehicleReading" id="vehicleReading">
                                    <div class="form-group row">
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                       <?php 
                                         $getCount=mysqli_query($connection,"select * from rideDetails where date=curdate()");
                                         $count=mysqli_num_rows($getCount);
                                        // echo $count;
                                         $getVehicle=mysqli_fetch_assoc(mysqli_query($connection,"select * from vehical where id=1"));
                                       ?>
                                        <input type="text" class="form-control" required id="vehicleName" name="vehicleName" value=<?php echo $getVehicle['vehicalName'];?> placeholder="Vehicle Name">
                                        </div>
                                        <div class="col-sm-6 mb-3 ">
                                        <input type="text" class="form-control" required id="vehicleNumber" name="vehicleNumber" value=<?php echo $getVehicle['number'];?> placeholder="Vehicle Number">
                                        </div>
                                        <div class="col-sm-6 mb-3 ">
                                        <input type="number" step="0.01" class="form-control" required id="startKm" name="startKm" value="" placeholder="Start Km">
                                        </div>
                                       
                                        <div class="col-sm-6 mb-3 ">                                        
                                        <input type="number" step="0.01" class="form-control" required id="endKm" name="endKm" value="" placeholder="End Km">
                                        </div>
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                        <span><b>Start Km Photo</b></span>                                        
                                            <input type="file" name="startKmPhoto" id="startKmPhoto"  class="form-control">
                                        </div>
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                        <span><b>End Km Photo</b></span>
                                            <input type="file" name="endKmPhoto" id="endKmPhoto"  class="form-control">
                                        </div>
                                        
                                    </div>

                                    
                                   
                                    <p></p>
                                    <?php
                                     if($count > 0)
                                     {   
                                       //echo "in if"                 
                                    ?>
                                    <span>The readings has been already updated for this vehicle.</span>
                                    <input type="submit" disabled class="btn btn-primary btn-user btn-block" value="Add"></input>
                                    <?php
                                     }
                                     else {
                                      // echo "in else"
                                       ?>
                                       
                                       <input type="submit"  class="btn btn-primary btn-user btn-block" value="Add"></input>
                                       <?php
                                     }
                                    ?>
                                    
                                </form>
                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end vehical -->
       
         
        <!-- /.container-fluid -->
      </div>
      <!-- End of Main Content -->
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
            

            $("#vehicleReading").submit(function(event) {
                event.preventDefault();
                var startKm = $("#startKm").val();
                var startKmFloat = parseFloat(startKm).toFixed(2);                
                var endKm = $("#endKm").val();
                var endKmFloat = parseFloat(endKm).toFixed(2);
                var startKmPhoto = $("#startKmPhoto").val();
                var endKmPhoto = $("#endKmPhoto").val();
             // alert("startKm="+startKm+"endKm="+endKm);
                //var val = "userId="+userId+"&siteId="+siteId+"&lattitude="+lattitude+"&longitude="+longitude+"&fileToUpload="+$fileToUpload;
               // alert(val);
               if(startKm==0)
               {
                   alert("please select userId");
                   return false;
               }
               if(endKm==0)
               {
                   alert("please select siteId");
                   return false;
               }
               if(parseFloat(startKmFloat) < parseFloat(endKmFloat)){
                alert("Start Km should be greater than endKm");
                   return false;
               }
               if(startKmPhoto=="")
               {
                   alert("please select siteId");
                   return false;
               }
               if(endKmPhoto=="")
               {
                   alert("please select siteId");
                   return false;
               }
               
               
                $.ajax({
                    url: 'include/function.php?action=vehicalReadingUpdate',
                    type: 'post',
                    data: new FormData( this ),
                    processData: false,
					          contentType: false,
                   // cache: false,
                    success: function(data) {
                     //   alert(data);
                        $("p").append(
                            "<strong>Vehicle Reading is recorded!!</strong>");
                        alert("Vehicle Reading is recorded!!");
                        window.location.reload();
                    },
                    error: function() {
                        alert("error");
                    }
                });
            });
        });





</script>

 
 