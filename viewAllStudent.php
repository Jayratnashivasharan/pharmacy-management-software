<?php include("admin/include/header.php"); 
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
            <!-- <div class="d-sm-flex align-items-right justify-content-between mb-4">
                <a href="javaScript:onclick=ExportExcel('xlsx')" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                        class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
            </div> -->
            <!-- Content Row -->

     
            <div class="row">
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <!--Start Supervisor Details -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">All Student Details</h6>
                        </div>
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
                                            <th>Date Of Birth</th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody id="viewRep" name="viewRep">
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
                    </div>
                    <!-- End Supervisor Details -->

                    <!-- Start labour details -->
                   
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- End labour detail -->
                </div>
            </div>
        </div>
        <?php include("admin/include/footer.php");?>
    </div>
</div>

<!-- ++++++++++++++MODALS+++++++++++++++  -->

<!-- modal for supervisor -->
<div class="modal fade" id="supervisorEditModal" tabindex="-1" role="dialog" aria-labelledby="userEditModal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userEditModal">Edit Supervisor</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="user" name="updateSupervisorInfo" id="updateSupervisorInfo" action="#" method="POST">
                    <div class="form-group">
                        <div class="col-sm-8 offset-sm-2 mb-3 mb-sm-0 py-2">
                            <label for="">Name</label>
                            <input type="text" class="form-control" required  id="supervisorFirstName"
                                name="supervisorFirstName" placeholder="Full Name">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                            <label for="">Phone Number</label>
                            <input type="text" class="form-control" required  id="supervisorPhone" pattern="\d*"
                                maxlength=10 name="supervisorPhone" placeholder="Phone Number">
                        </div>
                        <div class="col-sm-8 offset-sm-2 mb-3 mb-sm-0 pb-2">
                            <label for="" id="labelEmail" style="display:block">Email</label>
                            <input type="email" class="form-control" required  style="display:block"
                                name="supervisorEmail" id="supervisorEmail" placeholder="Email Address">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                            <label for="" id="labelMonthSal" style="display:block">Per Month Salary</label>
                            <input type="number" class="form-control" required style="display:block"
                                name="perMonthSalary" id="perMonthSalary" placeholder="Salary per Month">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                            <label for="" id="labelDaySal" style="display:block">Per Day Salary</label>
                            <input type="number" class="form-control" required style="display:none" name="perDaySalary"
                                id="perDaySalary" placeholder="Salary per Day">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                            <label for="">Active User</label>
                            <select name="approved" class="form-control" id="approved">
                                <option class="form-control" value="0">Active</option>
                                <option class="form-control" value="1">Block</option>
                            </select>
                        </div>
                    </div>
                    <p></p>
                    <input type="hidden" class="form-control" readonly id="userId" name="userId">
                    <div class="col-md-6 offset-md-3">

                        <input type="hidden" class="form-control" readonly id="typeId" name="typeId">
                        <p></p>
                        <div class="col-md-6 offset-md-3">

                            <input type="submit" class="btn btn-primary btn-user btn-block" value="Update"></input>
                        </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
<!-- end modal for supervisor -->

<!-- modal for labour -->

<!-- end modal for labour -->

<!-- ++++++++++++++MODALS+++++++++++++++  -->



<script>
$(document).ready(function() {
    $('#dataTable1').DataTable();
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

    function getInfoByClass()
        {
            var gender=$("#gender").val();
            var caste=$("#caste").val();
            var classDiv=$("#classDiv").val();
            var division=$("#division").val();
            var value=0;
            if(caste !=0 && gender !=0 && division !=0 && classDiv !=0)
            {
                value=1;
            }
            else  if(classDiv !=0 && gender !=0 && division !=0 )
            {
                value=2;
            }
            else  if(classDiv !=0 && caste !=0 && division !=0 )
            {
                value=3;
            }
            else  if(classDiv !=0 && caste !=0 && gender !=0 )
            {
                value=4;
            }
            else  if( caste !=0 && gender !=0 && division !=0 )
            {
                value=5;
            }
            else if(classDiv !=0 && division !=0)
            {
                value=6;
            }
            else  if(classDiv !=0 && caste !=0)
            {
                value=7;
            }
            else  if(classDiv !=0 && gender !=0)
            {
                value=8;
            }
            else  if(gender !=0 && caste !=0)
            {
                value=9;
            }
            else  if(gender !=0 && classDiv !=0)
            {
                value=10;
            }
            else  if(gender !=0 && division !=0)
            {
                value=11;
            }
            else  if(division !=0 && caste !=0)
            {
                value=12;
            }
            else  if(division !=0 )
            {
                value=13;
            }
            else  if(classDiv !=0 )
            {
                value=14;
            }
            else  if(gender !=0 )
            {
                value=15;
            }
            else  if(caste !=0 )
            {
                value=16;
            }
            

           
            var val="gender="+gender+"&caste="+caste+"&class="+classDiv+"&division="+division+"&value="+value;
            //alert(val);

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

        function funGenderWise(id)
        {
            var gender=$("#gender").val();
            var classDiv=$("#classDiv").val();
            var division=$("#division").val();
            var caste=$("#caste").val();
            if(classDiv ==0 && division ==0)
            {
                value=1;
            }
            else  if(classDiv ==0 && caste ==0)
            {
                value=2;
            }
            else  if(classDiv !=0 && gender !=0)
            {
                value=3;
            }
            else  if(gender !=0 && caste !=0)
            {
                value=4;
            }
            
            else  if(gender !=0 && classDiv !=0)
            {
                value=5;
            }
            else  if(gender !=0 && division !=0)
            {
                value=6;
            }
            else  if(division !=0 && caste !=0)
            {
                value=7;
            }
            else  if(division !=0 )
            {
                value=8;
            }
            else  if(classDiv !=0 )
            {
                value=9;
            }
            else  if(gender !=0 )
            {
                value=10;
            }
            else  if(caste !=0 )
            {
                value=11;
            }

        }

      

// Edit button 
</script>
<?php include("admin/include/footerInclude.php");?>