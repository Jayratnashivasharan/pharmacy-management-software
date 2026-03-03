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
                <h1 class="h3 mb-0 text-gray-800">Leaving & Bonafide Certificate</h1>
                <!-- <a href="javaScript:onclick=ExportExcel('xlsx')" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                        class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> -->
            </div>
            <!-- Start cards -->
            
            <!-- End Cards -->


            <!-- ++++++++++++++++++++++ Start attendance +++++++++++++++++++++++ -->
            <!-- start supervisor attendance -->
    
           

            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Certificate Details </h6>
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
                       
                        </div>
                            <div class="col-md-12 offset-md-1">
                               
                                <form class="user" name="attendance" id="attendance">
                                <div class="form-group row">
                                      <div class="col-sm-2 mb-3 mb-sm-0">
                                      <label><strong>Aadhaar Number</strong></label>
                                        <input type="text" class="form-control"  id="aadharNo" name="aadharNo" placeholder="Aadhaar No">
                                        </div>
                                        <div class="col-sm-2 mb-0 mb-sm-0">
                                        <label><strong> </strong></label>
                                            <input type="button" style=" width: 79px;height: 40px; margin-top: 9px;padding: -0.25rem 1rem;" class="btn btn-primary btn-user btn-block" value="Get Info" onclick="getInfo(1)"></input>
                                        </div>
                                        <div class="col-sm-1 mb-3 mb-sm-0">
                                        <label><strong> </strong></label>
                                        <p><h4 style="margin-left: -18px;margin-top: -6px;">OR</h4></p>
                                        </div>
                                      
                                        <div class="col-sm-2 mb-3 mb-sm-0">
                                        <label><strong>First Name</strong></label>
                                        <input type="text" class="form-control"  id="fName" name="fName" placeholder="First Name">
                                        </div>
                                        
                                        <div class="col-sm-2 mb-3 mb-sm-0">
                                        <label><strong>Last Name</strong></label>
                                        <input type="text" class="form-control"  id="lName" name="lName" placeholder="Last Name">
                                        </div>
                                        <div class="col-sm-2 mb-0 mb-sm-0">
                                        <label><strong> </strong></label>
                                            <input type="button"  style="  width: 79px;height: 40px; margin-top: 9px;" class="btn btn-primary btn-user btn-block" value="Get Info" onclick="getInfo(2)"></input>
                                        </div>
                                        
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- </div> -->
            <!-- end supervisor attendance -->
            
            <!--start Labour Attendance -->
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Search Student</h6>
                        </div><br>
                       <!-- <h5>&nbsp;&nbsp;Labour Name: <input type="text" class="form-input" readonly id="nameUser"></h5>-->
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Aadhaar Number</th>
                                            <th>View Leaving</th>
                                            <th>View Bonified</th>
                                            <!-- <th>Edit</th> -->
                                        </tr>
                                    </thead>
                                   
                                    <tbody id="viewRep" name="viewRep">
                                       
                                            
                                       
                                      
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

            <!-- <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">All Student Data</h6>
                        </div><br>
                       <?php
                                $fetchUserInfo=mysqli_query($connection,"select * from lcdetails");
                                ?>
                       <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Aadhaar Number</th>
                                            <th>Student Id</th>
                                            <th>Date of birth</th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                                            <?php
                                        while($row=mysqli_fetch_assoc($fetchUserInfo)) {
                                        ?>
                                        <tr>
                                            <td><?php echo $row['firstName']." ".$row['lastName'];?></td>
                                            <td><?php echo $row['aadharNo'];?></td>
                                            <td><?php echo $row['studentId'];?></td>
                                            <td><?php echo $row['birthDate'];?></td>
                                        <?php
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                       
                        <?php include("admin/include/footer.php");?>
                    </div>
                </div>
            </div> -->
            <!--start Labour Attendance -->
            <!-- ++++++++++++++++++++++ End attendance +++++++++++++++++++++++ -->    
</div>
        <!-- End of Page Wrapper -->
        <?php include("admin/include/footerInclude.php");?>
        <script>
        
        // labour data table
        $(document).ready(function() {
            $('#labourAttedanceTable').DataTable();
          //  alert();
            
        });

        function ExportExcel(type, fn, dl) {
       //alert("hello in export Excel");
       var elt = document.getElementById('dataTable');
       var wb = XLSX.utils.table_to_book(elt, {sheet:"Sheet JS"});
       return window.location.reload() ?
       XLSX.write(wb, {bookType:type, bookSST:true, type: 'base64'}) :
       XLSX.writeFile(wb, fn || ('SheetJSTableExport.' + (type || 'xlsx')));
       window.location.reload();
    }

    

        function getInfo(number)
        {
           
            var aadharNo=$("#aadharNo").val();
            var firstName=$("#fName").val();
            var lastName=$("#lName").val();
           // var birthDate=$("#birthDate").val();
         //   var number=0;
        /*  if(aadharNo!="")
            {
                number=1;
            }
            if(firstName!="")
            {
                number=2;
            }
            if(birthDate!="")
            {
                number=3;
            }*/
            
            var val="aadharNo="+aadharNo+"&firstName="+firstName+"&lastName="+lastName+"&number="+number;
          //  alert(val);
            $.ajax({
                    url: 'include/function.php?action=viewLCDetails',
                    type: 'post',
                    data: val,
                    success: function(html) {
                    //alert(html);
                   if(html==1)
                   {
                       alert("No data Found");
                   }
                   else
                   {
                    $("#viewRep").html(html);
                      //  window.location.reload();
                   }
                    
                    },
                    error: function() {
                        alert("error");
                    }
                });
        }


        function getInfoByClass()
        {
            var gender=$("#gender").val();
            var caste=$("#caste").val();
            var classDiv=$("#classDiv").val();
            var division=$("#division").val();
            var val="gender="+gender+"&caste="+caste+"&class="+classDiv+"&division="+division;
          //  alert(val);

            $.ajax({
                    url: 'include/function.php?action=viewLCDetailsByClass',
                    type: 'post',
                    data: val,
                    success: function(html) {
                    //alert(html);
                   if(html==1)
                   {
                       alert("No data Found");
                   }
                   else
                   {
                    $("#viewRep").html(html);
                      //  window.location.reload();
                   }
                    
                    },
                    error: function() {
                        alert("error");
                    }
                });
        }
        // End submit attendance function for the supervisor 
  
        </script>
