<?php
include('models/config.php');


$page_title  =  'New Order';

if (isset($_GET['customer_id'])) {
  $customer_id = $_GET['customer_id'];
} else {
  $customer_id  = 0;
}



$users          =      $objUser->get_users(3);
// print_r($users);
// die($users);
$orders         =     new Order();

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

  <script>
    removeRow = function(el) {
      $(el).parents("tr").remove()
    }
    $(document).ready(function() {
      update_order();
    });

    function update_sale(product_id) {
      var plain_id = product_id;

      var product_id = 'tr_' + product_id;

      var quantity = $('#' + product_id + ' .quantity').val();

      var price = $('#' + product_id + ' .price').val();
      var subtotal = quantity * price;
      console.log(price);
      console.log(subtotal);
      var fll = parseFloat(subtotal);
      $('#' + product_id + ' .subtotal').val(fll);



      update_order();


    }

    function update_order() {
      var gross_amount = 0;
      $('.subtotal').each(function() {
        gross_amount += parseFloat(this.value);
      });
      $('#gross_amount').val(gross_amount);
      //alert(quantity_total);  


      var quantity_total = 0;
      $('.quantity').each(function() {
        quantity_total += parseFloat(this.value);
      });
      $('#quantity').val(quantity_total);
      //alert(quantity_total);  



    }

    function update_balance() {

      var credit = $('#credit').val();

      var gross_amount = $('#gross_amount').val();
      var total = gross_amount - credit;

      $('#balance').val(total);

    }
  </script>
  <script type="text/javascript">
    function get_order_product(productID) {


      $.ajax({

        cache: false,
        type: 'POST',
        url: "<?php echo $util->conf['site_url']; ?>/process/get_order_product.php",
        data: 'productID=' + productID,
        beforeSend: function() {
          $('#adding').show(500);
          $('th.sss').html('<h2>Adding</h2>');
        },
        success: function(html) {
          $('#adding').hide(500);

          var $tableBody = $('#product_table').find("tbody"),
            $trLast = $tableBody.find("tr#adding"),
            $trNew = $trLast.clone();

          $trLast.after(html);
          $('#subjects').html(html);
        }
      });



    };
    document.addEventListener('DOMContentLoaded', function() {
        const invoiceCheckbox = document.getElementById('invoiceCheckbox');
        const invoiceText = document.getElementById('invoiceText');

        // Toggle label text and value on checkbox change
        invoiceCheckbox.addEventListener('change', function() {
            if (this.checked) {
                invoiceText.textContent = 'Yes';
                this.value = '1'; // Set value to 1 when checked
            } else {
                invoiceText.textContent = 'No';
                this.value = '0'; // Set value to 0 when unchecked
            }
        });
    });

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

            </div>
          </div>
          <div class="box-body">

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

              print_r($errors);
              //    echo("<div>$errors</div>");
              //    unset($_SESSION['errors']);
            }
            ?>
            <?php echo (!empty($notification) ? $notification : ''); ?>
            <span class="clear clearfix"></span>



            <div class="col-12">
              <style type="text/css">
                .p_desc {
                  display: none;
                }
              </style>


              <form method="post" action="process/processCart.php" id="create_cart">

                <div class="form-group col-md-3">

                  <label for="std_name"><strong>Customer:</strong> </label>
                  <select name="customer_id" required class="form-control  <?php if ($customer_id == 0) {
                                                                              echo " select2";
                                                                            } else {
                                                                              echo " ";
                                                                            } ?> " <?php if ($customer_id == 0) {
                                                                                      echo " ";
                                                                                    } else {
                                                                                      echo " readonly";
                                                                                      $selected2 = ' disabled';
                                                                                    } ?>>
                    <option value="">Select Customer </option>
                    <?php foreach ($users  as $single_users) {

                      if ($customer_id == $single_users->user_id) {
                        $selected = 'selected';
                        $selected2 = '';
                      } else {
                        $selected = '';

                        if ($customer_id == 0) {
                          $selected2 = '';
                        } else {
                          $selected2 = ' disabled';
                        }
                      }
                    ?>

                      <option <?php echo $selected . $selected2; ?> value="<?php echo $single_users->user_id; ?>"><?php echo $single_users->get_user_meta($single_users->user_id, 'full_name'); ?> </option>

                    <?php } ?>
                  </select>

                </div>



                <div class="form-group col-md-2">
                  <label for="contact_start"><strong>Gate Pass:</strong> </label>

                  <input type="text" name="gate_pass" class="form-control" size="55" placeholder="Gate Pass">
                  <input type="hidden" name="user_id" class="form-control" value="<?php echo $objUser->user_id; ?>" required size="55">
                </div>

                <div class="form-group col-md-2">
                  <label for="contact_start"><strong>Purchase Order:</strong> </label>

                  <input type="text" name="po" class="form-control" size="55" placeholder="Purchase Order">

                </div>

                <div class="form-group col-md-4">
                  <label for="info_source"><strong>Delivery Date:</strong> </label>
                  <div class="input-group">
                    <input type="text" name="delivery_date" data-date-format="yyyy-mm-dd" class="form-control datepicker" required size="55" value="<?php echo date('Y-m-d'); ?>" />

                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>

                </div>


                <div class="form-group col-md-4">
                  <label for="info_source"><strong>Order Date:</strong> </label>
                  <div class="input-group">
                    <input type="text" name="date_order" data-date-format="yyyy-mm-dd" class="form-control datepicker" required size="55" value="<?php echo date('Y-m-d'); ?>" />

                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>

                </div>

                <div class="form-group col-md-2">
                  <label for="contact_start"><strong>Invoice Number:</strong> </label>
                  <span class="clearfix"></span>
                  <label id="invoiceLabel">
                    <input type="checkbox" name="invoice" value="1" id="invoiceCheckbox">
                    <span id="invoiceText">No</span>
                    <input type="hidden" name="invoice" value="0">
                  </label>
                </div>
                <div class="form-group col-md-4">
                  <label for="info_source"><strong>Invoice Number Issued:</strong> </label>
                  <div class="input-group">
                    <input type="text" name="invoiceNumber" readonly class="form-control" required size="55" value="<?php echo $orders->get_order_invoice_number(); ?>" />
                  </div>
                </div>
                <div class="form-group col-md-12">
                  <label for="std_address"><strong>Description:</strong> </label>
                  <textarea type="text" name="description" class="form-control" size="55" placeholder="Description"></textarea>
                </div>


                <span class="clearfix"></span>
                <hr>


                <div class="col-md-12 form-inline">

                  <label><strong>Add Items:</strong> </label>
                  <select class="form-control select2" onChange="get_order_product(this.value)" required>
                    <option value='0'>
                      Select item</option>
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
                        echo ("
<option value='$p->productID'> 
                    	$p->productName</option>
						"); ?>

                      <?php  } ?>
                  </select>
                </div>
                <span class="clearfix"></span>
                <br>



                <input type="hidden" name="action" value="addToCart" />
                <table class="table" id="product_table">
                  <tr bgcolor="#CCCCCC">
                    <th>Product Id</th>

                    <th> Name </th>
                    <th>Quantity</th>
                    <th>Issue</th>
                    <th>Unit</th>
                    <th>Price <?php echo $util->conf['currency_symbol']; ?></th>
                    <th>Sub Total <?php echo $util->conf['currency_symbol']; ?></th>

                    <th>Action </th>

                  </tr>

                  <tr bgcolor="#CCCCCC" id="adding">
                    <th colspan="8" class="sss"></th>



                  </tr>




                  <tr bgcolor="#CCCCCC">
                    <th>Product Id</th>

                    <th> Name </th>
                    <th>Quantity</th>
                    <th width="14%">
                      <div class="form-group">

                        <input type="number" min="1" step="1" required name="total_quantity" id="quantity" class="form-control" size="55" placeholder="Quantity">
                      </div>
                    </th>
                    <th width="14%">Unit </th>
                    <th width="14%">Total <?php echo $util->conf['currency_symbol']; ?></th>
                    <th width="14%">
                      <div class="form-group ">


                        <input type="text" name="gross_amount" readonly id="gross_amount" class="form-control" size="55" placeholder="Total">
                      </div>
                    </th>

                    <th>Action</th>

                  </tr>
                </table>




                <span class="clearfix"></span>
              <?php
                      echo '</div>
        </div>
        <!-- /.box-body -->
        <div class="box-footer"> <span class="clear clearfix"></span>	
                 
                    <button type="submit" class="btn btn-primary">Submit</button>
                  
				</form>';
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