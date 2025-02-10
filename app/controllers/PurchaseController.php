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
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            $purchases = $this->purchaseModel->getPaginated($limit, $offset);
            $totalPurchases = $this->purchaseModel->getTotalCount();
            $totalPages = ceil($totalPurchases / $limit);

            $this->view('purchases/index', [
                'purchases' => $purchases,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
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
            $products = json_decode($_POST['products'], true);
            $totalPurchasePrice =$products[0]["total_price"];
            
            // Create purchase
            $data = [
                'customer_id' => $_POST['customer_id'],
                'purchaseDate' => $_POST['purchaseDate'],
                'description' => $_POST['description'],
                'purchaseTitle' => $_POST['purchase_title'],
                'gate_pass' => $_POST['gate_pass']?$_POST['gate_pass']:null,
                'gross_amount' => $totalPurchasePrice,
                'credit' => 0,
                'balance' => $totalPurchasePrice,
                'created_by' => $_SESSION['user_id'],
            ];
            
            $purchaseId = $this->purchaseModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'purchase',
                $purchaseId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );
            // Create purchase item
            foreach ($products as $product) {
                $previousProduct = $this->productModel->getById($product["productId"]);
                $previousQty = $previousProduct["quantity"];
                $addedQuantity = $product["quantity"];
                $updatedQuantity = $previousQty + $addedQuantity;
                // Create purchase item
                $data = [
                    'customer_id' => $_POST['customer_id'],
                    'purchaseId' => $purchaseId,
                    'productId' => $product["productId"],
                    'purchase_price' => $product["purchase_price"],
                    'quantity' => $addedQuantity,
                    'subTotal' => $product["subTotal"],
                    'p_desc' => $_POST['description'],
                    'created_by' => $_SESSION['user_id']];

                $rowId =$this->purchaseModel->createPurchaseItem($data);
                // Log the action
                $this->auditLogModel->log(
                    'purchaseitems',
                    $rowId,
                    'create',
                    $_SESSION['user_id'],
                    null,
                    $data
                );



                $data = [
                    'quantity' => $updatedQuantity];
                $this->productModel->updateByPurchase($product["productId"], $data);

                // Log the action
                $newData = $this->productModel->getById($product["productId"]);
                $massage="Added ".$addedQuantity." ".$newData["qtyUnit"]."for purchase# ".$purchaseId."  from vendor ".$this->extUserModel->getById($_POST["customer_id"])["fullName"]."." ;
                $this->auditLogModel->log(
                    'products',
                    $product["productId"],
                    'update',
                    $_SESSION['user_id'],
                    [
                        "productName"=>$previousProduct["productName"],
                        "quantity"=>$previousProduct["quantity"],
                        "qtyUnit"=>$previousProduct["qtyUnit"],
                    ],
                    [
                        "productName"=>$previousProduct["productName"],
                        "quantity"=>$updatedQuantity,
                        "qtyUnit"=>$previousProduct["qtyUnit"],
                        "massage"=>$massage,
                        "Description"=>"Added in Purchase",
                    ]);  
                $this->auditLogModel->createInventorylog(
                    $product["productId"],
                    'update',
                    $massage,
                    "Added in Purchase",
                    $_SESSION['user_id'],
                    "+".$addedQuantity
                );
            }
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
            
            $purchaseItems = $this->purchaseModel->getPurchaseItemByPurchaseId($id["id"]);

            $customer = $this->extUserModel->getById($purchase["customer_id"]);
            // var_dump($purchase);
            var_dump($purchaseItems);
            // var_dump($customer);
            die;
            $this->view('purchases/edit', ['purchase' => $purchase, 'customer' => $customer,"purchaseItems"=>$purchaseItems]);
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {

            if (!empty($errors)) {
                $purchase = $this->purchaseModel->getById($id["id"]);
                $customer = $this->extUserModel->getById($purchase["customer_id"]);
                $this->view('purchases/edit', ['purchase' => $purchase, 'customer' => $customer, 'errors' => $errors]);
                return;
            }

            $data = [
                'purchaseTitle' => $_POST['purchaseTitle'],
                'purchaseDate' => $_POST['purchaseDate'],
                'description' => $_POST['description'],
                'gate_pass' => $_POST['gate_pass'],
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
                $_SESSION['user_id'],
                $this->purchaseModel->getById($id["id"]),
                $newData);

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
                $_SESSION['user_id'],
                $purchase,
                null);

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