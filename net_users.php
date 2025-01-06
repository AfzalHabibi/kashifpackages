<?php
		include('models/config.php');
		
		$page_title	=	'Net Users';
		
		$users	=	   $data_model->get_net_users();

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
                        <th>Status</th>
                        <th>Name / Phone</th>
                        <th>User Name/ Password</th>
                        <th>Package</th>
                        <th>Email</th>
                        <th>Billing Date</th>
                        
                        <th>Action </th>
                       
                    </tr>
                    
                    <?php foreach($users	as $single_users){?>
                    <tr > 
                    	<td><?php echo $single_users->net_user_id;?></td>
                        <td> <?php 
								 	$status	=	$single_users->status;
									
								 if($status==1){?>
                      <span class="label label-success">Active </span>
                      <?php }elseif($status==0){?>
					   <span class="label label-warning">Deactive</span>
					  <?php }if($status==2){?>
					   <span class="label label-danger">Temp Close</span>
					  <?php }?></td>
                        <td><?php echo $single_users->name;?> / <?php echo $single_users->phone;?></td>
                        <td><?php echo $single_users->net_user_name;?> / <?php echo $single_users->net_user_password;?> </td>
                        <td> <?php echo $single_users->package;?> Mb</td>
                        <td> <?php echo $single_users->email;?></td>
                        <td> <?php //echo $single_users->billing_date;?>
                        		<?php $st_time	=	strtotime($single_users->billing_date); 
			echo date('d',$st_time);?>
                        </td>
                        
                       	<td> <a href="<?php $util->conf['site_url'];?>net_user_details.php?net_user_id=<?php echo $single_users->net_user_id;?>">
                                                <i class="entypo-user"></i>
                                                  Details
                                                </a> | <a href="<?php $util->conf['site_url'];?>net_user_details.php?net_user_id=<?php echo $single_users->net_user_id;?>">
                                                <i class="entypo-user"></i>
                                                   Bill History
                                                </a> </td>
                    </tr>
                  <?php }?>
                 
                 	</table>	           
           </div>
        </div> 
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
  
  
  <!-- /.content-wrapper -->
  <?php include('includes/footer.php');?>
  
  
  <?php include('includes/modal.php');?>

  <!-- Control Sidebar -->
   
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

</body>
</html>
