<?php
include('../models/config.php');

// Check if customer_id is provided in the GET request
if (!isset($get['customer_id']) || empty($get['customer_id'])) {
    $_SESSION['msgErr'] = "Customer ID is missing.";
    header("Location: ../customers.php");
    exit();
}

// Create a new User object and fetch the customer details
$single_user = new User();
try {
    // Fetch the user details
    $single_user->user_id = $get['customer_id'];
    $single_user->getProfile(); // Fetch basic user details (email, active status, etc.)
} catch (Exception $ex) {
    $_SESSION['msgErr'] = $ex->getMessage();
    header("Location: ../customers.php");
    exit();
}

// Fetch user meta data (full_name, phone, address, etc.)
$full_name = $single_user->get_user_meta($get['customer_id'], 'full_name');
$phone = $single_user->get_user_meta($get['customer_id'], 'phone');
$address = $single_user->get_user_meta($get['customer_id'], 'address');
$gst = $single_user->get_user_meta($get['customer_id'], 'gst');
$ntn = $single_user->get_user_meta($get['customer_id'], 'ntn');
?>

<div class="row">
    <div class="col-md-12">
        <form method="post" action="process/update_customer.php" enctype="multipart/form-data">
            <?php
            // Display success or error messages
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
                foreach ($errors as $error) {
                    echo $util->notification($error, "fail");
                }
                unset($_SESSION['errors']);
            }
            ?>

            <?php if ($get['type'] == 0) { ?>
                <!-- Form for Staff (type=0) -->
                <div class="form-group col-md-6">
                    <label for="userName"><strong>User Name:</strong> </label>
                    <input type="text" id="userName" name="userName" class="form-control" size="12" value="<?php echo htmlspecialchars($single_user->userName); ?>" placeholder="User Name">
                </div>

                <div class="form-group col-md-6">
                    <label for="email"><strong>Email:</strong> </label>
                    <input type="email" id="email" name="email" class="form-control" size="55" value="<?php echo htmlspecialchars($single_user->email); ?>" placeholder="Email">
                </div>

                <!-- Password Update Form -->
                <div class="form-group col-md-6">
                    <label for="old_password"><strong>Old Password:</strong> </label>
                    <input type="password" id="old_password" name="old_password" class="form-control" placeholder="Enter Old Password" >
                </div>

                <div class="form-group col-md-6">
                    <label for="new_password"><strong>New Password:</strong> </label>
                    <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Enter New Password" >
                </div>

                <div class="form-group col-md-6">
                    <label for="confirm_new_password"><strong>Confirm New Password:</strong> </label>
                    <input type="password" id="confirm_new_password" name="confirm_new_password" class="form-control" placeholder="Confirm New Password" >
                </div>
            <?php } else { ?>
                <!-- Form for Customers (type=3 or type=4) -->
                <div class="form-group col-md-6">
                    <label for="full_name"><strong>Full Name:</strong> </label>
                    <input type="text" name="full_name" class="form-control" size="55" value="<?php echo htmlspecialchars($full_name); ?>">
                </div>

                <div class="form-group col-md-6">
                    <label for="email"><strong>Email:</strong> </label>
                    <input type="email" id="email" name="email" class="form-control" size="55" value="<?php echo htmlspecialchars($single_user->email); ?>">
                </div>

                <div class="form-group col-md-6">
                    <label for="phone"><strong>Mobile No.:</strong> </label>
                    <input type="text" id="phone" name="phone" class="form-control" size="55" value="<?php echo htmlspecialchars($phone); ?>">
                </div>

                <div class="form-group col-md-6">
                    <label for="gst"><strong>G.S.T:</strong> </label>
                    <input type="text" id="gst" name="gst" class="form-control" size="55" value="<?php echo htmlspecialchars($gst); ?>">
                </div>

                <div class="form-group col-md-6">
                    <label for="ntn"><strong>N.T.N:</strong> </label>
                    <input type="text" id="ntn" name="ntn" class="form-control" size="55" value="<?php echo htmlspecialchars($ntn); ?>">
                </div>

                <div class="form-group col-md-6">
                    <label for="address"><strong>Address:</strong> </label>
                    <textarea name="address" id="address" class="form-control"><?php echo htmlspecialchars($address); ?></textarea>
                </div>
            <?php } ?>

            <!-- Hidden fields for role and customer_id -->
            <input type="hidden" name="role" value="<?php echo $get['type']; ?>">
            <input type="hidden" name="customer_id" value="<?php echo $get['customer_id']; ?>">

            <span class="clear clearfix"></span>
            <div class="box-footer">
                <button type="submit" name="update_password" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>