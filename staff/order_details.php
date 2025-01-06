<?php
		include('../models/config.php');
		
		
		
		$page_title	=	'Order Details';
		
		
		
		
		
		$purchase 					= 		new payment();
		
		
		$orders						=	 	new Order();
	
		$order						=		$orders->get_order($get['orderID']);
		$purchase_payments			=	   	$purchase->get_order_payments($get['orderID']);
		
		$categories					=	  	$purchase->get_categories(0);
		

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
               
               <div class="col-xs-12"> <a href="print/challan.php?orderID=<?php echo $order->orderID;?>" target="_blank" class="btn btn-default" style="float:right;"><i class="fa fa-print"></i> Print Chalan</a>
                <a href="print/bill.php?orderID=<?php echo $order->orderID;?>" target="_blank" class="btn btn-primary" style="float:right;"><i class="fa fa-print"></i> Print Bill</a>
               </div>
            <div class="col-xs-12">
            <?php echo (!empty($notification)?$notification:''); ?>
                <div class="box-header">
                 <h2 class="box-title">Oder Id <?php echo $order->orderID;?></h2>
                  <h3 class="box-title">
                      <small>
                        	
                           
                             <?php 
								 	$status	=	$order->orderSstatus;
									
								 if($status=='complete'){?>
                      <span class="label label-success">Completed </span>
                      <?php }elseif($status=='new'){?>
					   <span class="label label-success">New</span>
					  <?php }if($status=='cancel'){?>
					   <span class="label label-danger">Cancel</span>
					  <?php }elseif($status=='pending'){?>
					   <span class="label label-danger">Pending</span>
					  <?php }elseif($status=='quotation'){?>
					   <span class="label label-danger">Quotation</span>
					  <?php }elseif($status=='delivered'){?>
					   <span class="label label-warning">Delivered</span>
					  <?php }?>
                      
                      </small>
                  </h3>
                  
                  
                </div><!-- /.box-header -->
                <!-- /.box-body -->
                
                  <div class="box box-primary box-solid" style="margin-bottom: 0;">
                    <div class="box-header with-border">
                    
                    
                      <div class="col-md-12">
                          <h3 class="box-title"><i class="fa fa-fw fa-user"></i>  <?php echo $objUser->get_user_meta( $order->customer_id,  'full_name');?> | Customer</h3>
                      </div>
                      
                      
                      
                      <!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body" style="display: block;">
                      <div class="box-body table-responsive no-padding">
                          

                          <div class="box-body ">
                            <div class="col-md-12">
            <div class="col-md-6"><strong>Name:</strong></div> 				
            <div class="col-md-6"> <?php echo $objUser->get_user_meta( $order->customer_id,  'full_name');?></div>
            
            
            <div class="col-md-6"><strong>Order Date:</strong></div>	
            <div class="col-md-6"><?php $sst	=strtotime($order->orderDdate); echo date('Y-m-d',$sst);?></div>
            
            <div class="col-md-6"><strong>Delivery Date:</strong></div>	
            <div class="col-md-6"><?php $sst	=strtotime($order->delivery_date); echo date('Y-m-d',$sst);?></div>
            
            
            
            <div class="col-md-6"><strong>Description:</strong></div>  			
            <div class="col-md-6"><?php echo $order->description;?> </div> 
            
           
            
            <div class="col-md-6"><strong>Quantity:</strong></div>  			
            <div class="col-md-6"><?php echo $order->quantity;?> </div>
             
            
             
            <div class="col-md-6"><strong>Gate Pass Number:</strong></div>	
            <div class="col-md-6"><?php echo $order->gate_pass;?></div>
            
            <div class="col-md-6"><strong>Purchase Order:</strong></div>	
            <div class="col-md-6"><?php echo $order->po;?></div>
            
            
             
            
                   <span class="clearfix"></span>
            
                                
                            
                            	
                                
                            </div>
                            <span class="clearfix"></span>
                          <div class="box box-primary box-solid" style="margin-bottom: 0;">
                    <div class="box-header with-border">
                      <div class="col-md-12">
                          <h3 class="box-title"><i class="fa fa-fw fa-user"></i> Order Products</h3>
                      </div>
                      
                      
                      
                      <!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body" style="display: block;">
                      <div class="box-body table-responsive no-padding">
                          

                          <div >
                            
            
            
             <table class="table">
                	
		<thead>
			<tr bgcolor="#CCCCCC">
                    <th class="item sortable" colspan="2" data-sort="string-ins">Item</th>
                   
                    <th class="quantity sortable" data-sort="int">Qty Unit</th>
                   
			</tr>
		</thead>
		
		
		
		<tbody id="order_refunds">
        
         <?php 
		 $order_total	=	0;
		 $order_quantity	=	0;
		 foreach($orders->get_order_items($get['orderID'])	as $item){
						
						?>
                        
                    <tr> <td class="item sortable" colspan="2" data-sort="string-ins"><?php echo $item->productID;?> <?php $objP = new Product();
    $objP->productID = $item->productID; 
    $objP->getProduct(); echo $objP->productName; ?></td>
                   
                    <td class="quantity sortable" data-sort="int"><?php echo $item->quantity;?>/<?php echo $item->unit;?></td>
                    
</tr>
                    
                  <?php }?>
                  
                  <tr> <td class="item sortable" colspan="2" data-sort="string-ins"><strong>Order Total:</strong></td>
                    <td class="item_cost sortable" data-sort="float">&nbsp;</td>
                    <td class="quantity sortable" data-sort="int"><strong><?php echo $order_quantity;?></strong></td>
                   
</tr>
				</tbody>
	</table>	
            
                                
                            
                            	
                                
                            
                            <span class="clearfix"></span>
                            
                          </div><!-- /.box-body -->
                        </div>
                    </div><!-- /.box-body -->
                  </div>  
                          </div><!-- /.box-body -->
                        </div>
                    </div><!-- /.box-body -->
                  </div>
                  
                  
                
                    
                  
                  <span class="clearfix"></span>
                  </div>
                  
                  
                  
                  
                  <?php /*?><div class="col-xs-6">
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
           
          
           	<?php if($order->balance>0){?>
               <form method="post" action="process/add_order_payment.php?orderID=<?php echo $get['orderID'];?>" enctype="multipart/form-data">
               
                 
             
              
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
					<input type="number" name="payment_amount" class="form-control"  max="<?php echo $order->balance;?>" value="<?php echo $order->balance;?>" required size="55" >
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
                    
                    <option value="<?php echo $category->payment_category_id;?>" <?php if($category->payment_category_id==$util->conf['sale_category_id']){ echo 'selected';}?> > <?php echo $category->category_name;?></option>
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
                  
                  
                  <input type="hidden" name="payment_type" class="form-control" value="1" required size="55" >
                  
                   <input type="hidden" name="payment_category_id" class="form-control" value="<?php echo  $util->conf['sale_category_id'];?>" required size="55" >  
                  
                  
                    <span class="clear clearfix"></span>	
                 <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
				</form>
                <?php }else{
					
					echo $util->notification("Payment Completed");
					}?>

            </div>	
           	
           		</div>
                            
                            <span class="clearfix"></span>
                            
                            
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
                        
                        <th>Payment Date / Payment Created</th>
                       
                        
                        
                       
                    </tr>
                    
                    <?php foreach($purchase_payments	as $payments){
						//var_dump($payment);
						?>
                    <tr > 
                    	<td><?php echo $payments->payment_id;?></td>
                        <td><?php echo $payments->payment_amount;?>  </td>
                        <td> <?php 
								 	$status	=	$payments->payment_status;
									
								 if($status==1){?>
                      <span class="label label-success">Paid </span>
                      <?php }elseif($status==0){?>
					   <span class="label label-danger">Not Paid</span>
					  <?php }?></td>
                      
                        <td><?php echo $payments->payment_description;?></td>
                        
                        <td> <?php //echo $single_users->billing_date;?>
                        		<?php $payment_date	=	strtotime($payments->payment_date); 
			echo date('d M Y',$payment_date);?> / 
			<?php $payment_created	=	strtotime($payments->payment_created); 
			echo date('d M Y : h:m:s A ',$payment_created);?>
                        </td>
                        
                        
                        
                       	
                    </tr>
                  <?php }?>
                 
                 	</table>	           
           </div>
                          
                            
                            <span class="clearfix"></span>
                            
                          </div><!-- /.box-body -->
                        </div>
                    </div><!-- /.box-body -->
                  </div>
                            
                            
                          </div><!-- /.box-body -->
                        </div>
                    </div><!-- /.box-body -->
                  </div>
                  
                  
                
                    
                  
                  <span class="clearfix"></span>
                  </div><?php */?>
                  
                  
                  
                  
                  
                  		
                  <br>

                  </div>
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  </section> </div>
  
  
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
