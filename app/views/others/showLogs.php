<?php
require_once __DIR__ . '/../layouts/header.php';
$BaseModel = new BaseModel();
// Define excluded fields
title("All logs");
$excludedFields = ['brand_id', 'created_at', 'updated_at', 'created_by', 'updated_by', 'password'];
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
<div class="container-fluid pb-4 animate-fade-in">
    <div class="row p-3">
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <h4>Audit Logs</h4>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-end mb-4">
                <!-- with confirm -->
                <a href="<?= BASE_URL ?>/activity_logs/delete_all" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete all logs?')">Delete All Logs</a>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="table-container">
                <?php if (!empty($allLogs)){?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Table Name</th>
                                <th>Row ID</th>
                                 <th>
                                            <div class="form-actions">
                                                Action
                                            </div>
                                        </th>
                                <th>Previous Data</th>
                                <th>New Data</th>
                                <th>Created At</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                            foreach ($allLogs as $log):
                                $sr += 1;
                                $created_by = $BaseModel->getUserNameById($log["created_by"]);
                            ?>
                                <tr>
                                    <td><?= $sr ?></td>
                                    <td><?= $log['table_name'] ?></td>
                                    <td><?= $log['row_id'] ?></td>
                                    <td><?= ucfirst($log['action']) ?></td>
                                    <td>
                                        <?php if ($log['prev_data']): ?>
                                            <div class="json-data">
                                                <?php
                                                $prevData = json_decode($log['prev_data'], true);
                                                if (json_last_error() === JSON_ERROR_NONE && is_array($prevData)) {
                                                    // Filter out unwanted fields
                                                    $filteredPrevData = array_diff_key($prevData, array_flip($excludedFields));
                                                    foreach ($filteredPrevData as $key => $value): ?>
                                                        <div class="json-item">
                                                            <span class="json-key"><?= $key ?>:</span>
                                                            <span class="json-value"><?= is_array($value) ? json_encode($value) : ($value ?? 'N/A') ?></span>
                                                        </div>
                                                    <?php endforeach;
                                                } else {
                                                    // If not JSON, display as-is
                                                    echo htmlspecialchars($log['prev_data']);
                                                }
                                                ?>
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
                                                if (json_last_error() === JSON_ERROR_NONE && is_array($newData)) {
                                                    // Filter out unwanted fields
                                                    $filteredNewData = array_diff_key($newData, array_flip($excludedFields));
                                                    foreach ($filteredNewData as $key => $value): ?>
                                                        <div class="json-item">
                                                            <span class="json-key"><?= $key ?>:</span>
                                                            <span class="json-value"><?= is_array($value) ? json_encode($value) : ($value ?? 'N/A') ?></span>
                                                        </div>
                                                    <?php endforeach;
                                                } else {
                                                    // If not JSON, display as-is
                                                    echo htmlspecialchars($log['new_data']);
                                                }
                                                ?>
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
                <?php } else{ ?>
                    <tr>
                        <h5 class="text-center">Activity logs are not found</h5>
                    </tr>
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>