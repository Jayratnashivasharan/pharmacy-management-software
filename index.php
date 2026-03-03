<?php
   @session_start();
   include("config/config.php");
   include("include/header.php");
   $errorMsg="";
   
   if (isset($_POST['submit_btn'])) {
        
      $username = $_POST['username'];
      if (empty($username)) {
        $strError[]= "Please enter username...!!";
      }
      $password = $_POST['password'];
      if (empty($password)) {
        $strError[]= "Please enter passowrd...!!";
        
    }
   
     if (empty($strError)) {
      
      $sqlSelect = "SELECT * FROM users WHERE userName = '".$username."' AND password = '".$password."'" ;
      $result = mysqli_query($connection,$sqlSelect);
      $count = mysqli_num_rows($result);
      
        while ($list = mysqli_fetch_assoc($result)) {
          $_SESSION['LOGINUSER'] = $list['userName'];
          $_SESSION['FULLNAME'] = $list['fullName'];
          $_SESSION['LOGINPASS'] = $list['password'];
          $_SESSION['USERTYPEID'] = $list['typeId'];
          $_SESSION['USERID'] = $list['id'];
  
        }
     
     
      if($count > 0){
        echo "user type".$_SESSION['USERTYPEID'];
        if($_SESSION['USERTYPEID'] == 3){ // admin
          header("Location:viewLC.php");
        } else if($_SESSION['USERTYPEID'] == 1){ // supervisor
            header("Location:dashboardSupervisor.php");
          }
          else if($_SESSION['USERTYPEID'] == 4){ // driver
            header("Location:addVehicalReading.php");
          }
        }
      else{
        $strError[]= "Invalid Username or Password please try again..!";
        $errorMsg="Invalid Username or Password please try again..!";
      }
    }
}
?>


<body class="bg-gradient-primary">
  <div class="container">
    <!-- Outer Row -->
    <div class="row justify-content-center">
      <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
              <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
              <div class="col-lg-6">
                <div class="login-form">
                  <div class="text-center">
                  <img src="./img/logo.png" alt="" height="120px">
                    <h1 class="h4 text-gray-900 mb-4 pt-2">Login</h1>
                    <p><?php echo $errorMsg;?></p>
                  </div>
                  <form class="user" action="index.php" method="POST">
                    <div class="form-group">
                      <input type="name" class="form-control form-control-user" required id="username" name="username" aria-describedby="username" placeholder="Enter Email username">
                    </div>
                    <div class="form-group">
                      <input type="password" class="form-control form-control-user" required id="password" name="password" placeholder="Password">
                    </div>
                    <div class="form-group">
                      <div class="custom-control custom-checkbox small">
                        <input type="checkbox" class="custom-control-input" id="customCheck">
                        <label class="custom-control-label" for="customCheck">Remember Me</label>
                      </div>
                    </div>

                    <?php   
                // Setting the value of logout variable
                if(isset($_GET['logout'])){
                         $logout = $_GET['logout'] ;
                }else{
                  $logout = "";
                }
                

                if( $logout == "success"){ ?>

            <div class="alert alert-success">
                <p>You are logged out!</p>
                <?php header("refresh:2 , url=index.php"); ?>
            </div>
            <?php } ?>

            <?php 
                //Setting the value of the logout variable
                if(isset($_GET['admin'])){
                       $logout = $_GET['admin'] ;
                }else{
                        $logout = "";
                }
                
                if( $logout == "updated"){ ?>

            <div class="alert alert-success">
                <p>Admin credentials updated successfully!</p>
                <?php header("refresh:2 , url=index.php"); ?>
            </div>
            <?php } ?>
                    <button type="submit" name="submit_btn" class="btn btn-primary btn-user btn-block">Login</button>
                  </form>
                  <!-- <hr>
                  <div class="text-center">
                    <a class="small" href="#">Forgot Password?</a>
                  </div>
                  <div class="text-center">
                    <a class="small" href="#">Create an Account!</a>
                  </div> -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php
  include("include/footer.php");
?>