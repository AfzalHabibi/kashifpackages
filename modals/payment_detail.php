<?php
include('../models/config.php');

// Check if payment_id is provided in the query string
if (isset($_GET['payment_id'])) {
    $payment_id = intval($_GET['payment_id']);
    
    // Fetch payment details from the database
    $payt = new p_new();
    try {
        $payment = $payt->get_payment_by_id($payment_id);
        
        if ($payment) {
            // Payment found, display details
            ?>
            <div class="row">
                <div class="col-md-12">
                    <h1>Payment Details</h1>
                    
                    <div class="form-group col-md-12">
                        <label for="payment_id"><strong>Payment ID:</strong></label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($payment->payment_id); ?>" readonly>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label for="customer_name"><strong>Customer:</strong></label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($objUser->get_user_meta($payment->customer_id, 'full_name')); ?>" readonly>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label for="payment_date"><strong>Payment Date:</strong></label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($payment->payment_date); ?>" readonly>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label for="payment_amount"><strong>Amount:</strong></label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($payment->payment_amount); ?>" readonly>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label for="description"><strong>Description:</strong></label>
                        <textarea class="form-control" readonly><?php echo htmlspecialchars($payment->payment_description); ?></textarea>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label for="category"><strong>Category:</strong></label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($payt->getpayment_category()); ?>" readonly>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label for="receipt"><strong>Receipt:</strong></label>
                        <?php if ($payment->receipt): ?>
                            <a href="<?php echo htmlspecialchars($payment->receipt); ?>" target="_blank">View Receipt</a>
                        <?php else: ?>
                            <p>No receipt uploaded.</p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
            <?php
        } else {
            // Payment not found
            echo '<div class="alert alert-danger">Payment not found.</div>';
        }
    } catch (Exception $e) {
        // Handle exceptions
        echo '<div class="alert alert-danger">' . $e->getMessage() . '</div>';
    }
} else {
    // No payment_id provided
    echo '<div class="alert alert-danger">Invalid request.</div>';
}
?>