<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/ExtUser.php';
$user = new User();
$extUser = new ExtUser();

?>
<?php title("Orders"); ?>
<style>
    #invoice{
        display: none;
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
        .add-list,     /* Hide "All quotations" button */
        .btn,          /* Hide all buttons */
        .pagination,   /* Hide pagination */
        .dataTables_filter, /* Hide search input */
        #print-ladger, /* Hide print button */
        .dataTables_length, /* Hide entries per page selector */
        .dataTables_info, /* Hide table info */
        .dataTables_paginate,.ladger-action { /* Hide pagination controls */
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
                <a href="<?= BASE_URL ?>/quotations/create" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add Quotation</a>
            </div>
        </div>
        <?php if (!empty($quotations)){ ?>
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-end mb-4">
                <button id="print-ladger" class="btn btn-primary-dark add-list"><i class="ri-printer-line"></i>Print</button>
            </div>
        </div>
        <?php } ?>
        <div class="col-lg-12">
            <div class="table-responsive rounded mb-3">
                <?php if (!empty($quotations)): ?>
                    <table class="data-tables table mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th>Quotation Number</th>
                                <th>Customer</th>
                                <th>Gross Amount</th>
                                <th>Credit</th>
                                <th>Balance</th>
                                <th>Quotation Status</th>
                                <th class="ladger-action">Action</th>
                            </tr>
                        </thead>
                        <tbody class="ligth-body">
                            <?php foreach ($quotations as $quotation):
                                $customer = $extUser->getById($quotation["customer_id"]);
                            ?>
                                <tr>
                                    <td><?= $quotation["quotationId"] ?></td>
                                    <td><?= $customer["fullName"] ? $customer["fullName"] : "-" ?></td>
                                    <td><?= $quotation["gross_amount"] ?></td>
                                    <td><?= $quotation["credit"] ?></td>
                                    <td><?= $quotation["balance"] ?></td>
                                    <td><?= $quotation["quotationStatus"] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center list-action">
                                            
                                            <a class="badge bg-info mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail"
                                                href="<?= BASE_URL ?>/quotations/detail/<?= $quotation['quotationId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                            <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Update"
                                                href="<?= BASE_URL ?>/quotations/edit/<?= $quotation['quotationId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                            <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                href="<?= BASE_URL ?>/quotations/delete/<?= $quotation['quotationId'] ?>"
                                                onclick="return confirm('Are you sure you want to delete this quotation?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <h2>No quotations found.</h2>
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