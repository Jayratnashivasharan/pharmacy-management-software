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

                    <div  class="form-group row">
                     <div class="col-sm-6 mb-3 mb-sm-0">
                     <label><strong>Student ID</strong></label>
                          <input type="text" class="form-control" required id="studentId" name="studentId" placeholder="Student Id">
                     </div>
                     </div>   
                    <div  class="form-group row">
                    
                    <div class="col-sm-4 mb-3 mb-sm-0">
                    <label><strong>FirstName</strong></label>
                          <input type="text" class="form-control" required id="firstName" name="firstName" placeholder="First Name">
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                    <label><strong>MiddleName</strong></label>
                          <input type="text" class="form-control" required id="middleName" name="middleName" placeholder="Middle Name">
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                    <label><strong>LastName</strong></label>
                          <input type="text" class="form-control" required id="lastName" name="lastName" placeholder="Last Name">
                    </div>
                        <!-- <input type="email" class="form-control" required id="exampleInputEmail" placeholder="Email Address"> -->
                       
                        
                        
                      </div>
                     <div class="form-group row">
                     <div class="col-sm-4 mb-3 mb-sm-0">
                     <label><strong>Mother Name</strong></label>
                          <input type="text" class="form-control" required id="motherName" name="motherName" placeholder="Mother Name">
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                    <label><strong>Language</strong></label>
                          <input type="text" class="form-control" required id="language" name="language" placeholder="Mother Tongue">
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                    <label><strong>Phone No</strong></label>
                    <input type="text" class="form-control" required id="phoneNo" name="phoneNo" pattern="\d*" maxlength=10 name="inputPhoneNo" placeholder="Phone Number">
                    </div>
                        
                      </div>
                      <div class="form-group row">
                      <div class="col-sm-4 mb-3 mb-sm-0">
                      <label><strong>Aadhar No</strong></label>
                          <input type="text" class="form-control" required id="aadharCard" name="aadharCard" placeholder="Aadhar Card Number">
                    </div>
                    <div class="col-sm-4 mb-3 mb-sm-0">
                    <label><strong>Birth Date</strong></label>
                          <input type="date" class="form-control" required id="birthDate" name="birthDate" placeholder="DOB">
                    </div>
                      
                    <div class="col-sm-4 mb-3 mb-sm-0">
                    <label><strong>Nationality</strong></label>
                          <select name="nationality" class="form-control" id="nationality" >
                          <option value="Indian">Indian</option>
                        </select>
                    </div> 
                                          
                      </div>

                      <div class="form-group row">
                      <div class="col-sm-4 mb-3 mb-sm-0">
                      <label><strong>Religion</strong></label>
                        <select name="religion" class="form-control" id="religion" >
                          <option value="0">-- Religion --</option>
                          <option value="Hindu">Hindu</option>
                        </select>
                        </div> 
                        <div class="col-sm-4 mb-3 mb-sm-0">
                          <label><strong>Caste</strong></label>
                            <select name="caste" class="form-control" id="caste" >
                              <option value="Mali">Mali</option>
                              <option value="Brahman">Brahman</option>
                              <option value="Maratha">Maratha</option>
                          
                             </select>
                          </div> 
                          <div class="col-sm-4 mb-3 mb-sm-0">
                          <label><strong>Gender</strong></label>
                            <select name="gender" class="form-control" id="gender" >
                              <option value="Male">Male</option>
                              <option value="Female">Female</option>
                         
                             </select>
                          </div> 
                          <div class="col-sm-4 mb-3 mb-sm-0">
                          <label><strong>Class</strong></label>
                            <select name="class" class="form-control" id="class" >
                              <option value="10">10th</option>
                              <option value="9">9th</option>
                              <option value="8">8th</option>
                          
                             </select>
                          </div> 
                          <div class="col-sm-4 mb-3 mb-sm-0">
                          <label><strong>Division</strong></label>
                            <select name="division" class="form-control" id="division" >
                              <option value="A">A</option>
                              <option value="B">B</option>
                              <option value="C">C</option>
                          
                             </select>
                          </div> 
                        <div class="col-sm-4 mb-3 mb-sm-0">
                        <label><strong>City</strong></label>
                          <input type="text" class="form-control" required id="city" name="city" placeholder="City / Village">
                    </div>
                    
                      </div>
                      <div class="form-group row">
                      <div class="col-sm-4 mb-3 mb-sm-0">
                    <label><strong>Taluka</strong></label>
                          <input type="text" class="form-control" required id="taluka" name="taluka" placeholder="Taluka">
                    </div>
                          <div class="col-sm-4 mb-3 mb-sm-0">
                          <label><strong>District</strong></label>
                            <input type="text" class="form-control" required id="dist" name="dist" placeholder="District">
                          </div>
                          <div class="col-sm-4 mb-3 mb-sm-0">
                          <label><strong>State</strong></label>
                            <select name="state" class="form-control" id="state" >
                              <option value="Maharashtra">Maharashtra</option>
                          
                            </select>
                          </div>
                         
                      </div>
                      <div class="form-group row">
                      <div class="col-sm-4 mb-3 mb-sm-0">
                          <label><strong>Nation</strong></label>
                            <select name="nation" class="form-control" id="nation" >
                              <option value="India">India</option>
                          
                             </select>
                          </div>
                          <div class="col-sm-4 mb-3 mb-sm-0">
                          <label><strong>Privious School Name</strong></label>
                            <input type="text" class="form-control" required id="schoolName" name="schoolName" placeholder="School Name">
                          </div>
                          <div class="col-sm-4 mb-3 mb-sm-0">
                          <label><strong>Addmisison Date</strong></label>
                            <input type="date" class="form-control" required id="schoolAddDate" name="schoolAddDate" placeholder="Addmission Date">
                          </div>
                         
                      </div>
                      <div class="form-group row">
                      <div class="col-sm-4 mb-3 mb-sm-0">
                          <label><strong>Leaving Date</strong></label>
                            <input type="date" class="form-control" required id="schoolLeavingDate" name="schoolLeavingDate" placeholder="Leaving Date">
                          </div>

                          <div class="col-sm-6 mb-3 mb-sm-0">
                          <label><strong>Remark</strong></label>
                            <input type="text" class="form-control" required id="remark" name="remark" placeholder="Remark">
                          </div>
                          
                      </div>
                      
                      <p></p>
                      <input type="submit" class="btn btn-primary btn-user btn-block" id="addSubmit" name="addSubmit"  value="Add"></input>
                     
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
    
    $("#userInfo").submit(function (event) {
        event.preventDefault();
        $("#addSubmit").attr("disabled", true);
 
$.ajax({
      url: 'include/function.php?action=saveLCInfo',
      type: 'post',
      data: new FormData( this ),
      processData: false,
	  contentType: false,
      success: function (data) {
      //  alert(data);
     
        if(data == 1) {
           $("p").append("<strong>New User is successfully created</strong>");
           alert("New User is successfully created");
          window.location.reload();

        }  
        
      },
      error: function () {
        alert("error");
      }
    }); 
      
    });
});



</script>     
<?php include("admin/include/footerInclude.php");?>
