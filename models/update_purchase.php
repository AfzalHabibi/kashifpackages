<?php
		include('models/config.php');
		
		$page_title	=	'Update Purchase';
		$users					=	   $objUser->get_users(4);
		
		
		$purchase 			= 		new payment();
		
		
		$purchase_detail			=	   $purchase->get_purchase_detail($get['purchase_id']);
		$purchase_payments			=	   $purchase->get_purchase_payments($get['purchase_id']);
		
		
		$categories			=	   $purchase->get_categories(1);
		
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
  <script type="text/javascript">
$(document).ready(function(){
	update_amount();
});

function	update_amount(){
		
		var	rate				=	$("#rate").val();
		var	quantity			=	$("#quantity").val();
		var	size				=	$("#size").val();
		var	subtotal			=	size * quantity;
		var	gross_amount		=	subtotal * rate;
		$("#gross_amount").val(gross_amount);
		
		$("#balance").val(gross_amount);
		
		 update_balance();
		
 }
 
 function	update_balance(){
		
		var	credit				=	$("#credit").val();
		var	gross_amount		=	$("#gross_amount").val();
		
		var	balance			=	 gross_amount - credit;
		
		$("#balance").val(balance);
		
		
		 
		
 }</script>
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
        Update Purchase
        </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="users.php">Purchase</a></li>
        <li class="active">Update Purchase</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- SELECT2 EXAMPLE -->
      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Update Purchase</h3>

          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
          </div>
          
        </div>
        <!-- /.box-header -->
        <div class="box-body">
        
        
          <div class="row">
            <div class="col-md-12">
           
          
           
               <form method="post" action="process/update_purchase.php" enctype="multipart/form-data">
               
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
               
               <div class="form-group col-md-3">
              
                    <label for="std_name"><strong>Customer:</strong> </label>
                    <select name="customer_id" class="form-control select2">
                    <option value="">Select Customer </option>
					<?php foreach($users	as $single_users){?>
                    
                     <option <?php if($purchase_detail->customer_id==$single_users->user_id){echo 'selected';}?> value="<?php echo $single_users->user_id;?>"  ><?php echo $single_users->get_user_meta($single_users->user_id,'full_name');?>  </option>
                    
                  <?php }?>
                    </select>
                    
                   
               </div>
               
               
               
               <div class="form-group col-md-3">
                    <label for="info_source"><strong>Purchase Date:</strong> </label>
					<div class="input-group">
                    <input type="text" name="purchaseDdate"  value="<?php echo $purchase_detail->purchaseDdate;?>" data-date-format="dd-mm-yyyy" class="form-control datepicker" required size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
                    
               </div>
               <div class="form-group col-md-3">
                    <label for="std_phone"><strong>Purchase Title:</strong> </label>
			<input type="text" name="purchase_title" value="<?php echo $purchase_detail->purchase_title;?>" class="form-control"  required   placeholder="Purchase Title">
            
               </div>
               
       			
                <div class="form-group col-md-3">
                    <label for="contact_start"><strong>Gate Pass:</strong> </label>
	
    <input type="text" name="gate_pass"  value="<?php echo $purchase_detail->gate_pass;?>" class="form-control"  size="55" placeholder="Gate Pass">
               <input type="hidden" name="purchase_id" class="form-control" value="<?php echo $get['purchase_id'];?>" required size="55" >
               </div>
               
               
                              
               
               <div class="form-group col-md-2">
                    <label for="note"><strong>Rate:</strong> </label>
	<input type="text" name="rate" id="rate" class="form-control"  size="55" placeholder="Unit Price" onChange="update_amount();"  value="<?php echo $purchase_detail->price;?>">
               </div>
               
               <div class="form-group col-md-2">
                    <label for="contact_start"><strong>Quantity:</strong> </label>
	
    <input type="text"  onChange="update_amount();"  value="<?php echo $purchase_detail->quantity;?>" name="quantity" id="quantity" class="form-control"  size="55" placeholder="Quantity">
               </div>
               
               <div class="form-group col-md-2">
                    <label for="contact_start"><strong>Size:</strong> </label>
	
    <input type="text" name="size"  onChange="update_amount();"  value="<?php echo $purchase_detail->size;?>" id="size" class="form-control"  size="55" placeholder="Size">
               </div>
               
               <div class="form-group col-md-2">
                    <label for="contact_start"><strong>Total:</strong> </label>
	
    <input type="text" name="gross_amount" readonly  id="gross_amount"  value="<?php echo $purchase_detail->gross_amount;?>" class="form-control"  size="55" placeholder="Total">
               </div>
               
                <div class="form-group col-md-2">
                    <label for="contact_start"><strong>Credit:</strong> </label>
	
    <input type="text" name="credit"  onChange="update_balance();"  value="<?php echo $purchase_detail->credit;?>" readonly  id="credit" class="form-control"  size="55" placeholder="Total">
               </div>
               
               
                <div class="form-group col-md-2">
                    <label for="contact_start"><strong>Balance:</strong> </label>
	
    <input type="text" name="balance"  value="<?php echo $purchase_detail->balance;?>" readonly  id="balance" class="form-control"  size="55" placeholder="Total">
               </div>
               
               
               
               
               
               
               <div class="form-group col-md-12">
                    <label for="std_address"><strong>Description:</strong> </label>
	<textarea type="text" name="description" class="form-control"  size="55"   placeholder="Description"><?php echo $purchase_detail->description;?></textarea>
		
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
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
    <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
      <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
      <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content">
      <!-- Home tab content -->
      <div class="tab-pane" id="control-sidebar-home-tab">
        <h3 class="control-sidebar-heading">Recent Activity</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-birthday-cake bg-red"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>

                <p>Will be 23 on April 24th</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-user bg-yellow"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>

                <p>New phone +1(800)555-1234</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>

                <p>nora@example.com</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-file-code-o bg-green"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>

                <p>Execution time 5 seconds</p>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

        <h3 class="control-sidebar-heading">Tasks Progress</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Custom Template Design
                <span class="label label-danger pull-right">70%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Update Resume
                <span class="label label-success pull-right">95%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-success" style="width: 95%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Laravel Integration
                <span class="label label-warning pull-right">50%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Back End Framework
                <span class="label label-primary pull-right">68%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-primary" style="width: 68%"></div>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

      </div>
      <!-- /.tab-pane -->
      <!-- Stats tab content -->
      <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
      <!-- /.tab-pane -->
      <!-- Settings tab content -->
      <div class="tab-pane" id="control-sidebar-settings-tab">
        <form method="post">
          <h3 class="control-sidebar-heading">General Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Report panel usage
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Some information about this general settings option
            </p>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Allow mail redirect
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Other sets of options are available
            </p>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Expose author name in posts
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Allow the user to show his name in blog posts
            </p>
          </div>
          <!-- /.form-group -->

          <h3 class="control-sidebar-heading">Chat Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Show me as online
              <input type="checkbox" class="pull-right" checked>
            </label>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Turn off notifications
              <input type="checkbox" class="pull-right">
            </label>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Delete chat history
              <a href="javascript:void(0)" class="text-red pull-right"><i class="fa fa-trash-o"></i></a>
            </label>
          </div>
          <!-- /.form-group -->
        </form>
      </div>
      <!-- /.tab-pane -->
    </div>
  </aside>
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

</body>
</html>
