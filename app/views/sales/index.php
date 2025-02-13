<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/ExtUser.php';
$user = new User();
$extUser = new ExtUser();

?>
<?php title("Sales"); ?>
<style>
    #invoice {
        display: none;
    }

    .pointer {
        cursor: pointer !important;
    }

    @media print {
        body * {
            visibility: hidden;
            /* Hide everything by default */
        }

        #invoice {
            display: block !important;
        }

        .table-responsive,
        .table-responsive table,
        .table-responsive thead,
        .table-responsive tbody,
        .table-responsive tr,
        .table-responsive td,
        .table-responsive th {
            visibility: visible;
            /* Show only the table and its content */
        }

        .table-responsive {
            padding: 0;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }

        /* Hide unnecessary elements */
        .list-action,
        /* Hide action buttons (Edit, Delete, etc.) */
        .add-list,
        /* Hide "All Sales" button */
        .btn,
        /* Hide all buttons */
        .pagination,
        /* Hide pagination */
        .dataTables_filter,
        /* Hide search input */
        #print-ladger,
        /* Hide print button */
        .dataTables_length,
        /* Hide entries per page selector */
        .dataTables_info,
        /* Hide table info */
        .dataTables_paginate,
        .ladger-action,
        .hideOnPrint {
            /* Hide pagination controls */
            display: none !important;
        }
    }
</style>
<!-- header  -->
<!-- main -->
<div class="container-fluid card p-3">
    <div class="row">
        <div class="col-2">
            <h5 class="text-left"><?= empty($search) ? "Sales List" : $search ?></h5>
        </div>
        <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
            <div class="d-flex" style="gap: 5px;">
                <a href="<?= BASE_URL ?>/sales/create" class="btn btn-primary btn-sm mr-0">
                    <i class="ri-file-list-line mr-2"></i>Add Sale
                </a>
                <a href="<?= BASE_URL ?>/sales/view" class="btn btn-primary btn-sm mr-0">All Sales</a>
                <button id="print-ladger" class="btn btn-primary btn-sm">
                    <i class="ri-printer-line mr-2"></i>Print
                </button>
            </div>
        </div>
        <!-- Page end  -->
    </div>
    <hr class="m-3">
    <div class="row">
        <div class="col-sm-12 hideOnPrint">
            <form action="<?= BASE_URL ?>/sales/view?type=search" method="POST" data-toggle="validator" id="orderForm">
                <div class="row align-items-center"> <!-- Added align-items-center -->
                    <div class="col-md-1 d-flex align-items-center">
                        <h5>Search</h5>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group d-flex align-items-center mb-0"> <!-- Added d-flex and mb-0 -->
                            <label class="mr-2 mb-0">Date:</label>
                            <input type="date" id="order_date" name="order_date" class="form-control-sm form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group d-flex align-items-center mb-0">
                            <label class="mr-2 mb-0">Customer:</label>
                            <select name="customer_id" id="customer_id" class="selectpicker form-control-sm form-control" data-style="py-0">
                                <option value="" selected disabled>Select Customer</option>
                                <?php foreach ($customers as $customer) { ?>
                                    <option value="<?= $customer['ext_userId'] ?>"><?= $customer['fullName'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group d-flex align-items-center mb-0">
                            <label class="mr-2 mb-0">Status:</label>
                            <select name="orderStatus" id="orderStatus" class="selectpicker form-control-sm form-control" data-style="py-0">
                                <option value="">Select</option>
                                <option value="delivered">Delivered</option>
                                <option value="completed">Completed</option>
                                <option value="pending">Pending</option>
                                <option value="cancel">Cancel</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" style="width: 100%; " id="searchBtn" class="btn btn-primary btn-sm">Search</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div>
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title text-center">
                    </div>
                </div>
                <div class="card-body">
                    <div class="table table-responsive table-sm table-stripped table-hover rounded mb-3">
                        <?php if (!empty($sales)): ?>
                            <table class="data-ttables table mb-0 tbl-server-info">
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
                                            <td><?= $sale["gross_amount"] ? $sale["gross_amount"] : "-" ?></td>
                                            <td><?= $sale["credit"] ? $sale["credit"] : "-" ?></td>
                                            <td><?= $sale["balance"] ? $sale["balance"] : "-" ?></td>
                                            <td><?= $sale["orderStatus"] ? $sale["orderStatus"] : "-" ?></td>
                                            <td><?= date('d-m-Y', strtotime($sale["order_date"])) ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                    <?php if (allows("sales_detail")) { ?>
                                                        <a class="badge bg-info mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail"
                                                            href="<?= BASE_URL ?>/sales/detail/<?= $sale['orderId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php }
                                                    if (allows("sales_edit")) { ?>

                                                    <?php }
                                                    if (allows("sales_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/sales/delete/<?= $sale['orderId'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this sale?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php if ($totalPages > 1): ?>
                                <nav aria-label="Page navigation">
                                    <ul class="pagination" style=" justify-self: end;">
                                        <?php if ($currentPage > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage - 1 ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <li class="page-item <?= $currentPage == 1 ? 'active' : '' ?>"><a class="page-link" href="?page=1">1</a></li>
                                        <?php if ($currentPage > 3): ?>
                                            <li class="page-item"><span class="page-link">...</span></li>
                                        <?php endif; ?>

                                        <?php for ($i = max(2, $currentPage - 1); $i <= min($totalPages - 1, $currentPage + 1); $i++): ?>
                                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($currentPage < $totalPages - 2): ?>
                                            <li class="page-item"><span class="page-link">...</span></li>
                                        <?php endif; ?>
                                        <li class="page-item <?= $currentPage == $totalPages ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $totalPages ?>"><?= $totalPages ?></a></li>

                                        <?php if ($currentPage < $totalPages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage + 1 ?>" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        <?php else: ?>
                            <h5 class="text-center"><?= empty($search) ? "No sales found." : "No sales found for this search." ?></h5>
                        <?php endif; ?>
                    </div>
                </div>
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

        
    });
</script>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>