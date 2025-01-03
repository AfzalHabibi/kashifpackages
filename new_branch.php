<?php
include('models/config.php');

$page_title  =  'New Branch';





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
          Add Branch
        </h1>
        <ol class="breadcrumb">
          <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="branches.php">Branches</a></li>
          <li class="active">Add Branch</li>
        </ol>
      </section>

      <!-- Main content -->
      <section class="content">

        <!-- SELECT2 EXAMPLE -->
        <div class="box box-default">
          <div class="box-header with-border">
            <h3 class="box-title">Add Branch</h3>

            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>

          </div>
          <!-- /.box-header -->
          <div class="box-body">


            <div class="row">
              <div class="col-md-12">



                <form method="post" action="process/add_branch.php" enctype="multipart/form-data">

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
                  <?php echo (!empty($notification) ? $notification : ''); ?>
                  <div class="col-md-12"><br /></div>

                  <div class="form-group col-md-6">

                    <label for="std_name"><strong>Branch Name:</strong> </label>
                    <input type="text" name="branch_name" class="form-control" size="55" placeholder="Branch Name">
                  </div>




                  <div class="form-group col-md-6">
                    <label for="note"><strong>Phone No.:</strong> </label>
                    <input type="text" name="branch_phone" class="form-control" size="55" placeholder="Mobile No.">
                  </div>



                  <div class="form-group col-md-6">
                    <label for="note"><strong>Branch Owner:</strong> </label>
                    <input type="tel" name="branch_owner" class="form-control" size="55" placeholder="Location">
                  </div>










                  <div class="form-group col-md-6">
                    <label for="info_source"><strong>Branch Address :</strong> </label>
                    <textarea name="branch_address" class="form-control"></textarea>

                  </div>




                  <span class="clear clearfix"></span>
                  <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
                </form>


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
     
    <!-- /.control-sidebar -->
    <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
    <div class="control-sidebar-bg"></div>
  </div>
  <!-- ./wrapper -->

</body>

</html>