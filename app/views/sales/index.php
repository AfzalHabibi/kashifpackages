<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/ExtUser.php';
$user = new User();
$extUser = new ExtUser();

?>
<?php title("Sales"); ?>
<style>
    #invoice{
        display: none;
    }
    .pointer{
        cursor: pointer !important;
    }
    @media print {
        body * {
            visibility: hidden; /* Hide everything by default */
        }
        #invoice{
            display: block !important;
        }
        .table-responsive, 
        .table-responsive table, 
        .table-responsive thead, 
        .table-responsive tbody, 
        .table-responsive tr, 
        .table-responsive td, 
        .table-responsive th {
            visibility: visible; /* Show only the table and its content */
        }

        .table-responsive {
            padding: 0;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }

        /* Hide unnecessary elements */
        .list-action,  /* Hide action buttons (Edit, Delete, etc.) */
        .add-list,     /* Hide "All Sales" button */
        .btn,          /* Hide all buttons */
        .pagination,   /* Hide pagination */
        .dataTables_filter, /* Hide search input */
        #print-ladger, /* Hide print button */
        .dataTables_length, /* Hide entries per page selector */
        .dataTables_info, /* Hide table info */
        .dataTables_paginate,.ladger-action,.hideOnPrint { /* Hide pagination controls */
            display: none !important;
        }
    }
</style>
<!-- header  -->
<!-- main -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/sales/create" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add Sale</a>
            </div>
        </div>
        <div class="col-lg-6 d-flex justify-content-end">
            <div class="mr-2">
                <a href="<?= BASE_URL ?>/sales/view" class="btn btn-primary">All Sales</a>
            </div>
            <div class="ms-2">
                <button id="print-ladger" class="btn btn-primary-dark add-list"><i class="ri-printer-line"></i>Print</button>
            </div>
            
        </div>
        <div class="col-sm-12 hideOnPrint">
            <div class="card">
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/sales/view?type=search" method="POST" data-toggle="validator" id="orderForm">
                        <div class="row">
                        <div class="col-md-1">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <p>Search</p>
                                </div>
                            </div>
                        <div class="col-md-2">
                                <div class="form-group">
                                    <label>Order Date</label>
                                    <input type="date" id="order_date" name="order_date" class="form-control"  >
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Customer</label>
                                    <select name="customer_id" id="customer_id" class="selectpicker form-control" data-style="py-0" >
                                        <option value="" selected disabled>Select Customer</option>
                                        <?php foreach ($customers as $customer) { ?>
                                            <option value="<?= $customer['ext_userId'] ?>"><?= $customer['fullName'] ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Order Status</label>
                                    <select name="orderStatus" id="orderStatus" class="selectpicker form-control" data-style="py-0">
                                        <option value="">Select</option>
                                        <option value="delivered">Delivered</option>
                                        <option value="completed" >Completed</option>
                                        <option value="pending" >Pending</option>
                                        <option value="cancel">Cancel</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" id="searchBtn" class="btn btn-primary mr-2 ">Search</button>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
        <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title text-center">  
                        <h4 class="card-title text-center"><?= empty($search)? "Sales List": $search?></h4> 
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($sales)): ?>
                            <table class="data-tables table mb-0 tbl-server-info">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Order Number</th>
                                        <th>Invoice Number</th>
                                        <th>Customer</th>
                                        <th>Grand Total</th>
                                        <th>Paid</th>
                                        <th>Due</th>
                                        <th>Order Status</th>
                                        <th>Order Date</th>
                                        <th class="ladger-action">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">
                                    <?php foreach ($sales as $sale):
                                        $customer = $extUser->getById($sale["customer_id"]);
                                    ?>
                                        <tr>
                                            <td><?= $sale["orderId"] ?></td>
                                            <td><?= $sale["invoiceNumber"] ?></td>
                                            <td><?= $customer["fullName"] ? $customer["fullName"] : "-" ?></td>
                                            <td><?= $sale["gross_amount"]?$sale["gross_amount"]:"-" ?></td>
                                            <td><?= $sale["credit"]?$sale["credit"]:"-" ?></td>
                                            <td><?= $sale["balance"]?$sale["balance"]:"-" ?></td>
                                            <td><?= $sale["orderStatus"]?$sale["orderStatus"]:"-" ?></td>
                                            <td><?= date('d-m-Y', strtotime($sale["order_date"]))?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                <?php if(allows("sales_detail")){ ?>
                                                    
                                                    <span  class="badge bg-success mr-2 pointer" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add Payment">
                                                        <a  data-toggle="modal" data-target="#addPaymentId" class="addPayment" 
                                                            data-orderId="<?= $sale["orderId"] ?>" 
                                                            data-gross_amount="<?= $sale["gross_amount"] ?>" 
                                                            data-balance="<?= $sale["balance"] ?>" 
                                                            data-invoiceNumber="<?= $sale["invoiceNumber"] ?>" 
                                                            data-customer_id="<?= $sale["customer_id"] ?>" 
                                                        ><i class="ri-money-dollar-circle-line mr-0"></i></a>
                                                    </span>
                                                    <a class="badge bg-info mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail"
                                                        href="<?= BASE_URL ?>/sales/detail/<?= $sale['orderId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php } if(allows("sales_edit")){?>
                                                        
                                                    <?php } if(allows("sales_delete")){?>
                                                    <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                        href="<?= BASE_URL ?>/sales/delete/<?= $sale['orderId'] ?>"
                                                        onclick="return confirm('Are you sure you want to delete this sale?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                    <?php }?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <h5 class="text-center"><?= empty($search)?"No sales found.":"No sales found for this search." ?></h5>
                        <?php endif; ?>
                    </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>



<div class="modal fade bd-example-modal-lg" id="addPaymentId" tabindex="-1" role="dialog"  aria-hidden="true">
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Add Payment for Invoice Number <span id="invoiceNumberId"></span></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
        <form id="addPaymentForm" action="" method="post" data-toggle="validator">
            <input type="hidden" name="orderId" id="orderIdId" value=""> <!-- Hidden field for Product ID -->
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
                    <input type="number" name="amount" class="form-control" required maxlength="20"  >
                </div>
                <div class="form-group col-md-6">
                    <label>Payment Date </label>
                    <input type="date" name="payment_date"  class="form-control currentDate">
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
                    <select name="payment_status" class="form-control" >
                        <option value="" disabled selected>Select</option>
                        <option value="pending">pending</option>
                        <option value="due">Due</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>
                
                
                <div class="form-group col-md-6">
                    <label>Reference Number </label>
                    <input type="text" name="reference_number" class="form-control" maxlength="20" >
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
        </div>
    </div>
</div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
            const printBtn = document.getElementById("print-ladger");
if(printBtn !=null){
            printBtn.addEventListener("click", function() {
                
                // Set the current date and time in the invoice
                const now = new Date();
                const formattedDateTime = now.toLocaleString(); // Format: "MM/DD/YYYY, HH:MM:SS AM/PM"
                // document.getElementById("invoiceDateTime").textContent = formattedDateTime;

                // Print the invoice
                window.print();
            }); 
}



            // Search button functionality start
            var orderStatus = document.getElementById("orderStatus");
            var customer_id = document.getElementById("customer_id");
            var order_date = document.getElementById("order_date");
            var searchBtn = document.getElementById("searchBtn");

            // Function to enable/disable search button
            function toggleSearchButton() {
                if (orderStatus.value.trim() !== "" || customer_id.value.trim() !== "" || order_date.value.trim() !== "") {
                    searchBtn.disabled = false;
                } else {
                    searchBtn.disabled = true;
                }
            }

            // Add event listeners to check input changes
            orderStatus.addEventListener("change", toggleSearchButton);
            customer_id.addEventListener("change", toggleSearchButton);
            order_date.addEventListener("input", toggleSearchButton);

            // Call the function initially to set the correct state
            toggleSearchButton();

            
            // search button functionality end

            const addPaymentButtons = document.querySelectorAll(".addPayment");
            // const modal = document.getElementById("addQty");
            const gross_amountIn = document.getElementById("gross_amountId");
            const balanceIn = document.getElementById("balanceId");
            const customer_idIn = document.getElementById("customer_idId");
            const orderIdIn = document.getElementById("orderIdId");
            const invoiceNumberIn = document.getElementById("invoiceNumberId");
            const form = document.getElementById("addPaymentForm");

            addPaymentButtons.forEach(button => {
                button.addEventListener("click", function() {
                    const customer_id = this.getAttribute("data-customer_id");
                    const orderId = this.getAttribute("data-orderId");
                    const balance = this.getAttribute("data-balance");
                    const gross_amount = this.getAttribute("data-gross_amount");
                    const invoiceNumber = this.getAttribute("data-invoiceNumber");
                    // Set values in the modal
                    customer_idIn.value = customer_id;
                    orderIdIn.value = orderId;
                    balanceIn.value = balance;
                    gross_amountIn.value = gross_amount;
                    invoiceNumberIn.innerText = invoiceNumber;
                    // Dynamically set the form action
                    form.action = `<?= BASE_URL ?>/payments/store?type=OrderPayment`;
                });
            });
        });
</script>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>