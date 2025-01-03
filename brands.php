  <?php
  include('models/config.php');

  $page_title = 'Brands';

  if (isset($_GET['brandID']) && $_GET['action'] === 'delete') {
    try {
        $brand = new Brand();
        $brand->delete_brand($_GET['brandID']);  // This will also delete the image
        $message = 'Brand has been deleted successfully.';
        $notification = $util->notification($message);
    } catch (Exception $ex) {
        $message = $ex->getMessage();
        $notification = $util->notification($message, "error");
    }
  }

  $title = isset($_GET['title']) ? $_GET['title'] : '';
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
  <script type="text/javascript">
      function confirm_delete(id) {
          if (confirm("Are you sure to delete this Brand?")) {
              location.href = "brands.php?action=delete&brandID=" + id;
          } else {
              return false;
          }
      }
    </script>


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
          Brands
          <small>List of Brands</small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>

          <li class="active">Brands</li>
        </ol>
      </section>

      <!-- Main content -->
      <section class="content">

        <!-- Default box -->
        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">Brands</h3>

            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip"
                title="Collapse">
                <i class="fa fa-minus"></i></button>
            </div>
          </div>
          <div class="box-body">
            <form method="get" action="">
                <div class="form-group col-md-4">

                    <input type="text" name="title" placeholder="Search Brand" value="<?php echo htmlspecialchars($title); ?>" class="form-control"/>
                </div>
                <div class="col-md-2">
                    <input type="submit" value="Search" class="btn btn-primary mt-4">
                </div>
            </form>
              <div class="col-md-2" style="float: inline-end;">
                <a href="add_brand.php" class="btn btn-block btn-primary">Add Brand</a>
              </div>
              <span class="clearfix"></span>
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
                 echo("<div>$errors</div>");
                 unset($_SESSION['errors']);
            }
            ?>
            <?php echo (!empty($notification) ? $notification : ''); ?>
            <span class="clear clearfix"></span>

            <?php
            try {
                $brands = Brand::getBrands(['title' => $title]);

                if (empty($brands)) {
                    // Show message if no Brands found
                    echo "<div class='text-center' style='padding:3rem 0; font-size:2.5rem;'><strong>Brands Not Found!!!</strong></div>";
                } else {
                    // Show table only if there are Brands
                    ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Brand ID</th>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($brands as $b) {
                                echo "
                                <tr>
                                    <td>{$b->brandID}</td>
                                    <td>{$b->brandName}</td>

                                    <td>
                                        <a href='javascript:;' onclick=\"showAjaxModal('modals/edit_brand.php?brandID={$b->brandID}');\">Edit <i class='entypo-user'></i></a> |
                                        <a href='javascript:;' onclick=\"confirm_delete({$b->brandID});\">Delete <i class='fa fa-fw fa-trash'></i></a>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php
                }
            } catch (Exception $ex) {
                echo "<div class='text-center text-danger'>Error: {$ex->getMessage()}</div>";
            }
            ?>
        </div>
          <!-- /.box -->

      </section>
      <!-- /.content -->
    </div>


    <!-- /.content-wrapper -->
    <?php include('includes/footer.php'); ?>


    <?php include('includes/modal.php'); ?>

    <!-- Control Sidebar -->

    <!-- /.control-sidebar -->
    <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
    <div class="control-sidebar-bg"></div>
  </div>
  <!-- ./wrapper -->

</body>

</html>

