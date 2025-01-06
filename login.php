<?php
	include('models/config.php');
	
	if($_SERVER['REQUEST_METHOD']=='POST'){		
    $objUser = new User();
    $errors = array();
    
    try {
      $objUser->userName = $_POST['_user_name'];
    } catch (Exception $ex) {
      $errors['userName'] = $ex->getMessage();
    }
    
    try {
      $objUser->password = $_POST['_passwd'];
    } catch (Exception $ex) {
      $errors['password'] = $ex->getMessage();
    }

if (!count($errors)) {

    if (isset($_SESSION['errors'])) {
        unset($_SESSION['errors']);
    }

    try {
        $remember = isset($_POST['remember']) ? TRUE : FALSE;
        $objUser->login($remember);
        $_SESSION["userrole"]=$objUser->role;

        if($objUser->role==1 || $objUser->role==0 ){
         
								header("Location:index.php?role=$objUser->role");
							}else{

								echo("you cannot login");
							}
    } catch (Exception $ex) {
       $_SESSION['msgErr'] = $ex->getMessage();
    }
} else {
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
	
	
    $_SESSION['errors'] = $errors;
    $_SESSION['objUser'] = $objUser;
    header("Location:login.php");
}
		
		
	}
	
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
   <title>Login to Administration</title>
<?php $util->gits_head(); ?>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="bootstrap/js/html5shiv.min.js"></script>
        
        <script src="bootstrap/js/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="hold-transition login-page">
    <div class="login-box">
      <div class="login-logo">
        <a href="javascript:;"><b>Admin</b></a>
      </div><!-- /.login-logo -->
      <div class="login-box-body">
        <p class="login-box-msg">Sign in to start your session</p>
        <?php echo (!empty($notification)?$notification:''); ?>
        <?php
			
			 
if(isset($_SESSION['msg'])){
    $msg = $_SESSION['msg'];
    echo $util->notification($msg);
    unset($_SESSION['msg']);
}


if(isset($_SESSION['msgErr'])){
    $msgErr = $_SESSION['msgErr'];
	
   echo $util->notification($msgErr,"fail");
    unset($_SESSION['msgErr']);
}

if(isset($_SESSION['errors'])){
    $errors = $_SESSION['errors'];
//    echo("<div>$errors</div>");
//    unset($_SESSION['errors']);
}
?>
        <form action="" method="post" enctype="multipart/form-data">
          <div class="form-group has-feedback">
            <input type="text" class="form-control" placeholder="User Name" name="_user_name" required>
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            <?php
                    if(isset($errors['userName'])){
                      echo $util->notification($errors['userName'],"fail");
                    }
                    ?>
          </div>
          <div class="form-group has-feedback">
            <input type="password" class="form-control" placeholder="Password" name="_passwd" required>
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            <?php
                    if(isset($errors['password'])){
                      echo $util->notification($errors['password'],"fail");
                    }
                    ?>
          </div>
          <div class="row">
            <div class="col-xs-8">
              <div class="checkbox icheck">
               
              </div>
            </div><!-- /.col -->
            <div class="col-xs-4">
              <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
            </div><!-- /.col -->
          </div>
        </form>

        <!-- /.social-auth-links -->

        <a href="#">I forgot my password</a><br>

      </div><!-- /.login-box-body -->
    </div><!-- /.login-box -->

    <!-- jQuery 2.1.4 -->
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- Bootstrap 3.3.5 -->
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <!-- iCheck -->
    <script src="plugins/iCheck/icheck.min.js"></script>
    <script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
    </script>
  </body>
</html>
