<?php
 include("admin/include/header.php"); 
 include('config/config.php');
 
 $userId = $_GET['getId'];
//  echo "userID: ".$userId;
?>
<!--<style>
label{
    padding: 10px;
    background: red; 
    display: table;
    color: #fff;
     }



input[type="file"] {
    display: none;
}
</style>-->
<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <!-- Main Content -->
    <div id="content">
        <?php include("admin/include/topToolBar.php");
        
            $getStudent = mysqli_query($connection,"select * from lcdetails where id='".$userId."'");
			while($get=mysqli_fetch_assoc($getStudent))
			{ ?>


        <div class="container-fluid py-3 certificate-body" id="certPrint">
            <h5 class="text-center space">व्यवस्थापनाचे नांव :- श्री. शिवाजी शिक्षण संस्था अममायती द्वारा संचालित</h5>
            <h4 class="text-center space">शाळेचे नाव :- <strong>न्यू इंग्लिश हायर सेकंडरी स्कूल व कनिष्ठ महाविद्यालय, वरुड</strong></h4>

            <div class="row text-center pt-2">
                <div class="col-md-4">
                <h5>पत्ता :- <?php echo "बस स्टैंड जवळ, वरुड";?></h5>
                </div>
                <div class="col-md-4">
                <h5>तालुका  :- <?php echo "वरुड";?></h5>
                </div>
                <div class="col-md-4">
                <h5>जिल्हा :- <?php echo "अमरावती";?></h5>
                </div>
            </div>

            <div class="row text-center pt-2">
                <div class="col-md-4">
                <h5>फोन :-  <?php echo "०७२२९ - २३३५६१";?></h5>
                </div>
                <div class="col-md-8">
                <h5>ई-मेल:-<?php echo " scl_wru_neh@ssesa.org";?></h5>
                </div>
            </div>

            <div class="row text-center pt-2">
                <div class="col-md-6" style="text-align: center;">
                <h5>अनु. क्र. :- <?php echo "";?></h5>
                </div>
                <div class="col-md-4">
                <h5>जनरल रजि. नं. क्र. :- <?php echo "9249";?></h5>
                </div>
            </div>

            <div class="row text-center pt-2">
                <div class="col-md-6">
                <h5><?php echo "शाळा मान्यता क्र जीआर/सी/११५९० दि.०१.०४.१९६५";?></h5>
                </div>
                <div class="col-md-4">
                <h5><?php echo "कायम माध्यम :- मराठी";?></h5>
                </div>
            </div>

            <div class="row text-center pt-2">
                <div class="col-md-4">
                <h5><?php echo "यु.डायस क्र.:- २७०७१४१०५२१";?></h5>
                </div>
                <div class="col-md-8">
                <h5><?php echo "बोर्ड :- म.रा.मा.उ.शि.म. अमरावती संलग्नता क्रमांक ०२.०८.०१५";?></h5>
                </div>
            </div>

            <div class="row text-center pt-2">
                <div class="col-md-4">
                <h5><?php echo "यु.डायस क्र.:- २७०७१४१०५२१";?></h5>
                </div>
                <div class="col-md-8">
                <h5><?php echo "बोर्ड :- म.रा.मा.उ.शि.म. अमरावती संलग्नता क्रमांक ०२.०८.००३";?></h5>
                </div>
            </div>

            <div class="row text-center pt-2">
                <div class="col-md-12">
                <h5><?php echo "क.म.वि. मान्यता क्र.-एच.एस.सी./१०७५/७५/७६ दि.०३.०६.१९७५ पासून वर्धीत माध्यम :- मराठी/०२.०८.९०३";?></h5>
                </div>
                <!-- <div class="col-md-8">
                <h5><?php //echo "बोर्ड :- म.रा.मा.उ.शि.म. अमरावती संलग्नता क्रमांक ०२.०८.००३";?></h5>
                </div> -->
            </div>


            <!-- <h5 class="text-center pt-2 space">शाळा मान्यता क्र जीआर/सी/११५९० दि.०१.०४.१९६५ कायम माध्यम :- मराठी</h5> -->
            <!-- <h5 class="text-center space">UDISE- 27071108715 लोठ:- म. पा.उ.म. म. अमरावती शराळा सांकेतोक:- 02.07.002</h5> -->
            <hr>
            <h3 class="text-center space py-4"><strong>शाळा सोडल्याचे प्रमाणपत्र</strong></h3>
            <div class="all-data">
                <div class="row">
                    <div class="col-md-5">
                        <h5 class= "space">स्टुडंट आय डी :- <span class=""><?php echo $get['studentId'];?></span> </h5>
                    </div>
                    <div class="col-md-7">
                        <h5 class= "space">यु.आय डी. नं. (आधार कार्ड क्रमांक)  :-<span class=""><?php echo $get['aadharNo'];?></span> </h5>
                    </div>  
                </div>
            
                <div class="row pt-2">
                    <div class="col-md-4">
                    <h5>विद्यार्थांचे संपूर्ण नाव :-</h5>
                    </div>
                    <div class="col-md-4">
                    <h5>नाव :- <?php echo $get['firstName'];?></h5>
                    </div>
                    <div class="col-md-4">
                    <h5>वडिलांचे नाव :- <?php echo $get['middleName'];?></h5>
                    </div>
                    <div class="col-md-4">
                    </div>
                    <div class="col-md-4">
                    <h5>आडनाव :- <?php echo $get['lastName'];?></h5>
                    </div>
                </div>

                <div class="row pt-2">
                    <div class="col-md-4">
                    <h5>आईचे नाव :- <?php echo $get['motherName'];?></h5>
                    </div>
                </div>    

                <div class="row pt-2">
                    <div class="col-md-4">
                    <h5>राष्ट्रीयत्व:- <?php echo $get['nationality'];?></h5>
                    </div>
                    <div class="col-md-4">
                    <h5>मातृभाषा  :- <?php echo $get['language'];?></h5>
                    </div>
                    <div class="col-md-4">
                    <h5>धर्म  :- <?php echo $get['nationality'];?></h5>
                    </div>
                    <div class="col-md-4">
                    <h5>जात  :- <?php echo $get['caste'];?></h5>
                    </div>
                    <div class="col-md-4">
                    <h5>पोटजात  :- <?php echo "";?></h5>
                    </div>
                    <div class="col-md-4">
                    <h5>जन्म स्थळ ( गाव / शहर ):- <?php echo $get['city'];?></h5>
                    </div>
                </div>

                <div class="row pt-2">
                    <div class="col-md-4">
                    <h5>तालुका :- <?php echo $get['taluka'];?></h5>
                    </div>
                    <div class="col-md-4">
                    <h5>जिल्हा :- <?php echo $get['district'];?></h5>
                    </div>
                    <div class="col-md-4">
                    <h5>राज्य :- <?php echo $get['state'];?></h5>
                    </div>
                    <!-- <div class="col-md-4">
                    </div> -->
                    <div class="col-md-4">
                    <h5>देश :- <?php echo $get['nation'];?></h5>
                    </div>
                    <div class="col-md-8">
                    <h5>इ. सनाप्रमाणे जन्म दिनांक :- <?php echo $get['birthDate'];?></h5>
                    </div>
                </div>

                <div class="row pt-2">
                    <div class="col-md-12">
                        <h5>( जन्म दिनांक अक्षरी ):- <?php echo"................................................................................................................";?></h5>
                    </div>

                    <!-- <div class="col-md-6">
                    <h5>या पूर्वीची शाळा व दिनांक :- <?php echo $get['schoolName'];?></h5>
                    </div> -->
                </div>
                

                <div class="row pt-2">

                <div class="col-md-6">
                    <h5>या पुर्वीची शाळा व इयत्ता :- <?php echo $get['schoolName'];?></h5>
                    </div>
                    <div class="col-md-6">
                        <h5>या शाळेत प्रवेश घेण्याचा दिनांक :- <?php echo $get['schoolAddDate'];?></h5>
                    </div>

                    <div class="col-md-6">
                    <h5>इयत्ता :- <?php echo $get['class'];?></h5>
                    </div>
                </div>

            
                <div class="row pt-2">
                    <div class="col-md-8">
                        <h5>अभ्यासातील प्रगती :- <?php echo "चांगली / समाधानकारक"; ?></h5>
                    </div>
                    <div class="col-md-4">
                        <h5>वर्तवणुक :- <?php echo "चांगली"; ?></h5>
                    </div>
                </div>

                <div class="row pt-2">
                    <div class="col-md-8">
                    <h5>शाळा सोडल्याचा दिनांक :- <?php echo $get['leavingDate'];?></h5>
                    </div>
                    <div class="col-md-12">
                    <h5>कोणत्या इयत्ते शिकत होता व केव्हापासुन (अक्षरी व अंकी) :- <?php echo "१० वा २०१८ - २०१९";?></h5>
                    </div>

                </div>
                <div class="row pt-2">
                    <div class="col-md-6">
                    <h5>शाळा सोडल्याचे कारण :- <?php echo "";?></h5>
                    </div>
                </div>
                <div class="row pt-2">
                    <div class="col-md-12">
                    <h5>शेरा :- <?php echo "एस. एस. सी. परीक्षा मार्च २०१९ ............................ श्रेणीत  उत्तीर्ण / अनुउत्तीर्ण .
दाखला देण्यात येते की,वरील माहिती शाळेतील जनरल रजिस्टर नं. १३ प्रणाम आहे."?></h5>
                    </div>
                </div>

                <div class="row pt-2">
                    <div class="col-md-6">
                    <!-- <h5>तारीख  :- <?php echo date("Y-m-d");?></h5> -->
                    <h5>तारीख  :- <?php echo "................माहे................सन..............."?></h5>
                    </div>
                </div>

                


                <div class="row" style="padding-top:20px;">
                    <div class="col-md-4">
                    <h5 class="pt-5">वर्गप्रशिक्षक</h5>
                    </div>
                    <div class="col-md-4">
                    <h5 class="pt-5">लेखनिक</h5>
                    </div>
                    <div class="col-md-4">
                    <h5 class="pt-5">मुख्याध्यापक</h5>
                    </div>
                </div>

                <div class="row" style="padding-top:20px;">
                    <div class="col-md-12">
                    <h5> <span class="box">टीप : शाळा सोडल्याचे दाखल्यामध्ये अनधिकृतरित्या बदल केल्यास संबंधितांवर कायदेशीर कारवाई करण्यात येईल.</span></h5>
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
