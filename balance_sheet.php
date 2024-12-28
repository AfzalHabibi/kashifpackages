<?php
		include('models/config.php');
		
		$payment 			= new payment();
		$branch 			= new branch();
		
		$page_title			=	'Balanse Sheet';
		
		$payments			=	   $payment->get_balance_sheet_payments($get);
		
		$branches			=	   $branch->get_branches();
		$branch_id				=	0;
		$payment_user_id		=	0;
		$payment_category_id	=	0;
		$payment_category_id_i	=	0;
		
		$payment_status			=	99;
		
		$payment_type			=	99;
		
		$users					=	   $objUser->get_users();
		
		$categories_expense		=	   $payment->get_categories(1);
		
		$categories_income		=	   $payment->get_categories(0);
		
		if(!empty($get)){
		extract($get);}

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
        Balance Sheet
        
      </h1> 
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
       
        <li class="active">Balance Sheet</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">Balance Sheet</h3>

          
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
          
          <form method="get" action="" enctype="multipart/form-data">
          <input type="hidden" name="action" value="search"/>
               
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
               
               
               
               
               <div class="form-group col-md-3">
              
                    <label for="std_name"><strong>User:</strong> </label>
                    <select name="payment_user_id" class="form-control select2">
                    <option value="">Select User </option>
					<?php foreach($users	as $single_users){?>
                    
                     <option value="<?php echo $single_users->user_id;?>" <?php if($single_users->user_id==$payment_user_id){echo 'selected';}?> ><?php echo $single_users->userName;?>  </option>
                    
                  <?php }?>
                    </select>
                    
                   
               </div>
               
               <div class="form-group col-md-3">
              
                    <label for="std_name"><strong>Expense Category:</strong> </label>
                    <select name="payment_category_id"  class="form-control select2" >
                     <option value="">Please Select</option>
                    <?php foreach($categories_expense as $category_e){?>
                    
                    <option value="<?php echo $category_e->payment_category_id;?>" <?php if($category_e->payment_category_id==$payment_category_id){echo 'selected';}?>> <?php echo $category_e->category_name;?></option>
                    <?php }?>
                    </select>
               </div>
               
               
               
               <div class="form-group col-md-3">
              
                    <label for="std_name"><strong>Income Category:</strong> </label>
                    <select name="payment_category_id_i"  class="form-control select2" >
                     <option value="">Please Select</option>
                    <?php foreach($categories_income as $category_i){?>
                    
                    <option value="<?php echo $category_i->payment_category_id;?>" <?php if($category_i->payment_category_id==$payment_category_id_i){echo 'selected';}?>> <?php echo $category_i->category_name;?></option>
                    <?php }?>
                    </select>
               </div>
               
               <div class="form-group col-md-6">
          <label for="note" style="margin-bottom:10px"><strong>Payment Status:</strong> </label><br>
	
    				<div class="npack" style="margin-bottom:10px">
    				<label class="radio-inline">
                      <input type="radio" name="payment_status" <?php if($payment_status==1){echo 'checked';}?>  value="1">Paid
                    </label>
                    <label class="radio-inline">
                      <input type="radio" name="payment_status" <?php if($payment_status==0){echo 'checked';}?>  value="0">Not Paid
                    </label>
                  
    				</div>
               </div>
               
               <div class="form-group col-md-6">
          <label for="note" style="margin-bottom:10px"><strong>Payment Type:</strong> </label><br>
	
    				<div class="npack" style="margin-bottom:10px">
    				<label class="radio-inline">
                      <input type="radio" name="payment_type" <?php if($payment_type==1){echo 'checked';}?>  value="1">Expense
                    </label>
                    <label class="radio-inline">
                      <input type="radio" name="payment_type" <?php if($payment_type==0){echo 'checked';}?>  value="0">Income
                    </label>
                  
    				</div>
               </div>
               
               
               	
                <span class="clear clearfix"></span>	
                 <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Update Sheet</button> <a href="balance_sheet.php" class="btn btn-primary">Reset Sheet</a>
                  </div>
				</form>
          
				<table id="example13" class="table table-striped table-bordered table-hover  no-footer">
                        <thead>
                            <tr style="
    background: green;
    color: #fff;
">
                                <th>#</th>
                                
                                <th>Date</th>
                                <th>User</th>
                                <th>Payment Description </th>
                                <th>Type</th>
                                <th>Category</th>
                                <th>Income</th> 
                                <th>Expense</th>
                                <th>Balance</th>
                            </tr>
                        </thead>
                      			
                    <tbody>
                    <?php  $total_income	=	0; $total_expense	=	0; foreach($payments	as $single_payments){?>
                    
                    	<tr>
                                            <td><?php echo $single_payments->payment_id;?></td>
                                            <td> <?php $st_time	=	strtotime($single_payments->payment_date); 
			echo date('l d-M-Y',$st_time);?></td>
                                            <td><?php 
						echo $single_payments->getpayment_user();
						 
							
						 ?></td>
                                            <td><?php echo $single_payments->payment_description;?> </td>
                                            <td><?php if($single_payments->payment_type==0){
												echo 'Income';
												}elseif($single_payments->payment_type==1){
												echo 'Expense';
												}?></td>
                                            <td><?php 
						echo $single_payments->getpayment_category();
						 
							
						 ?></td>
                                            <td><?php if($single_payments->payment_type==0){
												$total_income	+= $single_payments->payment_amount;
												 echo $single_payments->payment_amount;
												}else{echo '-';}?></td> 
                                            <td><?php if($single_payments->payment_type==1){
												
												$total_expense	+= $single_payments->payment_amount;
												 echo $single_payments->payment_amount;
												}else{echo '-';}?></td>
                                            <td><?php 
												echo $total_income-$total_expense	; ?></td>

                                	</tr>
                    
                    
                    
                  <?php }?>
                  
                  <tr style="
    background: green;
    color: #fff;
">
                                            <td>-</td>
                                            <td> Today Date
                                            <td>Current User</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <th>Total</th>
                                            <td>Income </td> 
                                            <td>Expense </td>
                                            <td>Cash In Hand</td>

                                	</tr>
                  
                  <tr>
                                            <td>-</td>
                                            <td> <?php
			echo date('l d-M-Y');?></td>
                                            <td><?php 
						echo $objUser->username;
						 
							
						 ?></td>
                                            <td>-</td>
                                            <td>-</td>
                                            <th>Total</th>
                                            <td><?php 
												echo $total_income	; ?></td> 
                                            <td><?php 
												echo $total_expense	;?></td>
                                            <td><?php 
												echo $total_income-$total_expense	; ?></td>

                                	</tr>
                 
                 	 </tbody>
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
