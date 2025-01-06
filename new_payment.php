<?php
		include('models/config.php');
		
		$page_title	=	'New Payment';
		
		
		if (isset($_GET['customer_id'])) {
     $customer_id = $_GET['customer_id'];
    }else{
      $customer_id  = 0;
    }
		
		$expense = new payment();
		
		
		$categories	=	   $expense->get_categories($get['payment_type']);
		
		if($get['payment_type']==0){
			$type	=	'Income';
			$role	=	3;
			}else{
				$type	=	'Expense';
				$role	=	4;
				}
	$users					=	   $objUser->get_users($role);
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
    <section class="content-header">
      <h1>
        Add <?php echo $type;?>
        </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Add <?php echo $type;?></li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- SELECT2 EXAMPLE -->
      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title"><?php echo $type;?></h3>

          <div class="box-tools pull-right">
             <a href="#"  class="btn btn-primary" onclick="showAjaxModal('<?php $util->conf['site_url'];?>modals/add_income_category.php?category_type=<?php echo $get['payment_type'];?>');">
                                                <i class="entypo-user"></i>
                                                   Add <?php echo $type;?> category
                                                </a> 
          </div>
          
        </div>
        <!-- /.box-header -->
        <div class="box-body">
        
        
          <div class="row">
            <div class="col-md-12">
           
          
           
               <form method="post" action="process/add_payment.php" enctype="multipart/form-data">
               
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
<?php
                    if(isset($errors['payment_type'])){
                      echo $util->notification($errors['payment_type'],"fail");
                    }
                    ?>
               <?php echo (!empty($notification)?$notification:''); ?>
             
              
              <div class="form-group col-md-3">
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
               </div>
              
               <div class="form-group col-md-3">
                    <label for="std_address"><strong>Amount:</strong> </label>
					<input type="text" name="payment_amount" class="form-control" required size="55" >
                    <?php
                    if(isset($errors['payment_amount'])){
                      echo $util->notification($errors['payment_amount'],"fail");
                    }
                    ?> 
               </div>
               
               
               
               
               
             
              
               <div class="form-group col-md-3">
          <label for="note"style="margin-bottom:10px"><strong>Category:</strong> </label><br>
	
    				<select name="payment_category_id"  class="form-control select2" >
                     <option value="">Please Select</option>
                    <?php foreach($categories as $category){?>
                    
                    <option value="<?php echo $category->payment_category_id;?>"> <?php echo $category->category_name;?></option>
                    <?php }?>
                    </select>
                    <?php
                    if(isset($errors['payment_category_id'])){
                      echo $util->notification($errors['payment_category_id'],"fail");
                    }
                    ?>
               </div>
               
                <div class="form-group col-md-3">
              
                    <label for="std_name"><strong>Customer:</strong> </label>
                    <select name="customer_id" class="form-control  <?php if($customer_id==0){ echo " select2";}else{ echo " ";}?> " <?php if($customer_id==0){ echo " ";}else{ echo " readonly";  $selected2 = ' disabled';}?> >
                    <option value="">Select Customer </option>
          <?php foreach($users  as $single_users){

              if ($customer_id==$single_users->user_id) {
                $selected = 'selected';
                $selected2 = '';
              }else{
                $selected = '';
                
                if($customer_id==0){
                $selected2 = '';
               }else{
                  $selected2 = ' disabled';}
              }
            ?>
                    
                     <option <?php echo $selected.$selected2;?> value="<?php echo $single_users->user_id;?>"  ><?php echo $single_users->get_user_meta($single_users->user_id,'full_name');?>  </option>
                    
                  <?php }?>
                    </select>
                    
                   
               </div> 
                    
                    
              <span class="clear clearfix"></span>	
               
                <div class="form-group col-md-12">
              
                    <label for="std_name"><strong>Descriptions:</strong> </label>
	<textarea name="payment_description" class="form-control" required size="55" placeholder="Write Here"></textarea>
               </div>
               
                
                  <input type="hidden" name="payment_user_id" class="form-control" value="<?php echo $objUser->user_id;?>" required size="55" >
                  
                  
                  <input type="hidden" name="payment_type" class="form-control" value="<?php echo $get['payment_type'];?>" required size="55" >  
                  
                  
                    <span class="clear clearfix"></span>	
                 <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
                     
                    
                
                 </div>	
				</form>
            
           	
           		</div>
           </div>
            
          </div>
          <!-- /.row -->
        </div>
        <!-- /.box-body -->
        
      </div>
     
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
