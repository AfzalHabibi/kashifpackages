<?php
		include('models/config.php');
		
		$pay = new p_new();
		
		$page_title	=	'Expenese';
		
		$payments	=	   $pay->get_pay(1);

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
  <script type="text/javascript">

	function confirm_delete(id)

{

	var m = confirm("Are You Sure To Delete");

	

	if(m)

	{

		location.href = "process/delete_payment.php?action=delete&payment_id="+id;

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
        Expenses
        <small>List of Expenses</small>
      </h1> 
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
       
        <li class="active">Expenses</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">Expenses</h3>

          <div class="box-tools pull-right">
          
          
          
          <a href="expense_categories.php"  class="btn btn-primary" >
                                                <i class="entypo-user"></i>
                                               Expenese   Categories
                                                </a>  <a href="#"  class="btn btn-primary" onclick="showAjaxModal('<?php $util->conf['site_url'];?>modals/add_expense.php');">
                                                <i class="entypo-user"></i>
                                                   Add Expense
                                                </a> 
          
           <!-- <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
              -->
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
				<table class="table" id="myTable">

          <thead>
                	<tr bgcolor="#CCCCCC">
                    	<th>Expenese Id</th>
                        <th>Customer</th>
                        <th>Expenese Category</th>
                        <th>Expenese Date</th>
                        <th>Amount</th>
                        <th>Action </th>
                       
                    </tr>
                 </thead>
                 <tbody>   
                    <?php foreach($payments	as $single_payments){?>
                    <tr > 
                    	<td><?php echo $single_payments->payment_id;?></td>
                        <td><?php 
						  echo $objUser->get_user_meta( $single_payments->customer_id,  'full_name'); 
						 ?></td>
                        <td><?php 
						echo $single_payments->getpayment_category();
						 
							
						 ?></td>
                        <td><?php echo $single_payments->payment_date;?></td>
                        <td> <?php echo $single_payments->payment_amount;?></td>
                       	<td> <a href="#" onclick="showAjaxModal('<?php $util->conf['site_url'];?>modals/payment_detail.php?payment_id=<?php echo $single_payments->payment_id;?>');">
                                                <i class="entypo-user"></i>
                                                   Detail
                                                </a> |
                                                <a  onclick="confirm_delete('<?php echo $single_payments->payment_id;?>')" href="javascript:;" title="Delete"><i class="fa fa-fw fa-trash"></i>
                                                   Delete</a>  </td>
                    </tr>
                  <?php }?>
                  </tbody>
                 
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
