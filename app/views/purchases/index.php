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
        visibility: hidden !important; /* Hide everything by default */
    }

    .table-responsive, 
    .table-responsive table, 
    .table-responsive thead, 
    .table-responsive tbody, 
    .table-responsive tr, 
    .table-responsive td, 
    .table-responsive th {
        visibility: visible !important; /* Ensure table elements are visible */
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
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/purchases/create" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add Purchase</a>
            </div>
        </div>
        <?php if (!empty($purchases)){ ?>
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-end mb-4">
                <button id="print-ladger" class="btn btn-primary-dark add-list"><i class="ri-printer-line"></i>Print</button>
            </div>
        </div>
            <?php }?>
        <div class="col-lg-12">
            <div class="table-responsive rounded mb-3">
                <?php if (!empty($purchases)): ?>
                    <table class="data-tables table mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th class="hideOnPrint">
                                    <div class="checkbox d-inline-block">
                                        <input type="checkbox" class="checkbox-input" id="checkbox1">
                                        <label for="checkbox1" class="mb-0"></label>
                                    </div>
                                </th>
                                <th>Purchase Id</th>
                                <!-- <th>Purchase Title</th> -->
                                <th>Customer</th>
                                <th class="hideOnPrint">Gate Pass Number</th>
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
                            <?php foreach ($purchases as $purchase):
                                $created_by=$user->getById($purchase["created_by"])["userName"];
                                $customer = $extUser->getById($purchase["customer_id"]);
                            ?>
                                <tr>
                                    <td class="hideOnPrint">
                                        <div class="checkbox d-inline-block">
                                            <input type="checkbox" class="checkbox-input" id="checkbox2">
                                            <label for="checkbox2" class="mb-0"></label>
                                        </div>
                                    </td>
                                    <td><?= $purchase["purchase_id"] ?></td>
                                    <td><?= $customer ? $customer["fullName"] : "-" ?></td>
                                    <td class="hideOnPrint"><?= $purchase["gate_pass"] ?></td>
                                    <td><?= $purchase["gross_amount"] ?></td>
                                    <td><?= $purchase["credit"] ?></td>
                                    <td><?= $purchase["balance"] ?></td>
                                    <td><?= $purchase["purchaseStatus"] ?></td>
                                    <td><?= date("n/j/Y", strtotime($purchase["purchaseDate"])) ?></td>
                                    <td><?= $created_by?></td>
                                    <td>
                                        <div class="d-flex align-items-center list-action">
                                            <!-- <a id="view-purchase" class="badge badge-info mr-2" data-toggle="modal" data-target="#singlepurchase" data-placement="top" title="" data-original-title="View"
                                                href="#" data-purchase-id="">
                                                <i class="ri-eye-line mr-0"></i>
                                            </a> -->
                                            <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                href="<?= BASE_URL ?>/purchases/edit/<?= $purchase['purchase_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                            <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                href="<?= BASE_URL ?>/purchases/delete/<?= $purchase['purchase_id'] ?>"
                                                onclick="return confirm('Are you sure you want to delete this purchase?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <h2>No purchases found.</h2>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
            const printBtn = document.getElementById("print-ladger");
            printBtn.addEventListener("click", function() {
                
                // Set the current date and time in the invoice
                const now = new Date();
                const formattedDateTime = now.toLocaleString(); // Format: "MM/DD/YYYY, HH:MM:SS AM/PM"
                // document.getElementById("invoiceDateTime").textContent = formattedDateTime;

                // Print the invoice
                window.print();
            });
        });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>