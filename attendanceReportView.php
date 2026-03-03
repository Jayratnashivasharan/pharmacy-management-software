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
                <a href="javaScript:onclick=ExportExcel('xlsx')" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                        class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
            </div>
            <!-- Start cards -->
            
            <!-- End Cards -->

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
                        <div class="card-body">
                            <div class="col-md-8 offset-md-2">
                                <form class="user" name="attendance" id="attendance">
                                    <div class="form-group row">
                                        <div class="col-sm-4 mb-3 mb-sm-0">
                                            <?php 
                             $fetchSupervisor=mysqli_query($connection,"select * from users where typeId=2 and isActive=0");
                          ?>
                                            <select name="userId" id="userId" class="form-control">
                                                <option value="0">-- Select Labour --</option>
                                                <?php
                                                  while($row=mysqli_fetch_assoc($fetchSupervisor)) { ?>
                                                <option value="<?php echo $row['id'];?>"><?php echo $row['userName'];?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-sm-4 mb-3 ">
                                            
                                            <select name="month" id="month" class="form-control">
                                                <option value="0">-- Select Month --</option>
                                                
												<option value="1">January</option>
                                                <option value="2">February</option>
												<option value="3">March</option>
												<option value="4">April</option>
												<option value="5">May</option>
												<option value="6">June</option>
												<option value="7">July</option>
												<option value="8">August</option>
												<option value="9">September</option>
												<option value="10">October</option>
												<option value="11">November</option>
												<option value="12">December</option>
												
                                            </select>
                                        </div>
                                        <div class="col-sm-4 mb-3 ">
                                            
                                            <select name="year" id="year" class="form-control">
                                                <option value="0">-- Select Year --</option>
                                                
                                               <option value="2020">2020</option>
												<option value="2019">2019</option>
                                            </select>
                                        </div>
                                    </div>

                                    
                                    <input type="submit" class="btn btn-primary btn-user btn-block"
                                         value="Add"></input>
                                </form>
                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end supervisor attendance -->
            
            <!--start Labour Attendance -->
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Labour Details - <?php echo date('d-M-Y')?></h6>
                        </div><br>
                       <!-- <h5>&nbsp;&nbsp;Labour Name: <input type="text" class="form-input" readonly id="nameUser"></h5>-->
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Present Date</th>
                                            <th>Status</th>
                                            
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

        // submit attendance function for the supervisor
        $(document).ready(function() {
       
            $("#attendance").submit(function(event) {
                event.preventDefault();
                var userId = $("#userId").val();
                var month = $("#month").val();
                var year = $("#year").val();
                var val = "userId="+userId+"&month="+month+"&year="+year;
               // alert(val);
               if(userId==0)
               {
                   alert("please select userId");
                   return false;
               }
               if(month==0)
               {
                   alert("please select month");
                   return false;
               }
               if(year==0)
               {
                   alert("please select year");
                   return false;
               }
               
               //alert("before ajax");
                $.ajax({
                    url: 'include/function.php?action=viewAttendance',
                    type: 'post',
                    data: val,
                    success: function(html) {
                   // alert(html);
                     $("#viewRep").html(html);
                      //  window.location.reload();
                    },
                    error: function() {
                        alert("error");
                    }
                });
            });
        });
        // End submit attendance function for the supervisor 
  
        </script>
