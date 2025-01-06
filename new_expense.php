<?php
		include('models/config.php');
		
		$page_title	=	'New Expence';
		
		
		
		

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
        Add Expences
        </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Forms</a></li>
        <li class="active">Add New Expences</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- SELECT2 EXAMPLE -->
      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Expences</h3>

          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
          </div>
          
        </div>
        <!-- /.box-header -->
        <div class="box-body">
        
        
          <div class="row">
            <div class="col-md-12">
           
          
           
               <form method="post" action="" enctype="multipart/form-data">
               <?php echo (!empty($notification)?$notification:''); ?>
             
              
              <div class="form-group col-md-12">
                    <label for="info_source"><strong>Date:</strong> </label>
					<div class="input-group">
                    <input type="text" name="visit_date" id="datepicker" data-date-format="dd-mm-yyyy" class="form-control calendar" required size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
                    
               </div>
              
               
               <div class="form-group col-md-12">
              
                    <label for="std_name"><strong>Descriptions:</strong> </label>
	<textarea name="std_name" class="form-control" required size="55" placeholder="Write Here"></textarea>
               </div>
               
               <div class="form-group col-md-12">
                    <label for="std_address"><strong>Amount:</strong> </label>
					<input type="text" name="std_address" class="form-control" required size="55" placeholder="Email">
               </div>
               
                
               <div class="form-group col-md-6">
          <label for="note"style="margin-bottom:10px"><strong>Category:</strong> </label><br>
	
    				<div class="npack" style="margin-bottom:10px">
    				<label class="radio-inline">
                      <input type="radio" name="status" value="Category-1">Category 1
                    </label>
                    <label class="radio-inline">
                      <input type="radio" name="status" value="Category-2">Category 2
                    </label>
                    <label class="radio-inline">
                    <input type="radio" name="status" value="Category-3">Category 3
    				</label>
                   
    				</div>
               </div>
               
               <div class="form-group col-md-6">
          <label for="note"style="margin-bottom:10px"><strong>Upload Receipt:</strong> </label><br>
	
    				<input type="file">
                   
    				</div>
               </div>
               
                 <div class="col-md-6">
                    <div class="col-md-6">
                    <input type="submit" value="Save" class="btn btn-block btn-primary" name="addStudent">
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

  <!-- Control Sidebar -->
   
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

</body>
</html>
