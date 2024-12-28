<?php
		include('models/config.php');
		
		
		$page_title	=	'New Order';
		
		
		
		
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

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
  
<script>

removeRow = function(el) {
    $(el).parents("tr").remove()       
}
$(document).ready(function(){
	update_order();
});

function	update_sale(product_id){
		var plain_id	=	product_id;
		
		var product_id	=	'tr_'+product_id;
		
		var	quantity		=	$('#'+product_id+' .quantity').val();
		
		var	price			=	$('#'+product_id+' .price').val();
		var	subtotal					=	quantity *  price;
		console.log(price);
		console.log(subtotal);
		$('#'+product_id+' .subtotal').val(subtotal);
		
		
		 
		update_order();
		
		
 }
function update_order(){
	var gross_amount = 0;
		$('.subtotal').each(function(){
			gross_amount += parseFloat(this.value);
		});
		$('#gross_amount').val(gross_amount);
		//alert(quantity_total);  
		
		
		var quantity_total = 0;
		$('.quantity').each(function(){
			quantity_total += parseFloat(this.value);
		});
		$('#quantity').val(quantity_total);
		//alert(quantity_total);  
		
		  
		
	}
	
	function update_balance(){
	
		var	credit		=	$('#credit').val();
		
		var	gross_amount			=	$('#gross_amount').val();
		var	total					=	gross_amount -  credit;
		
		$('#balance').val(total);
		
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
        New Order
        <small>Add New Order</small>
      </h1> 
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
       
        <li class="active">New Order</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">New Order</h3>

          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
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
	
	print_r($errors);
//    echo("<div>$errors</div>");
//    unset($_SESSION['errors']);
}
?>
               <?php echo (!empty($notification)?$notification:''); ?>
               <span class="clear clearfix"></span>
               
               
               
          <div class="col-12">
          
          
          <form method="post" action="process/processCart.php" id="create_cart">
          
          <input type="hidden" name="action" value="addToCart" />
				<table class="table">
                	<tr bgcolor="#CCCCCC">
                    	<th>Product Id</th>
                        
                         <th> Name </th>
                        <th>Quantity</th>
                         <th>Issue</th>
                        <th>Price <?php echo $util->conf['currency_symbol'];?></th>
                        <th>Sub Total  <?php echo $util->conf['currency_symbol'];?></th>
                       
                        <th>Action </th>
                       
                    </tr>
                    
                    <?php
try {
    $start = isset($_GET['start']) ? $_GET['start'] : 0;
    $count = isset($_GET['count']) ? $_GET['count'] : 0;
    $type = isset($_GET['type']) ? $_GET['type'] : "all";
    $brandID = isset($_GET['brandID']) ? $_GET['brandID'] : 0;
    $config = array();
    $config['type'] = $type;
    $config['brandID'] = $brandID;
    $products = Product::getProducts($start, $count, $config);
    foreach ($products as $p) {
        echo("
<tr id='tr_$p->productID'> 
                    	<td>$p->productID <input type='hidden' name='productID[]' value='$p->productID' /></td>
						
                        <td>
    <div class='product-title'>$p->productName</div></td>
                        <td>
    <div class='view-count'>$p->quantity </div></td>
	<td><input type='number' max='$p->quantity' onchange='update_sale($p->productID)' name='quantity[]' class='quantity' value='0'  /></td>
                        <td>
    <div class='product-price'> <input type='number' min='$p->saleprice' value='$p->unitPrice' name='price[]' class='price'  /> </div></td>
	<td>
    <div class='product-price_subtotal'> <input type='number' value='0'   class='subtotal'  /> </div></td>
	
	
                        <td>");?> 
                        
												<a  onclick="removeRow(this)" class=" alert-danger" style="padding:5px;" href="javascript:;" title="Delete"><i class="fa fa-fw fa-trash"></i>
                                                   Delete</a>
												<?php  } echo "</td></tr>";?>
   
        
    <tr bgcolor="#CCCCCC">
                    	<th>Product Id</th>
                        
                         <th> Name </th>
                        <th>Quantity</th>
                         <th width="14%"><div class="form-group">
                   
    <input type="text"   name="total_quantity" id="quantity" class="form-control"  size="55" placeholder="Quantity">
               </div></th>
                        <th  width="14%">Total  <?php echo $util->conf['currency_symbol'];?></th>
               <th  width="14%"><div class="form-group ">
                    
	
    <input type="text" name="gross_amount" readonly  id="gross_amount" class="form-control"  size="55" placeholder="Total">
               </div></th>
                       
                        <th>Action</th>
                       
                    </tr></table>
					<div class="form-group col-md-3">
              
                    <label for="std_name"><strong>Customer:</strong> </label>
                    <select name="customer_id" class="form-control select2">
                    <option value="">Select Customer </option>
					<?php foreach($users	as $single_users){?>
                    
                     <option value="<?php echo $single_users->user_id;?>"  ><?php echo $single_users->userName;?>  </option>
                    
                  <?php }?>
                    </select>
                    
                   
               </div>
               
               
               
                <div class="form-group col-md-4">
                    <label for="contact_start"><strong>Gate Pass:</strong> </label>
	
    <input type="text" name="gate_pass" class="form-control"  size="55" placeholder="Gate Pass">
               <input type="hidden" name="user_id" class="form-control" value="<?php echo $objUser->user_id;?>" required size="55" >
               </div>
               
               
                              
               
               
               
               
               
               
               
               
               
                <div class="form-group col-md-2">
                    <label for="contact_start"><strong>Credit:</strong> </label>
	
    <input type="text" name="credit"  onChange="update_balance();"  id="credit" class="form-control"  size="55" placeholder="Total">
               </div>
               
               
                <div class="form-group col-md-2">
                    <label for="contact_start"><strong>Balance:</strong> </label>
	
    <input type="text" name="balance" readonly  id="balance" class="form-control"  size="55" placeholder="Total">
               </div>
               
               
               
               
               
               
               <div class="form-group col-md-12">
                    <label for="std_address"><strong>Description:</strong> </label>
	<textarea type="text" name="description" class="form-control"  size="55"   placeholder="Description"></textarea>
		
               </div>
               
               
               <span class="clearfix"></span>
					<?php 
					echo '</div>
        </div>
        <!-- /.box-body -->
        <div class="box-footer"> <span class="clear clearfix"></span>	
                 
                    <button type="submit" class="btn btn-primary">Submit</button>
                  
				</form>';
         
    
   
    
} catch (Exception $ex) {
    echo($ex->getMessage());
}
?>
	
               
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
  
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

</body>
</html>
