<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/ExtUser.php';
$user = new User();
$extUser = new ExtUser();

?>
<?php title("Quotations"); ?>
<style>
    #invoice {
        display: none;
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
        /* Hide "All quotations" button */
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
        .ladger-action {
            /* Hide pagination controls */
            display: none !important;
        }
    }
</style>
<!-- header  -->
<!-- main -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">

            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">Qoutations List</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/quotations/create" class="btn btn-primary btn-sm add-list"><i class="ri-file-list-line mr-3"></i>Add Quotation</a>

                            <?php if (!empty($quotations)) { ?>
                                <button id="print-ladger" class="btn btn-primary btn-sm dark add-list"><i class="ri-printer-line"></i>Print</button>

                            <?php } ?>

                        </div>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table table-responsive table-sm table-stripped table-hover rounded mb-3">
                        <?php
                        if (!empty($quotations)): ?>
                            <table class="data-tables table mb-0 tbl-server-info">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Customer</th>
                                        <th>Grand Total</th>
                                        <th>Quotation Status</th>
                                        <th class="ladger-action">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">
                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                                    foreach ($quotations as $quotation):
                                        $sr += 1;
                                        $customer = $extUser->getById($quotation["customer_id"]);
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $customer["fullName"] ? $customer["fullName"] : "-" ?></td>
                                            <td><?= $quotation["gross_amount"] ?></td>
                                            <td><?= $quotation["quotationStatus"] ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">

                                                    <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Create Sale"
                                                        href="<?= BASE_URL ?>/sales/store?quotationId=<?= $quotation['quotationId'] ?>"><i class="ri-money-dollar-circle-line mr-0"></i></a>
                                                    <?php if (allows("quotations_detail")) { ?>
                                                        <a class="badge bg-info mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail"
                                                            href="<?= BASE_URL ?>/quotations/detail/<?= $quotation['quotationId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php } ?>
                                                    <?php if (allows("quotations_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/quotations/delete/<?= $quotation['quotationId'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this quotation?')"><i class="ri-delete-bin-line mr-0"></i></a>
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
                            <h5 class="text-center">No quotations found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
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

    });
</script>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>