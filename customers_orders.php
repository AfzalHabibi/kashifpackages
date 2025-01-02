<?php
		include('models/config.php');
		
		
		
		$page_title	=	'Orders';
		
		$orders		=	 new Order();
		
		$payments		=	 new payment();
		
		$order_date = isset($_GET['order_date']) ? $_GET['order_date'] : '';
	$orderSstatus = isset($_GET['orderSstatus']) ? $_GET['orderSstatus'] : '';
		
		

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
  <script>

 function printDiv(divID) {
            //Get the HTML of div
            var divElements = document.getElementById(divID).innerHTML;
            //Get the HTML of whole page
            var oldPage = document.body.innerHTML;

            //Reset the page's HTML with div's HTML only
            document.body.innerHTML = 
              "<html><head><title></title></head><body>" + 
              divElements + "</body>";

            //Print Page
            window.print();

            //Restore orignal HTML
            document.body.innerHTML = oldPage;
        }
        function closeWindow() {
            location.reload(); 
        }
</script>
<style>
@media print {
  a[href]:after {
    content: none !important;
  }
  table tr th:last-child{display:none !important;}
   table tr td:last-child,.box-footer{display:none !important;}
}
</style>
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
        Orders
        <small>List of Orders</small>
      </h1> 
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
       
        <li class="active">Orders</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <form method="get" action="" enctype="multipart/form-data">
               
              
               
                <input type="hidden" name="customer_id" value="<?php echo $get['customer_id'];?>"/>
               <input type="hidden" name="range" value="yes"/>
               
               <div class="form-group col-md-3">
                    <label for="info_source"><strong>Start  Date:</strong> </label>
					<div class="input-group">
                    <input type="text" name="start_date" data-date-format="dd-mm-yyyy" class="form-control datepicker" required size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
                    
               </div>
               
               <div class="form-group col-md-3">
                    <label for="info_source"><strong>End  Date:</strong> </label>
					<div class="input-group">
                    <input type="text" name="end_date" data-date-format="dd-mm-yyyy" class="form-control datepicker" required size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
                    
               </div>
                <div class="form-group col-md-3">
                 <label for="info_source" style="display:block;"><strong>&nbsp;</strong> </label>
               <button type="submit" class="btn btn-primary">Update</button>
       			
                </div>
               
               
                              
               
               
               
               
               
               
               
               
               
                
               
               
                
               
               
               
               
               
               
               
               
					
                
				</form>
      
        <span class="clear clearfix"></span>	
      <div class="box" id="printablediv">
        <div class="box-header with-border">
          <h3 class="box-title"><?php echo $util->conf['system_name'];?></h3>

          <div class="box-tools pull-right">
            <button type="button"  onclick="javascript:printDiv('printablediv')" class="btn bg-orange btn-flat margin"><i class="fa fa-print"></i> Print</button>
          </div>
        </div>
        <div class="box-body">
        
          <span class="clearfix"></span>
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
               
               
               <div class="col-md-6">
            <h2><div class="col-md-6"><strong>Name:</strong></div> 				
            <div class="col-md-6"> <?php echo $objUser->get_user_meta( $get['customer_id'],  'full_name');?></div></h2>
            
            
            
            <h4><div class="col-md-6"><strong>Phone:</strong></div>  			
            <div class="col-md-6"><?php echo $objUser->get_user_meta( $get['customer_id'],  'phone');?></div></h4>
             
            <h4><div class="col-md-6"><strong>Address:</strong></div>  	
            <div class="col-md-6"><?php echo $objUser->get_user_meta( $get['customer_id'],  'address');?>  </div>
            </div> </h4>
            
            <?php if(isset($get['range'])){?>
            <h4><div class="col-md-6"><strong>Date:</strong></div>  	
            <div class="col-md-6"><?php $sst	=strtotime($get['start_date']); echo date('d-M-Y',$sst);?> To <?php $sss	=strtotime($get['end_date']); echo date('d-M-Y',$sss);?>  </div>
            </div> </h4>
            
           
            <?php }?>
            <div class="clearfix"></div>
 
          <div class="col-12" style="margin-top:30px;">
				<table class="table table-bordered table-hover dataTable">
                	<tr bgcolor="#CCCCCC">
                    <th>Bill No.</th>
                    <th>Invoice Number</th>
                    <th>Date</th>
                    <th>Description</th>
                    <th>GATEPASS NO </th>
                    <th>Unit/Size</th>
                    <th>Quantity</th>
                    <th>Rate</th>
                    <th>Amount </th>
                    <th>Credit</th>
                    <th>Balance </th>
                    <th>Action </th>
                       
                       
                    </tr>
                    
                  <?php 
				  
				  try{
				  
				  $total	=	0;
				  $credit	=	0;
				  $balance	=	0;
				  $customer_id = isset($_GET['customer_id']) ? $_GET['customer_id'] : 0;
				  	
				  foreach($payments->get_payments_customer_id($customer_id,$get)	as $payment){
						
						?>
                        
                               
			   <?php if($payment->payment_description=='Order'){
                   $purchase		=	 new payment();
                $payment_meta		=	  $purchase->get_payment_meta($payment->payment_id);
				
					try{
                    $order			=	  	$orders->get_order($payment_meta['order_id_payment']);
                   
                   ?>
                        
                     
                      <?php 
		
		 foreach($orders->get_order_items($payment_meta['order_id_payment'])	as $item){
					
						?>
                        
                    
                      
                    <tr > 
                      <td> <?php echo $order->orderID;?> </td>
                    <td> <?php echo $order->invoiceNumber;?> </td>
                    <td><?php $sst	=strtotime($order->delivery_date); echo date('d-M-Y',$sst);?> </td>
                        
                        
                      <td> 
                      <?php $objP = new Product();
                      $objP->productID = $item->productID; 
                      $objP->getProduct(); echo $objP->productName; ?> </td>
                          <td> <?php echo $order->gate_pass;?> </td>
                          <td>  <?php echo $item->unit;?></td>
                        <td> <?php echo $item->quantity;?> </td>
                        
                        <td> <?php echo $item->unitPrice;?></td>
                        
                        <td> <?php $total	+=	$item->unitPrice*$item->quantity; 
						echo $item->unitPrice*$item->quantity;?> </td>
                        
          <td> <?php 
						$balance	=		$total	- $credit ;
						echo $balance;?> </td>
             <td> <?php
						  $credit	+=	$payment->payment_amount;
              echo $payment->payment_amount;
						?></td>
                        <td><a href="update_payment.php?payment_id=<?php echo $payment->payment_id;?>">Edit</a></td>
                        
                    </tr>
                    
                     <?php 
					 
				
					 
		 }	 
		   } catch (Exception $ex) {
    echo'<tr><td colspan="6">'.($ex->getMessage()).$payment_meta['order_id_payment'].'</td></tr>';
}
					 
					 }else{?>
					 
					 <tr > 
                    	
                        <td><?php $st_time	=	strtotime($payment->payment_date); 
			echo date('l d-M-Y',$st_time);?></td>
                        
                        
                       	<td> 
						
						<?php echo $payment->payment_description;?>  </td>
                        <td>&nbsp;  </td>
                        
                        <td>&nbsp; </td>
                        
                        <td>&nbsp; </td>
                         <td>&nbsp; </td>
                        
                        <td>&nbsp;  </td>
                        <td> <?php echo $payment->payment_amount;
						  $credit	+=	$payment->payment_amount;
						?></td>
                        <td><?php $balance	=		$total	- $credit ;
						echo $balance;?></td>
                        
                        <td><a href="update_payment.php?payment_id=<?php echo $payment->payment_id;?>">Edit</a></td>
                        
                    </tr>
					 
					 
					 <?php }?> 
                  <?php }
				  
				  } catch (Exception $ex) {
    echo'<tr><td colspan="6">'.($ex->getMessage()).'</td></tr>';
}
				  ?>
                 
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
