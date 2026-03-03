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
            <a href="javaScript:onclick=ExportExcel('xlsx')"  class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
          </div>
  

       
          <div class="row">
          <div class="container-fluid">

<!-- Page Heading -->
<!-- <h1 class="h3 mb-2 text-gray-800">Users</h1> -->

<!-- DataTales Example -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Expenses Details</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>User Name</th>
            <th>Site Name</th>
            <th>Amount</th>
            <th>Remark</th>
            <th>Edit</th>
           
          </tr>
        </thead>
        
        <tbody>
        <?php
         $fetchExpensesInfo=mysqli_query($connection,"SELECT expenses.*,users.userName,sites.siteName FROM `expenses` inner join users on users.id=expenses.userId inner join sites on sites.id=expenses.siteId");
         while($row=mysqli_fetch_assoc($fetchExpensesInfo))
         {
          
        ?>
        <tr>
            <td><?php echo $row['userName'];?></td>
            <td><?php echo $row['siteName'];?></td>
            <td><?php echo  $row['amount'];?></td>
            <td><?php echo $row['amountInfo'];?></td>
            <td><input type="button" id="edit" name="Edit" value="Edit" data-toggle="modal" onclick="onEditExpense('<?php echo $row['id']; ?>')"  data-target="#expensesEditModal" class="btn btn-primary btn-user btn-block"/></td>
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
     <div class="modal fade" id="expensesEditModal" tabindex="-1" role="dialog" aria-labelledby="expensesEditModal" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="expenseEditModal">Edit Expenses</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">×</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <form class="user" name="updateExpensesInfo" id="updateExpensesInfo" action="#" method="POST">
                      <div class="form-group">
                        <div class="col-sm-8 offset-sm-2 mb-3 mb-sm-0 py-2">
                          <label for="">Name</label>
                          <input type="text" class="form-control" required   id="supervisorFirstName" name="supervisorFirstName"
                            placeholder="Full Name">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                        <label for="">Site Name</label>
                          <input type="text" class="form-control" required  id="siteName" 
                            name="siteName" placeholder="Site Name">
                        </div>
                        <div class="col-sm-8 offset-sm-2 mb-3 mb-sm-0 pb-2">
                        <label for=""  >Amount</label>
                          <input type="text" class="form-control" required   name="amount" id="amount"
                            placeholder="Amount">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                        <label for="" >Remark</label>
                          <input type="text" class="form-control"    name="amountInfo"
                            id="amountInfo" placeholder="AmountInfo">
                        </div>
                      </div>
                      <p></p>
                      <input type="hidden" class="form-control"  id="expenseId" name="expenseId">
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
$(document).ready(function () {
  
});

function ExportExcel(type, fn, dl) {
 // alert("hello in export Excel");
   var elt = document.getElementById('dataTable');
   var wb = XLSX.utils.table_to_book(elt, {sheet:"Sheet JS"});
   return window.location.reload() ?
      XLSX.write(wb, {bookType:type, bookSST:true, type: 'base64'}) :
      XLSX.writeFile(wb, fn || ('SheetJSTableExport.' + (type || 'xlsx')));
      window.location.reload();
}

// Edit - Modal for Expenses edit
function onEditExpense(id) {
  var val="expenseId="+id;
 // alert(id);
  
  $.ajax({
           url: 'include/function.php?action=getExpenseInfo',
           type: 'post',
           data: val,
           success: function (data) {
              alert(data);
             var str = data.split("??");
            //  alert(str);
            //  alert(str[0]);
            if(str[0] == 1) {
              alert("user fetch successfully");
              var name = str[1];            //Name
              var siteName = str[2];           //siteName
              var amount = str[3];           //amount
              var amountInfo = str[4];  //amountInfo
              var expenseId = str[5];           //expense Id
            
              $("#supervisorFirstName").val(name);
              $("#siteName").val(siteName);
              $("#amount").val(amount);
              $("#amountInfo").val(amountInfo);
              
              $("#expenseId").val(expenseId);
              

            } else {
              alert("user not found");
            }
           },
           error: function () {
             alert("error");
           }
      }); 
}

// Update Expenses
$("#updateExpensesInfo").submit(function () {
 // alert("In update Expenses info");

  var expenseId=$("#expenseId").val();
  var amount=$("#amount").val();
  
  var val="expenseId="+expenseId+"&amount="+amount;  
  //alert(val);
    $.ajax({
          url: 'include/function.php?action=updateExpenseInfo',
          type: 'post',
          data: val,
          success: function (data) {
           // alert(data);
            //alert("User inserted successfully");
            if(data == 1) {
              $("p").append("<strong>Expenses is updated successfully!!</strong>");
              alert("Expenses is updated successfully!!");
              
              window.location.reload();
            }
          },
          error: function () {
            alert("error");
          }
        }); 
});


</script>

 
 