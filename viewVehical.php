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
            <th>Vehical Name</th>
            <th>Vehical Number</th>
            
            <th>Edit</th>
           
          </tr>
        </thead>
        
        <tbody>
        <?php
         $fetchVehicalInfo=mysqli_query($connection,"SELECT * FROM `vehical`");
         while($row=mysqli_fetch_assoc($fetchVehicalInfo))
         {
          
        ?>
        <tr>
            <td><?php echo $row['vehicalName'];?></td>
            <td><?php echo $row['number'];?></td>
            
            <td><input type="button" id="edit" name="Edit" value="Edit" data-toggle="modal" onclick="onEditVehical('<?php echo $row['id']; ?>')"  data-target="#vehicalEditModal" class="btn btn-primary btn-user btn-block"/></td>
          </tr>
        <?php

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
    <!-- modal for Expenses -->
     <div class="modal fade" id="vehicalEditModal" tabindex="-1" role="dialog" aria-labelledby="vehicalEditModal" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="vehicalEditModal">Edit Vehical</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">×</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <form class="user" name="updateVehicalInfo" id="updateVehicalInfo" action="#" method="POST">
                      <div class="form-group">
                        <div class="col-sm-8 offset-sm-2 mb-3 mb-sm-0 py-2">
                          <label for="">Vehical Name</label>
                          <input type="text" class="form-control" required   id="vehicalName" name="vehicalName"
                            placeholder="Vehical Name">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                        <label for="">Vehical Number</label>
                          <input type="text" class="form-control" required  id="vehicalNumber" 
                            name="vehicalNumber" placeholder="Vehical Number">
                        </div>
                        <div class="col-sm-8 offset-sm-2 mb-3 mb-sm-0 pb-2">
                        <label for=""  >Start Km</label>
                          <input type="text" class="form-control" required   name="startKm" id="startKm"
                            placeholder="Start Km">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                        <label for="" >End Km</label>
                          <input type="text" class="form-control"    name="endKm"
                            id="endKm" placeholder="End Km">
                        </div>
                      </div>
                      <div class="col-sm-8 offset-sm-2 pb-2">
                            <label for="">Active User</label>
                            <select name="approved" class="form-control" id="approved">
                                <option class="form-control" value="0">Active</option>
                                <option class="form-control" value="1">Block</option>
                            </select>
                        </div>
                      <p></p>
                      <input type="hidden" class="form-control"  id="vehicalId" name="vehicalId">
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
          <!-- end modal for Expnses -->

    <!-- End of Content Wrapper -->
  </div>
  <!-- End of Page Wrapper -->
<?php include("admin/include/footerInclude.php");?>

<script>

// Edit - Modal for Expenses edit
function onEditVehical(id) {
  var val="vehicalId="+id;
 // alert(id);
  
  $.ajax({
           url: 'include/function.php?action=getVehicalInfo',
           type: 'post',
           data: val,
           success: function (data) {
              alert(data);
             var str = data.split("??");
            //  alert(str);
            //  alert(str[0]);
            if(str[0] == 1) {
              alert("user fetch successfully");
              var vehicalName = str[1];            //Name
              var vehicalNo = str[2];           //vehicalNo
             
              var vehicalId = str[3];           //expense Id
              var active = str[4];           //expense Id
            
              $("#vehicalName").val(vehicalName);
              $("#vehicalNumber").val(vehicalNo);
              $("#approved").val(active);
             
              $("#vehicalId").val(vehicalId);
              

            } else {
              alert("user not found");
            }
           },
           error: function () {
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
// Update Expenses
$("#updateVehicalInfo").submit(function () {
 // alert("In update Expenses info");

  var vehicalId=$("#vehicalId").val();
  var vehicalName=$("#vehicalName").val();
  var vehicalNo=$("#vehicalNumber").val();
  var startKm=$("#startKm").val();
  var endKm=$("#endKm").val();
  var active=$("#approved").val();
  
  var val="vehicalId="+vehicalId+"&vehicalName="+vehicalName+"&vehicalNo="+vehicalNo+"&startKm="+startKm+"&endKm="+endKm+"&active="+active;  
  //alert(val);
    $.ajax({
          url: 'include/function.php?action=updateVehicalInfo',
          type: 'post',
          data: val,
          success: function (data) {
           // alert(data);
            //alert("User inserted successfully");
            if(data == 1) {
              $("p").append("<strong>Vehical details is updated successfully!!</strong>");
              alert("Vehical details is updated successfully!!");
              
              window.location.reload();
            }
          },
          error: function () {
            alert("error");
          }
        }); 
});

</script>

 
 