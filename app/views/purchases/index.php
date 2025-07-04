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
<div class="container-fluid pb-4 animate-fade-in">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left">Purchases List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/purchases/create" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Add Purchase</a>
                            <?php if (!empty($purchases)) { ?>
                                <button id="print-ladger" class="btn btn-secondary btn-sm"><i class="ri-printer-line"></i>Print</button>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-1">
                <div class="card-body">
                    <div class="table-container">
                        <?php if (!empty($purchases)): ?>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Sr#</th>
                                        <th>Vendor</th>
                                        <th>Gross Amount</th>
                                        <th>Credit</th>
                                        <th>Balance</th>
                                        <th>Payment Status</th>
                                        <th>Purchase Date</th>
                                        <th>Created by</th>
                                         <th class="hideOnPrint">
                                            <div class="form-actions">
                                                Action
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                                    foreach ($purchases as $purchase):
                                        $sr += 1;
                                        $created_by = $user->getById($purchase["created_by"])["user_name"];
                                        $customer = $extUser->getById($purchase["customer_id"]);
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $customer ? $customer["fullName"] : "-" ?></td>
                                            <td><?= $purchase["gross_amount"] ?></td>
                                            <td><?= $purchase["credit"] ?></td>
                                            <td><?= $purchase["balance"] ?></td>
                                            <td><?= $purchase["purchase_status"] ?></td>
                                            <td><?= date('d-m-Y', strtotime($purchase['purchase_date'])) ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="form-actions">
                                                    <?php if (allows("purchases_detail")) { ?>
                                                        <a class="badge bg-primary mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail"
                                                            href="<?= BASE_URL ?>/purchases/detail/<?= $purchase['purchase_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php }
                                                    if (allows("purchases_delete")) { ?>
                                                        <a class="delete-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/purchases/delete/<?= $purchase['purchase_id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this purchase?')"><i class="ri-delete-bin-line mr-0"></i></a>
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
                                        <?php
                                        if ($currentPage > 2) {
                                            echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                                            echo '<li class="page-item"><span class="page-link">...</span></li>';
                                        }
                                        echo '<li class="page-item active"><a class="page-link" href="?page=' . $currentPage . '">' . $currentPage . '</a></li>';
                                        if ($currentPage < $totalPages - 1) {
                                            echo '<li class="page-item"><span class="page-link">...</span></li>';
                                            echo '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . '">' . $totalPages . '</a></li>';
                                        }
                                        ?>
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
                            <h5 class="empty-message">No purchases found.</h5>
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