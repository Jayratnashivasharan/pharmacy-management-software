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
            <div class="d-sm-flex align-items-right justify-content-between mb-4">
                <a href="javaScript:onclick=ExportExcel('xlsx')" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                        class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
            </div>
            <!-- Content Row -->
            <div class="row">
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <!--Start Supervisor Details -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Supervisor Details</h6>
                        </div>
                        <?php 
                                    $fetchUserInfo=mysqli_query($connection,"select * from users where typeId = 1 and isActive=0");
                                    ?>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>User Name</th>
                                            <th>Email</th>
                                            <th>Phone No</th>
                                            <th>Per Month Salary</th>
                                            <th>Edit</th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <?php
                    while($row=mysqli_fetch_assoc($fetchUserInfo)) {
                    ?>
                                        <tr>
                                            <td><?php echo $row['userName'];?></td>
                                            <td><?php echo $row['email'];?></td>
                                            <td><?php echo $row['phone'];?></td>
                                            <td><?php echo $row['perMonthSalary'];?></td>
                                            <td><input type="button" id="edit" name="Edit" value="Edit"
                                                    data-toggle="modal"
                                                    onclick="onEditUser('<?php echo $row['id']; ?>',1)"
                                                    data-target="#supervisorEditModal"
                                                    class="btn btn-primary btn-user btn-block" /></td>
                                        </tr>
                                        <?php
                    }
                      ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- End Supervisor Details -->

                    <!-- Start labour details -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Labour Details</h6>
                        </div>
                        <?php 
              $fetchLabourInfo=mysqli_query($connection,"select * from users where typeId = 2 and isActive=0");
              ?>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable1" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>User Name</th>
                                            <th>Phone No</th>
                                            <th>Per Day Salary</th>
                                            <th>Edit</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        <?php
                    while($row=mysqli_fetch_assoc($fetchLabourInfo)) {
                      $id=$row['id'];
                    ?>
                                        <tr>
                                            <td><?php echo $row['userName'];?></td>
                                            <td><?php echo $row['phone'];?></td>
                                            <td><?php echo $row['perDaySalary'];?></td>
                                            <td><input type="button" id="edit" name="Edit" value="Edit"
                                                    data-toggle="modal"
                                                    onclick="onEditUser('<?php echo $row['id']; ?>',2)"
                                                    data-target="#supervisorEditModal"
                                                    class="btn btn-primary btn-user btn-block" /></td>
                                        </tr>
                                        <?php
                    }
                      ?>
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

<!-- modal for supervisor -->
<div class="modal fade" id="supervisorEditModal" tabindex="-1" role="dialog" aria-labelledby="userEditModal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userEditModal">Edit Supervisor</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="user" name="updateSupervisorInfo" id="updateSupervisorInfo" action="#" method="POST">
                    <div class="form-group">
                        <div class="col-sm-8 offset-sm-2 mb-3 mb-sm-0 py-2">
                            <label for="">Name</label>
                            <input type="text" class="form-control" required  id="supervisorFirstName"
                                name="supervisorFirstName" placeholder="Full Name">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                            <label for="">Phone Number</label>
                            <input type="text" class="form-control" required  id="supervisorPhone" pattern="\d*"
                                maxlength=10 name="supervisorPhone" placeholder="Phone Number">
                        </div>
                        <div class="col-sm-8 offset-sm-2 mb-3 mb-sm-0 pb-2">
                            <label for="" id="labelEmail" style="display:block">Email</label>
                            <input type="email" class="form-control" required  style="display:block"
                                name="supervisorEmail" id="supervisorEmail" placeholder="Email Address">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                            <label for="" id="labelMonthSal" style="display:block">Per Month Salary</label>
                            <input type="number" class="form-control" required style="display:block"
                                name="perMonthSalary" id="perMonthSalary" placeholder="Salary per Month">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                            <label for="" id="labelDaySal" style="display:block">Per Day Salary</label>
                            <input type="number" class="form-control" required style="display:none" name="perDaySalary"
                                id="perDaySalary" placeholder="Salary per Day">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                            <label for="">Active User</label>
                            <select name="approved" class="form-control" id="approved">
                                <option class="form-control" value="0">Active</option>
                                <option class="form-control" value="1">Block</option>
                            </select>
                        </div>
                    </div>
                    <p></p>
                    <input type="hidden" class="form-control" readonly id="userId" name="userId">
                    <div class="col-md-6 offset-md-3">

                        <input type="hidden" class="form-control" readonly id="typeId" name="typeId">
                        <p></p>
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
<!-- end modal for supervisor -->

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

// Edit - Modal for supervisor edit
function onEditUser(id, type) {
    var val = "userId=" + id;
    //alert(val); 
    // alert(type);
    if (type == 1) //supervisor
    {
        $("#perMonthSalary").show();
        $("#supervisorEmail").show();
        $("#perDaySalary").hide();
        $("#labelEmail").show();
        $("#labelMonthSal").show();
        $("#labelDaySal").hide();
        $("#perDaySalary").removeAttr("required");
        $("#perMonthSalary").attr("required", "true");

    } else { //labour
        $("#perMonthSalary").hide();
        $("#supervisorEmail").hide();
        $("#perDaySalary").show();
        $("#labelEmail").hide();
        $("#labelMonthSal").hide();
        $("#labelDaySal").show();
        $("#perMonthSalary").removeAttr("required");
        $("#perDaySalary").attr("required", "true");
    }
    $.ajax({
        url: 'include/function.php?action=getUserInfo',
        type: 'post',
        data: val,
        success: function(data) {
            //  alert(data);
            var str = data.split("??");
            //  alert(str);
            //  alert(str[0]);
            if (str[0] == 1) {
                alert("user fetch successfully");
                var name = str[1]; //Name
                var email = str[2]; //email
                var phone = str[3]; //phone
                var perMonthSalary = str[4]; //per month salary
                var perDaySalary = str[8]; //per Day salary
                var isActive = str[5]; //is active
                var userId = str[6]; //user Id
                var typeId = str[7]; //type Id

                $("#supervisorFirstName").val(name);
                $("#supervisorPhone").val(phone);
                $("#supervisorEmail").val(email);
                $("#perMonthSalary").val(perMonthSalary);
                $("#perDaySalary").val(perDaySalary);
                $("#approved").val(isActive);
                $("#userId").val(userId);
                $("#typeId").val(typeId);

            } else {
                alert("user not found");
            }
        },
        error: function() {
            alert("error");
        }
    });
}
// Edit - End modal for supervisor edit

// Edit - Modal for Labour edit

// Edit - End modal for Labour edit


// Update supervisor
$("#updateSupervisorInfo").submit(function() {
    alert("In update supervisor info");

    var userId = $("#userId").val();
    var typeId = $("#typeId").val();
    var userName = $("#supervisorFirstName").val();
    var email = $("#supervisorEmail").val();
    var phoneNumber = $("#supervisorPhone").val();
    var perMonthSalary = $("#perMonthSalary").val();
    var perDaySalary = $("#perDaySalary").val();
    var isActive = $("#approved").val();

    var val = "userId=" + userId + "&userName=" + userName + "&email=" + email + "&phoneNumber=" + phoneNumber +
        "&perMonthSalary=" + perMonthSalary + "&isActive=" + isActive + "&typeId=" + typeId + "&perDaySalary=" +
        perDaySalary;
    alert(val);
    $.ajax({
        url: 'include/function.php?action=updateUserInfo',
        type: 'post',
        data: val,
        success: function(data) {
            alert(data);
            alert("User inserted successfully");
            if (data == 1) {
              $("p").append("<strong>Data is updated successfully!!</strong>");
                alert("Data is updated successfully!!");
                window.location.reload();
            }
        },
        error: function() {
            alert("error");
        }
    });
});




$("#userInfo").submit(function() {

    var userName = $("#firstName").val();
    var userId = $("#userType").val();
    var perDaySalary = $("#perDaySalary").val();
    var perMonthSalary = $("#perMonthSalary").val();
    var inputEmail = $("#inputEmail").val();
    var inputPassword = $("#inputPassword").val();
    var inputPhoneNo = $("#inputPhoneNo").val();
    var val = "userName=" + userName + "&userTypeId=" + userId + "&inputEmail=" + inputEmail +
        "&inputPassword=" + inputPassword + "&inputPhoneNo=" + inputPhoneNo + "&perDaySalary=" + perDaySalary +
        "&perMonthSalary=" + perMonthSalary;

    $.ajax({
        url: 'include/function.php?action=saveUserInfo',
        type: 'post',
        data: val,
        success: function(data) {
            alert(data);
            if (data == 1) {
                $("p").append("<strong>This user name is already existed</strong>");
                window.location.reload();

            } else if (data == 2) {
                $("p").append("<strong>New User is successfully created</strong>");
                window.location.reload();
            }
        },
        error: function() {
            alert("error");
        }
    });
});

// Edit button 
</script>
<?php include("admin/include/footerInclude.php");?>