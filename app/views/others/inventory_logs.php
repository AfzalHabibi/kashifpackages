<?php

require_once __DIR__ . '/../layouts/header.php';
$BaseModel = new BaseModel();
require_once __DIR__ . '/../../models/Product.php';
$product=new Product();
title("Inventory Logs");
?>
<!-- header  -->
<!-- main -->
<div class="container-fluid">
    

    <div class="row">
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <h4>Inventory Logs</h4>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="table table-responsive table-sm table-stripped table-hover rounded mb-3">
                <?php if (!empty($allInventoryLogs)): ?>
                    <table class="data-ttables table mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th>Product Name</th>
                                <th>Message</th>
                                <th>Description</th>
                                <th>Qty</th>
                                <th>Created At</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <!-- D:\programs\xampp\apache\conf\extra\httpd-vhosts.conf -->
                        <tbody class="ligth-body">
                            <?php
                            $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                            foreach ($allInventoryLogs as $log):
                                $sr += 1;
                                $created_by = $BaseModel->getUserNameById($log["created_by"]);
                                $productName=$product->getById($log["row_id"])["productName"];
                            ?>
                                <tr>
                                    <td><?= $productName?></td>
                                    <td><?= $log['message'] ?></td>
                                    <td><?= $log['description'] ?></td>
                                    <td><?= $log['qty'] ?></td>
                                    <td><?= $log['created_at'] ?></td>
                                    <td><?= $created_by ?></td>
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
                    <h2>No logs found.</h2>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>