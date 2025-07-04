<!-- header -->
<?php 
require_once __DIR__ . '/../layouts/header.php';
$userModel = new User();
?>
<!-- main -->
<?php title("Ledger");
$totalDebit = 0;
$totalCredit = 0;
$closingBalance = 0;

if (!empty($ledgerEntries)) {
    foreach ($ledgerEntries as $entry) {
        $totalDebit += floatval($entry['debit']);
        $totalCredit += floatval($entry['credit']);
        $closingBalance = floatval($entry['balance']); // Last entry's balance
    }
}
 ?>

<div class="container-fluid pb-4 animate-fade-in">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h3 class="text-left text-capitalize">Ledger for <span class="text-capitalize"><?= $customer["fullName"] ?></span></h3>
                    </div>
                    <div class="col-6 d-flex flex-wrap gap-3" style="justify-content: flex-end;">
                        
                        <div class="d-flex" style="gap: 5px;">
                            
                             <?php if (allows("finance_payments_create")) { ?>
                            <button type="button" class="primary-outline-btn">
                                <a data-toggle="modal" data-target="#addPaymentId" class="addPayment"
                                    data-customer_id="<?= $customer["external_user_id"] ?>">Add Payment</a>
                            </button>
                        <?php } ?>
                            <a href="<?= BASE_URL ?>/customers/view?type=<?= $customer["usertype"] ?>" class="primary-btn btn-sm"><i class="ri-file-list-line mr-3"></i>Customers List</a>
                             <a href="<?= BASE_URL ?>/customers/ledger_print/<?= $customer["external_user_id"] ?>" target="_blank" type="button" class="secondary-btn ">
                            <i class="ri-printer-line"></i>Print
                            </a>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-1">
                <div class="card-body">
                    <div class="table-container">
                    <?php if($ledgerEntries){ ?>
                        <table class="data-table table mb-0 tbl-server-info">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Reference</th>
                                    <th>Status</th>
                                    <th>Debit</th>
                                    <th>Credit</th>
                                    <th>
                                        <div class="form-actions">
                                            Action
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                    <?php foreach ($ledgerEntries as $entry) { ?>
                                    <tr>
                                        <td><?= date('j F, Y', strtotime($entry["transaction_date"])) ?></td>
                                        <td><?= ucfirst($entry["type"])?ucfirst($entry["type"]):"-" ?></td>
                                        <td><?= $entry["reference_no"]?$entry["reference_no"]:"-" ?></td>
                                        <td><?= $entry["status"]?$entry["status"]:"-" ?></td>
                                        <td><?= $entry["debit"] > 0 ? CURRENCY_SYMBOL1 . " " . number_format($entry["debit"], 2) : '-' ?></td>
                                        <td><?= $entry["credit"] > 0 ? CURRENCY_SYMBOL1 . " " . number_format($entry["credit"], 2) : '-' ?></td>
                                        <td>
                                            <div class="form-actions">
                                            <?php if($entry["type"] == 'Sale Invoice'): ?>
                                                <a class="primary-btn btn-sm" href="<?= BASE_URL ?>/sales/detail/<?= $entry['transaction_id'] ?>">View</a>
                                            <?php elseif($entry["type"] == 'purchase'): ?>
                                                <a class="primary-btn btn-sm" href="<?= BASE_URL ?>/purchases/detail/<?= $entry['transaction_id'] ?>">View</a>
                                            <?php else: ?>
                                                <button class="primary-btn" disabled>View</button>
                                            <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <?php } else { ?>
                            <p class="text-center">No transactions found</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 ml-auto">
            <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between border-bottom">
                <strong>Total Debit:</strong>
                <p id="totalDebit">-</p>
                </div>
                <div class="d-flex align-items-center justify-content-between border-bottom">
                <strong>Total Credit:</strong>
                <p id="totalCredit">-</p>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                <strong>Closing Balance:</strong>
                <p id="closingBalance">-</p>
                </div>
            </div>
            </div>
        </div>
    </div>
    <!-- Totals Section -->
    <!-- Page end  -->
</div>

<div class="modal fade bd-example-modal-lg" id="addPaymentId" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Payment for <?= $customer["fullName"] ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addPaymentForm" action="<?= BASE_URL ?>/payments/store?type=simplePayment" method="post" data-toggle="validator">
                    <input type="hidden" name="customer_id" id="customer_idId" value="<?= $customer["external_user_id"] ?>"> <!-- Hidden field for Customer ID -->
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Payment Amount *</label>
                            <input type="number" name="amount"  required maxlength="20">
                        </div>
                        <div class="form-group col-6">
                            <label>Payment Date </label>
                            <input type="date" name="payment_date" class="form-control-sm form-control currentDate">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Method *</label>
                            <select name="payment_method"  required>
                                <option value="" disabled selected>Select</option>
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="online_transfer">Online Transfer</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Reference Number </label>
                            <input type="text" name="reference_number"  maxlength="20">
                        </div>
                        <div class="form-group col-12">
                            <label>Description </label>
                            <textarea  maxlength="100" name="description" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="secondary-btn" data-dismiss="modal">Close</button>
                        <button type="submit" class="primary-btn btn-sm">Add Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('totalDebit').textContent = '<?= number_format($totalDebit, 2) ?>';
        document.getElementById('totalCredit').textContent = '<?= number_format($totalCredit, 2) ?>';
        document.getElementById('closingBalance').textContent = '<?= number_format($closingBalance, 2) ?>';
    });
</script>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>