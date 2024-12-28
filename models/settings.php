<?php
	include('models/config.php');
		
	$page_title	=	'Dashboard';
	require_once("dynamic_form_fields.php");
	

	if($_SERVER['REQUEST_METHOD']=='POST'){
		foreach($post['conf'] as $key=>$val){
                    
                    $objdb  =   new DBConnection();
                    
                    $db_ojb  =   $objdb->objDB();
                    
                    $result = $db_ojb->query("update `settings` set var_value='$val' where var_name='$key' limit 1");
                    
			//$query	=	mysqli_query($db_connect,"update `settings` set var_value='$val' where var_name='$key' limit 1");
		}
		
		if($db_ojb->errno){
			$notification	=	$util->notification("Could not update your settings: other error","danger");
		}else{
			$util->conf		=	$util->load_settings();
			$notification	=	$util->notification("Settings Updated Successfully");
		}
	}
	
	
	
	$settings	=	(empty($get['type']))?$util->get_settings():$util->get_settings($get['type']);
	$expense = new payment();
		
		
		$categories			=	   $expense->get_categories(1);
		$categories_i		=	   $expense->get_categories(0);
	
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $page_title;?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
   
   <?php $util->gits_head(); ?>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
   <!--[if lt IE 9]> 
        <script src="bootstrap/js/html5shiv.min.js"></script>
        
        <script src="bootstrap/js/respond.min.js"></script>
        
    <![endif]-->
  </head>
  <body class="hold-transition skin-blue sidebar-mini">
    

      
      <?php include('includes/messages.php')?>
  <!-- Left side column. contains the logo and sidebar -->
  
<?php include('includes/header.php')?>
	
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            Settings
            <small><?php echo $_GET['type']; ?> </small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Settings</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <!-- Small boxes (Stat box) -->
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">Settings</h3>
                  <div class="box-tools">
                    <div class="input-group" style="width: 150px; display:none;">
                      <input type="text" name="table_search" class="form-control input-sm pull-right" placeholder="Search">
                      <div class="input-group-btn">
                        <button class="btn btn-sm btn-default"><i class="fa fa-search"></i></button>
                      </div>
                    </div>
                  </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <form action="" enctype="multipart/form-data" method="post">
                  <div class="box-body ">
                   <?php echo (!empty($notification)?$notification:''); ?>
                   
                   
                 
                   <?php foreach($settings as $var_name=>$data){ 
                    //print_r($var_name);
                    $options	=	json_decode($data->options);?> <div class="form-group col-md-12">
                  <?php  echo $html->generate_html($data->var_name, $data->type,$data->var_value,$options);?> 
                     </div> 
                <?php } ?>
                   
                    
                    
                 <div class="form-group col-md-4">
          <label for="note"style="margin-bottom:10px"><strong>Purchase Category:</strong> </label><br>
	
    				<select name="conf[purchase_category_id]"  class="form-control select2" >
                     <option value="">Please Select</option>
                    <?php foreach($categories as $category){?>
                    
                    <option value="<?php echo $category->payment_category_id;?>" <?php if($util->conf['purchase_category_id']==$category->payment_category_id){echo 'selected';}?>> <?php echo $category->category_name;?></option>
                    <?php }?>
                    </select>
                    <?php
                    if(isset($errors['payment_category_id'])){
                      echo $util->notification($errors['payment_category_id'],"fail");
                    }
                    ?>
               </div>
                    
                    
                    
                    <div class="form-group col-md-4">
          <label for="note"style="margin-bottom:10px"><strong>Sale Category:</strong> </label><br>
	
    				<select name="conf[sale_category_id]"  class="form-control select2" >
                     <option value="">Please Select</option>
                    <?php foreach($categories_i as $category){?>
                    
                    <option value="<?php echo $category->payment_category_id;?>" <?php if($util->conf['sale_category_id']==$category->payment_category_id){echo 'selected';}?>> <?php echo $category->category_name;?></option>
                    <?php }?>
                    </select>
                    <?php
                    if(isset($errors['payment_category_id'])){
                      echo $util->notification($errors['payment_category_id'],"fail");
                    }
                    ?>
               </div>
                    
                    
                    <!-- radio -->
                  
                  </div><!-- /.box-body -->

                  <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
                </form>
                </div><!-- /.box-body -->
                
                  
                </div>
              </div><!-- /.box -->
            </div>
          </section> </div>
         
          
          <!-- /.row -->
          <!-- Main row -->
          <!-- /.row (main row) -->

        </section><!-- /.content -->
      <!-- /.content-wrapper -->
      
      <?php include('includes/footer.php');?>

     
    </div><!-- ./wrapper -->

      </body>
</html>
