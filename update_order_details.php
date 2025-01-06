<?php
include('models/config.php');

$page_title = 'Quotation Details';

$users = $objUser->get_users(3);
$purchase = new payment();
$orders = new Order();

$order = $orders->get_order($get['orderID']);
$purchase_payments = $purchase->get_order_payments($get['orderID']);
$categories = $purchase->get_categories(0);

try {
    $order_items = $orders->get_order_items($get['orderID']);
} catch (Exception $e) {
    $order_items = []; // Set to an empty array to avoid further errors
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
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
  <script>
    removeRow = function(el) {
      $(el).parents("tr").remove();
    }
    $(document).ready(function() {
      update_order();
    });

    function update_sale(product_id) {
      var plain_id = product_id;
      var product_id = 'tr_' + product_id;
      var quantity = $('#' + product_id + ' .quantity_p').val();
      var price = $('#' + product_id + ' .price').val();
      var subtotal = quantity * price;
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

      var quantity_total = 0;
      $('.quantity_p').each(function() {
        quantity_total += parseFloat(this.value);
      });
      $('#quantity').val(quantity_total);
    }

    function update_balance() {
      var credit = $('#credit').val();
      var gross_amount = $('#gross_amount').val();
      var total = gross_amount - credit;
      $('#balance').val(total);
    }
  </script>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
  <?php include('includes/messages.php')?>
  <?php include('includes/header.php')?>
  <div class="content-wrapper">
    <section class="content">
      <div class="row">
        <div class="col-md-12">
          <?php
          if (isset($_SESSION['msg'])) {
              echo $util->notification($_SESSION['msg']);
              unset($_SESSION['msg']);
          }
          if (isset($_SESSION['msgErr'])) {
              echo $util->notification($_SESSION['msgErr'], "fail");
              unset($_SESSION['msgErr']);
          }
          if (isset($_SESSION['errors'])) {
              print_r($_SESSION['errors']);
          }
          ?>
          <?php echo (!empty($notification) ? $notification : ''); ?>
        </div>
        <div class="col-xs-12">
          <a href="print/quotation.php?orderID=<?php echo $order->orderID; ?>" target="_blank" class="btn btn-primary" style="float:right;"><i class="fa fa-print"></i> Print</a>
        </div>
        <div class="col-xs-12">
          <div class="box-header">
            <h2 class="box-title">Quotation Id <?php echo $order->orderID; ?></h2>
            <h3 class="box-title">
              <small>
                <?php
                $status = $order->orderSstatus;
                if ($status == 'complete') { ?>
                  <span class="label label-success">Completed </span>
                <?php } elseif ($status == 'new') { ?>
                  <span class="label label-success">New</span>
                <?php } elseif ($status == 'cancel') { ?>
                  <span class="label label-danger">Cancel</span>
                <?php } elseif ($status == 'pending') { ?>
                  <span class="label label-danger">Pending</span>
                <?php } elseif ($status == 'quotation') { ?>
                  <span class="label label-danger">Quotation</span>
                <?php } elseif ($status == 'delivered') { ?>
                  <span class="label label-warning">Delivered</span>
                <?php } ?>
              </small>
            </h3>
          </div>
          <div class="box box-primary box-solid" style="margin-bottom: 0;">
            <div class="box-header with-border">
              <div class="col-md-12">
                <h3 class="box-title"><i class="fa fa-fw fa-user"></i> <?php echo $objUser->get_user_meta($order->customer_id, 'full_name'); ?> | Customer</h3>
              </div>
            </div>
            <div class="box-body" style="display: block;">
              <div class="box-body table-responsive no-padding">
                <div class="box-body">
                  <div class="col-md-12">
                    <div class="col-md-6"><strong>Name:</strong></div>
                    <div class="col-md-6"><?php echo $objUser->get_user_meta($order->customer_id, 'full_name'); ?></div>
                    <div class="col-md-6"><strong>Phone:</strong></div>
                    <div class="col-md-6"><?php echo $objUser->get_user_meta($order->customer_id, 'phone'); ?></div>
                    <div class="col-md-6"><strong>Address:</strong></div>
                    <div class="col-md-6"><?php echo $objUser->get_user_meta($order->customer_id, 'address'); ?></div>
                    <div class="col-md-6"><strong>Order Date:</strong></div>
                    <div class="col-md-6"><?php $sst = strtotime($order->orderDdate); echo date('Y-m-d', $sst); ?></div>
                    <div class="col-md-6"><strong>Description:</strong></div>
                    <div class="col-md-6"><?php echo $order->description; ?></div>
                    <span class="clearfix"></span>
                  </div>
                  <span class="clearfix"></span><br>
                  <div class="box box-primary box-solid" style="margin-bottom: 0;">
                    <div class="box-header with-border">
                      <div class="col-md-12">
                        <h3 class="box-title"><i class="fa fa-fw fa-user"></i> Order Products</h3>
                      </div>
                    </div>
                    <div class="box-body" style="display: block;">
                      <div class="box-body table-responsive no-padding">
                        <?php if (empty($order_items)) : ?>
                          <div class="alert alert-warning">Orders Item(s) Not Found</div>
                        <?php else : ?>
                          <form method="post" action="process/update_complete_order.php" id="create_cart">
                            <input type="hidden" name="action" value="addToCart" />
                            <input type="hidden" name="order_id" value="<?php echo $get['orderID']; ?>" />
                            <div class="col-12">
                              <table class="table">
                                <tr bgcolor="#CCCCCC">
                                  <th>Product Id</th>
                                  <th>Name</th>
                                  <th>Quantity</th>
                                  <th>Issue</th>
                                  <th>Unit</th>
                                  <th>Price <?php echo $util->conf['currency_symbol']; ?></th>
                                  <th>Sub Total <?php echo $util->conf['currency_symbol']; ?></th>
                                  <th>Action</th>
                                </tr>
                                <?php
                                foreach ($order_items as $item) {
                                  $p = new Product();
                                  $p->productID = $item->productID;
                                  $p->getProduct();
                                  $ttttt = $p->quantity + $item->quantity;
                                  echo ("
                                    <tr id='tr_$p->productID'>
                                      <td>$p->productID <input type='hidden' name='productID[]' value='$p->productID' /></td>
                                      <td><div class='product-title'>$p->productName</div></td>
                                      <td><div class='view-count'>$p->quantity</div></td>
                                      <td><input type='number' onchange='update_sale($p->productID)' name='quantity[]' class='quantity_p' value='$item->quantity' /></td>
                                      <td><input type='number' name='unit[]' class='unit' value='$item->unit' /></td>
                                      <td><div class='product-price'><input type='number' min='$p->saleprice' value='$item->unitPrice' name='price[]' onchange='update_sale($p->productID)' class='price' step='any' /></div></td>
                                      <td><div class='product-price_subtotal'><input type='number' readonly step='any' value='0' class='subtotal' /></div></td>
                                      <td>
                                        <script>
                                          $(document).ready(function() {
                                            update_sale('$p->productID');
                                          });
                                        </script>
                                      </td>
                                    </tr>
                                  ");
                                }
                                ?>
                                <tr bgcolor="#CCCCCC">
                                  <th>Product Id</th>
                                  <th>Name</th>
                                  <th>Quantity</th>
                                  <th width="14%">
                                    <div class="form-group">
                                      <input type="text" name="total_quantity" id="quantity" class="form-control" size="55" placeholder="Quantity">
                                    </div>
                                  </th>
                                  <th width="14%">Unit</th>
                                  <th width="14%">Total <?php echo $util->conf['currency_symbol']; ?></th>
                                  <th width="14%">
                                    <div class="form-group">
                                      <input type="text" name="gross_amount" readonly id="gross_amount" class="form-control" size="55" placeholder="Total">
                                    </div>
                                  </th>
                                  <th>Action</th>
                                </tr>
                              </table>
                              <div class="form-group col-md-3">
                                <label for="std_name"><strong>Customer:</strong> </label>
                                <select name="customer_id" class="form-control select2">
                                  <option value="">Select Customer</option>
                                  <?php foreach ($users as $single_users) { ?>
                                    <option <?php if ($single_users->user_id == $order->customer_id) {
                                              echo 'selected';
                                            } ?> value="<?php echo $single_users->user_id; ?>"><?php echo $single_users->get_user_meta($single_users->user_id, 'full_name'); ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                              <div class="form-group col-md-3">
                                <label for="contact_start"><strong>Gate Pass:</strong> </label>
                                <input type="text" name="gate_pass" value="<?php echo $order->gate_pass; ?>" class="form-control" size="55" placeholder="Gate Pass">
                                <input type="hidden" name="user_id" class="form-control" value="<?php echo $objUser->user_id; ?>" required size="55">
                              </div>
                              <div class="form-group col-md-3">
                                <label for="contact_start"><strong>Purchase Order:</strong> </label>
                                <input type="text" name="po" value="<?php echo $order->po; ?>" class="form-control" size="55" placeholder="Purchase Order">
                              </div>
                              <div class="form-group col-md-3">
                                <label for="info_source"><strong>Delivery Date:</strong> </label>
                                <div class="input-group">
                                  <input type="text" name="delivery_date" value="<?php echo $order->delivery_date; ?>" data-date-format="dd-mm-yyyy" class="form-control datepicker" required size="55" />
                                  <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                  </span>
                                </div>
                              </div>
                              <span class="clearfix"></span>
                              <div class="form-group col-md-3">
                                <label for="info_source"><strong>Order Date:</strong> </label>
                                <div class="input-group">
                                  <input type="text" name="date_order" data-date-format="dd-mm-yyyy" class="form-control datepicker" value="<?php echo $order->date_order; ?>" required size="55" />
                                  <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                  </span>
                                </div>
                              </div>
                              <div class="form-group col-md-12">
                                <label for="std_address"><strong>Description:</strong> </label>
                                <textarea type="text" name="description" class="form-control" size="55" placeholder="Description"><?php echo $order->description; ?></textarea>
                              </div>
                              <span class="clearfix"></span>
                              <div class="box-footer">
                                <span class="clear clearfix"></span>
                                <button type="submit" class="btn btn-primary">Submit</button>
                              </div>
                            </div>
                          </form>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <?php include('includes/footer.php'); ?>
  <?php include('includes/modal.php'); ?>
</div>
</body>
</html>