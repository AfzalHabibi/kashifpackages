<?php
		include('models/config.php');
		
		
		
		$page_title	=	'Purchase Details';
		
		
		
		
		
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
                 <h2 class="box-title">Purchase Id <?php echo $purchase_detail->purchase_id;?></h2>
                  
                  
                </div><!-- /.box-header -->
                <!-- /.box-body -->
                
                  <div class="box box-primary box-solid" style="margin-bottom: 0;">
                    <div class="box-header with-border">
                      <div class="col-md-12">
                          <h3 class="box-title"><i class="fa fa-fw fa-user"></i> <?php echo $purchase_detail->purchase_title;?> | Purchase</h3>
                      </div>
                      
                      
                      
                      <!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body" style="display: block;">
                      <div class="box-body table-responsive no-padding">
                          

                          <div class="box-body ">
                            <div class="col-md-12">
            <div class="col-md-6"><strong>Title:</strong></div> 				
            <div class="col-md-6"><?php echo $purchase_detail->purchase_title;?> </div>
            
            <div class="col-md-6"><strong>Customer Name:</strong></div> 				
            <div class="col-md-6"><?php 
							$single_users	=	new User();
						 $single_users->user_id		=	$purchase_detail->customer_id;
						 
						 $single_users->get_customer_Profile();
						 
						 ?> <strong><?php echo $single_users->get_user_meta( $single_users->user_id, 'full_name',true);?> </strong></div>
            
            
            
            <div class="col-md-6"><strong>Description:</strong></div>  			
            <div class="col-md-6"><?php echo $purchase_detail->description;?> </div> 
            
            <div class="col-md-6"><strong>Size:</strong></div>	
            <div class="col-md-6"><?php echo $purchase_detail->size;?></div>
            
            <div class="col-md-6"><strong>Quantity:</strong></div>  			
            <div class="col-md-6"><?php echo $purchase_detail->quantity;?> </div>
             
            <div class="col-md-6"><strong>Rate:</strong></div>  	
            <div class="col-md-6"><?php echo $purchase_detail->price;?> </div>
             
            <div class="col-md-6"><strong>Gate Pass Number:</strong></div>	
            <div class="col-md-6"><?php echo $purchase_detail->gate_pass;?></div>
            
             <div class="col-md-6"><strong>Gross Amount:</strong></div>	
            <div class="col-md-6"><?php echo $purchase_detail->gross_amount;?></div>
            
             <div class="col-md-6"><strong>Credit:</strong></div>	
            <div class="col-md-6"><?php echo $purchase_detail->credit;?></div>
            
             <div class="col-md-6"><strong>Balance:</strong></div>	
            <div class="col-md-6"><?php echo $purchase_detail->balance;?></div>
            
             
            
                            	
                                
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
           
          
           	<?php 
			$ss	=	0;
			if($ss>0){?>
               <form method="post" action="process/add_purchase_payment.php?purchase_id=<?php echo $get['purchase_id'];?>" enctype="multipart/form-data">
               
                 
             
              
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
					<input type="number" name="payment_amount" class="form-control"  max="<?php echo $purchase_detail->balance;?>" value="<?php echo $purchase_detail->balance;?>" required size="55" >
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
                    
                    <option value="<?php echo $category->payment_category_id;?>" <?php if($category->payment_category_id==$util->conf['purchase_category_id']){ echo 'selected';}?> > <?php echo $category->category_name;?></option>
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
                  
                   <input type="hidden" name="payment_category_id" class="form-control" value="<?php echo  $util->conf['purchase_category_id'];?>" required size="55" >  
                  
                  
                    <span class="clear clearfix"></span>	
                 <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
				</form>
                <?php }else{
					
					echo $util->notification("Please Add General Payments");
					}?>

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
