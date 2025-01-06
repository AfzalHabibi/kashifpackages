<?php
		include('models/config.php');
		
		
		
		$page_title					=		'Customers';
		
		$users						=	   	$objUser->get_users(3);
		
		$orders						=	 	new Order();
		$payment					=	 	new payment();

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
  <script type="text/javascript">
    $(document).ready( function () {
    $('#myTable').DataTable({
      "pageLength": 100
    });
} );
  </script>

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
        Customers
        <small>Sale ledger</small>
      </h1> 
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
       
        <li class="active">Customers Sale ledger</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="box"  id="printablediv">
        <div class="box-header with-border">
          <h3 class="box-title">Customers Sale ledger</h3>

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
               
               
               
          <div class="col-12">
				<table class="table"  id="myTable">
          <thead>
                	<tr bgcolor="#CCCCCC">
                    	<th>Customer Id</th>
                        
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Address</th> 
                        
                        <th>Gross Total</th>
                        <th>Credit</th>
                        <th>Balance</th>
                        <th>Action</th>
                        
                        
                       
                    </tr>
                    </thead>

                    <tbody>
                    
                    <?php 
					$bal	=	0;
					foreach($users	as $single_users){
					$customer_totals	=		$orders->get_orderby_customer_id($single_users->user_id);
				$bal	+=		($customer_totals->total_gross_amount - $payment->get_payment_by_customer_id($single_users->user_id));
					
						?>
                    <tr > 
                    	<td><?php echo $single_users->user_id;?></td>
                       
                        <td><?php echo $single_users->get_user_meta( $single_users->user_id,  'full_name');?></td>
                        
                        <td><?php echo $single_users->get_user_meta( $single_users->user_id,  'phone');?></td>
                        
                        <td><?php echo $single_users->get_user_meta( $single_users->user_id,  'address');?></td>
                         
                        <td> <?php echo $customer_totals->total_gross_amount;?></td>
                        
                        
                        <td> <?php echo $payment->get_payment_by_customer_id($single_users->user_id);?></td>
                        
                        <td> <?php echo $customer_totals->total_gross_amount - $payment->get_payment_by_customer_id($single_users->user_id);?></td>
                       	<td>
                        <a class="btn btn-primary"  href="<?php echo  $util->conf['site_url'];?>customers_orders.php?customer_id=<?php echo $single_users->user_id;?>" >
                                                <i class="entypo-user"></i>
                                                   Details
                                                </a> |
                        <a  class="btn btn-success"  href="<?php echo  $util->conf['site_url'];?>add_order.php?customer_id=<?php echo $single_users->user_id;?>" >
                                                <i class="entypo-user"></i>
                                                   Add Sale
                                                </a> |
                        <a  class="btn btn-warning"  href="<?php echo  $util->conf['site_url'];?>new_payment.php?payment_type=0&customer_id=<?php echo $single_users->user_id;?>" >
                                                <i class="entypo-user"></i>
                                                   Add Payment
                                                </a> 
                        </td>
                    </tr>
                  <?php }?>
                  

                  </tbody>
                  <tfoot>
                  <tr > 
                    	<td>-</td>
                       
                        <td>-</td>
                        
                        <td>-</td>
                        
                        <td>-</td>
                        <td> -</td>
                        
                         
                        
                        
                        <td>-</td>
                        
                        <td> <?php echo $bal;?></td>
                       	<td>-</td>
                    </tr>
                    </tfoot>
                 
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
