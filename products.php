<?php
include('models/config.php');


$page_title = 'Products';



if (isset($get['productID']) and $get['action'] == 'delete') {

  try {

    $productss = new Product();

    $products = $productss->delete_product($get['productID']);
    $message = 'Product Deleted';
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

      var m = confirm("Are You Sure To Delete");



      if (m) {

        location.href = "products.php?action=delete&productID=" + id;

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
          Products
          <small>List of Products</small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>

          <li class="active">Products</li>
        </ol>
      </section>

      <!-- Main content -->
      <section class="content">

        <!-- Default box -->
        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">Products</h3>

            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip"
                title="Collapse">
                <i class="fa fa-minus"></i></button>
            </div>
          </div>
          <div class="box-body">
            <form method="get" action="" enctype="multipart/form-data">

              <input type="hidden" name="search" value="yes" />

              <div class="form-group col-md-4">
                <label for="info_source"><strong>Product Name:</strong> </label>
                <div class="input-group">
                  <input type="text" name="title" value="<?php echo $title; ?>" class="form-control" size="55" />

                </div>

              </div>




              <div class="col-md-2 ">
                <label for="contact_start"><strong>&nbsp;</strong> </label>
                <input type="submit" value="Search" class="btn btn-block btn-primary">
              </div>
              <div class="col-md-2" style="float: inline-end;">
                <label for="contact_start"><strong>&nbsp;</strong> </label>
                <a href="add_products.php" class="btn btn-block btn-primary">Add Product</a>
              </div>
            </form>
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
              //    echo("<div>$errors</div>");
              //    unset($_SESSION['errors']);
            }
            ?>
            <?php echo (!empty($notification) ? $notification : ''); ?>
            <span class="clear clearfix"></span>



            <div class="col-12">
              <table class="table">
                <tr bgcolor="#CCCCCC">
                  <th>Product Id</th>

                  <th> Name </th>
                  <th>Quantity</th>
                  <th>Price</th>
                  <th>Action </th>

                </tr>

                <?php
                try {
                  $start = isset($_GET['start']) ? $_GET['start'] : 0;
                  $count = isset($_GET['count']) ? $_GET['count'] : $util->conf['records_per_page'];
                  $type = isset($_GET['type']) ? $_GET['type'] : "all";
                  $brandID = isset($_GET['brandID']) ? $_GET['brandID'] : 0;

                  $search = isset($_GET['search']) ? $_GET['search'] : 'No';
                  $title = isset($_GET['title']) ? $_GET['title'] : '';
                  $config = array();
                  $config['search'] = $search;
                  $config['title'] = $title;
                  $config['type'] = $type;
                  $config['brandID'] = $brandID;
                  $products = Product::getProducts($start, $count, $config);
                  foreach ($products as $p) {
                    echo ("
          <tr > 
              <td>$p->productID</td>
						
              <td>
              <div class='product-title'>$p->productName</div></td>
                                  <td>
              <div class='view-count'>$p->quantity </div></td>
                                  <td>
              <div class='product-price'>" . $util->conf['currency_symbol'] . " $p->unitPrice</div></td>
                        <td>"); ?>
                    <a href="#"
                      onclick="showAjaxModal('<?php $util->conf['site_url']; ?>modals/edit_product.php?productID=<?php echo $p->productID; ?>');">
                      <i class="entypo-user"></i>
                      Edit
                    </a> |
                        <a  onclick="confirm_delete('<?php echo $p->productID; ?>')" href="javascript:;" title="Delete"><i class="fa fa-fw fa-trash"></i>
                                                   Delete</a>
                    <?php echo "</td></tr>";
                  }
                  echo '</table> </div>
                </div>
                <!-- /.box-body -->
                <div class="box-footer">';
                  $pages = Product::pagination($util->conf['records_per_page'], $brandID);

                  echo ("<div style='clear:both;'>");
                  foreach ($pages as $pNo => $start) {
                    echo ("<a href='" . $util->conf['site_url'] . "products.php?start=$start&type=$type&brandID=$brandID'>$pNo</a> - ");
                  }
                  echo ("</div>");
                } catch (Exception $ex) {
                  echo ($ex->getMessage());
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