<?php

class AuditLogController extends BaseController
{
    private $auditLogModel;

    public function __construct()
    {
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function activity_logs_view()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            $allLogs = $this->auditLogModel->getPaginatedLogs($limit, $offset);
            $totalLogs = $this->auditLogModel->getTotalLogCount();
            $totalPages = ceil($totalLogs / $limit);

            $this->view('others/showLogs', [
                'allLogs' => $allLogs,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        });
    }

    public function activity_logs_delete()
    {
        $this->tryCatch(function () {
            $this->auditLogModel->deleteAllAuditLogs();
            $_SESSION['success_message'] = 'All audit logs deleted successfully!';
            $this->redirect('/activity_logs/view');
        });
    }

    public function deleteInventoryLogsByRowId($rowId)
    {
        $this->tryCatch(function () use ($rowId) {
            $this->auditLogModel->deleteInventoryLogsByRowId($rowId["id"]);
            $_SESSION['success_message'] = 'Inventory logs deleted successfully!';
            $this->redirect('/products/view');
        });
    }
}
