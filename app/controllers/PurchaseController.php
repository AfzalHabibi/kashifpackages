<?php

class PurchaseController extends BaseController
{
    private $purchaseModel;
    private $extUserModel;
    private $productModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->purchaseModel = $this->model('Purchase');
        $this->extUserModel = $this->model('ExtUser');
        $this->productModel = $this->model('Product');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $purchases = $this->purchaseModel->getAll();
            $this->view('purchases/index', ['purchases' => $purchases]);
        });
    }

    public function create()
    {
        $this->tryCatch(function () {
            $customers = $this->extUserModel->getByUsertype('vendor');
            $products = $this->productModel->getByPurchaseAble();
            $nextPurchaseId = $this->auditLogModel->GenericGetRowId("purchase");
            $this->view('purchases/create', ['customers' => $customers, 'products' => $products, 'nextPurchaseId' => $nextPurchaseId]);
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            // Validate input data
            $rules = [
                'customer_id' => [
                    'required' => true,
                    'message' => 'Customer is required.',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $customers = $this->extUserModel->getByUsertype('vendor');
                $products = $this->productModel->getByPurchaseAble();
                $this->view('purchases/create', ['customers' => $customers, 'products' => $products, 'errors' => $errors]);
                return;
            }

            // array(9) { ["customer_id"]=> string(2) "14" ["purchaseDate"]=> string(10) "2025-01-23" ["purchase_id"]=> string(2) "11" ["gate_pass"]=> string(2) "20" ["purchase_title"]=> string(35) "The Product Purchase from that user" ["description"]=> string(2) "12" ["product_id"]=> string(2) "38" ["quantity"]=> string(3) "200" ["products"]=> array(1) { [0]=> array(5) { ["productId"]=> string(2) "38" ["newquantity"]=> string(3) "200" ["purchase_price"]=> string(3) "100" ["size"]=> string(1) "1" ["subTotal"]=> string(8) "20000.00" } } }
            $totalPurchasePrice = 0;
            $credit = isset($_POST['credit']) ? $_POST['credit'] : 0;

            foreach ($_POST["products"] as $product) {
                $totalPurchasePrice += $product["subTotal"];
                // Update product quantity and purchase price
                $previousProduct = $this->productModel->getById($product["productId"]);
                $previousQty = $previousProduct["quantity"];
                $addedQuantity = $product["newquantity"];
                $updatedQuantity = $previousQty + $addedQuantity;

                $data = [
                    'quantity' => $updatedQuantity,
                    'purchase_price' => $product['purchase_price'],
                ];
                $this->productModel->updateByPurchase($product["productId"], $data);

                // Log the action
                $newData = $this->productModel->getById($product["productId"]);
                $this->auditLogModel->log(
                    'products',
                    $product["productId"],
                    'update',
                    $previousProduct,
                    $newData,
                    $_SESSION['user_id']
                );  
                $this->auditLogModel->createInventorylog(
                    'products',
                    $product["productId"],
                    'update',
                    "Quantity added in Purchase",
                    [
                        "productName"=>$previousProduct["productName"],
                       "quantity"=> $previousProduct["quantity"]
                    ]
                    ,
                    [
                        "productName"=>$newData["productName"],
                        "quantity"=> $newData["quantity"],
                        
                    ],
                    $_SESSION['user_id']
                );

                // Create purchase item
                $data = [
                    'customer_id' => $_POST['customer_id'],
                    'purchaseId' => $_POST['purchase_id'],
                    'productId' => $product["productId"],
                    'purchase_price' => $product["purchase_price"],
                    'quantity' => $addedQuantity,
                    'subTotal' => $product["subTotal"],
                    'p_desc' => $_POST['description'],
                    'created_by' => $_SESSION['user_id'],
                ];

                $rowId =$this->purchaseModel->createPurchaseItem($data);
                // Log the action
                $this->auditLogModel->log(
                    'purchaseitems',
                    $rowId,
                    'create',
                    null,
                    $data,
                    $_SESSION['user_id']
                );
                
            }

            $remBalance = $totalPurchasePrice - $credit;

            // Create purchase
            $data = [
                'customer_id' => $_POST['customer_id'],
                'purchaseDate' => $_POST['purchaseDate'],
                'description' => $_POST['description'],
                'purchaseTitle' => $_POST['purchase_title'],
                'gate_pass' => $_POST['gate_pass'],
                'gross_amount' => $totalPurchasePrice,
                'credit' => $credit,
                'balance' => $remBalance,
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->purchaseModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'purchase',
                $rowId,
                'create',
                null,
                $data,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Purchase created successfully!';
            $this->redirect('/purchases/view');
        });
    }

    public function getById($id)
    {
        $this->tryCatch(function () use ($id) {
            $purchase = $this->purchaseModel->getById($id["id"]);
            $customer = $this->extUserModel->getById($purchase["customer_id"]);
            echo json_encode(['purchase' => $purchase, 'customer' => $customer]);
            exit;
        });
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $purchase = $this->purchaseModel->getById($id["id"]);
            $customer = $this->extUserModel->getById($purchase["customer_id"]);
            $this->view('purchases/edit', ['purchase' => $purchase, 'customer' => $customer]);
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            // Validate input data
            $rules = [
                'purchaseTitle' => [
                    'required' => true,
                    'message' => 'Purchase Title is required.',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $purchase = $this->purchaseModel->getById($id["id"]);
                $customer = $this->extUserModel->getById($purchase["customer_id"]);
                $this->view('purchases/edit', ['purchase' => $purchase, 'customer' => $customer, 'errors' => $errors]);
                return;
            }

            $newAddedCredit = $_POST['newcredit'] ? $_POST['newcredit'] : 0;
            $priviosCredit = $_POST['priviosCredit'] ? $_POST['priviosCredit'] : 0;
            $updatedCredit = $newAddedCredit + $priviosCredit;
            $remainAmount = $_POST['gross_amount'] - $updatedCredit;

            $data = [
                'purchaseTitle' => $_POST['purchaseTitle'],
                'purchaseDate' => $_POST['purchaseDate'],
                'description' => $_POST['description'],
                'gate_pass' => $_POST['gate_pass'],
                'gross_amount' => $_POST['gross_amount'],
                'credit' => $updatedCredit,
                'balance' => $remainAmount,
                'purchaseStatus' => $_POST['purchaseStatus'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $this->purchaseModel->update($id["id"], $data);

            // Log the action
            $newData = $this->purchaseModel->getById($id["id"]);
            $this->auditLogModel->log(
                'purchase',
                $id["id"],
                'update',
                $this->purchaseModel->getById($id["id"]),
                $newData,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Purchase updated successfully!';
            $this->redirect('/purchases/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $purchase = $this->purchaseModel->getById($id["id"]);
            $this->purchaseModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'purchase',
                $id["id"],
                'delete',
                $purchase,
                null,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Purchase deleted successfully!';
            $this->redirect('/purchases/view');
        });
    }
    public function logs()
    {
    
        $this->tryCatch(function () {
            // Fetch logs for orders, products, and purchases
            $purchaseLogs = $this->auditLogModel->getLogsByTable('purchase');
            $purchaseitemsLogs = $this->auditLogModel->getLogsByTable('purchaseitems');
    
            // Combine all logs into a  single array
            $Logs = array_merge($purchaseLogs,$purchaseitemsLogs);
    
            // Sort logs by created_at timestamp (most recent first)
            usort($Logs, function ($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            // Pass logs to the view
            $this->view('purchases/logs', ['logs' => $Logs]);
        });
    }
}