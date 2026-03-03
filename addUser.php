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
            <h1 class="h3 mb-0 text-gray-800">Add User</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
          </div>
         
          <div class="row">
            <!-- Area Chart -->
            <div class="col-xl-12 col-lg-12">
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Add User</h6>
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

                  <!-- Add user -->
                  <div class="col-md-8 offset-md-2">
                  
                    <form class="user" name="userInfo" id="userInfo">
               
                    <div class="form-group row">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <!-- <input type="email" class="form-control" required id="exampleInputEmail" placeholder="Email Address"> -->
                        <select name="userType" class="form-control" id="userType" onchange="funChangeFields();">
                          <option value="0">-- Type of User --</option>
                          <option value="1">Supervisor</option>
                          <option value="2">Labour</option>
                          <option value="4">Driver</option>
                        </select>
                        </div>
                        <div class="col-sm-6 mb-3 mb-sm-0">
                          <input type="text" class="form-control" required id="firstName" name="firstName" placeholder="Full Name">
                        </div>
                        
                      </div>
                     <div class="form-group row">
                     <div class="col-sm-6 mb-3 mb-sm-0">
                          <input type="text" class="form-control" required id="userName" name="userName" placeholder="User Name">
                        </div>
                    
                        <div class="col-sm-6">
                            <input type="text" class="form-control" required id="inputPhoneNo" pattern="\d*" maxlength=10 name="inputPhoneNo" placeholder="Phone Number">
                        </div>
                      </div>
                      <div class="form-group row">
                      <div class="col-sm-6">
                            <input type="password" class="form-control" required id="inputPassword" name="inputPassword" style="display:block" placeholder="password">
                        </div>
                      
                        <div class="col-sm-6 mb-3 mb-sm-0">
                          <input type="email" class="form-control" required name="inputEmail" id="inputEmail" style="display:block" placeholder="Email Address">
                        </div>                           
                      </div>

                      <div class="form-group row">
                      <div class="col-sm-6">
                        <select name="paymentCycle" class="form-control" id="paymentCycle" >
                          <option value="0">-- Payment Cycle --</option>
                          <option value="Monthly">Monthly</option>
                          <option value="15 days">15 days</option>
                        </select>
                        </div>  
                        <div class="col-sm-6 mb-3 mb-sm-0">
                        <input type="number" class="form-control" required name="perMonthSalary" style="display:none" id="perMonthSalary" placeholder="Salary per Month">
                          <input type="number" class="form-control" required name="perDaySalary" style="display:none" id="perDaySalary" placeholder="Salary per day">
                        </div>
                      </div>
                      
                      <p></p>
                      <input type="submit" class="btn btn-primary btn-user btn-block"  value="Add"></input>
                    </form>
                  </div>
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
  <script>

$(document).ready(function () {
    
    $("#userInfo").submit(function () {
       
  var fullName=$("#firstName").val();
  var userName=$("#userName").val();
  var userId=$("#userType").val();
	var perDaySalary=$("#perDaySalary").val();
  var perMonthSalary=$("#perMonthSalary").val();
  var inputEmail=$("#inputEmail").val();
  var inputPassword=$("#inputPassword").val();
  var inputPhoneNo=$("#inputPhoneNo").val();
  var paymentCycle=$("#paymentCycle").val();
  var val="userName="+userName+"&fullName="+fullName+"&userTypeId="+userId+"&inputEmail="+inputEmail+"&inputPassword="+inputPassword+"&inputPhoneNo="+inputPhoneNo+"&perDaySalary="+perDaySalary+"&perMonthSalary="+perMonthSalary+"&paymentCycle="+paymentCycle;  
 alert(val);
$.ajax({
      url: 'include/function.php?action=saveUserInfo',
      type: 'post',
      data: val,
      success: function (data) {
        alert(data);
        if(data == 1) {
           $("p").append("<strong>This user name is already existed</strong>");
           alert("This user name is already existed ");
          window.location.reload();

        }  
        else if(data==2) {
          $("p").append("<strong>New User is successfully created</strong>");
          alert("New User is successfully created ");
          window.location.reload();
        }
      },
      error: function () {
        alert("error");
      }
    }); 
      
    });
});

function funChangeFields() {
 // alert("In function");
  var userId=$("#userType").val();
  if(userId==2) { // Labour 
   // alert("Labour");
    $("#perDaySalary").show();
    $("#perMonthSalary").hide();
    $("#inputEmail").hide();
    $("#inputPassword").hide();
    $("#perMonthSalary").removeAttr("required");
    $("#inputEmail").removeAttr("required");
    $("#inputPassword").removeAttr("required");
    $("#perDaySalary").attr("required","true");
  }
  else if(userId==1){  // superviser
    $("#perMonthSalary").show();
    $("#perDaySalary").hide();
    $("#inputEmail").show();
    $("#inputPassword").show();
    $("#perMonthSalary").attr("required","true");
    $("#inputEmail").attr("required","true");
    $("#inputPassword").attr("required","true");
    $("#perDaySalary").removeAttr("required");
  } 
  else if(userId==4){
    $("#perDaySalary").hide();
    $("#paymentCycle").hide();
    $("#perMonthSalary").hide();
    $("#inputEmail").hide();
    $("#inputPassword").show();
    $("#perMonthSalary").removeAttr("required");
    $("#inputEmail").removeAttr("required");
    $("#inputPassword").attr("required","true");
    $("#perDaySalary").removeAttr("required");

  }
}

</script>     
<?php include("admin/include/footerInclude.php");?>
