<?php
include('models/config.php');

$page_title = 'Order Details';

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
          <a href="print/challan.php?orderID=<?php echo $order->orderID; ?>" target="_blank" class="btn btn-default" style="float:right;"><i class="fa fa-print"></i> Print Chalan</a>
          <a href="print/bill.php?orderID=<?php echo $order->orderID; ?>" target="_blank" class="btn btn-primary" style="float:right;"><i class="fa fa-print"></i> Print Bill</a>
          <a href="print/tax_bill.php?orderID=<?php echo $order->orderID; ?>" target="_blank" class="btn btn-primary" style="float:right;"><i class="fa fa-print"></i> Print Tax Bill</a>
        </div>
        <div class="col-xs-12">
          <?php echo (!empty($notification) ? $notification : ''); ?>
          <div class="box-header">
            <h2 class="box-title">Order Id <?php echo $order->orderID; ?></h2>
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
                    <div class="row">
                            <div class="col-md-6"><strong>Order Id:</strong></div>
                            <div class="col-md-6"><?php echo $order->orderID; ?></div>
                        </div>
                    <div class="row">
                            <div class="col-md-6"><strong>Invoice Number:</strong></div>
                            <div class="col-md-6"><?php echo $order->invoiceNumber; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Name:</strong></div>
                            <div class="col-md-6"><?php echo $objUser->get_user_meta($order->customer_id, 'full_name'); ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Phone:</strong></div>
                            <div class="col-md-6"><?php echo $objUser->get_user_meta($order->customer_id, 'phone'); ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Address:</strong></div>
                            <div class="col-md-6"><?php echo $objUser->get_user_meta($order->customer_id, 'address'); ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Order Date:</strong></div>
                            <div class="col-md-6"><?php $sst = strtotime($order->date_order); echo date('Y-m-d', $sst); ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Delivery Date:</strong></div>
                            <div class="col-md-6"><?php $sst = strtotime($order->delivery_date); echo date('Y-m-d', $sst); ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Description:</strong></div>
                            <div class="col-md-6"><?php echo $order->description; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Quantity:</strong></div>
                            <div class="col-md-6"><?php echo $order->quantity; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Gate Pass Number:</strong></div>
                            <div class="col-md-6"><?php echo $order->gate_pass; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Purchase Order:</strong></div>
                            <div class="col-md-6"><?php echo $order->po; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Gross Amount:</strong></div>
                            <div class="col-md-6"><?php echo $order->gross_amount; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Credit:</strong></div>
                            <div class="col-md-6"><?php echo $order->credit; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><strong>Balance:</strong></div>
                            <div class="col-md-6"><?php echo $order->balance; ?></div>
                        </div>
                        <span class="clearfix"></span>
                        <div class="col-md-12">
                            <form method="post" action="<?php echo $util->conf['site_url']; ?>process/update_order.php" enctype="multipart/form-data">
                                <input type="hidden" name="order_id" value="<?php echo $order->orderID; ?>" />
                                <div class="form-group col-md-8">
                                    <label for="contact_start"><strong>Order Status:</strong> </label>
                                    <select name="orderstatus" class="form-control" required>
                                        <option value="">Please Select</option>
                                        <option value="new">Mature New Order</option>
                                        <option value="pending">Pending</option>
                                        <option value="delivered">Delivered</option>
                                        <option value="cancel">Cancel</option>
                                        <option value="complete">Complete</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="contact_start"><strong>&nbsp;</strong> </label>
                                    <input type="submit" value="Update" class="btn btn-block btn-primary" name="addStudent">
                                </div>
                            </form>
                        </div>
                        <span class="clearfix"></span>
                    </div>
                    <span class="clearfix"></span>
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
                                    <table class="table">
                                        <thead>
                                            <tr bgcolor="#CCCCCC">
                                                <th class="item sortable" colspan="2" data-sort="string-ins">Item</th>
                                                <th class="item_cost sortable" data-sort="float">Cost</th>
                                                <th class="quantity sortable" data-sort="int">Qty Unit</th>
                                                <th class="line_cost sortable" data-sort="float">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody id="order_refunds">
                                            <?php
                                            $order_total = 0;
                                            $order_quantity = 0;
                                            foreach ($order_items as $item) {
                                                $objP = new Product();
                                                $objP->productID = $item->productID;
                                                $objP->getProduct();
                                            ?>
                                                <tr>
                                                    <td class="item sortable" colspan="2" data-sort="string-ins"><?php echo $item->productID; ?> <?php echo $objP->productName; ?></td>
                                                    <td class="item_cost sortable" data-sort="float"><?php echo $item->unitPrice; ?></td>
                                                    <td class="quantity sortable" data-sort="int"><?php echo $item->quantity; ?>/<?php echo $item->unit; ?></td>
                                                    <td class="line_cost sortable" data-sort="float"><?php echo $item->quantity * $item->unitPrice;
                                                                                                            $order_total += $item->quantity * $item->unitPrice;
                                                                                                            $order_quantity += $item->quantity;
                                                                                                            ?></td>
                                                </tr>
                                            <?php } ?>
                                            <tr>
                                                <td class="item sortable" colspan="2" data-sort="string-ins"><strong>Order Total:</strong></td>
                                                <td class="item_cost sortable" data-sort="float">&nbsp;</td>
                                                <td class="quantity sortable" data-sort="int"><strong><?php echo $order_quantity; ?></strong></td>
                                                <td class="line_cost sortable" data-sort="float"><strong><?php echo $order_total; ?></strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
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