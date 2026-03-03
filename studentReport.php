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

         <!-- start search filter -->
            
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Search Student Details </h6>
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
                           
                           
                            <div class="col-md-8 offset-md-1">
                            <div class="form-group row">
                                        
                                        <div class="col-sm-4 mb-3 mb-sm-0">
                                                <select name="gender" id="gender" class="form-control" >
                                                    <option value="0">-- Select Gender --</option>
                                                    
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                    
                                                    
                                                </select>
                                        </div>
                                        <div class="col-sm-3 mb-3 mb-sm-0">
                                            <input type="button" class="btn btn-primary btn-user btn-block" value="Get Info" onclick="getInfoByClass(1)"></input>
                                        </div>
                            </div>
                            <div class="form-group row">
                                        <div class="col-sm-4 mb-3 mb-sm-0">
                                                <select name="caste" id="caste" class="form-control">
                                                    <option value="0">-- Select Caste --</option>
                                                    
                                                    <option value="Mali">Mali</option>
                                                    <option value="Maratha">Maratha</option>
                                                    <option value="Brahman">Brahman</option>
                                                    <option value="Muslim">Muslim</option>
                                                    
                                                    
                                                </select>
                                        </div>
                                        <div class="col-sm-3 mb-3 mb-sm-0">
                                            <input type="button" class="btn btn-primary btn-user btn-block" value="Get Info" onclick="getInfoByClass(2)"></input>
                                        </div>
                             </div>
                             <div class="form-group row">
                                    <div class="col-sm-4 mb-3 mb-sm-0">
                                            <select name="classDiv" id="classDiv" class="form-control" >
                                                <option value="0">-- Select Class --</option>
                                                
												<option value="10">10</option>
                                                <option value="9">9</option>
                                                <option value="8">8</option>
                                                <option value="7">7</option>
												
												
                                            </select>
                                    </div>
                             
                                    <div class="col-sm-3 mb-3 mb-sm-0">
                                            <input type="button" class="btn btn-primary btn-user btn-block" value="Get Info" onclick="getInfoByClass(3)"></input>
                                        </div>
                            </div>
                            <div class="form-group row">
                                    <div class="col-sm-4 mb-3 mb-sm-0">
                                            <select name="division" id="division" class="form-control" >
                                                <option value="0">-- Select Division --</option>
                                                
												<option value="A">A</option>
                                                <option value="B">B</option>
												<option value="C">C</option>
												
                                            </select>
                                    </div>
                                    <div class="col-sm-3 mb-3 mb-sm-0">
                                            <input type="button" class="btn btn-primary btn-user btn-block" value="Get Info" onclick="getInfoByClass(4)"></input>
                                        </div>
                             </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end search filter -->
            <div class="row">
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <!--Start Supervisor Details -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"> Student Report</h6>
                        </div>
                       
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

    function getInfoByClass(value)
        {
            var gender=$("#gender").val();
            var caste=$("#caste").val();
            var classDiv=$("#classDiv").val();
            var division=$("#division").val();
            
           /* if(caste !=0 && gender !=0 && division !=0 && classDiv !=0)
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
            }*/
            

           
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