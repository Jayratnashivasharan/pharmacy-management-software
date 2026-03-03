<?php
 include("admin/include/header.php"); 
 include('config/config.php');
 
 $userId = $_GET['getId'];
//  echo "userID: ".$userId;
?>
<style>

/*label{*/
/*    padding: 10px;*/
/*    background: red; */
/*    display: table;*/
/*    color: #fff;*/
/*     }*/



/*input[type="file"] {*/
/*    display: none;*/
/*}-->*/

.matter {
font-size: 20px;
line-height:35px;
}

.box{
    width: 120px;
    height: 120px;
    border: 1px solid black;
}
</style>



<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <!-- Main Content -->
    <div id="content">
        <?php include("admin/include/topToolBar.php");
        
            $getStudent = mysqli_query($connection,"select * from lcdetails where id='".$userId."'");
			while($get=mysqli_fetch_assoc($getStudent))
			{ ?>


        <div class="container-fluid py-3 certificate-body" id="certPrint">
            <h5 class="text-center space">Shri Shivaji Education Society, Amravati's</h5>
            <h4 class="text-center space"><strong>
            New English Higher Secondary School & Jr.College Warud
                </strong></h4>

            <div class="row text-center pt-2">
                <div class="col-md-4">
                
                </div>
                <div class="col-md-4">
                <h5>Tq Warud, Dist.Amravati</h5>
                </div>
                <div class="col-md-4">
                
                </div>
            </div>

            <div class="row text-center pt-2">
                <div class="col-md-1">
                
                </div>
                <div class="col-md-10 space">
                <h5> <span class="box">BONAFIDE / CHARACTER / ATTEMPT CERTIFICATE </span></h5>
                </div>
                <div class="col-md-1">
                
                </div>
            </div>

            <div class="row text-center pt-2">
                <div class="col-md-6">
                <h5>Regd. No.- <?php echo $get['studentId'];?></h5>
                </div>
                <div class="col-md-2">
                
                </div>
                <div class="col-md-4">
                <h5>Date :- <?php echo date("Y-m-d");?></h5>
                </div>
            </div>

           
            <div class="all-data">
                <div class="row pt-5">
                    <div class="col-md-12">
                        <p class= "space matter">This is to certify that Shri./ Ku. <?php echo $get['firstName']." ".$get['middleName']." ".$get['lastName'] ?> is / was bonafide student of our school/ Jr. Collage. He/She is/was studying in class _____________ for the session 20_____- 20____ .
                        He / She has passed SSC/HSC Examination in Mar. / Oct. _____ in _________________________ attempt. </p>
                        
                        <p class= "space matter">His/Her date of birth is <?php echo $get['birthDate']; ?> and caste <?php echo $get['caste']?> is as per School Record. </p>
                        
                        <p class= "space matter">He/She bears a good Moral Character. </p>
                        <p class= "space matter">I wish him/her every success in his/her future.</p>
                    </div>
                   
                </div>
            
               
                <div class="row" style="padding-top:20px;">
                    <!-- <div class="col-md-4">
                    <div class="pt-5 box"></div>
                    </div> -->
                    <div class="col-md-4">
                    <!-- <h5 class="pt-5">Class Teacher</h5> -->
                    </div>
                    <div class="col-md-4">
                    <h5 class="pt-5">Class Teacher</h5>
                    </div>
                    <div class="col-md-4">
                    <h5 class="pt-5">Head Master</h5>
                    </div>
                </div>

               
            </div>

            <div class="row text-center" style="padding-top:20px;">
                    <div class="col-md-12">
                    <button class="btn btn-primary" id="print" onclick="printDiv('certPrint')">Print</button>
                </div>
                </div>
            </div>


        </div>
        <?php }?>
        <!-- End of Page Wrapper -->
        <?php include("admin/include/footerInclude.php");?>
        <script>
        

        function printDiv(divName) {
        
        $("#print").css("display", "none");
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
        $("#print").css("display", "block");
        location.reload(); 
        }
    
        // labour data table
        </script>
