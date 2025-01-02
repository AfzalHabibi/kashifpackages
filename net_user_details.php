<?php
		include('models/config.php');
		
		$branch = new branch();
		
		$page_title	=	'Net Users';
		
		$user				=	   $data_model->get_net_user($get['net_user_id']);
		
		$payments_users		=	   $data_model->get_net_user_payments($get['net_user_id']);
		
		
		
		$expense 			= 		new payment();
		
		
		$categories			=	   $expense->get_categories(0);
		
		$type				=	'Payment';
		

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
        <!-- Main content -->
        <section class="content">
          <!-- Small boxes (Stat box) -->
          <div class="row">
          
         <div class="col-md-12"> <?php
			   
			 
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
<?php
                    if(isset($errors['payment_type'])){
                      echo $util->notification($errors['payment_type'],"fail");
                    }
                    ?>
               <?php echo (!empty($notification)?$notification:''); ?></div>
            <div class="col-xs-6">
            <?php echo (!empty($notification)?$notification:''); ?>
                <div class="box-header">
                 <h2 class="box-title">User Id <?php echo $user->net_user_id;?></h2>
                  <h3 class="box-title">
                      <small>
                        	
                           
                             <?php 
								 	$status	=	$user->status;
									
								 if($status==1){?>
                      <span class="label label-success">Active </span>
                      <?php }elseif($status==0){?>
					   <span class="label label-warning">Deactive</span>
					  <?php }if($status==2){?>
					   <span class="label label-danger">Temp Close</span>
					  <?php }?>
                      </small>
                  </h3>
                  
                </div><!-- /.box-header -->
                <!-- /.box-body -->
                
                  <div class="box box-primary box-solid" style="margin-bottom: 0;">
                    <div class="box-header with-border">
                      <div class="col-md-12">
                          <h3 class="box-title"><i class="fa fa-fw fa-user"></i> <?php echo $user->name;?> | Customer</h3>
                      </div>
                      
                      
                      
                      <!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body" style="display: block;">
                      <div class="box-body table-responsive no-padding">
                          

                          <div class="box-body ">
                            <div class="col-md-12">
            <div class="col-md-6"><strong>Name:</strong></div> 				
            <div class="col-md-6"><?php echo $user->name;?> </div>
            
            <div class="col-md-6"><strong>E-mail:</strong></div>  			
            <div class="col-md-6"><?php echo $user->email;?> </div> 
            
            <div class="col-md-6"><strong>Phone:</strong></div>  			
            <div class="col-md-6"><?php echo $user->phone;?> </div>
             
            <div class="col-md-6"><strong>Net User name :</strong></div>  	
            <div class="col-md-6"><?php echo $user->net_user_name;?> </div>
             
            <div class="col-md-6"><strong>Net User Password:</strong></div>	
            <div class="col-md-6"><?php echo $user->net_user_password;?></div>
            
             <div class="col-md-6"><strong>Monthly Charges:</strong></div>	
            <div class="col-md-6"><?php echo $user->net_charges;?></div>
            
             <div class="col-md-6"><strong>Billing Address:</strong></div>	
            <div class="col-md-6"><?php echo $user->billing_address;?></div>
            
             <div class="col-md-6"><strong>Location:</strong></div>	
            <div class="col-md-6"><?php echo $user->location;?></div>
            
             <div class="col-md-6"><strong>Net Speed Package:</strong></div>	
            <div class="col-md-6"><?php echo $user->package;?> Mb</div>
            
             <div class="col-md-6"><strong>Connection Date :</strong></div>	
            <div class="col-md-6"><?php $st_time	=	strtotime($user->connection_date); 
			echo date('l d-M-Y',$st_time);?></div>
            
            <div class="col-md-6"><strong>Billinge Date :</strong></div>	
            <div class="col-md-6"><?php $st_time	=	strtotime($user->billing_date); 
			echo date('d',$st_time);?></div>
            
            <div class="col-md-6"><strong>Status :</strong></div>	
            <div class="col-md-6"><?php 
								 	$status	=	$user->status;
									
								 if($status==1){?>
                      <span class="label label-success">Active </span>
                      <?php }elseif($status==0){?>
					   <span class="label label-warning">Deactive</span>
					  <?php }if($status==2){?>
					   <span class="label label-danger">Temp Close</span>
					  <?php }?>
                      
                      </div>
                                
                            
                            	
                                
                            </div>
                            <span class="clearfix"></span>
                            
                          </div><!-- /.box-body -->
                        </div>
                    </div><!-- /.box-body -->
                  </div>
                  
                  
                
                    
                  
                  <span class="clearfix"></span>
                  </div>
                  
                  
                  
                  
                  <div class="col-xs-6">
                            <div class="box-header">
                 <h2 class="box-title"> </h2>
                  <h3 class="box-title">
                      
                  </h3>
                  
                </div><!-- /.box-header -->
                <!-- /.box-body -->
                
                  <div class="box box-primary box-solid" style="margin-bottom: 0;">
                    <div class="box-header with-border">
                      <div class="col-md-12">
                          <h3 class="box-title"><i class="fa fa-fw fa-money"></i> Add Payment</h3>
                      </div>
                      
                      
                      
                      <!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body" style="display: block; padding:6px;">
                      <div class="box-body table-responsive no-padding">
                          

                          <div class="box-body ">
                          
                          <div>
            <div class="col-md-12">
           
          
           
               <form method="post" action="process/add_net_payment.php?net_user_id=<?php echo $get['net_user_id'];?>" enctype="multipart/form-data">
               
                 
             
              
              <div class="form-group col-md-6">
                    <label for="info_source"><strong>Date:</strong> </label>
					<div class="input-group">
                    <input type="text" name="payment_date"  data-date-format="dd-mm-yyyy" class="form-control datepicker" required size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
                    <?php
                    if(isset($errors['payment_date'])){
                      echo $util->notification($errors['payment_date'],"fail");
                    }
                    ?> 
               <br>

                    <label for="std_address"><strong>Amount:</strong> </label>
					<input type="text" name="payment_amount" class="form-control" value="<?php echo $user->net_charges;?>" required size="55" >
                    <?php
                    if(isset($errors['payment_amount'])){
                      echo $util->notification($errors['payment_amount'],"fail");
                    }
                    ?> 
               </div>
               
               
               
               
               
             
              
               <div class="form-group col-md-6">
          <label for="note"style="margin-bottom:10px"><strong>Category:</strong> </label><br>
	
    				<select name="pss"  class="form-control" disabled >
                    <?php foreach($categories as $category){?>
                    
                    <option value="<?php echo $category->payment_category_id;?>" <?php if($category->payment_category_id==8){ echo 'selected';}?> > <?php echo $category->category_name;?></option>
                    <?php }?>
                    </select>
                    <?php
                    if(isset($errors['payment_category_id'])){
                      echo $util->notification($errors['payment_category_id'],"fail");
                    }
                    ?>
                    <br>

                    <div class="form-group">

              
                    <label for="std_name"><strong>Descriptions:</strong> </label>
	<textarea name="payment_description" class="form-control" required size="55" placeholder="Write Here"></textarea>
               </div>
               </div>
               
                 
                    
                    
               
                
               
                
                  <input type="hidden" name="payment_user_id" class="form-control" value="<?php echo $objUser->user_id;?>" required size="55" >
                  
                  
                  <input type="hidden" name="payment_type" class="form-control" value="0" required size="55" >
                  
                   <input type="hidden" name="payment_category_id" class="form-control" value="8" required size="55" >  
                  
                  
                    <span class="clear clearfix"></span>	
                 <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
				</form>
                

            </div>	
           	
           		</div>
                            
                            <span class="clearfix"></span>
                            
                          </div><!-- /.box-body -->
                        </div>
                    </div><!-- /.box-body -->
                  </div>
                  
                  
                
                    
                  
                  <span class="clearfix"></span>
                  </div>
                  
                  
                  
                  
                  
                  		
                  <br>

                  </div>
                  
                  <div class="box box-primary box-solid" style="margin-bottom: 0; margin-top:20px;">
                    <div class="box-header with-border">
                      <div class="col-md-12">
                          <h3 class="box-title"><i class="fa fa-fw fa-money"></i> Payment History</h3>
                      </div>
                      
                      
                      
                      <!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body" style="display: block;">
                      <div class="box-body table-responsive no-padding">
                          

                          <div class="box-body ">
                          <div class="col-12">
				<table class="table">
                	<tr bgcolor="#CCCCCC">
                    	<th>Payment Id</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Payment Description</th>
                        <th>Package</th>
                        <th>Payment Date / Payment Created</th>
                        <th>Billing Date</th>
                        
                        <th>Action </th>
                       
                    </tr>
                    
                    <?php foreach($payments_users	as $payments){
						//var_dump($payment);
						?>
                    <tr > 
                    	<td><?php echo $payments->payment_id;?></td>
                        <td><?php echo $payments->payment_amount;?>  </td>
                        <td> <?php 
								 	$status	=	$payments->net_user_payment_status;
									
								 if($status==1){?>
                      <span class="label label-success">Paid </span>
                      <?php }elseif($status==0){?>
					   <span class="label label-danger">Not Paid</span>
					  <?php }?></td>
                      
                        <td><?php echo $payments->payment_description;?></td>
                        <td> <?php echo $payments->package;?> Mb</td>
                        <td> <?php //echo $single_users->billing_date;?>
                        		<?php $payment_date	=	strtotime($payments->payment_date); 
			echo date('d M Y',$payment_date);?> / 
			<?php $payment_created	=	strtotime($payments->payment_created); 
			echo date('d M Y : h:m:s A ',$payment_created);?>
                        </td>
                        <td> <?php $st_time	=	strtotime($payments->billing_date); 
			echo date('d',$st_time);?></td>
                        
                        
                       	<td>  <a href="#" onclick="showAjaxModal('<?php $util->conf['site_url'];?>modals/edit_branch.php?brand_id=<?php echo $payments->net_user_id;?>');">
                                                <i class="entypo-user"></i>
                                                  Print
                                                </a> </td>
                    </tr>
                  <?php }?>
                 
                 	</table>	           
           </div>
                          
                            
                            <span class="clearfix"></span>
                            
                          </div><!-- /.box-body -->
                        </div>
                    </div><!-- /.box-body -->
                  </div>
                  
                  
                  
                  
                  
                  
                  
                  </section> </div>
  
  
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
