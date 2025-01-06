<?php
		include('../models/config.php');
		
		$page_title	=	'Dashboard';
		$objUser->getProfile();
		
		if(isset($_SESSION['errors'])){
    $errors = $_SESSION['errors'];
//    echo("<div>$errors</div>");
//    unset($_SESSION['errors']);
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $page_title;?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  
  <?php $util->gits_head();?>

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include('includes/messages.php')?>
  <!-- Left side column. contains the logo and sidebar -->
  
<?php include('includes/header.php')?>
  <!-- Content Wrapper. Contains page content -->
  
  
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Profile
        </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Profile</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- SELECT2 EXAMPLE -->
      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Profile</h3>

          
          
        </div>
        <!-- /.box-header -->
        <div class="box-body">
        
        
          <div class="row">
          <form method="post" action="process/processProfileImage.php" enctype="multipart/form-data">
          <div class="form-group col-md-3">
  <input type="file" name="profileImage" class="btn btn-block btn-primary" id="fileupload"><br/>
  <?php
                if(isset($errors['profileImage'])){
                    echo($errors['profileImage']);
                }
                ?>
   <img src="<?php echo $objUser->getProfileImage();?>" width="250px" height="260px"> 
    <p></p>
  <input type="submit" class="btn btn-block btn-primary" value="submit"> 
</form>
		</div>
          
            <div class="col-md-9">
           
          
           
               <form method="post" action="process/update_profile.php" enctype="multipart/form-data">
               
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
	 unset($_SESSION['errors']);
//    echo("<div>$errors</div>");
//    unset($_SESSION['errors']);
}
?>
               <?php echo (!empty($notification)?$notification:''); ?>
              
              <div class="col-md-12"><br/></div>
              
              
              
              
               
               <div class="form-group col-md-12">
              
                    <label for="std_name"><strong>First Name:</strong> </label>
					<input type="text" name="fist_name" class="form-control" value="<?php echo $objUser->firstName;?>"  size="55" >
                     <?php
                    if(isset($errors['fist_name'])){
                      echo $util->notification($errors['fist_name'],"fail");
                    }
                    ?>
               </div>
               
               <div class="form-group col-md-12">
              
                    <label for="std_name"><strong>Last Name:</strong> </label>
					<input type="text" name="last_name" class="form-control"  size="55"  value="<?php echo $objUser->lastName;?>">
                    <?php
                    if(isset($errors['last_name'])){
                      echo $util->notification($errors['last_name'],"fail");
                    }
                    ?>
               </div>
               
                <div class="form-group col-md-12">
              
                    <label for="std_name"><strong>Phone:</strong> </label>
					<input type="text" name="phone" class="form-control"  size="55"  value="<?php echo $objUser->phone;?>">
                     <?php
                    if(isset($errors['phone'])){
                      echo $util->notification($errors['phone'],"fail");
                    }
                    ?>
               </div>
               
               <div class="form-group col-md-12">
                    <label for="std_address"><strong>Email:</strong> </label>
					<input type="text" name="std_address" class="form-control" required size="55"  value="<?php echo $objUser->email;?>">
                    
                    <?php
                    if(isset($errors['email'])){
                      echo $util->notification($errors['email'],"fail");
                    }
                    ?>
               </div>
               
               		
                <div class="col-md-12">
                    <div class="col-md-6">
                    <input type="submit" value="Save" class="btn btn-block btn-primary" >
                    </div>
                     
                    
                
				</form>
               <form method="post" action="process/processPassword.php" enctype="multipart/form-data">

               <div class="form-group col-md-12">

                    <label for="std_phone"><strong>Current Password:</strong> </label>

			<input type="password" name="oldPassword" class="form-control" size="12" placeholder="Current Password">
				
                
                  <?php
                        if (isset($errors['oldPassword'])) {
                          
							
							 echo $util->notification($errors['oldPassword'],"fail");
                        }
                        ?>
               </div>

               

               <div class="form-group col-md-12">

                    <label for="std_phone"><strong>New Password:</strong> </label>

		<input type="password" name="newPassword" class="form-control" size="12" placeholder="New Password">
 <?php
                        if (isset($errors['newPassword'])) {
                          
							
							 echo $util->notification($errors['newPassword'],"fail");
                        }
                        ?>
               </div>

               

               <div class="form-group col-md-12">

                    <label for="std_phone"><strong>Confirm Password:</strong> </label>

		<input type="password" name="password2" class="form-control" size="12" placeholder="Confirm Password">

         <?php

                    if(isset($errors['password2'])){

                      echo $util->notification($errors['password2'],"fail");

                    }

                    ?>

               </div>

               

               

       			

					

                <div class="col-md-12">

                    <div class="col-md-6">

                    <input type="submit" value="Update Password" class="btn btn-block btn-primary" >

                    </div>

                     

                    

                </div>

				</form>
            
           	
           		</div>
           </div>
            
          </div>
          <!-- /.row -->
        </div>
        <!-- /.box-body -->
        
      </div>
  
  
  <!-- /.content-wrapper -->
  <?php include('includes/footer.php');?>

  <!-- Control Sidebar -->
   
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

</body>
</html>
