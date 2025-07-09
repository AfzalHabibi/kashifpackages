<?php

class ExtUserController extends BaseController
{
    private $extUserModel;
    private $auditLog;
    private $saleModel;
    private $purchaseModel;
    private $paymentModel;

    public function __construct()
    {
        $this->extUserModel = $this->model('ExtUser');
        $this->auditLog = $this->model('AuditLog');
        $this->saleModel = $this->model('Sale');
        $this->purchaseModel = $this->model('Purchase');
        $this->paymentModel = $this->model('Payment');
    }

    public function index($params = [])
    {
        $this->tryCatch(function () use ($params) {
            $usertype = $params['type'];
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT;
            $offset = ($page - 1) * $limit;

            $search = isset($_GET['search']) ? trim($_GET['search']) : '';

            if (!empty($search)) {
                $ext_users = $this->extUserModel->getFilteredByUsertype($usertype, $search, $limit, $offset);
                $totalUsers = $this->extUserModel->getFilteredCountByUsertype($usertype, $search);
            } else {
                $ext_users = $this->extUserModel->getPaginatedByUsertype($usertype, $limit, $offset);
                $totalUsers = $this->extUserModel->getTotalCountByUsertype($usertype);
            }
            $totalPages = ceil($totalUsers / $limit);

            $this->view('ext_users/index', [
                'ext_users' => $ext_users,
                'usertype' => $usertype,
                'totalPages' => $totalPages,
                'currentPage' => $page,
                'search' => $search,
            ]);
        });
    }

    public function create($params = [])
    {
        $this->tryCatch(function () use ($params) {
            $usertype = $params['type'];
            $this->view('ext_users/create', ['usertype' => $usertype]);
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            // Validate input data
            $rules = [
                'fullName' => [
                    'required' => true,
                    'message' => 'Full Name is required.',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $_SESSION['form_data'] = $_POST;
                $_SESSION['errors'] = $errors;
                $this->redirectBack();
                return;
            }

            $data = [
                'fullName' => $_POST['fullName'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'gst' => $_POST['gst'],
                'ntn' => $_POST['ntn'],
                'usertype' => $_POST['usertype'],
                'address' => $_POST['address'],
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->extUserModel->create($data);

            // Log the action
            $this->auditLog->log(
                'external_users',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = $_POST['usertype'] . ' created successfully!';
            $this->redirect('/customers/view?type=' . $_POST['usertype']);
        });
    }

    public function single($id)
    {
        $this->tryCatch(function () use ($id) {
            $ext_user = $this->extUserModel->getById($id);
            $response = [
                'ext_user' => $ext_user,
            ];
            echo json_encode($response);
            exit;
        });
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $ext_user = $this->extUserModel->getById($id["id"]);
            $this->view('ext_users/edit', ['ext_user' => $ext_user]);
        });
    }

    public function ledgerPrint($id)
    {
        $this->tryCatch(function () use ($id) {
            $customer = $this->extUserModel->getById($id["id"]);
            $ledgerEntries = $this->extUserModel->getCustomerLedger($id["id"]);

            // Calculate running balance
            $balance = 0;
            foreach ($ledgerEntries as &$entry) {
                $balance = $balance + $entry['debit'] - $entry['credit'];
                $entry['balance'] = $balance;
            }
            $this->view('ext_users/ledger_print', [
                'customer' => $customer,
                'ledgerEntries' => $ledgerEntries
            ]);
        });
    }


    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            // Validate input data
            $rules = [
                'fullName' => [
                    'required' => true,
                    'message' => 'Full Name is required.',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $_SESSION['form_data'] = $_POST;
                $_SESSION['errors'] = $errors;
                $this->redirectBack();
                return;
            }

            $data = [
                'fullName' => $_POST['fullName'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'gst' => $_POST['gst'],
                'ntn' => $_POST['ntn'],
                'usertype' => $_POST['usertype'],
                'address' => $_POST['address'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $this->extUserModel->update($id["id"], $data);

            // Log the action
            $newData = $this->extUserModel->getById($id["id"]);
            $this->auditLog->log(
                'external_users',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $this->extUserModel->getById($id["id"]),
                $newData
            );

            $_SESSION['success_message'] = $_POST['usertype'] . ' updated successfully!';
            $this->redirect('/customers/view?type=' . $_POST['usertype']);
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            // Check if there are any orders/sales against the customer
            $orders = $this->saleModel->getOrdersByCustomerId($id["id"]);
            if (!empty($orders)) {
                $_SESSION['error_message'] = 'Cannot delete customer with existing orders/sales.';
                $this->redirect('/customers/view?type=' . $id["type"]);
                return;
            }

            $ext_user = $this->extUserModel->getById($id["id"]);
            $this->extUserModel->delete($id["id"]);
            // Log the action
            $this->auditLog->log(
                'external_users',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $ext_user,
                null
            );
            $_SESSION['success_message'] = $id["type"] . ' deleted successfully!';
            $this->redirect('/customers/view?type=' . $id["type"]);
        });
    }
    public function ledger($id)
    {
        $this->tryCatch(function () use ($id) {
            $customer = $this->extUserModel->getById($id["id"]);
            $filters = [
                'transaction_date' => $_GET['transaction_date'] ?? '',
                'status' => $_GET['status'] ?? '',
                'debit' => $_GET['debit'] ?? '',
                'credit' => $_GET['credit'] ?? '',
            ];
            $hasFilters = !empty($filters['transaction_date']) || !empty($filters['status']) || !empty($filters['debit']) || !empty($filters['credit']);

            if ($hasFilters) {
                $ledgerEntries = $this->extUserModel->getFilteredLedger($id["id"], $filters);
            } else {
                $ledgerEntries = $this->extUserModel->getCustomerLedger($id["id"]);
            }

            // Calculate running balance
            $balance = 0;
            foreach ($ledgerEntries as &$entry) {
                $balance = $balance + $entry['debit'] - $entry['credit'];
                $entry['balance'] = $balance;
            }
            $this->view('ext_users/ledger', [
                'customer' => $customer,
                'ledgerEntries' => $ledgerEntries,
                'filters' => $filters,
                'hasFilters' => $hasFilters,
            ]);
        });
    }
}
