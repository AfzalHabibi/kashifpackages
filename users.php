<?php
		include('models/config.php');
		
		$page_title	=	'Dashboard';
		
		$users	=	$objUser->get_users();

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
        Users
        <small>List of Users</small>
      </h1> 
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
       
        <li class="active">Users</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">Users</h3>

          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
              
          </div>
        </div>
        <div class="box-body">
        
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
               <?php echo (!empty($notification)?$notification:''); ?>
               <span class="clear clearfix"></span>
               
               
               
          <div class="col-12">
				<table class="table">
                	<tr bgcolor="#CCCCCC">
                    	<th>User Id</th>
                        <th> Name </th>
                        <th>User Name</th>
                        <th>Email</th>
                        <th>Action </th>
                       
                    </tr>
                    
                    <?php foreach($users	as $single_users){?>
                    <tr > 
                    	<td><?php echo $single_users->user_id;?></td>
                        <td> <?php echo $single_users->get_user_meta( $single_users->user_id, 'firstName',true);?> 						
						<?php echo $single_users->get_user_meta( $single_users->user_id, 'lastName');?> </td>
                        <td><?php echo $single_users->userName;?></td>
                        <td> <?php echo $single_users->email;?></td>
                       	<td> <a href="#" onclick="showAjaxModal('<?php $util->conf['site_url'];?>modals/edit_branch.php?brand_id=<?php echo $single_users->user_id;?>');">
                                                <i class="entypo-user"></i>
                                                   Edit
                                                </a> </td>
                    </tr>
                  <?php }?>
                 
                 	</table>	           
           </div>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
          Footer
        </div>
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
  
  
  <!-- /.content-wrapper -->
  <?php include('includes/footer.php');?>
  
  
  <?php include('includes/modal.php');?>

  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

</body>
</html>
