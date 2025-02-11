<!-- header -->
<?php 
require_once __DIR__ . '/../layouts/header.php';
$userModel = new User();
 ?>
<!-- main -->
<?php title("Ledger"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card p-3">
                <div class="row">
                    <div class="col-4">
                        <h5 class="text-left">Ledger for <?= $customer["fullName"] ?></h5>
                    </div>
                    <div class="col-8 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/customers/view?type=<?= $customer["usertype"] ?>" class="btn btn-primary btn-sm mr-0">Customers List</a>
                        </div>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="row py-3">
                    <div class="col-6"> 
                            <h5>Orders</h5>
                        </div>
                    </div>
                    <div class="table-responsive rounded mb-3">
                    <?php if($orders){?>
                        <table class="data-table table mb-0 tbl-server-info">
                            <thead class="bg-white text-uppercase">
                                <tr class="ligth ligth-data">
                                    <th>Order ID</th>
                                    <th>Order Date</th>
                                    <th>Invoice Number</th>
                                    <th>Gross Amount</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="ligth-body">
                                <?php foreach ($orders as $order) { ?>
                                    <tr>
                                        <td><?= $order["orderId"] ?></td>
                                        <td><?= date('j F, Y', strtotime($order["order_date"])) ?></td>
                                        <td><?= $order["invoiceNumber"] ?></td>
                                        <td><?= CURRENCY_SYMBOL1 . " " . $order["gross_amount"] ?></td>
                                        <td><?= CURRENCY_SYMBOL1 . " " . $order["balance"] ?></td>
                                        <td><?= $order["orderStatus"] ?></td>
                                        <td>
                                        <a class="btn btn-primary btn-sm mr-0" href="<?= BASE_URL ?>/sales/detail/<?= $order['orderId'] ?>"
                                        >Order Detail </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <?php }else{?>
                            <tr>
                                <p class="text-center">No orders Found</p>
                            </tr>
                        <?php }?>
                    </div>
                    <hr>
                    <div class="row py-3">
                        <div class="col-6"> 
                            <h5>Payments</h5>
                        </div>
                        <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                                <button type="button" class="btn btn-primary btn-sm mr-0">
                                    <a data-toggle="modal" data-target="#addPaymentId" class="addPayment"
                                        data-customer_id="<?= $customer["ext_userId"] ?>">Add Payment</a>
                                </button>
                            </div>
                    
                    </div>
               
                    <div class="table-responsive rounded mb-3">
                        <?php if($payments){?>
                        <table class="data-table table mb-0 tbl-server-info">
                            <thead class="bg-white text-uppercase">
                                <tr class="ligth ligth-data">
                                    <th>Payment ID</th>
                                    <th>Payment Date</th>
                                    <th>Payment Method</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Created By</th>
                                </tr>
                            </thead>
                            <tbody class="ligth-body">
                                <?php foreach ($payments as $payment) {
                                    $createdBy = $userModel->getById($payment["created_by"])["userName"];
                                ?>
                                    <tr>
                                        <td><?= $payment["payment_id"] ?></td>
                                        <td><?= date('j F, Y', strtotime($payment["payment_date"])) ?></td>
                                        <td><?= $payment["payment_method"] ? $payment["payment_method"] : "-" ?></td>
                                        <td><?= $payment["description"] ? $payment["description"] : "-" ?></td>
                                        <td><?= CURRENCY_SYMBOL1 . " " . $payment["amount"] ?></td>
                                        <td><?= $createdBy ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <?php }else{?>  
                            <tr>
                                <p class="text-center">No Payments Found</p>
                            </tr>
                        <?php }?>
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
                    <input type="hidden" name="customer_id" id="customer_idId" value="<?= $customer["ext_userId"] ?>"> <!-- Hidden field for Customer ID -->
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
                        <div class="form-group col-12">
                            <label>Description </label>
                            <textarea class="form-control-sm form-control" maxlength="100" name="description" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
