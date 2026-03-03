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
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Add Expenses</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
          </div>
          
          <!-- Content Row -->
          <div class="row">
            <!-- Area Chart -->
            <div class="col-xl-12 col-lg-12">
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Add Expenses</h6>
                  <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
                      <div class="dropdown-header">Dropdown Header:</div>
                      <a class="dropdown-item" href="#">Action</a>
                      <a class="dropdown-item" href="#">Another action</a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="#">Something else here</a>
                    </div>
                  </div>
                </div>
                <!-- Card Body -->
                <div class="card-body">

                  <!-- Add Expenses -->
                  <div class="col-md-8 offset-md-2">
                    <form class="user" name="expensesInfo" id="expensesInfo">
               

                      <div class="form-group row">
                          <!-- <input type="email" class="form-control" required id="exampleInputEmail" placeholder="Email Address"> -->
                          <div class="col-sm-6 mb-3 mb-sm-0">
                          <?php 
                             $fetchSupervisor=mysqli_query($connection,"select * from users where typeId=1");
                          ?>
                           <select name="userType" id="userType" class="form-control">
                           <option value="0">-- Select Supervisor --</option>
                           <?php
                            while($row=mysqli_fetch_assoc($fetchSupervisor)) {
                           ?>
                              
                              <option value="<?php echo $row['id'];?>"><?php echo $row['userName'];?></option>
                             <?php
                            }
                             ?>
                             </select>
                          </div>
                          <div class="col-sm-6 mb-3 ">
                          <?php 
                             $fetchSite=mysqli_query($connection,"select * from sites");
                          ?>
                           <select name="siteId" id="siteId" class="form-control">
                              <option value="0">-- Select Site --</option>
                              <?php
                            while($row=mysqli_fetch_assoc($fetchSite)) {
                           ?>
                              <option value="<?php echo $row['id'];?>"><?php echo $row['siteName'];?></option>
                              <?php
                               }
                              ?>
                             </select>
                          </div>
                          
                        </div>

                         <div class="form-group row">
                        <div class="col-sm-6 mb-3 mb-sm-0">
                          <input type="number" class="form-control" required id="amount" name="amount" placeholder="Amount">
                        </div>
                        <div class="col-sm-6">
                          <input type="text" class="form-control" required id="amountInfo" name="amountInfo" placeholder="Remark">
                        </div>
                      </div> 
                      <p></p>
                      <input type="submit" class="btn btn-primary btn-user btn-block"  value="Add"></input>
                      <!--<a href="login.html" class="btn btn-primary btn-user btn-block">
                       ADD  
                      </a>-->
                    </form>
                  </div>
                  <!-- End form Expenses -->
                </div><!-- card end -->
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
$(document).ready(function () {
 // alert("hello");

  $("#expensesInfo").submit(function () {
    var userId=$("#userType").val();
    var siteId=$("#siteId").val();
    var amount=$("#amount").val();
    var amountInfo=$("#amountInfo").val();
    var val="userId="+userId+"&siteId="+siteId+"&amount="+amount+"&amountInfo="+amountInfo;
    $.ajax({
				url: 'include/function.php?action=saveExpenses',
				type: 'post',
				data: val,
				success: function (data) {
					//alert(data);
          $("p").append("<strong>Expenses is inserted successfully!!</strong>");
          alert("Expenses is inserted successfully!!");
          window.location.reload();

				},
				error: function () {
					alert("error");
				}
			}); 
  });
});



</script>     
