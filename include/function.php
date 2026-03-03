<?php  @session_start();
include('../config/config.php');
date_default_timezone_set("Asia/Kolkata"); 
$today =date("Y-m-d");
// Save user expenses

if($_REQUEST['action']=='saveExpenses') {
	$userId = $_REQUEST['userId'];
	$siteId = $_REQUEST['siteId'];
	$amount = $_REQUEST['amount'];
	$amountInfo = $_REQUEST['amountInfo'];
	
	$query=mysqli_query($connection,"INSERT INTO `expenses` (`userId`, `siteId`, `amount`, `amountInfo`, `date`,`createdBy`) 
	            VALUES ('$userId','$siteId','$amount', '$amountInfo','$today',1)");
	echo "Expenses is saved.";
 
}
// Save user info	
if($_REQUEST['action']=='saveUserInfo') {
	$userName = $_REQUEST['userName'];
	$fullName = $_REQUEST['fullName'];
	$userTypeId = $_REQUEST['userTypeId'];
	$inputEmail = $_REQUEST['inputEmail'];
	$inputPassword = $_REQUEST['inputPassword'];
	$inputPhoneNo = $_REQUEST['inputPhoneNo'];
	$perDaySalary = $_REQUEST['perDaySalary'];
	$perMonthSalary = $_REQUEST['perMonthSalary'];
	$paymentCycle = $_REQUEST['paymentCycle'];

	$checkUsernames=mysqli_fetch_assoc(mysqli_query($connection,"select count(*) from users where userName = '".$userName."'"));
	
	$countUsers=$checkUsernames['count(*)'];
	if($countUsers >=1)
	{
		echo "1";
	} 
	else
	{
		$query=mysqli_query($connection,"INSERT INTO `users` (`userName`,`fullName`, `email`, `password`, `phone`, `perDaySalary`,`perMonthSalary`,`typeId`,`paymentCycle`) 
	    VALUES ('$userName','$fullName','$inputEmail','$inputPassword', '$inputPhoneNo','$perDaySalary','$perMonthSalary','$userTypeId','$paymentCycle')");
	    echo "2";

	}
}
// Get user Info
if($_REQUEST['action']=='getUserInfo') {
	
	$userId = $_REQUEST['userId'];
	$getUserInfo=mysqli_fetch_assoc(mysqli_query($connection,"select * from users where id = '".$userId."'"));

		$name = $getUserInfo['userName'];
		$email = $getUserInfo['email'];
		$phoneNumber = $getUserInfo['phone'];
		$perMonthSalary = $getUserInfo['perMonthSalary'];
		$isActive = $getUserInfo['isActive'];
		$userId = $getUserInfo['id'];
		$typeId = $getUserInfo['typeId'];
		$perDaySalary = $getUserInfo['perDaySalary'];
		$success = 1;
		
		echo $success."??".$name."??".$email."??".$phoneNumber."??".$perMonthSalary."??".$isActive."??".$userId."??".$typeId."??".$perDaySalary;
}
//Update user info
if($_REQUEST['action']=='updateUserInfo') {
	
	$typeId = $_REQUEST['typeId'];
	if($typeId == 1) { // supervisor
		$userId  =  $_REQUEST['userId'];
		$userName = $_REQUEST['userName'];
		$email = $_REQUEST['email'];
		$phoneNumber = $_REQUEST['phoneNumber'];
		$perMonthSalary = $_REQUEST['perMonthSalary'];
		$isActive = $_REQUEST['isActive'];

		$update  =  mysqli_query($connection,"update users set perMonthSalary = '".$perMonthSalary."' , isActive = '".$isActive."' where id='".$userId."'");
		echo "1";
	}else if($typeId == 2) { // Labour
		$userId  =  $_REQUEST['userId'];
		// $userName = $_REQUEST['userName'];
		// $email = $_REQUEST['email'];
		// $phoneNumber = $_REQUEST['phoneNumber'];
		$perdaySalary = $_REQUEST['perDaySalary'];
		$isActive = $_REQUEST['isActive'];

		$update  =  mysqli_query($connection,"update users set perdaySalary = '".$perdaySalary."' , isActive = '".$isActive."' where id='".$userId."'");
		echo "1";
	}
}
// Get Expense Info
if($_REQUEST['action']=='getExpenseInfo') {
	
	$expenseId = $_REQUEST['expenseId'];
	$getExpenseInfo=mysqli_fetch_assoc(mysqli_query($connection,"SELECT expenses.*,users.userName,sites.siteName FROM `expenses` inner join users on users.id=expenses.userId inner join sites on sites.id=expenses.siteId where expenses.id=$expenseId"));

		$name = $getExpenseInfo['userName'];
		$siteName = $getExpenseInfo['siteName'];
		$amount = $getExpenseInfo['amount'];
		$amountInfo = $getExpenseInfo['amountInfo'];
		$expenseId = $getExpenseInfo['id'];
		$success = 1;
		
		echo $success."??".$name."??".$siteName."??".$amount."??".$amountInfo."??".$expenseId."??";
}

//Update Expense info
if($_REQUEST['action']=='updateExpenseInfo') {
	
	$expenseId = $_REQUEST['expenseId'];
	$amount = $_REQUEST['amount'];
	$update  =  mysqli_query($connection,"update expenses set amount = '".$amount."' where id='".$expenseId."'");
    echo 1;
}
// Save site info	
if($_REQUEST['action']=='saveSite') {
	
	$siteName = $_REQUEST['siteName'];
	$query=mysqli_query($connection,"INSERT INTO `sites` (`siteName`)  VALUES ('$siteName')");
	echo "1";

}

//Update site info
if($_REQUEST['action']=='updateSiteInfo') {
	
	$siteName = $_REQUEST['siteName'];
	$siteId = $_REQUEST['siteId'];
	$active = $_REQUEST['active'];
	$update  =  mysqli_query($connection,"update sites set siteName = '".$siteName."', active='".$active."' where id='".$siteId."'");
    echo 1;
}
// Get site Info
if($_REQUEST['action']=='getSiteInfo') {
	
	$siteId = $_REQUEST['siteId'];
	$getUserInfo=mysqli_fetch_assoc(mysqli_query($connection,"select * from sites where id = '".$siteId."'"));

		$siteName = $getUserInfo['siteName'];
		$id = $getUserInfo['id'];
		$active = $getUserInfo['active'];
		$success = 1;
		
		echo $success."??".$siteName."??".$id."??".$active."??";
}

// Save attendance	
if($_REQUEST['action']=='addAttendance') {
	
	$siteId = $_REQUEST['siteId'];
	$userId=$_REQUEST['userId'];
	$lattitude=$_REQUEST['lattitude'];
	$longitude=$_REQUEST['longitude'];
	$temp1 = explode(".", $_FILES["fileToUpload"]["name"]);
	$extension1 = end($temp1);
     // save a file
	$document = "$userId".$siteId.date("ymdhis").".".$extension1;
	move_uploaded_file($_FILES["fileToUpload"]["tmp_name"],"../siteUpload/" . $document);
	$doc_path="siteUpload/".$document;

	$query=mysqli_query($connection,"INSERT INTO `attendance` (`userId`,`userTypeId`,`date`,`present`,`supervisorId`,`siteId`,`lattitude`,`longitude`,`sitePhoto`)  
	                 VALUES ('$userId',1,'$today',1,'$userId','$siteId','$lattitude','$longitude','$doc_path')");
	echo "1";

}

// Save present labours	
if($_REQUEST['action']=='onAttendanceLabour') {
	
	$labourId = $_REQUEST['labourId'];
	$presentStatus=$_REQUEST['presentStatus'];
	$siteId=$_REQUEST['siteId'];
	$supervisorId=$_REQUEST['supervisorId'];
	$expenses=$_REQUEST['expenses'];
	
	$query=mysqli_query($connection,"INSERT INTO `attendance` (`userId`,`userTypeId`,`date`,`present`,`supervisorId`,`siteId`,`expenses`) VALUES ('$labourId',2,'$today','$presentStatus',$supervisorId,'$siteId','$expenses')");
	echo 1;

}

//check supervisor is present or not
if($_REQUEST['action']=='checkSupervisor') {
	
	$siteId=$_REQUEST['siteId'];
	
	$checkSupervisor=mysqli_query($connection, "select supervisorId from attendance where date=curdate() and siteId='$siteId' and userTypeId=1");
	//echo "select supervisorId from attendance where date='$today' and siteId='$siteId'";
	$num_row=mysqli_num_rows($checkSupervisor);
	if($num_row==0)
	{
		echo 1;
	}
	else{
		while($row=mysqli_fetch_assoc($checkSupervisor))
	 {
		 $getsupervisorId=$row['supervisorId'];
		  
	 }
	 echo $getsupervisorId;

	}
	 
	

}

// Save vehical info	
if($_REQUEST['action']=='saveVehicalInfo') {
	
	$vehicalName = $_REQUEST['vehicalName'];
	$vehicalNo = $_REQUEST['vehicalNo'];
	$query=mysqli_query($connection,"INSERT INTO `vehical` (`vehicalName`,`number`,`createdAt`)  VALUES ('$vehicalName','$vehicalNo',1)");
	echo "1";

}

// Get vehical Info
if($_REQUEST['action']=='getVehicalInfo') {
	
	$vehicalId = $_REQUEST['vehicalId'];
	$getUserInfo=mysqli_fetch_assoc(mysqli_query($connection,"select * from vehical where id = '".$vehicalId."'"));

		$vehicalName = $getUserInfo['vehicalName'];
		$vehicalNumber = $getUserInfo['number'];
		$id = $getUserInfo['id'];
		$active = $getUserInfo['active'];
		$success = 1;
		
		echo $success."??".$vehicalName."??".$vehicalNumber."??".$id."??".$active."??";
}


//Update vehical info
if($_REQUEST['action']=='updateVehicalInfo') {
	
	$vehicalId=$_REQUEST['vehicalId'];
	$vehicalName = $_REQUEST['vehicalName'];
	$vehicalNo = $_REQUEST['vehicalNo'];
	$startKm = $_REQUEST['startKm'];
	$endKm = $_REQUEST['endKm'];
	$active = $_REQUEST['active'];
	$update  =  mysqli_query($connection,"update vehical set vehicalName = '".$vehicalName."', active='".$active."', number='".$vehicalNo."' where id='".$vehicalId."'");
	$insertRideInfo  =  mysqli_query($connection,"insert into rideDetails(`vehicalId`,`date`,`startKm`,`EndKm`) values('$vehicalId','$today','$startKm','$endKm')");
    echo 1;
}


//Update vehical info
if($_REQUEST['action']=='vehicalReadingUpdate') {
	
	$vehicalId=$_REQUEST['vehicalId'];
	
	$startKm = $_REQUEST['startKm'];
	$endKm = $_REQUEST['endKm'];
	$temp1 = explode(".", $_FILES["startKmPhoto"]["name"]);
	$temp2 = explode(".", $_FILES["endKmPhoto"]["name"]);
	$extension1 = end($temp1);
	$extension2 = end($temp2);
     // save a file
	$document1 = "StartKm".date("ymdhis").".".$extension1;
	$document2 = "EndKm".date("ymdhis").".".$extension2;
	move_uploaded_file($_FILES["startKmPhoto"]["tmp_name"],"../vehicleReading/" . $document1);
	move_uploaded_file($_FILES["endKmPhoto"]["tmp_name"],"../vehicleReading/" . $document2);
	$doc_path1="vehicleReading/".$document1;
	$doc_path2="vehicleReading/".$document2;
	
	$insertRideInfo  =  mysqli_query($connection,"insert into rideDetails(`vehicalId`,`date`,`startKm`,`EndKm`,`startKmPhoto`,`endKmPhoto`) values('1','$today','$startKm','$endKm','$doc_path1','$doc_path2')");
    echo 1;
}


// Get Salary Info
if($_REQUEST['action']=='getSalaryInfo') {
	
	$userId = $_REQUEST['userId'];
	$getUserName=mysqli_fetch_assoc(mysqli_query($connection,"select userName,perDaySalary from users where id='".$userId."'"));
	$userName=$getUserName['userName'];
	$perdaySal=$getUserName['perDaySalary'];
	
	
	$getSalary=mysqli_query($connection,"SELECT attendance.expenses,attendance.date FROM `attendance` WHERE (MONTH(NOW()) = MONTH(`date`))  and userId='".$userId."'");
      $numRow=mysqli_num_rows($getSalary);
     
	  $expenses=0;
	  $monthName = date('F');
	  $year = date('Y');
      while($data=mysqli_fetch_assoc($getSalary))
        {
			 $expenses=$expenses+$data['expenses'];
			 $splitDate= explode('-', $data['date']);
			 $year=$splitDate[0];
			 $month=$splitDate[1];
			 $getMonth = DateTime::createFromFormat('!m', $month); 
            // Store the month name to variable 
             $monthName = $getMonth->format('F');

        }
     //  echo "num rows=". $numRow. " totalSalry=". $perdaySal. "Expenses=". $expenses;
         $totSalary=($perdaySal * $numRow) - $expenses;
		
		echo $userName."??".$monthName."??".$year."??".$numRow."??".$perdaySal."??".$expenses."??".$totSalary."??";
}

//view attendance report
if($_REQUEST['action']=='viewAttendance') {
	
	$userId=$_REQUEST['userId'];
	
	$month = $_REQUEST['month'];
	$year = $_REQUEST['year'];
	$setDateFormat=$year."-".$month."-"."1";
	$getName=mysqli_query($connection,"select userName from users where id=''.$userId.''");
	$userName=$getName['userName'];
	
	$getAttendance  =  mysqli_query($connection,"SELECT attendance.date FROM `attendance` WHERE (MONTH('".$setDateFormat."') = MONTH(`date`)) and (YEAR('".$setDateFormat."') = YEAR(`date`)) and userId='".$userId."'");
	while($row=mysqli_fetch_assoc($getAttendance))
	{
		?>
		<tr>
		<td><?php echo $row['date'];?></td>
		<td>Present</td>
		</tr>
		<?php
	}
}
//add expense voucher
if($_REQUEST['action']=='addExpenseVoucher') {
	
	$userId=$_REQUEST['userType'];
	$hiddenUserId=$_REQUEST['hiddenUserId'];
	$amountUsed = $_REQUEST['amountUsed'];
	$totAmount=$_REQUEST['totAmount'];
	$totRemainingAmt = $_REQUEST['totRemainAmount'];
	$remainingAmt=$totRemainingAmt - $amountUsed;
	$totUsedAmt=0;
	
	$temp1 = explode(".", $_FILES["voucherUpload"]["name"]);
	$extension1 = end($temp1);
	
     // save a file
	$document1 = "$userId".date("ymdhis").".".$extension1;
	move_uploaded_file($_FILES["voucherUpload"]["tmp_name"],"../expenseVoucher/" . $document1);
	
	$doc_path1="expenseVoucher/".$document1;
	
	$insertRideInfo  =  mysqli_query($connection,"insert into expensevoucher(`userId`,`date`,`amountUsed`,`avalAmount`,`voucherPath`,`createdBy`) 
	                                values('$userId','$today','$amountUsed','$remainingAmt','$doc_path1','$hiddenUserId')");
    echo "insert into expensevoucher(`userId`,`date`,`amountUsed`,`avalAmount`,`voucherPath`,`createdBy`) 
	values('$userId','$today','$amountUsed','$remainingAmt','$doc_path1','$hiddenUserId')";
}

if($_REQUEST['action']=='getAmountExpenses') {
	
	$userId = $_REQUEST['userId'];
	$getTotAmount=mysqli_query($connection,"select amount from expenses where userId=$userId ");       
         $totalExpenses=0;
         while($row=mysqli_fetch_assoc($getTotAmount)) 
         {
             $totalExpenses= $totalExpenses+$row['amount'];
		 } 
		 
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
		
		echo $totalExpenses."??".$totalRemainExpenses."??";
}

//view supervisor voucher data
if($_REQUEST['action']=='viewSupervisorVoucher') {
	
	$userId=$_REQUEST['userId'];

	
	$count=1;
    $getVoucherDetails=mysqli_query($connection,"SELECT users.fullName,expensevoucher.amountUsed,expensevoucher.voucherPath,expensevoucher.date FROM `expensevoucher` inner join users on expensevoucher.userId=users.id where userId='$userId' order by expensevoucher.id desc ");
    while($getData=mysqli_fetch_assoc($getVoucherDetails))
    {
     ?>
        <tr>
        <td><?php echo $count;?></td>
		<td><?php echo $getData['fullName'];?></td>                                  
        <td><?php echo $getData['amountUsed'];?></td>
        <td><?php echo $getData['date'];?></td>
        <td><a  href="<?php echo $getData['voucherPath'];?>" target='_blank'><img src="<?php echo $getData['voucherPath'];?>" style="width: 66px;" ></a></td>
         </tr>   
        <?php
		$count++;
    }
}

// Save LV user info	
if($_REQUEST['action']=='saveLCInfo') {
	
		$query=mysqli_query($connection,"INSERT INTO `lcdetails` (`firstName`,`middleName`,`lastName`,`motherName`,`language`,`phoneNo`,`aadharNo`,`birthDate`,`nationality`,`religion`,
		`city`,`taluka`,`district`,`state`,`nation`,`schoolName`,`schoolAddDate`,`leavingDate`,`remark`,`createdBy`,`caste`,`class`,`division`,`gender`,`studentId`) 
	    VALUES ('".$_REQUEST['firstName']."','".$_REQUEST['middleName']."','".$_REQUEST['lastName']."','".$_REQUEST['motherName']."','".$_REQUEST['language']."','".$_REQUEST['phoneNo']."',
                '".$_REQUEST['aadharCard']."','".$_REQUEST['birthDate']."','".$_REQUEST['nationality']."','".$_REQUEST['religion']."','".$_REQUEST['city']."','".$_REQUEST['taluka']."','".$_REQUEST['dist']."',
                '".$_REQUEST['state']."','".$_REQUEST['nation']."','".$_REQUEST['schoolName']."','".$_REQUEST['schoolAddDate']."','".$_REQUEST['schoolLeavingDate']."','".$_REQUEST['remark']."',
				'".$_SESSION['USERID']."','".$_REQUEST['caste']."','".$_REQUEST['class']."','".$_REQUEST['division']."','".$_REQUEST['gender']."','".$_REQUEST['studentId']."')");
	    echo "1";

}

//view LC user info
if($_REQUEST['action']=='viewLCDetails') {
	
	if($_REQUEST['number']==1)
	{
		$FetchDataLC=mysqli_query($connection,"SELECT * FROM `lcdetails` WHERE aadharNo='".$_REQUEST['aadharNo']."'");
	}
	else if($_REQUEST['number']==2)
	{
		$FetchDataLC=mysqli_query($connection,"SELECT * FROM `lcdetails` WHERE firstName='".$_REQUEST['firstName']."' and  lastName='".$_REQUEST['lastName']."'");
	}
	else if($_REQUEST['number']==3)
	{
		$FetchDataLC=mysqli_query($connection,"SELECT * FROM `lcdetails` WHERE birthDate='".$_REQUEST['birthDate']."'");
	}
	
	$count=mysqli_num_rows($FetchDataLC);
	if($count==0)
	{
		echo "1";
	}
    else{

	
	while($getLCDetails=mysqli_fetch_assoc($FetchDataLC))
	{
     ?>
        <tr>
        <td><?php echo $getLCDetails['firstName']." ".$getLCDetails['middleName']." ".$getLCDetails['lastName'];?></td>
		<td><?php echo $getLCDetails['aadharNo']?></td>
		<td><input type="button" id="viewReport" name="viewReport" value="View" onclick="window.location.href='leavingCertificate.php?getId=<?php echo $getLCDetails['id'];?>'" class="btn btn-primary btn-user btn-block" /></td>
		<td><input type="button" id="viewBonafide" name="viewBonafide" value="View" onclick="window.location.href='bonafideCertificate.php?getId=<?php echo $getLCDetails['id'];?>'" class="btn btn-primary btn-user btn-block" /></td>
	</tr>   
        <?php
	}
   }
}

//view LC by gender, class, division, caste
//view LC user info
if($_REQUEST['action']=='viewLCDetailsByClass') {
	
	$value=$_REQUEST['value'];

	
	if($value==4)
	{
        $FetchDataLC=mysqli_query($connection,"SELECT * FROM `lcdetails` WHERE  division='".$_REQUEST['division']."' ");
	}
	else if($value==3)
	{
        $FetchDataLC=mysqli_query($connection,"SELECT * FROM `lcdetails` WHERE  class='".$_REQUEST['class']."' ");
	}
	else if($value==1)
	{
        $FetchDataLC=mysqli_query($connection,"SELECT * FROM `lcdetails` WHERE  gender='".$_REQUEST['gender']."'");
	}
	else if($value==2)
	{
        $FetchDataLC=mysqli_query($connection,"SELECT * FROM `lcdetails` WHERE caste='".$_REQUEST['caste']."'");
	}
	
	$count=mysqli_num_rows($FetchDataLC);
	if($count==0)
	{
		echo "1";
	}
    else{

	
	while($getLCDetails=mysqli_fetch_assoc($FetchDataLC))
	{
     ?>
        <tr>
        <td><?php echo $getLCDetails['firstName']." ".$getLCDetails['middleName']." ".$getLCDetails['lastName'];?></td>
		<td><?php echo $getLCDetails['aadharNo']?></td>
		<td><?php echo $getLCDetails['studentId']?></td>
		<td><?php echo $getLCDetails['birthDate']?></td>
		
	</tr>   
        <?php
	}
   }
}
?>