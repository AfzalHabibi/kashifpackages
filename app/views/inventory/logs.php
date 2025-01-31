<?php
require_once __DIR__ . '/../layouts/header.php';
$BaseModel= new BaseModel();

// Define excluded fields
$excludedFields = ['brandId', 'created_at', 'updated_at', 'created_by', 'updated_by'];
?>
<style>
    .json-data {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #e9ecef;
    }

    .json-item {
        display: flex;
        margin-bottom: 5px;
    }

    .json-key {
        font-weight: bold;
        color: #007bff;
        margin-right: 10px;
    }

    .json-value {
        color: #28a745;
    }

    .text-muted {
        color: #6c757d;
    }
</style>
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
                <?php if (!empty($logs)): ?>
                    <table class="data-tables table mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th>ID</th>
                                <th>Table Name</th>
                                <th>Row ID</th>
                                <th>Action</th>
                                <th>Previous Data</th>
                                <th>New Data</th>
                                <th>Created At</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody class="ligth-body">
                            <?php foreach ($logs as $log):
                            $created_by = $BaseModel->getUserNameById($log["created_by"]);
                            ?>
                                <tr>
                                    <td><?= $log['id'] ?></td>
                                    <td><?= $log['table_name'] ?></td>
                                    <td><?= $log['row_id'] ?></td>
                                    <td><?= ucfirst($log['action']) ?></td>
                                    <td>
                                        <?php if ($log['prev_data']): ?>
                                            <div class="json-data">
                                                <?php
                                                $prevData = json_decode($log['prev_data'], true);
                                                // Filter out unwanted fields
                                                $filteredPrevData = array_diff_key($prevData, array_flip($excludedFields));
                                                foreach ($filteredPrevData as $key => $value): ?>
                                                    <div class="json-item">
                                                        <span class="json-key"><?= $key ?>:</span>
                                                        <span class="json-value"><?= $value ?? 'N/A' ?></span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($log['new_data']): ?>
                                            <div class="json-data">
                                                <?php
                                                $newData = json_decode($log['new_data'], true);
                                                // Filter out unwanted fields
                                                $filteredNewData = array_diff_key($newData, array_flip($excludedFields));
                                                foreach ($filteredNewData as $key => $value): ?>
                                                    <div class="json-item">
                                                        <span class="json-key"><?= $key ?>:</span>
                                                        <span class="json-value"><?= $value ?? 'N/A' ?></span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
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