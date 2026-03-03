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
                
            </div>
            <!-- Content Row -->
            <div class="row">
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <!--Start Supervisor details-->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Present Supervisor  Details - <?php echo date("d-M-Y")?>
                            <a href="javaScript:onclick=ExportExcel('xlsx')" style="margin-left: 381px;" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                            </h6>
                           
                        </div>
                        <?php 
              $fetchpresentInfo=mysqli_query($connection,"SELECT a.sitePhoto,a.expenses,u.userName,s.siteName FROM `attendance` a inner join users u on a.userId=u.id inner join sites s on a.siteId=s.id WHERE a.date=curdate() and a.present=1 and a.userTypeId=1" );
              ?>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>User Name</th>
                                            <th>Site Name</th>
                                            
                                           
                                            <th>Photo Path</th>
                                            
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php
                    while($row=mysqli_fetch_assoc($fetchpresentInfo)) {
                    ?>
                                        <tr>
                                            <td><?php echo $row['userName'];?></td>
                                            <td><?php echo $row['siteName'];?></td>
                                            
                                            <td><a  href="<?php echo $row['sitePhoto'];?>" target='_blank'><img src="<?php echo $row['sitePhoto'];?>" style="width: 66px;" ></a></td>
                                            
                                        </tr>
                                        <?php
                    }
                      ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!--End supervisor details-->
                    <!--Start present labour Details -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Present labour  Details - <?php echo date("d-M-Y")?>
                            <a href="javaScript:onclick=ExportExcel1('xlsx')" style="margin-left: 381px;" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                            </h6>
                        </div>
                        <?php 
              $fetchpresentInfo=mysqli_query($connection,"SELECT a.expenses,u.userName,s.siteName,u1.userName as supervisorName FROM `attendance` a inner join users u on a.userId=u.id inner join sites s on a.siteId=s.id inner join users u1 on a.supervisorId=u1.id WHERE a.date=curdate() and a.present=1 and a.userTypeId=2" );
              ?>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable1" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>User Name</th>
                                            <th>Site Name</th>
                                            <th>Expenses</th>
                                            <th>Supervisor Name</th>
                                            
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php
                    while($row=mysqli_fetch_assoc($fetchpresentInfo)) {
                    ?>
                                        <tr>
                                            <td><?php echo $row['userName'];?></td>
                                            <td><?php echo $row['siteName'];?></td>
                                            <td><?php echo $row['expenses'];?></td>
                                            <td><?php echo $row['supervisorName'];?></td>
                                            
                                        </tr>
                                        <?php
                    }
                      ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- End present labour Details -->

                    <!-- Start absent labour details -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"> Absent Labour Details - <?php echo date("d-M-Y")?>
                            <a href="javaScript:onclick=ExportExcel2('xlsx')" style="margin-left: 381px;" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                            </h6>
                        </div>
                        <?php 
              $fetchAbsentLabourInfo=mysqli_query($connection,"SELECT a.expenses,u.userName,s.siteName,u1.userName as supervisorName FROM `attendance` a inner join users u on a.userId=u.id inner join sites s on a.siteId=s.id inner join users u1 on a.supervisorId=u1.id WHERE a.date=curdate() and a.present=0 and userTypeId=2");
              ?>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable2" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                           <th>User Name</th>
                                           <th>Site Name</th>
                                           <th>Supervisor Name</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        <?php
                    while($row=mysqli_fetch_assoc($fetchAbsentLabourInfo)) {
                     
                    ?>
                                        <tr>
                                            <td><?php echo $row['userName'];?></td>
                                            <td><?php echo $row['siteName'];?></td>
                                            <td><?php echo $row['supervisorName'];?></td>
                                        </tr>
                                        <?php
                    }
                      ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- End absent labour detail -->
                </div>
            </div>
        </div>
        <?php include("admin/include/footer.php");?>
    </div>
</div>





<!-- ++++++++++++++MODALS+++++++++++++++  -->



<script>
$(document).ready(function() {
    $('#dataTable1').DataTable();
    $('#dataTable2').DataTable();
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

    function ExportExcel1(type, fn, dl) {
       //alert("hello in export Excel");
       var elt = document.getElementById('dataTable1');
       var wb = XLSX.utils.table_to_book(elt, {sheet:"Sheet JS"});
       return window.location.reload() ?
       XLSX.write(wb, {bookType:type, bookSST:true, type: 'base64'}) :
       XLSX.writeFile(wb, fn || ('SheetJSTableExport.' + (type || 'xlsx')));
       window.location.reload();
    }

    function ExportExcel2(type, fn, dl) {
       //alert("hello in export Excel");
       var elt = document.getElementById('dataTable2');
       var wb = XLSX.utils.table_to_book(elt, {sheet:"Sheet JS"});
       return window.location.reload() ?
       XLSX.write(wb, {bookType:type, bookSST:true, type: 'base64'}) :
       XLSX.writeFile(wb, fn || ('SheetJSTableExport.' + (type || 'xlsx')));
       window.location.reload();
    }


// Edit button 
</script>
<?php include("admin/include/footerInclude.php");?>