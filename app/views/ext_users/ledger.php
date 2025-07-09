<?php 
require_once __DIR__ . '/../layouts/header.php';
$userModel = new User();
?>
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
<style>
    .filter-container {
        display: none;
        transition: all 0.3s ease-in-out;
    }
    .filter-container.active {
        display: block;
    }
    .pointer {
        cursor: pointer !important;
    }
</style>
<div class="container-fluid pb-4 animate-fade-in">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mt-4 p-3">
                <div class="row">
                    <div class="col-6">
                        <h3 class="text-left text-capitalize"><?= empty($hasFilters) ? "Ledger for " : "Filtered Ledger for " ?><span class="text-capitalize"><?= $customer["fullName"] ?></span></h3>
                    </div>
                    <div class="col-6 d-flex flex-wrap gap-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <button type="button" id="toggleFilter" class="secondary-outline-btn">
                                <i class="ri-filter-line mr-3"></i>
                                <span id="filterBtnText">Filter</span>
                            </button>
                            <?php if (allows("finance_payments_create")): ?>
                                <button type="button" class="primary-outline-btn">
                                    <a data-toggle="modal" data-target="#addPaymentId" class="addPayment"
                                        data-customer_id="<?= $customer["external_user_id"] ?>">Add Payment</a>
                                </button>
                            <?php endif; ?>
                            <a href="<?= BASE_URL ?>/customers/view?type=<?= $customer["usertype"] ?>" class="primary-btn btn-sm"><i class="ri-file-list-line mr-3"></i>Customers List</a>
                            <a href="<?= BASE_URL ?>/customers/ledger_print/<?= $customer["external_user_id"] ?>" target="_blank" type="button" class="secondary-btn">
                                <i class="ri-printer-line"></i>Print
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-sm-12 hideOnPrint">
                        <form action="<?= BASE_URL ?>/customers/ledger/<?= $customer["external_user_id"] ?>?type=search" method="GET" id="ledgerFilterForm">
                            <div class="filter-container" id="filterContainer">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Date:</label>
                                            <input type="date" name="transaction_date"  value="<?= htmlspecialchars($filters['transaction_date'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Status:</label>
                                            <select name="status" >
                                                <option value="">All</option>
                                                <option value="completed" <?= (isset($filters['status']) && $filters['status'] == 'completed') ? 'selected' : '' ?>>Completed</option>
                                                <option value="pending" <?= (isset($filters['status']) && $filters['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                                                <option value="delivered" <?= (isset($filters['status']) && $filters['status'] == 'delivered') ? 'selected' : '' ?>>Delivered</option>
                                                <option value="cancel" <?= (isset($filters['status']) && $filters['status'] == 'cancel') ? 'selected' : '' ?>>Cancel</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Debit:</label>
                                            <input type="number" name="debit"  value="<?= htmlspecialchars($filters['debit'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Credit:</label>
                                            <input type="number" name="credit"  value="<?= htmlspecialchars($filters['credit'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end pb-2">
                                        <button type="submit" style="width: 100%;" id="searchBtn" class="primary-btn">Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-container p-0">
                        <?php if ($ledgerEntries): ?>
                            <table class="data-table table mb-0 tbl-server-info">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Reference</th>
                                        <th>Status</th>
                                        <th>Gross Amount</th>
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
                                    <?php foreach ($ledgerEntries as $entry): ?>
                                        <tr>
                                            <td><?= date('j F, Y', strtotime($entry["transaction_date"])) ?></td>
                                            <td><?= ucfirst($entry["type"]) ?: "-" ?></td>
                                            <td><?= $entry["reference_no"] ?: "-" ?></td>
                                            <td><?= $entry["status"] ?: "-" ?></td>
                                            <td><?= $entry["gross_amount"] > 0 ? CURRENCY_SYMBOL1 . " " . number_format($entry["gross_amount"], 2) : '-' ?></td>
                                            <td class="text-center">
                                                <?php
                                                    if ($entry["sales_invoice_no"] !== null) {
                                                        echo ($entry["amout_with_taxes"]) ? CURRENCY_SYMBOL1 . " " . number_format($entry["amout_with_taxes"], 2)."<br>(With ST @18% & I.T @5.5%)" : '-';
                                                    } else {
                                                        echo ($entry["gross_amount"]) ? CURRENCY_SYMBOL1 . " " . number_format($entry["gross_amount"], 2) : '-';
                                                    }
                                                ?>
                                            </td>
                                            <td><?= $entry["credit"] > 0 ? CURRENCY_SYMBOL1 . " " . number_format($entry["credit"], 2) : '-' ?></td>
                                            
                                            <td>
                                                <div class="form-actions">
                                                    <?php if ($entry["invoice_type"] == 'Sale Invoice'): ?>
                                                        <a class="primary-btn btn-sm" href="<?= BASE_URL ?>/sales/detail/<?= $entry['transaction_id'] ?>">View</a>
                                                    <?php elseif ($entry["invoice_type"] == 'Purchase Invoice'): ?>
                                                        <a class="primary-btn btn-sm" href="<?= BASE_URL ?>/purchases/detail/<?= $entry['transaction_id'] ?>">View</a>
                                                    <?php else: ?>
                                                        <button class="primary-btn" disabled>View</button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <h5 class="empty-message"><?= empty($hasFilters) ? "No transactions found." : "No transactions found for this search." ?></h5>
                        <?php endif; ?>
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
                    <input type="hidden" name="customer_id" id="customer_idId" value="<?= $customer["external_user_id"] ?>">
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Payment Amount *</label>
                            <input type="number" name="amount" required maxlength="20">
                        </div>
                        <div class="form-group col-6">
                            <label>Payment Date </label>
                            <input type="date" name="payment_date" class="form-control-sm form-control currentDate">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Method *</label>
                            <select name="payment_method" required>
                                <option value="" disabled selected>Select</option>
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="online_transfer">Online Transfer</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Reference Number </label>
                            <input type="text" name="reference_number" maxlength="20">
                        </div>
                        <div class="form-group col-12">
                            <label>Description </label>
                            <textarea maxlength="100" name="description" rows="2"></textarea>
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

    const toggleBtn = document.getElementById("toggleFilter");
    const filterContainer = document.getElementById("filterContainer");
    const filterBtnText = document.getElementById("filterBtnText");
    const transaction_date = document.querySelector("input[name='transaction_date']");
    const status = document.querySelector("select[name='status']");
    const debit = document.querySelector("input[name='debit']");
    const credit = document.querySelector("input[name='credit']");
    const searchBtn = document.getElementById("searchBtn");

    let filtersVisible = false;

    const clearFilters = () => {
        transaction_date.value = "";
        status.value = "";
        debit.value = "";
        credit.value = "";
    }

    const hasFilters = () => {
        return transaction_date.value || status.value || debit.value || credit.value;
    }

    <?php if (!empty($hasFilters)): ?>
        // If search is active, show filter open and set button to "Clear Filter"
        filtersVisible = true;
        filterContainer.classList.add("active");
        filterBtnText.textContent = "Clear Filter";
        // Clicking the button redirects to the ledger without filters
        toggleBtn.addEventListener("click", function() {
            window.location.href = "<?= BASE_URL ?>/customers/ledger/<?= $customer["external_user_id"] ?>";
        });
    <?php else: ?>
        toggleBtn.addEventListener("click", () => {
            if (filtersVisible && hasFilters()) {
                clearFilters();
                filterBtnText.textContent = "Filter";
            } else {
                filtersVisible = !filtersVisible;
                filterContainer.classList.toggle("active", filtersVisible);
                filterBtnText.textContent = filtersVisible ? "Clear Filter" : "Filter";
            }
        });
    <?php endif; ?>

    function toggleSearchButton() {
        searchBtn.disabled = !hasFilters();
    }

    transaction_date.addEventListener("input", toggleSearchButton);
    status.addEventListener("change", toggleSearchButton);
    debit.addEventListener("input", toggleSearchButton);
    credit.addEventListener("input", toggleSearchButton);
    toggleSearchButton();
});
</script>
<?php require_once __DIR__ . '/../layouts/footer.php' ?>