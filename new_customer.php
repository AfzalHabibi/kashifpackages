<?php
include('models/config.php');

$page_title  = ($get["type"]==0) ?  "Add Staff":"Add Customer";
if (isset($_SESSION['objcustomer'])) {
  $objcustomer = unserialize($_SESSION['objcustomer']);
} else {
  $objcustomer = new User();
}
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $page_title; ?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <?php $util->gits_head(); ?>

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php include('includes/messages.php') ?>
    <!-- Left side column. contains the logo and sidebar -->

    <?php include('includes/header.php') ?>
    <!-- Content Wrapper. Contains page content -->


    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          <?php echo($get["type"]==0) ?  "Add Staff":"Add Customer" ?>
        </h1>
        <ol class="breadcrumb">
          <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="customers.php"><?php echo($get["type"]==0) ?  "Staff":"Customers" ?>Customers</a></li>
          <li class="active">Add New  <?php echo($get["type"]==0) ?  "Staff":"Customer" ?></li>
        </ol>
      </section>

      <!-- Main content -->
      <section class="content">

        <!-- SELECT2 EXAMPLE -->
        <div class="box box-default">
          <div class="box-header with-border">
            <h3 class="box-title">Add New <?php echo($get["type"]==0) ?  "Staff":"Customer" ?></h3>

            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>

          </div>
          <!-- /.box-header -->
          <div class="box-body">


            <div class="row">
              <div class="col-md-12">


             
                <form method="post" action="process/add_customer.php?type=<?php echo $get['type']?>" enctype="multipart/form-data">

                  <?php


                  if (isset($_SESSION['msg'])) {
                    $msg = $_SESSION['msg'];
                    echo $util->notification($msg);
                    unset($_SESSION['msg']);
                  }
                  if (isset($_SESSION['msgErr'])) {
                    $msgErr = $_SESSION['msgErr'];
                    echo $util->notification($msgErr, "fail");
                    unset($_SESSION['msgErr']);
                  }
                  if (isset($_SESSION['errors'])) {
                    $errors = $_SESSION['errors'];

                    //    echo("<div>$errors</div>");
                    //    unset($_SESSION['errors']);
                  }
                  ?>
                  <?php echo (!empty($notification) ? $notification : ''); 
                  if($get["type"]==4 || $get["type"]==3){ ?>


                  <div class="form-group col-md-6">
                    <label for="std_address"><strong>Email:</strong> </label>
                    <input type="text" name="email" class="form-control" size="55" value="<?php echo ($objcustomer->email); ?>" placeholder="Email">
                    <?php
                    if (isset($errors['email'])) {
                      echo $util->notification($errors['email'], "fail");
                    }
                    ?>
                  </div>


                  <div class="form-group col-md-6">
                    <label for="note"><strong>Full Name:</strong> </label>
                    <input type="text" name="full_name" class="form-control" size="55" placeholder="Full Name">
                  </div>

                  <div class="form-group col-md-6">
                    <label for="note"><strong>Mobile No.:</strong> </label>
                    <input type="text" name="phone" class="form-control" size="55" placeholder="Mobile No.">
                    <input type="hidden" name="role" class="form-control" value="<?php echo $get['type']; ?>">
                  </div>

                  <div class="form-group col-md-6">
                    <label for="note"><strong>G.S.T:</strong> </label>
                    <input type="text" name="gst" class="form-control" size="55" placeholder="G.S.T">
                  </div>

                  <div class="form-group col-md-6">
                    <label for="note"><strong>N.T.N:</strong> </label>
                    <input type="text" name="ntn" class="form-control" size="55" placeholder="N.T.N">
                  </div>


                  <div class="form-group col-md-6">
                    <label for="note"><strong>Address:</strong> </label>
                    <textarea name="address" class="form-control"></textarea>
                  </div>
                  <span class="clear clearfix"></span>
                  <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
                </form>
                <?php } ?>  

                <?php if($get["type"]==0){ ?>
                  <div class="form-group col-md-6">
                    <label for="userName"><strong>User Name:</strong> </label>
                    <input type="text" id="userName" name="userName" class="form-control" size="55" placeholder="User Name">
                    <?php
                    if (isset($errors['userName'])) {
                      echo $util->notification($errors['userName'], "fail");
                    }
                    ?>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="full_name"><strong>Full Name:</strong> </label>
                    <input type="text" name="full_name" id="full_name" class="form-control" size="55" placeholder="Full Name">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="email"><strong>Email:</strong> </label>
                    <input type="text" name="email" id="email" class="form-control" size="55" value="<?php echo ($objcustomer->email); ?>" placeholder="Email">
                    <?php
                    if (isset($errors['email'])) {
                      echo $util->notification($errors['email'], "fail");
                    }
                    ?>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="password"><strong>Password:</strong> </label>
                    <input type="password" name="password" id="password" class="form-control" size="55" placeholder="Password">
                    <?php
                    if (isset($errors['password'])) {
                      echo $util->notification($errors['password'], "fail");
                    }
                    ?>
                  </div>
                  <span class="clear clearfix"></span>
                  <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
                </form>
                <?php }?>      
              </div>
            </div>

          </div>
          <!-- /.row -->
        </div>
        <!-- /.box-body -->

    </div>


    <!-- /.content-wrapper -->
    <?php include('includes/footer.php'); ?>

    <!-- Control Sidebar -->
    <div class="control-sidebar-bg"></div>
  </div>
  <!-- ./wrapper -->

</body>

</html>