<!-- header -->
<?php 
require_once __DIR__ . '/../layouts/header.php';
$userModel = new User();
 ?>
<!-- main -->
<?php title("Ledger"); ?>

<style>
    .table tfoot tr {
        border-top: 2px solid #dee2e6;
        background-color: #f8f9fa !important;
    }
    .table tfoot td {
        padding: 15px 8px;
        color: #2c3e50;
    }

    @media print {
        .no-print {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
        }
        .table tfoot {
            border-top: 2px solid #000;
        }
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card p-3">
                <div class="row">
                    <div class="col-4">
                        <h5 class="text-left">Ledger for <?= $customer["fullName"] ?></h5>
                    </div>
                    <div class="col-8 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <button type="button" class="btn btn-sm btn-secondary btn-sm mr-2 no-print" onclick="window.print()">
                            </i> Print
                        </button>
                        <button type="button" class="btn btn-primary btn-sm mr-0">
                                <a data-toggle="modal" data-target="#addPaymentId" class="addPayment"
                                    data-customer_id="<?= $customer["external_user_id"] ?>">Add Payment</a>
                            </button>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if($ledgerEntries){ ?>
                        <table class="table table-sm table-stripped table-hover">
                            <thead class="bg-white text-uppercase">
                                <tr class="ligth ligth-data">
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Inv#/Ref</th>
                                    <th>Status</th>
                                    <th>Description</th>
                                    <th>Debit</th>
                                    <th>Credit</th>
                                    <th>Balance</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="ligth-body">
                                <?php foreach ($ledgerEntries as $entry) { ?>
                                    <tr>
                                        <td><?= date('j F, Y', strtotime($entry["transaction_date"])) ?></td>
                                        <td><?= $entry["type"] ?: '-' ?></td>
                                        <td><?= $entry["reference_no"] ?: '-' ?></td>
                                        <td><?= ucfirst($entry["status"]) ?: '-' ?></td>
                                        <td><?= $entry["description"] ?: '-' ?></td>
                                        <td><?= $entry["debit"] > 0 ? CURRENCY_SYMBOL1 . " " . number_format($entry["debit"], 2) : '-' ?></td>
                                        <td><?= $entry["credit"] > 0 ? CURRENCY_SYMBOL1 . " " . number_format($entry["credit"], 2) : '-' ?></td>
                                        <td><?= CURRENCY_SYMBOL1 . " " . number_format($entry["balance"], 2) ?></td>
                                        <td>
                                            <?php if(strpos($entry["type"], 'Sale') !== false): ?>
                                                <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/sales/detail/<?= $entry['transaction_id'] ?>">View</a>
                                            <?php elseif(strpos($entry["type"], 'Purchase') !== false): ?>
                                                <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/purchases/detail/<?= $entry['transaction_id'] ?>">View</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                            <tfoot>
                                <tr class="bg-light" style="font-size: 1.2em; font-weight: bold;">
                                    <td colspan="5" class="text-right">Total:</td>
                                    <td><?= CURRENCY_SYMBOL1 . " " . number_format(array_sum(array_column($ledgerEntries, 'debit')), 2) ?></td>
                                    <td><?= CURRENCY_SYMBOL1 . " " . number_format(array_sum(array_column($ledgerEntries, 'credit')), 2) ?></td>
                                    <td><?= CURRENCY_SYMBOL1 . " " . number_format(end($ledgerEntries)['balance'], 2) ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                        <?php } else { ?>
                            <p class="text-center">No transactions found</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>

<div class="modal fade bd-example-modal-lg" id="addPaymentId" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Payment for <?= $customer["fullName"] ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addPaymentForm" action="<?= BASE_URL ?>/payments/store?type=simplePayment" method="post" data-toggle="validator">
                    <input type="hidden" name="customer_id" id="customer_idId" value="<?= $customer["external_user_id"] ?>"> <!-- Hidden field for Customer ID -->
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Payment Amount *</label>
                            <input type="number" name="amount" class="form-control-sm form-control" required maxlength="20">
                        </div>
                        <div class="form-group col-6">
                            <label>Payment Date </label>
                            <input type="date" name="payment_date" class="form-control-sm form-control currentDate">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Method *</label>
                            <select name="payment_method" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="online_transfer">Online Transfer</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Reference Number </label>
                            <input type="text" name="reference_number" class="form-control-sm form-control" maxlength="20">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Status *</label>
                            <select name="status" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <option value="received">Received</option>
                                <option value="pending">Pending</option>
                                <option value="bounced">Bounced</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="form-group col-12">
                            <label>Description </label>
                            <textarea class="form-control-sm form-control" maxlength="100" name="description" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Add Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const addPaymentButtons = document.querySelectorAll(".addPayment");
        const customer_idIn = document.getElementById("customer_idId");
        const form = document.getElementById("addPaymentForm");

        addPaymentButtons.forEach(button => {
            button.addEventListener("click", function() {
                const customer_id = this.getAttribute("data-customer_id");
                customer_idIn.value = customer_id;
            });
        });
    });
</script>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>
