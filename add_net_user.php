<?php
		include('models/config.php');
		
		$page_title	=	'New Net User';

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
        Add Net User
        </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="net_users.php">users</a></li>
        <li class="active">Add Net User</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- SELECT2 EXAMPLE -->
      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Add Net User</h3>

          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
          </div>
          
        </div>
        <!-- /.box-header -->
        <div class="box-body">
        
        
          <div class="row">
            <div class="col-md-12">
           
          
           
               <form method="post" action="process/add_net_user.php" enctype="multipart/form-data">
               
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
    unset($_SESSION['errors']);
}
?>
               <?php echo (!empty($notification)?$notification:''); ?>
               
              <div class="col-md-12"><br/></div>
               
               <div class="form-group col-md-6">
              
                    <label for="std_name"><strong>Name:</strong> </label>
					<input type="text" name="name" class="form-control" required size="55" placeholder="Name">
               </div>
               
               <div class="form-group col-md-6">
                    <label for="std_address"><strong>Email:</strong> </label>
					<input type="text" name="email" class="form-control" required size="55" placeholder="Email">
               </div>
               
               <div class="form-group col-md-6">
                    <label for="std_phone"><strong>Net User Name:</strong> </label>
			<input type="text" name="net_user_name" class="form-control" size="12" placeholder="User Name">
               </div>
               
               <div class="form-group col-md-6">
                    <label for="std_phone"><strong>Net User Password:</strong> </label>
		<input type="text" name="net_user_password" class="form-control" size="12" placeholder="User Password">
               </div>
               
                <div class="form-group col-md-6">
                    <label for="std_phone"><strong>Monthly Charges:</strong> </label>
		<input type="text" name="net_charges" class="form-control" size="12" placeholder="User Password">
               </div>
               
               
       			
                
               <div class="form-group col-md-6">
                    <label for="note"><strong>Mobile No.:</strong> </label>
	<input type="text" name="phone" class="form-control" required size="55" placeholder="Mobile No.">
               </div>
               
               <div class="form-group col-md-6">
                    <label for="note"><strong>Billing Address:</strong> </label>
	<input type="text" name="billing_address" class="form-control" required size="55" placeholder="Approve Billing">
               </div>
               
               
               <div class="form-group col-md-6">
                    <label for="note"><strong>Location:</strong> </label>
	<input type="text" name="location" class="form-control" required size="55" placeholder="Location">
               </div>
               
               <div class="form-group col-md-6">
          <label for="note"style="margin-bottom:10px"><strong>Package:</strong> </label><br>
	
    				<div class="npack" style="margin-bottom:10px">
    				<label class="radio-inline">
                      <input type="radio" name="package" value="1">1MB
                    </label>
                    <label class="radio-inline">
                      <input type="radio" name="package" value="2">2MB
                    </label>
                    <label class="radio-inline">
                      <input type="radio" name="package" value="4">4MB
                    </label>
                    <label class="radio-inline">
                    <input type="radio" name="package" value="8">8MB
    				</label>
                    <label class="radio-inline">
                    <input type="radio" name="package" value="10">10MB
    				</label>
    				</div>
               </div>
               
               
               
               <div class="form-group col-md-6">
                    <label for="info_source"><strong>Connection Date:</strong> </label>
					<div class="input-group">
                    <input type="text" name="connection_date" data-date-format="dd-mm-yyyy" class="form-control datepicker" required size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
                    
               </div>
               
               
               <div class="form-group col-md-6">
                    <label for="info_source"><strong>Billing Date:</strong> </label>
					<div class="input-group">
                    <input type="text" name="billing_date" data-date-format="dd-mm-yyyy" class="form-control datepicker" required size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
                    
               </div>
               
               
               
               
               
               <div class="form-group col-md-6">
          <label for="note"style="margin-bottom:10px"><strong>Status:</strong> </label><br>
	
    				<div class="npack" style="margin-bottom:10px">
    				<label class="radio-inline">
                      <input type="radio" name="status" value="1">active
                    </label>
                    <label class="radio-inline">
                      <input type="radio" name="status" value="0">Deactive
                    </label>
                    <label class="radio-inline">
                      <input type="radio" name="status" value="2">Temp Close
                    </label>
                   
    				</div>
               </div>
					
                
				
               
               
               
					
                <span class="clear clearfix"></span>	
                 <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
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
