<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Brand.php';
$user = new User();
$Brand = new Brand();

?>
<?php title("Products"); ?>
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
<!-- main -->
<div class="container-fluid pb-4 animate-fade-in">
    <div class="row">
        <div class="col-lg-12">
            <div class="container-fluid pb-4 card">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left">Products List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/products/create" class="btn btn-primary btn-sm mr-0">Add Product</a>
                            <?php if (!empty($products)) { ?>
                                <button id="print-ladger" class="btn btn-secondary btn-sm"><i class="ri-printer-line"></i>Print</button>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-1">
                <div class="card-body">
                    <div class="table-container">
                        <?php if (!empty($products)): ?>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Sr#</th>
                                        <th>Product Name</th>
                                        <th>Purchase Price</th>
                                        <th>Sale Price</th>
                                        <th>Quantity</th>
                                        <th>Ply</th>
                                        <th>S/P able</th>
                                        <th>Created By</th>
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
                                    foreach ($products as $product):
                                        $sr += 1;
                                        $created_by = $user->getById($product["created_by"])["user_name"];
                                        $brand = $Brand->getById($product["brand_id"]);
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $product["product_name"] ?></td>
                                            <td><?= $product["purchase_price"] ?></td>
                                            <td><?= $product["sale_price"] ?></td>
                                            <td class="showOnPrint"> <span style="font-size: 14px;" class="showOnPrint <?= $product["quantity"] <= 0 ? 'badge badge-danger' : '' ?>"><?= $product["quantity"] ?></span></td>
                                            <td><?= $product["ply"] ? $product["ply"] : "-" ?></td>
                                            <td><?php
                                                if ($product["sale_able"] == 1 && $product["purchase_able"] == 1) {
                                                    echo "Both";
                                                } else if ($product["sale_able"] == 1 && $product["purchase_able"] == 0) {
                                                    echo "Sale Able";
                                                } else if ($product["sale_able"] == 0 && $product["purchase_able"] == 1) {
                                                    echo "Purchase Able";
                                                } ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="form-actions">

                                                    <?php if (allows("products_edit")) { ?>
                                                        <a class="edit-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/products/edit/<?= $product['product_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php }
                                                    if (allows("products_delete")) { ?>
                                                        <a class="delete-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/products/delete/<?= $product['product_id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this product?')"><i class="ri-delete-bin-line mr-0"></i></a>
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
                            <h5 class="empty-message">No products found.</h5>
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