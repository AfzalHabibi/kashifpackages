<?php
		include('models/config.php');
		
		
		
		$page_title	=	'Purchase';
		
		$payments		=	 new payment();
		
		
		
		
		
		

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
        Purchase
        <small>List of Purchase</small>
      </h1> 
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
       
        <li class="active">Purchase</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content"><form method="get" action="" enctype="multipart/form-data">
               
              
               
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
                
                <span class="clearfix"></span>

      <!-- Default box -->
      <div class="box" id="printablediv">
        <div class="box-header with-border">
          <h3 class="box-title">Purchase</h3>

          <div class="box-tools pull-right">
           <button type="button"  onclick="javascript:printDiv('printablediv')" class="btn bg-orange btn-flat margin"><i class="fa fa-print"></i> Print</button>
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
               
                
               <div class="col-md-6">
            <h2><div class="col-md-6"><strong>Name:</strong></div> 				
            <div class="col-md-6"> <?php echo $objUser->get_user_meta( $get['customer_id'],  'full_name');?></div></h2>
            
            
            
            <h4><div class="col-md-6"><strong>Phone:</strong></div>  			
            <div class="col-md-6"><?php echo $objUser->get_user_meta( $get['customer_id'],  'phone');?></div></h4>
             
            <h4><div class="col-md-6"><strong>Address:</strong></div>  	
            <div class="col-md-6"><?php echo $objUser->get_user_meta( $get['customer_id'],  'address');?>  </div></h4>
            </div> 
            
            <?php if(isset($get['range'])){?>
            <h4><div class="col-md-6"><strong>Date:</strong></div>  	
            <div class="col-md-6"><?php $sst	=strtotime($get['start_date']); echo date('Y-m-d',$sst);?> To <?php $sss	=strtotime($get['end_date']); echo date('Y-m-d',$sss);?>  </div>
            </div> </h4>
            
           
            <?php }?>
            <div class="clearfix"></div>
 
          <div class="col-12" style="margin-top:30px;">
				<table class="table table-bordered table-hover dataTable">
                	<tr bgcolor="#CCCCCC">
                    	
                        <th>DATE</th>
                        <th>DISCRIPTION</th>
                        <th>GATEPASS NO </th>
                        <th>SIZE </th>
                        <th>QUANTITY</th>
                        <th>RATE /Size	 </th>
                      
                        <th>GROSS AMOUNT </th>
                        <th>CREDIT	 </th>
                        <th>BALANCE	 </th>
                        <th>Action	 </th>
                        
                       
                    </tr>
                    
                  <?php
				  $total	=	0;
				  $credit	=	0;
				  $balance	=	0;
				  $customer_id = isset($_GET['customer_id']) ? $_GET['customer_id'] : 0;
				   foreach($payments->get_payments_customer_id($customer_id,$get)	as $payment){
						
						
						?>
                        
                        
			   <?php if($payment->payment_description=='Puchase'){
                   $purchase		=	 new payment();
                $payment_meta		=	  $purchase->get_payment_meta($payment->payment_id);
				
				try {
                    $order			=	  	$purchase->get_purchase_detail($payment_meta['purchase_id_payment']);
                   
                   ?>
                        
                      
                    <tr > 
                    	
                        <td><?php $sst	=strtotime($order->purchaseDdate); echo date('Y-m-d',$sst);?> </td>
                        
                        
                       	<td> <?php echo $order->purchase_title;?>: <?php echo $order->description;?> </td>
                         
                          <td> <?php echo $order->gate_pass;?> </td>
                           <td> <?php echo $order->size;?>  </td>
                        <td> <?php echo $order->quantity;?> </td>
                        
                        <td> <?php echo $order->price;?> </td>
                        
                       
                        
                        <td> <?php echo $order->gross_amount;
						
						$total	+=	$order->gross_amount;
						?> </td>
                        <td> <?php echo $order->credit;?> </td>
                        <td> <?php 
						$balance	=		$total	- $credit ;
						echo $balance;
						
						?> </td>
                        
                        <td>Purchase</td>
                        
                    </tr>
                    
                     <?php
					 } catch (Exception $ex) {
    echo'<tr><td colospan="">'.($ex->getMessage()). $payment->payment_id.'</td></tr>';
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
