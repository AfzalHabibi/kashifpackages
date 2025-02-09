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
            <div class="table-responsive rounded mb-3">
                <?php if (!empty($allInventoryLogs)): ?>
                    <table class="data-tables table mb-0 tbl-server-info">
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
                            <?php foreach ($allInventoryLogs as $log):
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