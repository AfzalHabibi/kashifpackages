<?php
include('models/config.php');

$page_title = 'Purchase';

$orders = new payment();
$purchases = [];
$error_message = '';

try {
    $customer_id = isset($_GET['customer_id']) ? $_GET['customer_id'] : 0;
    $purchases = $orders->get_purchases($customer_id);

    if (empty($purchases)) {
        $error_message = "No purchases found for this customer.";
    }
} catch (Exception $e) {
    $error_message = "No purchases found for this customer."; // Gracefully handle error
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $page_title; ?></title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <?php $util->gits_head(); ?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

    <?php include('includes/messages.php') ?>
    <?php include('includes/header.php') ?>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Purchase
                <small>List of Purchases</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="active">Purchase</li>
            </ol>
        </section>

        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Purchase</h3>
                </div>
                <div class="box-body">
                    <?php
                    if (isset($_SESSION['msg'])) {
                        echo $util->notification($_SESSION['msg']);
                        unset($_SESSION['msg']);
                    }
                    if (isset($_SESSION['msgErr'])) {
                        echo $util->notification($_SESSION['msgErr'], "fail");
                        unset($_SESSION['msgErr']);
                    }
                    ?>
                    <div class="col-12">
                        <table class="table">
                            <tr bgcolor="#CCCCCC">
                                <th>PURCHASE ID</th>
                                <th>DATE</th>
                                <th>DESCRIPTION</th>
                                <th>QUANTITY</th>
                                <th>RATE / SIZE</th>
                                <th>GATEPASS NO</th>
                                <th>GROSS AMOUNT</th>
                                <th>CREDIT</th>
                                <th>BALANCE</th>
                                <th>ACTION</th>
                            </tr>
                            <?php if (!empty($purchases)) : ?>
                                <?php foreach ($purchases as $order) : ?>
                                    <tr>
                                        <td>#<?php echo $order->purchase_id; ?></td>
                                        <td><?php echo date('M j Y', strtotime($order->purchaseDdate)); ?></td>
                                        <td>
                                            <?php
                                            $single_users = new User();
                                            $single_users->user_id = $order->customer_id;
                                            $single_users->get_customer_Profile();
                                            ?>
                                            <strong><?php echo $single_users->get_user_meta($single_users->user_id, 'full_name', true); ?></strong><br>
                                            <?php echo $order->purchase_title; ?>: <?php echo $order->description; ?>
                                        </td>
                                        <td><?php echo $order->quantity; ?></td>
                                        <td><?php echo $order->price; ?> / <?php echo $order->size; ?></td>
                                        <td><?php echo $order->gate_pass; ?></td>
                                        <td><?php echo $order->gross_amount; ?></td>
                                        <td><?php echo $order->credit; ?></td>
                                        <td><?php echo $order->balance; ?></td>
                                        <td>
                                            <a href="purchase_details.php?purchase_id=<?php echo $order->purchase_id; ?>">Details</a> |
                                            <a href="update_purchase.php?purchase_id=<?php echo $order->purchase_id; ?>">Edit</a> |
                                            <a href="javascript:void(0);" onclick="confirm_delete('<?php echo $order->purchase_id; ?>')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="10" class="text-center"><?php echo $error_message; ?></td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include('includes/footer.php'); ?>
</div>

<script type="text/javascript">
    function confirm_delete(id) {
        var confirmDelete = confirm("Are you sure you want to delete?");
        if (confirmDelete) {
            location.href = "process/delete_purchase.php?action=delete&purchase_id=" + id;
        }
    }
</script>
</body>
</html>
