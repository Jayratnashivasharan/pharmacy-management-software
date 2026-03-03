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
                <h1 class="h3 mb-0 text-gray-800">Supervisor Voucher Details</h1>
                <a href="javaScript:onclick=ExportExcel('xlsx')" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                        class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
            </div>
            <!-- Start cards -->
            <div class="row">
         
            </div>
            <!-- End Cards -->

            <!-- ++++++++++++++++++++++ Start attendance +++++++++++++++++++++++ -->
            <!-- start supervisor attendance -->
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                    <?php
                        if($userTypeId==3)
                        {
                        ?>
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Supervisor Voucher -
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
                                <form class="user">
                                    <div class="form-group row">
                                        <div class="col-sm-4 mb-3 mb-sm-0">
                                            <?php 
                             $fetchSupervisor=mysqli_query($connection,"select * from users where typeId=1 and isActive=0");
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
                                        <input type="button" class="btn btn-primary btn-user btn-block" onclick="getData()" value="View Report"></input>                                           
                                        </div>
                                       
                                    </div>

                                    
                                    
                                </form>
                              
                            </div>
                        </div>
                        <?php
                          }
                        ?>
                    </div>
                </div>
            </div>
            <!-- end supervisor voucher -->
            
            <!--start voucher table -->
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Supervisor Voucher Details - <?php echo date('d-M-Y')?></h6>
                        </div><br>
                       <!-- <h5>&nbsp;&nbsp;Labour Name: <input type="text" class="form-input" readonly id="nameUser"></h5>-->
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr No</th>
                                           <th >Supervisor Name</th>
                                            <th style="width: 144.011px;">Amount Used</th>
                                            <th>date</th>
                                            <th>Photo</th>
                                            <!-- <th>Edit</th> -->
                                        </tr>
                                    </thead>
                                   
                                    <tbody id="viewRep" name="viewRep">
                                       <?php
                                        if($userTypeId==1)
                                        {
                                            $count=1;
                                            $getVoucherDetails=mysqli_query($connection,"SELECT users.fullName,expensevoucher.amountUsed,expensevoucher.voucherPath,expensevoucher.date FROM `expensevoucher` inner join users on expensevoucher.userId=users.id where userId='$userId' order by expensevoucher.id desc");
                                            while($getData=mysqli_fetch_assoc($getVoucherDetails))
                                            {
                                        ?>
                                             <tr>
                                             <td><?php echo $count;?></td>
                                             <td><?php echo $getData['fullName'];?></td>
                                             <td><?php echo $getData['amountUsed'];?></td>
                                             <td><?php echo $getData['date'];?></td>
                                             <td><a  href="<?php echo $getData['voucherPath'];?>" target='_blank'><img src="<?php echo $getData['voucherPath'];?>" style="width: 66px;" ></a></td>
                                             </tr>   
                                        <?php
                                        $count++;
                                            }
                                       ?>
                                            
                                       <?php
                                        }
                                       
                                       ?>
                                            
                                       
                                      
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

        // submit attendance function for the supervisor
        
          
       function getData()
       {
           //alert("hello");
           var userId=$("#userId").val();
           var val="userId="+userId;

           $.ajax({
                    url: 'include/function.php?action=viewSupervisorVoucher',
                    type: 'post',
                    data: val,
                    
                   // cache: false,
                    success: function(html) {
                     //   alert(data);
                     $("#viewRep").html(html);
                   
                       
                      //  window.location.reload();
                    },
                    error: function() {
                        alert("error");
                    }
                });
            
       }

   function ExportExcel(type, fn, dl) {
       //alert("hello in export Excel");
       var elt = document.getElementById('dataTable');
       var wb = XLSX.utils.table_to_book(elt, {sheet:"Sheet JS"});
       return window.location.reload() ?
       XLSX.write(wb, {bookType:type, bookSST:true, type: 'base64'}) :
       XLSX.writeFile(wb, fn || ('SheetJSTableExport.' + (type || 'xlsx')));
       window.location.reload();
    }
      
      
        </script>
