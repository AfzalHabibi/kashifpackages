<?php

class QuotationController extends BaseController
{
    private $saleModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->saleModel = $this->model('Sale');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $quotations = $this->saleModel->getAllQuotations();
            $this->view('quotations/index', ['quotations' => $quotations]);
        });
    }

    public function create()
    {
        $this->tryCatch(function () {
            $orders = $this->saleModel->getAll();
            $this->view('quotations/create', ['orders' => $orders]);
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            // Validate input data
            $rules = [
                'orderId' => [
                    'required' => true,
                    'message' => 'Order is required.',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $orders = $this->saleModel->getAll();
                $this->view('quotations/create', ['orders' => $orders, 'errors' => $errors]);
                return;
            }

            // Prepare data for insertion
            $data = [
                'orderId' => $_POST['orderId'],
                'quotationNumber' => $_POST['quotationNumber'],
                'quotationDate' => $_POST['quotationDate'],
                'description' => $_POST['description'],
                'totalAmount' => $_POST['totalAmount'],
                'status' => $_POST['status'],
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->saleModel->createQuotation($data);

            // Log the action
            $this->auditLogModel->log(
                'quotations',
                $rowId,
                'create',
                null,
                $data,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Quotation created successfully!';
            $this->redirect('/quotations/view');
        });
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $quotation = $this->saleModel->getQuotationById($id["id"]);
            $orders = $this->saleModel->getAll();
            $this->view('quotations/edit', [
                'quotation' => $quotation,
                'orders' => $orders,
            ]);
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            // Validate input data
            $rules = [
                'orderId' => [
                    'required' => true,
                    'message' => 'Order is required.',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $quotation = $this->saleModel->getQuotationById($id["id"]);
                $orders = $this->saleModel->getAll();
                $this->view('quotations/edit', [
                    'quotation' => $quotation,
                    'orders' => $orders,
                    'errors' => $errors,
                ]);
                return;
            }

            // Prepare data for update
            $data = [
                'orderId' => $_POST['orderId'],
                'quotationNumber' => $_POST['quotationNumber'],
                'quotationDate' => $_POST['quotationDate'],
                'description' => $_POST['description'],
                'totalAmount' => $_POST['totalAmount'],
                'status' => $_POST['status'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $this->saleModel->updateQuotation($id["id"], $data);

            // Log the action
            $newData = $this->saleModel->getQuotationById($id["id"]);
            $this->auditLogModel->log(
                'quotations',
                $id["id"],
                'update',
                $this->saleModel->getQuotationById($id["id"]),
                $newData,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Quotation updated successfully!';
            $this->redirect('/quotations/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $quotation = $this->saleModel->getQuotationById($id["id"]);
            $this->saleModel->deleteQuotation($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'quotations',
                $id["id"],
                'delete',
                $quotation,
                null,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Quotation deleted successfully!';
            $this->redirect('/quotations/view');
        });
    }
    public function logs()
    {
    
        $this->tryCatch(function () {
            // Fetch logs for orders, products, and purchases
            $quotationsLogs = $this->auditLogModel->getLogsByTable('quotations');
            $ordersLogs = $this->auditLogModel->getLogsByTable('orders');
    
            // Combine all logs into a  single array
            $Logs = array_merge($quotationsLogs,$ordersLogs);
    
            // Sort logs by created_at timestamp (most recent first)
            usort($Logs, function ($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            // Pass logs to the view
            $this->view('quotations/logs', ['logs' => $Logs]);
        });
    }
    
}