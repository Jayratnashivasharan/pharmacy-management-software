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
            <h1 class="h3 mb-0 text-gray-800">Expenses Voucher</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
          </div>
          <!-- Content Row -->
          <div class="row">
            

            
           

           
          </div>

          <!-- Content Row -->
          <div class="row">
            <!-- Area Chart -->
            <div class="col-xl-12 col-lg-12">
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Add Expenses Voucher</h6>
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
                    <form class="user" name="addVoucherInfo" id="addVoucherInfo">
               
                    <div class="form-group row">
                    <div class="col-sm-6 mb-3 ">
                    <label>Total Amount</label>
                          <?php
                            if($userTypeId==1)
                            {
                              //  echo "userTypeId1=".$userTypeId;
                              
                                $getTotAmount=mysqli_query($connection,"select amount from expenses where userId=$userId ");       
                                $totalExpenses=0;
                                while($row=mysqli_fetch_assoc($getTotAmount)) 
                                {
                                   $totalExpenses= $totalExpenses+$row['amount'];
                                }                   
                          ?>
                               <input type="hidden" id="hiddenUserId" name="hiddenUserId" value="<?php echo $userId?>"/>
                               <input type="number" readonly class="form-control"  id="totAmount" name="totAmount" value="<?php echo $totalExpenses;?>" placeholder="Amount">
                          <?php
                            }
                            if($userTypeId==3){
                              //  echo "userTypeId3=".$userTypeId;
                                ?>
                                 <input type="hidden" id="hiddenUserId" name="hiddenUserId" />
                                <input type="text" readonly class="form-control"  id="totAmount" name="totAmount" value=0>
                                <?php
                            }
                          ?>
                          </div>
                          <div class="col-sm-6 mb-3 ">
                    <label>Remaining Amount</label>
                          <?php
                            if($userTypeId==1)
                            {
                              //  echo "userTypeId1=".$userTypeId;
                              $fetchRemainAmt=mysqli_query($connection,"select * from expensevoucher where userId=$userId ORDER BY id DESC LIMIT 1");
                              $getRemainAmt=mysqli_fetch_assoc($fetchRemainAmt);
                              $countRemain=mysqli_num_rows($fetchRemainAmt);
                              $totalRemainExpenses=0;
                              if($countRemain==0)
                              {
                                $getTotAmount=mysqli_query($connection,"select amount from expenses where userId=$userId ");       
                                
                                while($row=mysqli_fetch_assoc($getTotAmount)) 
                                {
                                   $totalRemainExpenses= $totalRemainExpenses+$row['amount'];
                                } 

                              } 
                              else{
                                  $totalRemainExpenses=$getRemainAmt['avalAmount'];
                              }
                                               
                          ?>
                              
                               <input type="number" readonly class="form-control"  id="totRemainAmount" name="totRemainAmount" value="<?php echo $totalRemainExpenses;?>" placeholder="Remaining Amount">
                          <?php
                            }
                            if($userTypeId==3){
                               // echo "userTypeId3=".$userTypeId;
                                ?>
                                
                                <input type="text" readonly class="form-control"  id="totRemainAmount" name="totRemainAmount"  value=0>
                                <?php
                            }
                          ?>
                          </div>
                    </div>
                      <div class="form-group row">
                          <!-- <input type="email" class="form-control" required id="exampleInputEmail" placeholder="Email Address"> -->
                          <div class="col-sm-6 mb-3 mb-sm-0">
                          
                          <?php 
                          if($userTypeId == 1)
                          {                         
                             $fetchSupervisor=mysqli_query($connection,"select * from users where typeId=1 and id='".$userId."'");
                          }
                          if($userTypeId == 3)
                          {      
                                           
                             $fetchSupervisor=mysqli_query($connection,"select * from users where typeId=1 and isActive=0");
                          }
                          ?>
                           <select name="userType" id="userType" class="form-control" onchange="getAmount()">
                           <?php
                             if($userTypeId==3)
                             {
                             
                           ?>
                           <option value="0">-- Select Supervisor --</option>
                           <?php
                             }
                           ?>
                           <?php
                            while($row=mysqli_fetch_assoc($fetchSupervisor)) {
                           ?>
                              
                              <option value="<?php echo $row['id'];?>"><?php echo $row['userName'];?></option>
                             <?php
                            }
                             ?>
                             </select>
                          </div>
                          <div class="col-sm-6 mb-3 mb-sm-0">
                          <input type="number" class="form-control" required id="amountUsed" name="amountUsed" placeholder="Amount Used">
                        </div>
                          
                        </div>

                         <div class="form-group row">
                        
                        <div class="col-sm-6">
                        <input type="file" name="voucherUpload" id="voucherUpload" class="form-control">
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
 //add voucher info
  $("#addVoucherInfo").submit(function(event) {
    event.preventDefault();
    var userId=$("#userType").val();
    var hiddenUserId=$("#hiddenUserId").val();
    var amountUsed=$("#amountUsed").val();
    $.ajax({
          url: 'include/function.php?action=addExpenseVoucher',
          type: 'post',
          data: new FormData( this ),
          processData: false,
					contentType: false,
          // cache: false,
          success: function(data) {
          //   alert(data);
          $("p").append("<strong>Voucher is added successfully!!</strong>");
          alert("Voucher is added successfully!!");
          window.location.reload();
          },
          error: function() {
            alert("error");
          }
          });
        });
});

function getAmount()
{
    var userId=$("#userType").val();
    var val="userId="+userId;

    $.ajax({
        url: 'include/function.php?action=getAmountExpenses',
        type: 'post',
        data: val,
        success: function(data) {
         //   alert(data);
            var str = data.split("??");
            $("#totAmount").val(str[0]);
            $("#totRemainAmount").val(str[1]);
          //  alert($("#totAmount").val());
          //  alert("User inserted successfully");
            
        },
        error: function() {
            alert("error");
        }
    });
}

</script>     
