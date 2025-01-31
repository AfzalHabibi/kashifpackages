<?php

class SaleController extends BaseController
{
    private $saleModel;
    private $extUserModel;
    private $productModel;
    private $auditLogModel;
    private $BaseModel;
    private $homeModel;

    public function __construct()
    {
        $this->saleModel = $this->model('Sale');
        $this->extUserModel = $this->model('ExtUser');
        $this->productModel = $this->model('Product');
        $this->auditLogModel = $this->model('AuditLog');
        $this->homeModel = $this->model('Home');
        $this->BaseModel=new BaseModel;
    }

    public function index()
    {
        $this->tryCatch(function () {
            $sales = $this->saleModel->getAll();
            $customers=$this->extUserModel->getByUsertype("customer");
            $this->view('sales/index', ['sales' => $sales,"customers"=>$customers]);
        });
    }

    public function create()
    {  
        $this->tryCatch(function () {
            $nextOrderId = $this->BaseModel->GenericGetRowId("orders");
            $invoiceNumber = $this->saleModel->getLatestInvoiceNumber();
            $customers = $this->extUserModel->getByUsertype('customer');
            $products = $this->productModel->getBySaleAble();
            $this->view('sales/create', [
                'customers' => $customers,
                'products' => $products,
                'invoiceNumber' => $invoiceNumber,
                'nextOrderId' => $nextOrderId,
            ]);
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
                
                $invoiceNumber = $this->saleModel->getLatestInvoiceNumber();
                $customers = $this->extUserModel->getByUsertype('customer');
                $products = $this->productModel->getBySaleAble();
                $_SESSION["errors"]=$errors;
                $this->view('sales/create', [
                    'invoiceNumber'=>$invoiceNumber,
                    'customers' => $customers,
                    'products' => $products,
                    'errors' => $errors,
                ]);
                return;
            }

            // array(10) { ["customer_id"]=> string(1) "1" ["gate_pass"]=> string(0) "" ["orderId"]=> string(1) "2" ["purchase_order"]=> string(0) "" ["delivery_date"]=> string(10) "2025-01-31" ["order_date"]=> string(10) "2025-01-31" ["invoiceNumberDisplay"]=> string(3) "671" ["description"]=> string(0) "" ["product_id"]=> string(1) "2" ["products"]=> string(132) "[{"productId":"1","quantity":"34","sale_price":"34.00","size":"\n \n ","subTotal":"1156"}]" }
            $totalOrderPrice = 0;
            $credit = isset($_POST['credit']) ? $_POST['credit'] : 0;
            $products = json_decode($_POST['products'], true);
            foreach ($products as $product) {
                $totalOrderPrice += $product["subTotal"];
                $enteredQty=$product["quantity"];
                $productId=$product["productId"];
                $previousProduct=$this->productModel->getById($productId);
                $prodcutQty=$previousProduct["quantity"];
                // Update product quantity
                $remainingQty = $prodcutQty - $enteredQty;
                 // Create order item
                 $data=[
                    'customer_id' => $_POST['customer_id'],
                    'orderId' => $_POST['orderId'],
                    'productId' => $product["productId"],
                    'quantity' => $enteredQty,
                    'subTotal' => $product["subTotal"],
                    'sale_price' => $product["sale_price"],
                    'p_desc' => $_POST['description'],
                    'created_by' => $_SESSION['user_id'],
                ];
                $rowId=$this->saleModel->createOrderItem($data);
                $this->auditLogModel->log(
                    'orderitems',
                    $rowId,
                    'create',
                    null,
                    $data,
                    $_SESSION['user_id']
                );

                $data=['quantity' => $remainingQty];
                $rowId=$this->productModel->updateByOrderPlaced($product["productId"],$data );
                // Log the action
                $this->auditLogModel->log(
                    'products',
                    $product["productId"],
                    'update',
                    [
                        "quantity"=>$prodcutQty
                    ],
                    $data,
                    $_SESSION['user_id']
                );
                $message="Deducted ".$enteredQty." ".$previousProduct["qtyUnit"]."  for ".$this->extUserModel->getById($_POST['customer_id'])["fullName"]." order.";
                // inventory Logs
                $this->auditLogModel->createInventorylog(
                    'products',
                    $product["productId"],
                    'update',
                    $message,
                    "Reduced on Sales.",
                    [
                        "productName"=>$previousProduct["productName"],
                       "quantity"=> $previousProduct["quantity"],
                       "qtyUnit"=> $previousProduct["qtyUnit"]
                    ]
                    ,
                    [
                        "productName"=>$previousProduct["productName"],
                        "quantity"=> $remainingQty,
                        "qtyUnit"=> $previousProduct["qtyUnit"]
                        
                    ],
                    $_SESSION['user_id']
                );
               
            }
            
            
            $remBalance = $totalOrderPrice - $credit;

            // Create sale
            $data = [
                'customer_id' => $_POST['customer_id'],
                'delivery_date' => $_POST['delivery_date'],
                'description' => $_POST['description'],
                'invoiceNumber' => $_POST['invoiceNumberDisplay'],
                'gate_pass' => $_POST['gate_pass'],
                'gross_amount' => $totalOrderPrice,
                'credit' => $credit,
                'balance' => $remBalance,
                'purchase_order' => $_POST['purchase_order'],
                'order_date' => $_POST['order_date'],
                'created_by' => $_SESSION['user_id'],
            ];
            
            $rowId = $this->saleModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'orders',
                $rowId,
                'create',
                null,
                $data,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Sale created successfully!';
            $this->redirect('/sales/view');
        });
    }

    public function getById($id)
    {
        $this->tryCatch(function () use ($id) {
            $sale = $this->saleModel->getById($id["id"]);
            $customer = $this->extUserModel->getById($sale["customer_id"]);
            echo json_encode(['sale' => $sale, 'customer' => $customer]);
            exit;
        });
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $sale = $this->saleModel->getById($id["id"]);
            $customer = $this->extUserModel->getById($sale["customer_id"]);
            $products = $this->productModel->getBySaleAble();
            $this->view('sales/edit', [
                'sale' => $sale,
                'customer' => $customer,
                'products' => $products,
            ]);
        });
    }
    public function detail($id)
    {
        $this->tryCatch(function () use ($id) {
            $sale = $this->saleModel->getById($id["id"]);
            $customer = $this->extUserModel->getById($sale["customer_id"]);
            $orderItems=$this->saleModel->getOrderItemsByOrder($id["id"]);
            // $products = $this->productModel->getBySaleAble();
            $this->view('sales/detail', [
                'sale' => $sale,
                'customer' => $customer,
                'orderItems' => $orderItems,
            ]);
        });
    }
    public function print($id)
    {
        
        
        $this->tryCatch(function () use ($id) {
            $type=$id["type"];
            $sale = $this->saleModel->getById($id["id"]);
            $customer = $this->extUserModel->getById($sale["customer_id"]);
            $orderItems=$this->saleModel->getOrderItemsByOrder($id["id"]);
            // $products = $this->productModel->getBySaleAble();
            $this->view('sales/printInvoice', [
                'sale' => $sale,
                'customer' => $customer,
                'orderItems' => $orderItems,
                'type'=>$type,
            ]);
        });
    }
    public function ladger()
    {
        $this->tryCatch(function () {
            $sales = $this->saleModel->getAll();
            $this->view('sales/ladger', ['sales' => $sales]);
        });
    }
    public function update($id)
    { 
       
        $errors=[];
        $this->tryCatch(function () use ($id) {
            if (!empty($errors)) {
                $sale = $this->saleModel->getById($id["id"]);
                $customer = $this->extUserModel->getById($sale["customer_id"]);
                $products = $this->productModel->getBySaleAble();
                $this->view('sales/edit', [
                    'sale' => $sale,
                    'customer' => $customer,
                    'products' => $products,
                    'errors' => $errors,
                ]);
                return;
            }

            $credit = isset($_POST['credit']) ? $_POST['credit'] : 0;
            $remBalance = intval($_POST['gross_amount']) - intval($credit);
            if($id["type"]=='updateOrder'){
                 var_dump($id);
                    die;
                 $data = [
                    'credit' => $credit,
                    'balance' => $remBalance,
                    'orderStatus' => $_POST['orderStatus'],
                    'paymentStatus' => $_POST['paymentStatus'],
                    'updated_by' => $_SESSION['user_id'],
                ];
                $previousData=$this->saleModel->getById($id["id"]);

                $this->saleModel->update($id["id"], $data);
    
                // Log the action
                $newData = $this->saleModel->getById($id["id"]);
                $this->auditLogModel->log(
                    'orders',
                    $id["id"],
                    'update',
                    $previousData,
                    $newData,
                    $_SESSION['user_id']
                );
    
                $_SESSION['success_message'] = 'Sale updated successfully!';
                $this->redirect('/sales/detail/'.$id["id"]);
            }
            // Update sale
            $data = [
                'delivery_date' => $_POST['delivery_date'],
                'description' => $_POST['description'],
                'gate_pass' => $_POST['gate_pass'],
                'credit' => $credit,
                'balance' => $remBalance,
                'orderStatus' => $_POST['orderStatus'],
                'paymentStatus' => $_POST['paymentStatus'],
                'purchase_order' => $_POST['purchase_order'],
                'order_date' => $_POST['order_date'],
                'updated_by' => $_SESSION['user_id'],
            ];
            
            $previousData=$this->saleModel->getById($id["id"]);

            $this->saleModel->update($id["id"], $data);

            // Log the action
            $newData = $this->saleModel->getById($id["id"]);
            $this->auditLogModel->log(
                'orders',
                $id["id"],
                'update',
                $previousData,
                $newData,
                $_SESSION['user_id']
            );
            $oldData=$this->extUserModel->getById($_POST["customerId"])["phone"];
            $data=[
                "phone"=>$_POST["cust_phone"]
            ];
            $this->BaseModel->GenericUpdateMthod("external_users",$data,"ext_userId=:ext_userId ",[":ext_userId" =>$_POST['customerId']]);
            $this->auditLogModel->log(
                'external_users',
                $_POST["customerId"],
                'update',
                $oldData,
                $data,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Sale updated successfully!';
            $this->redirect('/sales/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $sale = $this->saleModel->getById($id["id"]);
            $this->saleModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'orders',
                $id["id"],
                'delete',
                $sale,
                null,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Sale deleted successfully!';
            $this->redirect('/sales/view');
        });
    }
    public function logs()
    {
    
        $this->tryCatch(function () {
            // Fetch logs for orders, products, and purchases
            $salesLogs = $this->auditLogModel->getLogsByTable('orders');
            $orderitemsLogs = $this->auditLogModel->getLogsByTable('orderitems');
    
            // Combine all logs into a  single array
            $Logs = array_merge($salesLogs,$orderitemsLogs);
    
            // Sort logs by created_at timestamp (most recent first)
            usort($Logs, function ($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            // Pass logs to the view
            $this->view('sales/logs', ['logs' => $Logs]);
        });
    }
}