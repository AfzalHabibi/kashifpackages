<?php

class PaymentController extends BaseController
{
    private $paymentModel;
    private $saleModel;
    private $purchaseModel;
    private $auditLog;
    private $BaseModel;
    private $ExtUserModel;

    public function __construct()
    {
        $this->paymentModel = $this->model('Payment');
        $this->saleModel = $this->model('Sale');
        $this->purchaseModel = $this->model('Purchase');
        $this->auditLog = $this->model('AuditLog');
        $this->ExtUserModel = $this->model('ExtUser');
        $this->BaseModel = new BaseModel;
    }

    public function index()
    {
        $this->tryCatch(function () {
            $payments = $this->paymentModel->getAll();
            $this->view('payments/index', ['payments' => $payments]);
        });
    }
    public function create()
    {
        $this->tryCatch(function () {
            $customers = $this->ExtUserModel->getAll();
            $this->view('payments/create',["customers"=>$customers]);
        });
    }
    public function store($params)
    {
            $rules = [
                'amount' => [
                    'required' => true,
                    'message' => 'Payment Amount is required.',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                // Store form data and errors in the session
                $_SESSION['form_data'] = $_POST; // Save the submitted form data
                $_SESSION['errors'] = $errors;   // Save the validation errors
                // Redirect back to the form page
                $this->redirectBack();
                return;
            }// If validation passes, proceed with database insertion
            if ($params["type"]=="purchasePayment") {
                // var_dump($_POST);
                // die;

                $data=[
                    "payment_type"=>"purchase",
                    "payment_direction"=>"debit",
                    "purchase_id"=>$_POST["purchase_id"],
                    "customer_id"=>$_POST["customer_id"],
                    "amount"=>$_POST["amount"],
                    "payment_date"=>$_POST["payment_date"],
                    "payment_method"=>$_POST["payment_method"],
                    "status"=>$_POST["payment_status"],
                    "reference_number"=>$_POST["reference_number"],
                    "description"=>$_POST["description"],
                    "created_by"=>$_SESSION['user_id']];
            
                // Use tryCatch to handle database errors
                $this->tryCatch(function () use ($data) {
                $rowId= $this->paymentModel->create($data);
                    // Log the action
                    $this->auditLog->log(
                        'payments',
                        $rowId,
                        'create',
                        $_SESSION['user_id'],
                        null,
                        $data
                    );
                    // Update Sale 
                    $currentPurchase=$this->purchaseModel->getById($_POST["purchase_id"]);
                    // var_dump($_POST["amount"]);
                    // die;
                    $prevCredit=$currentPurchase["credit"];
                    $prevBallance=$currentPurchase["balance"];
                    $newCredit=$prevCredit+$_POST["amount"];
                    $newBallance=$prevBallance-$_POST["amount"];
                    $data=[
                        "credit"=>$newCredit,
                        "balance"=>$newBallance
                    ];
                    $rowId=$this->purchaseModel->update($_POST["purchase_id"],$data);
                    $this->auditLog->log(
                        'purchase',
                        $rowId,
                        'update',
                        $_SESSION['user_id'],
                        [
                            "purchase_id"=>$currentPurchase["purchase_id"],
                            "credit"=>$currentPurchase["credit"],
                            "balance"=>$currentPurchase["balance"],
                        ],
                        [
                            "purchase_id"=>$currentPurchase["purchase_id"],
                            "credit"=>$currentPurchase,
                            "balance"=>$currentPurchase
                        ]
                    );
                    $_SESSION['success_message'] = 'Payment added successfully!';
                    unset($_SESSION['form_data']);
                    unset($_SESSION['errors']);
                    $this->redirect('/purchases/view');
                });
        }
            if ($params["type"]=="OrderPayment") {
                $data=[
                    "payment_type"=>"sale",
                    "payment_direction"=>"credit",
                    "sale_id"=>$_POST["orderId"],
                    "customer_id"=>$_POST["customer_id"],
                    "amount"=>$_POST["amount"],
                    "payment_date"=>$_POST["payment_date"],
                    "payment_method"=>$_POST["payment_method"],
                    "reference_number"=>$_POST["reference_number"],
                    "description"=>$_POST["description"],
                    "created_by"=>$_SESSION['user_id']];
            
                // Use tryCatch to handle database errors
                $this->tryCatch(function () use ($data) {
                $rowId= $this->paymentModel->create($data);
                    // Log the action
                    $this->auditLog->log(
                        'payments',
                        $rowId,
                        'create',
                        $_SESSION['user_id'],
                        null,
                        $data
                    );
                    // Update Sale 
                    $currentSale=$this->saleModel->getById($_POST["orderId"]);
                    $prevCredit=$currentSale["credit"];
                    $prevBallance=$currentSale["balance"];
                    $newCredit=$prevCredit+$_POST["amount"];
                    $newBallance=$prevBallance-$_POST["amount"];
                    $data=[
                        "credit"=>$newCredit,
                        "balance"=>$newBallance
                    ];
                    $rowId=$this->saleModel->update($_POST["orderId"],$data);
                    $this->auditLog->log(
                        'orders',
                        $rowId,
                        'update',
                        $_SESSION['user_id'],
                        [
                            "invoiceNumber"=>$currentSale["invoiceNumber"],
                            "credit"=>$currentSale["credit"],
                            "balance"=>$currentSale["balance"],
                        ],
                        [
                            "invoiceNumber"=>$currentSale["invoiceNumber"],
                            "credit"=>$newCredit,
                            "balance"=>$newBallance
                        ]
                    );
                    $_SESSION['success_message'] = 'Payment added successfully!';
                    unset($_SESSION['form_data']);
                    unset($_SESSION['errors']);
                    $this->redirect('/sales/detail/'.$_POST["orderId"]);
                });
        }
            if ($params["type"]=="simplePayment") {
                $customer=$this->ExtUserModel->getById($_POST["customer_id"]);
                // var_dump($customer);
                // die;
                $payment_type=$customer["usertype"]=="customer"?"sale":"purchase";
                $payment_direction=$customer["usertype"]=="customer"?"credit":"debit";
                $data=[
                    "payment_type"=>$payment_type,
                    "payment_direction"=>$payment_direction,
                    "customer_id"=>$_POST["customer_id"],
                    "amount"=>$_POST["amount"],
                    "payment_date"=>$_POST["payment_date"],
                    "payment_method"=>$_POST["payment_method"],
                    "reference_number"=>$_POST["reference_number"],
                    "description"=>$_POST["description"],
                    "created_by"=>$_SESSION['user_id']];
            
                // Use tryCatch to handle database errors
                $this->tryCatch(function () use ($data) {
                $rowId= $this->paymentModel->create($data);
                    // Log the action
                    $this->auditLog->log(
                        'payments',
                        $rowId,
                        'create',
                        $_SESSION['user_id'],
                        null,
                        $data
                    );
                    $_SESSION['success_message'] = 'Payment added successfully!';
                    unset($_SESSION['form_data']);
                    unset($_SESSION['errors']);
                    $customer=$this->ExtUserModel->getById($_POST["customer_id"]);
                    $usertype = $customer['usertype'];
                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
                    $offset = ($page - 1) * $limit;

                    $ext_users = $this->ExtUserModel->getPaginatedByUsertype($usertype, $limit, $offset);
                    $totalUsers = $this->ExtUserModel->getTotalCountByUsertype($usertype);
                    $totalPages = ceil($totalUsers / $limit);

                    $this->view('ext_users/index', [
                        'ext_users' => $ext_users,
                        'usertype' => $usertype,
                        'totalPages' => $totalPages,
                        'currentPage' => $page
                    ]);
                    $this->redirect('/payments/view');
                });
        }
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $customers = $this->ExtUserModel->getAll();
            $payment = $this->paymentModel->getById($id["id"]);
            $this->view('payments/edit', ['payment' => $payment,"customers"=>$customers]);
        });
    }

    public function update($id)
    {
        $rules = [
            'customer_id' => [
                'required' => true,
                'message' => 'Customer Name is required.',
            ],
            'amount' => [
                'required' => true,
                'message' => 'Payment Name  is required.',
            ],
            'payment_method' => [
                'required' => true,
                'message' => 'Payment Method  is required.',
            ],
        ];

        $errors = $this->validate($rules, $_POST);

        if (!empty($errors)) {
            // Pass errors back to the form
            $_SESSION['form_data'] = $_POST;
            $_SESSION['errors'] = $errors;
            $this->redirectBack();
            return;
        }

        $this->tryCatch(function () use ($id) {
            $prevData = $this->paymentModel->getById($id["id"]);// array(8) { ["customer_id"]=> string(1) "1" ["amount"]=> string(8) "12000.00" ["payment_date"]=> string(10) "2025-02-02" ["payment_method"]=> string(13) "bank_transfer" ["payment_direction"]=> string(6) "credit" ["payment_status"]=> string(4) "paid" ["reference_number"]=> string(4) "1222" ["description"]=> string(11) "description" }
            $customer=$this->ExtUserModel->getById($_POST["customer_id"]);
            $payment_type=$customer["usertype"]=="customer"?"sale":"purchase";
            $data=[
                "payment_type"=>$payment_type,
                "payment_direction"=>"credit",
                "customer_id"=>$_POST["customer_id"],
                "amount"=>$_POST["amount"],
                "payment_date"=>$_POST["payment_date"],
                "payment_method"=>$_POST["payment_method"],
                "status"=>$_POST["payment_status"],
                "reference_number"=>$_POST["reference_number"],
                "description"=>$_POST["description"],
                "updated_by"=>$_SESSION['user_id'],
            ];
        
            $rowId= $this->paymentModel->update($id["id"], $data);
                // Log the action
                $this->auditLog->log(
                    'payments',
                    $rowId,
                    'update',
                    $_SESSION['user_id'],
                    $prevData,
                    $data
                );
                $_SESSION['success_message'] = 'Payment Updated successfully!';
                unset($_SESSION['form_data']);
                unset($_SESSION['errors']);
                $this->redirect('/payments/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->paymentModel->getById($id["id"]);
            $this->paymentModel->delete($id["id"]);

            // Log the action
            $this->auditLog->log(
                'payments',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null);

            $_SESSION['success_message'] = 'Payment deleted successfully!';
            $this->redirect('/payments/view');
        });
    }
}
