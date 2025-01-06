<?php
		include('models/config.php');
		
		
    error_reporting(0);
		
		$page_title	=	'Invoice Sale Register';
		
		$orders		=	 new Order();
		
		
		
		$order_date = isset($_GET['order_date']) ? $_GET['order_date'] : '';
	$orderSstatus = isset($_GET['orderSstatus']) ? $_GET['orderSstatus'] : '';
		
		
$users					=	   $objUser->get_users(3);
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

  <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">

  <script type="text/javascript" src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
  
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

		location.href = "process/delete_order.php?action=delete&order_id="+id;

	} else {

		return false;

	}

}

</script>

</head>
<body>
 
				<table class="table" id="myTable">

          <thead>
                	<tr bgcolor="#CCCCCC">
                    	<th>Sr. #</th>
                      <th>Invoice Number</th>

                        <th>Date</th>
                        <th>Customer</th>
                         <th>NTN</th>
                        <th>Address </th>
                        <th>EX. Value	 </th>
                        <th>S.Tax 18%</th>
                        <th>Inc. Value </th>
                       
                    </tr>
                 </thead>

                 <tbody>   
                  <?php 
				  
				  try{
				  
				  if(isset($get['action']) and $get['action']!='search'){
					  $get		=	array('action'=>'all');
					  }
				  $get['invoice']	=	'Yes';
          $get['start_date'] = $_GET['start_date'];
          $get['end_date'] = $_GET['end_date'];
           
				  
				$sr   = 1;
        $ex_total   = 0;
        $tax_total   = 0;
        $in_total   = 0;
				  foreach(array_reverse($orders->get_orders($get))	as $order){
						
						?>
                        
                        
                    <tr > 
                    	<td>  <?php echo $sr; $sr++;?>  </td>
                      <td>  <?php echo $order->invoiceNumber;?>  </td>
                      <td> <?php $sst =strtotime($order->date_order); echo date('Y-m-d',$sst);?></td>
                        
                        <td>  <?php echo $objUser->get_user_meta( $order->customer_id,  'full_name');?> </td>
                        <td>  <?php echo $objUser->get_user_meta( $order->customer_id,  'ntn');?> </td>
                        <td>  <?php echo $objUser->get_user_meta( $order->customer_id,  'address');?> </td>
                        
                         
                        
                        <td> <?php echo $order->gross_amount;?> </td> 
                        <td> <?php $sub_tax   = round(($order->gross_amount)*18/100);
    echo $sub_tax;?> </td> 
    <td> <?php echo $order->gross_amount+$sub_tax;?> </td>
                         
                    </tr>
                  <?php
                  $ex_total   += $order->gross_amount;
        $tax_total   += $sub_tax;
        $in_total   += $order->gross_amount+$sub_tax;

                   }?>

                   <tr > 
                      <th align="right" colspan="6" style="text-align: right;"> Total </th>
                       
                        
                         
                        
                        <th> <?php echo $ex_total;?> </th> 
                        <th> <?php echo $tax_total;?> </th> 
                        <th> <?php echo $in_total;?> </th>
                         
                    </tr>

                  <?php
				  
				  } catch (Exception $ex) {
    echo'<tr><td colspan="6">'.($ex->getMessage()).'</td></tr>';
}
				  ?>


          </tbody>



                 
                 	</table> 