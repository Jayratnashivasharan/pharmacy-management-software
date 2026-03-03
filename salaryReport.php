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
                <a href="javaScript:onclick=ExportExcel('xlsx')" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                        class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
            </div>



            <div class="row">
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <!-- <h1 class="h3 mb-2 text-gray-800">Users</h1> -->

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Salary Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Labour Name</th>
                                            <th>Total Salary</th>
                                            <th>View Report</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        <?php
                                            $fetchLaboursInfo=mysqli_query($connection,"SELECT id,userName,perDaySalary FROM `users` WHERE typeId=2");
                                            while($row=mysqli_fetch_assoc($fetchLaboursInfo)) {
                                        
                                                $getSalary=mysqli_query($connection,"SELECT attendance.expenses FROM `attendance` WHERE (MONTH(NOW()) = MONTH(`date`))  and userId='".$row['id']."'");
                                                $numRow=mysqli_num_rows($getSalary);
                                                $perdaySal=$row['perDaySalary'];
                                                $expenses=0;
                                                while($data=mysqli_fetch_assoc($getSalary))
                                                {
                                                    $expenses=$expenses+$data['expenses'];

                                                }
                                              //  echo "num rows=". $numRow. " totalSalry=". $perdaySal. "Expenses=". $expenses;
                                                $totSalary=($perdaySal * $numRow) - $expenses;
                                               // echo "Total Sal="."$perdaySal". "*".$numRow."-".$expenses."<br>";
                                        ?>
                                        <tr>
                                            <td><?php echo $row['userName'];?></td>
                                            <td><?php echo $totSalary;?></td>
                                            <td><input type="button" id="edit" name="Edit" value="Edit"
                                                    data-toggle="modal"
                                                    onclick="showSalary('<?php echo $row['id']; ?>')"
                                                    data-target="#salaryReportModal"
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
    <!-- modal for site -->
    <div class="modal fade" id="salaryReportModal" tabindex="-1" role="dialog" aria-labelledby="salaryReportModal"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="salaryReportModal">Salary Report</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="user" name="updateSiteInfo" id="updateSiteInfo" action="#" method="POST">
                        <div class="form-group">

                        
                        <div class="col-sm-8 offset-sm-2 pb-2">
                           <label>Month:</label>
                            <input type="text" class="form-control" readonly  id="month" name="month">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                           <label>Year:</label>
                            <input type="text" class="form-control" readonly  id="year" name="year">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                            <label>User Name: </label>
                            <input type="text" class="form-control" readonly  id="userName" name="userName">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                           <label>Per Day Salary:</label>
                            <input type="text" class="form-control" readonly  id="perDaySalary" name="perDaySalary">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                           <label>Total Present days:</label>
                            <input type="text" class="form-control" readonly  id="presentDays" name="presentDays">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                           <label>Total Expenses for month:</label>
                            <input type="text" class="form-control" readonly  id="expenses" name="expenses">
                        </div>
                        <div class="col-sm-8 offset-sm-2 pb-2">
                           <label>Total Salary:</label>
                            <input type="text" class="form-control" readonly  id="totSalary" name="totSalary">
                        </div>
                       
                           
                            
                        </div>
                        
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end modal for Sites -->

    <!-- End of Content Wrapper -->
</div>
<!-- End of Page Wrapper -->
<?php include("admin/include/footerInclude.php");?>

<script>
function ExportExcel(type, fn, dl) {
       //alert("hello in export Excel");
       var elt = document.getElementById('dataTable');
       var wb = XLSX.utils.table_to_book(elt, {sheet:"Sheet JS"});
       return window.location.reload() ?
       XLSX.write(wb, {bookType:type, bookSST:true, type: 'base64'}) :
       XLSX.writeFile(wb, fn || ('SheetJSTableExport.' + (type || 'xlsx')));
       window.location.reload();
    }
// Edit - Modal for site edit
function showSalary(id) {
    var val = "userId=" + id;
    alert(id);

    $.ajax({
        url: 'include/function.php?action=getSalaryInfo',
        type: 'post',
        data: val,
        success: function(data) {
            alert(data);
            var str = data.split("??");
            //  alert(str);
            //  alert(str[0]);
            
                var userName = str[0]; //user Name
                var month = str[1];   //year
                var year = str[2];
                var perDaySalary = str[4];
                var presentDays = str[3];
                var expenses = str[5];
                var totSalary = str[6];

                $("#userName").val(userName);
                $("#year").val(year);
                $("#month").val(month);
                $("#perDaySalary").val(perDaySalary);
                $("#presentDays").val(presentDays);
                $("#expenses").val(expenses);
                $("#totSalary").val(totSalary);

           
        },
        error: function() {
            alert("error");
        }
    });
}

// Update site
$("#updateSiteInfo").submit(function() {
    // alert("In update Expenses info");

    var siteName = $("#siteName").val();
    var siteId = $("#siteId").val();
    var active = $("#active").val();

    var val = "siteName=" + siteName + "&siteId=" + siteId + "&active="+active;
    //alert(val);
    $.ajax({
        url: 'include/function.php?action=updateSiteInfo',
        type: 'post',
        data: val,
        success: function(data) {
            // alert(data);
            //alert("User inserted successfully");
            if (data == 1) {

                alert("update successfully");
                window.location.reload();
            }
        },
        error: function() {
            alert("error");
        }
    });
});

</script>