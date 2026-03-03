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
            <a href="javaScript:onclick=ExportExcel('xlsx')" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
          </div>
          <div class="row">
          <div class="container-fluid">

<!-- Page Heading -->
<!-- <h1 class="h3 mb-2 text-gray-800">Users</h1> -->

<!-- DataTales Example -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Vehicle Details</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>                      
            <th>Vehical Number</th>
            <th>Start Km</th>
            <th>Start Km Photo</th>
            <th>End Km</th>
            <th>End Km Photo</th>
          </tr>
        </thead>
        
        <tbody>
        <?php
         $fetchVehicalInfo=mysqli_query($connection,"SELECT vehical.vehicalName,vehical.number,ridedetails.startKm,ridedetails.startKmPhoto,ridedetails.endKmPhoto,ridedetails.endKm FROM `ridedetails` inner join vehical on vehical.id=ridedetails.vehicalId where date=curdate()");
         $count=1;
         while($row=mysqli_fetch_assoc($fetchVehicalInfo)) { ?>
        <tr>          
            <td><?php echo $row['number'];?></td>
            <td><?php echo $row['startKm'];?></td>
            <td><a  href="<?php echo $row['startKmPhoto'];?>" target='_blank'><img src="<?php echo $row['startKmPhoto'];?>" style="width: 66px;" ></a></td>
            <td><?php echo $row['endKm'];?></td> 
            <td><a  href="<?php echo $row['endKmPhoto'];?>" target='_blank'><img src="<?php echo $row['endKmPhoto'];?>" style="width: 66px;" ></a></td>         
          </tr>
        <?php
           $count++;
         }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</div>
          <!-- Content Row -->
        </div>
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

function ExportExcel(type, fn, dl) {
 // alert("hello in export Excel");
   var elt = document.getElementById('dataTable');
   var wb = XLSX.utils.table_to_book(elt, {sheet:"Sheet JS"});
   return window.location.reload() ?
      XLSX.write(wb, {bookType:type, bookSST:true, type: 'base64'}) :
      XLSX.writeFile(wb, fn || ('SheetJSTableExport.' + (type || 'xlsx')));
      window.location.reload();
}
</script>

 
 