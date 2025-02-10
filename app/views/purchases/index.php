<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/ExtUser.php';
$user = new User();
$extUser = new ExtUser();

?>
<?php title("Purchases"); ?>
<style>
    @media print {
        body * {
            visibility: hidden !important;
            /* Hide everything by default */
        }

        .table-responsive,
        .table-responsive table,
        .table-responsive thead,
        .table-responsive tbody,
        .table-responsive tr,
        .table-responsive td,
        .table-responsive th {
            visibility: visible !important;
            /* Ensure table elements are visible */
        }

        .showOnPrint {
            visibility: visible !important;
        }

        /* Ensure correct table positioning */
        .table-responsive {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }

        /* Hide unnecessary elements */
        .list-action,
        .add-list,
        .btn,
        .pagination,
        .dataTables_filter,
        #print-ladger,
        .dataTables_length,
        .dataTables_info,
        .dataTables_paginate,
        .hideOnPrint {
            display: none !important;
        }
    }
</style>
<!-- header  -->
<!-- main -->
<div class="container-fluid">
    <div class="row">
<<<<<<< Updated upstream
<<<<<<< Updated upstream
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/purchases/create" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Add Purchase</a>
            </div>
        </div>
        <?php if (!empty($purchases)){ ?>
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-end mb-4">
                <button id="print-ladger" class="btn btn-primary btn-sm dark add-list"><i class="ri-printer-line"></i>Print</button>
            </div>
        </div>
            <?php }?>
=======
>>>>>>> Stashed changes
=======
>>>>>>> Stashed changes
        <div class="col-lg-12">
            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h4 class="text-left"> Purchases List</h4>
                    </div>
                    <div class="col-10 d-flex flex-wrap" style="justify-content: flex-end;">
                        <div>
                            <a href="<?= BASE_URL ?>/purchases/create" class="btn btn-primary mr-2">
                                <i class="las la-plus mr-2"></i>Add Purchase
                            </a>
                        </div>
                        <div>
                            <button id="print-ladger" class="btn btn-primary">
                                <i class="ri-printer-line mr-2"></i>Print
                            </button>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($purchases)): ?>
                            <table class="data-tables table mb-0 tbl-server-info">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Vendor</th>
                                        <th>Gross Amount</th>
                                        <th>Credit</th>
                                        <th>Balance</th>
                                        <th>Payment Status</th>
                                        <th>Purchase Date</th>
                                        <th>Created by</th>
                                        <th class="hideOnPrint">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">
                                    <?php
                                    $sr = 0;
                                    foreach ($purchases as $purchase):
                                        $created_by = $user->getById($purchase["created_by"])["userName"];
                                        $customer = $extUser->getById($purchase["customer_id"]);
                                        $sr += 1;
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $customer ? $customer["fullName"] : "-" ?></td>
                                            <td><?= $purchase["gross_amount"] ?></td>
                                            <td><?= $purchase["credit"] ?></td>
                                            <td><?= $purchase["balance"] ?></td>
                                            <td><?= $purchase["purchaseStatus"] ?></td>
                                            <td><?= date('d-m-Y', strtotime($purchase['purchaseDate'])) ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                    <span class="badge bg-success mr-2 pointer" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add Payment">
                                                        <a data-toggle="modal" data-target="#addPaymentId" class="addPayment"
                                                            data-purchase_id="<?= $purchase["purchase_id"] ?>"
                                                            data-gross_amount="<?= $purchase["gross_amount"] ?>"
                                                            data-balance="<?= $purchase["balance"] ?>"
                                                            data-customer_id="<?= $purchase["customer_id"] ?>"><i class="ri-money-dollar-circle-line mr-0"></i></a>
                                                    </span>
                                                    <?php if (allows("purchases_edit")) { ?>
                                                        <a class="badge bg-primary mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/purchases/edit/<?= $purchase['purchase_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php }
                                                    if (allows("purchases_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/purchases/delete/<?= $purchase['purchase_id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this purchase?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <h5 class="text-center">No purchases found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>





<<<<<<< Updated upstream
<<<<<<< Updated upstream
<div class="modal fade bd-example-modal-lg" id="addPaymentId" tabindex="-1" role="dialog"  aria-hidden="true">
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Add Payment for Purchase <span id="purchase_idIdShow"></span></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
        <form id="addPaymentForm" action="" method="post" data-toggle="validator">
            <input type="hidden" name="purchase_id" id="purchase_idId" value=""> <!-- Hidden field for Product ID -->
            <input type="hidden" name="customer_id" id="customer_idId" value=""> <!-- Hidden field for Product ID -->
            <div class="row">
                <div class="form-group col-6">
                    <label>Grand Total</label>
                    <input readonly id="gross_amountId" class="form-control-sm form-control">
                </div>
                <div class="form-group col-6">
                    <label>Due/Remaining</label>
                    <input readonly id="balanceId" class="form-control-sm form-control">
                </div>
                <div class="form-group col-md-6">
                    <label>Payment Amount *</label>
                    <input type="number" name="amount" class="form-control-sm form-control" required maxlength="20" min="0"  >
                </div>
                <div class="form-group col-md-6">
                    <label>Payment Date </label>
                    <input type="date" name="payment_date"  class="form-control-sm form-control currentDate">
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
                    <label>Payment Status </label>
                    <select name="payment_status" class="form-control-sm form-control" >
                        <option value="" disabled selected>Select</option>
                        <option value="pending">pending</option>
                        <option value="due">Due</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>
                
                
                <div class="form-group col-md-6">
                    <label>Reference Number </label>
                    <input type="text" name="reference_number" class="form-control-sm form-control" maxlength="20" >
                </div>
                <div class="form-group col-12">
                    <label>Description </label>
                    <textarea class="form-control-sm form-control" maxlength="100" name="description" rows="2"></textarea>
                </div>
            </div>
            
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
=======
<div class="modal fade bd-example-modal-lg" id="addPaymentId" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Payment for Purchase <span id="purchase_idIdShow"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
=======
<div class="modal fade bd-example-modal-lg" id="addPaymentId" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Payment for Purchase <span id="purchase_idIdShow"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
>>>>>>> Stashed changes
            <div class="modal-body">
                <form id="addPaymentForm" action="" method="post" data-toggle="validator">
                    <input type="hidden" name="purchase_id" id="purchase_idId" value=""> <!-- Hidden field for Product ID -->
                    <input type="hidden" name="customer_id" id="customer_idId" value=""> <!-- Hidden field for Product ID -->
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Grand Total</label>
                            <input readonly id="gross_amountId" class="form-control">
                        </div>
                        <div class="form-group col-6">
                            <label>Due/Remaining</label>
                            <input readonly id="balanceId" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Amount *</label>
                            <input type="number" name="amount" class="form-control" required maxlength="20" min="0">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Date </label>
                            <input type="date" name="payment_date" class="form-control currentDate">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Method *</label>
                            <select name="payment_method" class="form-control" required>
                                <option value="" disabled selected>Select</option>
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="online_transfer">Online Transfer</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Status </label>
                            <select name="payment_status" class="form-control">
                                <option value="" disabled selected>Select</option>
                                <option value="pending">pending</option>
                                <option value="due">Due</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>


                        <div class="form-group col-md-6">
                            <label>Reference Number </label>
                            <input type="text" name="reference_number" class="form-control" maxlength="20">
                        </div>
                        <div class="form-group col-12">
                            <label>Description </label>
                            <textarea class="form-control" maxlength="100" name="description" rows="2"></textarea>
                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
<<<<<<< Updated upstream
>>>>>>> Stashed changes
=======
>>>>>>> Stashed changes
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const printBtn = document.getElementById("print-ladger");
        if (printBtn != null) {
            printBtn.addEventListener("click", function() {

                // Set the current date and time in the invoice
                const now = new Date();
                const formattedDateTime = now.toLocaleString(); // Format: "MM/DD/YYYY, HH:MM:SS AM/PM"
                // document.getElementById("invoiceDateTime").textContent = formattedDateTime;

                // Print the invoice
                window.print();
            });
        }


        const addPaymentButtons = document.querySelectorAll(".addPayment");
        // const modal = document.getElementById("addQty");
        const gross_amountIn = document.getElementById("gross_amountId");
        const balanceIn = document.getElementById("balanceId");
        const customer_idIn = document.getElementById("customer_idId");
        const purchase_idIn = document.getElementById("purchase_idId");
        const purchase_idShowIn = document.getElementById("purchase_idIdShow");
        const invoiceNumberIn = document.getElementById("invoiceNumberId");
        const form = document.getElementById("addPaymentForm");

        addPaymentButtons.forEach(button => {
            button.addEventListener("click", function() {
                const customer_id = this.getAttribute("data-customer_id");
                const purchase_id = this.getAttribute("data-purchase_id");
                const balance = this.getAttribute("data-balance");
                const gross_amount = this.getAttribute("data-gross_amount");
                // Set values in the modal
                customer_idIn.value = customer_id;
                purchase_idIn.value = purchase_id;
                balanceIn.value = balance;
                gross_amountIn.value = gross_amount;
                purchase_idShowIn.innerText = purchase_id;
                // Dynamically set the form action
                form.action = `<?= BASE_URL ?>/payments/store?type=purchasePayment`;
            });
        });
    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>