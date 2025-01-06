<?php
		include('models/config.php');
		
		
		
		$page_title	=	'Orders';
		
		$orders		=	 new Order();
		
		
		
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
  
  <script type="text/javascript">

	function confirm_delete(id)

{

	var m = confirm("Are You Sure To Delete");

	

	if(m)

	{

		location.href = "process/delete_quotation.php?action=delete&order_id="+id;

	} else {

		return false;

	}

}

</script>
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
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">Orders</h3>

          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
              
          </div>
        </div>
        <div class="box-body">
        <form method="get" action="" enctype="multipart/form-data">
        
        <input type="hidden" name="action" value="search" />
             
              <div class="form-group col-md-4">
                    <label for="info_source"><strong>Order Date:</strong> </label>
					<div class="input-group">
                    <input type="text" name="order_date" value="<?php echo $order_date;?>"  data-date-format="dd-mm-yyyy" class="form-control datepicker" size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
                     
               </div>
              
              <div class="form-group col-md-3">
                    <label for="contact_start"><strong>Order Status:</strong> </label>
    
    
    <select name="orderSstatus" class="form-control">
                     <option value="all">Please Select</option>
                      <option value="pending">Pending</option>
                      
                       <option value="cancel">Cancel</option>
                       
                        <option value="complete">Complete</option>
                    
                    </select>
               </div>
               
               
               
               
               
                
               
               
               
             
               
                 <div class="col-md-2 ">
                   <label for="contact_start"><strong>&nbsp;</strong> </label>
                    <input type="submit" value="Get Search" class="btn btn-block btn-primary">
                   
                     
                    
                </div>
				</form>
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
               
               
               
          <div class="col-12">
				<table class="table">
                	<tr bgcolor="#CCCCCC">
                    	<th>Order</th>
                        <th>Customer</th>
                        <th>Date</th>
                         <th>GATEPASS NO </th>
                        <th>GROSS AMOUNT </th>
                        <th>CREDIT	 </th>
                        <th>BALANCE	 </th>
                        <th>Action </th>
                       
                    </tr>
                    
                  <?php 
				  
				  try{
				  
				  if(isset($get['action']) and $get['action']!='search'){
					  $get		=	array('action'=>'all');
					  }
				  $get['other_type']	=	'quotation';
				  foreach($orders->get_orders($get)	as $order){
						
						?>
                        
                        
                    <tr > 
                    	<td>  #<?php echo $order->orderID;?>  </td>
                         <td>  <?php echo $objUser->get_user_meta( $order->customer_id,  'full_name');?> </td>
                        <td> <?php $sst	=strtotime($order->orderDdate); echo date('d-m-Y',$sst);?></td>
                       <td> <?php echo $order->gate_pass;?> </td>
                        
                        <td> <?php echo $order->gross_amount;?> </td>
                        <td> <?php echo $order->credit;?> </td>
                        <td> <?php echo $order->balance;?> </td>
                        <td> <a href="quotation_details.php?orderID=<?php echo $order->orderID;?>">
                                                <i class="entypo-user"></i>
                                                   Details
                                                </a> |
                                                <a  onclick="confirm_delete('<?php echo $order->orderID;?>')" href="javascript:;" title="Delete"><i class="fa fa-fw fa-trash"></i>
                                                   Delete</a> </td>
                    </tr>
                  <?php }
				  
				  } catch (Exception $ex) {
    echo'<tr><td colspan="6">'.($ex->getMessage()).'</td></tr>';
}
				  ?>
                 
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
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

</body>
</html>
