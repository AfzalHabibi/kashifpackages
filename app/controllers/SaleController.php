<?php

class SaleController extends BaseController
{
    private $saleModel;
    private $extUserModel;
    private $productModel;
    private $auditLogModel;
    private $BaseModel;
    private $homeModel;
    private $paymentModel;

    public function __construct()
    {
        $this->saleModel = $this->model('Sale');
        $this->extUserModel = $this->model('ExtUser');
        $this->productModel = $this->model('Product');
        $this->auditLogModel = $this->model('AuditLog');
        $this->homeModel = $this->model('Home');
        $this->paymentModel = $this->model('Payment');
        $this->BaseModel=new BaseModel;
    }

    public function index()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Retrieve input values from the form
                $params = [
                    'order_date'   => $_POST['order_date'] ?? '',
                    'customer_id'  => $_POST['customer_id'] ?? '',
                    'orderStatus'  => $_POST['orderStatus'] ?? ''
                ];
                $sales = $this->saleModel->searchSales($params, $limit, $offset);
                $totalSales = $this->saleModel->getTotalSearchCount($params);
                $search = "Searched Sale";
            } else {
                $sales = $this->saleModel->getPaginatedSales($limit, $offset);
                $totalSales = $this->saleModel->getTotalSalesCount();
                $search = "";
            }

            $totalPages = ceil($totalSales / $limit);
            $customers = $this->extUserModel->getByUsertype("customer");

            $this->view('sales/index', [
                'sales' => $sales,
                'totalPages' => $totalPages,
                'currentPage' => $page,
                'customers' => $customers,
                'search' => $search
            ]);
        });
    }

    public function create()
    {  
        $this->tryCatch(function () {
            $nextOrderId = $this->BaseModel->GenericGetRowId("orders")??1;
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

    public function store($params)
    {
        // Qoutation to Sale Conversion
        if (isset($params["quotationId"])) {
            $quotation=$this->saleModel->getQuotationById($params["quotationId"]);
            
            $quotationItems=$this->saleModel->getQuotationItemsByQuotationId($params["quotationId"]);
            $invoiceNumber=$this->saleModel->getLatestInvoiceNumber();
            $data = [
                'customer_id' => $quotation['customer_id'],
                'order_date' => date('Y-m-d', strtotime($quotation['quotation_date'])),
                'order_date' => date('Y-m-d', strtotime($quotation['quotation_date'])),
                'description' => "Qotation to Sale Conversion",
                'invoiceNumber' => $invoiceNumber,
                'gross_amount' => $quotation["gross_amount"],
                'created_by' => $_SESSION['user_id'],
            ];
            
            $orderId = $this->saleModel->create($data);
            // Log the action
            $this->auditLogModel->log(
                'orders',
                $orderId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );
            foreach ($quotationItems as $quotationItem) {
                $enteredQty=$quotationItem["quantity"];
                $productId=$quotationItem["productId"];
                $previousProduct=$this->productModel->getById($productId);
                $prodcutQty=$previousProduct["quantity"];
                // Update product quantity
                $remainingQty = $prodcutQty - $enteredQty;
                 // Create order item
                 $data=[
                    'customer_id' => $quotation['customer_id'],
                    'orderId' => intval($orderId),
                    'productId' => intval($quotationItem["productId"]),
                    'quantity' => $enteredQty,
                    'subTotal' => $quotationItem["subTotal"],
                    'sale_price' => $quotationItem["sale_price"],
                    'created_by' => $_SESSION['user_id']];
                $rowId=$this->saleModel->createOrderItem($data);
                $this->auditLogModel->log(
                    'orderitems',
                    $rowId,
                    'create',
                    $_SESSION['user_id'],
                    null,
                    $data
                );

                $data=['quantity' => $remainingQty];
                $rowId=$this->productModel->updateByOrderPlaced($product["productId"],$data );
                // Log the action
                $message="Deducted ".$enteredQty." ".$previousProduct["qtyUnit"]."  for invoice number".$invoiceNumber." and ".$this->extUserModel->getById($quotation['customer_id'])["fullName"]." order.";
                $this->auditLogModel->log(
                    'products',
                    $quotationItem["productId"],
                    'update',
                    $_SESSION['user_id'],
                    [
                        "productName"=>$previousProduct["productName"],
                        "quantity"=>$prodcutQty,
                        $previousProduct["qtyUnit"]
                    ],
                    [
                        "productName"=>$previousProduct["productName"],
                        'quantity' => $remainingQty,
                        $previousProduct["qtyUnit"],
                        $message,
                        "Reduced on Sales.",
                    ]);
                // inventory Logs
                $this->auditLogModel->createInventorylog(
                    $previousProduct["productId"],
                    'update',
                    $message,
                    "Reduced on Sales.",
                    $_SESSION['user_id'],
                    "-".$enteredQty
                );
               
            }
            $_SESSION['success_message'] = 'Sale created from Quotation successfully!';
            $this->redirect('/sales/view');
        
        }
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
        // array(9) { ["customer_id"]=> string(1) "1" ["purchase_order"]=> string(2) "12" ["delivery_date"]=> string(10) "2025-02-09" ["order_date"]=> string(10) "2025-02-09" ["invoiceNumberDisplay"]=> string(3) "671" ["gate_pass"]=> string(2) "20" ["orderId"]=> string(1) "1" ["description"]=> string(24) "description of the order" ["products"]=> string(86) "[{"productId":"","quantity":"10","sale_price":"200.00","size":1,"subTotal":"2000.00"}]" }

            $products = json_decode($_POST['products'], true);
            $totalOrderPrice =$products[0]["total_price"];
            $credit = isset($_POST['credit']) ? $_POST['credit'] : 0;
            $remBalance = $totalOrderPrice - $credit;

            // Create sale
            $data = [
                'customer_id' => $_POST['customer_id'],
                'delivery_date' => date('Y-m-d', strtotime($_POST['delivery_date'])),
                'description' => $_POST['description'],
                'invoiceNumber' => $_POST['invoiceNumberDisplay'],
                'gate_pass'=> !empty($_POST['gate_pass']) ? $_POST['gate_pass'] : null,
                'gross_amount' => $totalOrderPrice,
                'credit' => $credit,
                'balance' => $remBalance,
                'purchase_order' => $_POST['purchase_order'],
                'order_date' => date('Y-m-d', strtotime($_POST['order_date'])),
                'created_by' => $_SESSION['user_id'],
            ];
            
            $orderId = $this->saleModel->create($data);
            
            // Log the action
            $this->auditLogModel->log(
                'orders',
                $orderId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            
            foreach ($products as $product) {
                $enteredQty=$product["quantity"];
                $productId=$product["productId"];
                $previousProduct=$this->productModel->getById($productId);
                $prodcutQty=$previousProduct["quantity"];
                
                // Update product quantity
                $remainingQty = $prodcutQty - $enteredQty;
                 // Create order item
                 $data=[
                    'customer_id' => $_POST['customer_id'],
                    'orderId' => intval($orderId),
                    'productId' => intval($product["productId"]),
                    'quantity' => $enteredQty,
                    'subTotal' => $product["subTotal"],
                    'sale_price' => $product["sale_price"],
                    'p_desc' => $_POST['description'],
                    'created_by' => $_SESSION['user_id']];
                $rowId=$this->saleModel->createOrderItem($data);
                $this->auditLogModel->log(
                    'orderitems',
                    $rowId,
                    'create',
                    $_SESSION['user_id'],
                    null,
                    $data
                );

                $data=['quantity' => $remainingQty];
                $rowId=$this->productModel->updateByOrderPlaced($product["productId"],$data );
                // Log the action
                $this->auditLogModel->log(
                    'products',
                    $product["productId"],
                    'update',
                    $_SESSION['user_id'],
                    [
                        "productName"=>$previousProduct["productName"],
                        "quantity"=>$prodcutQty,
                        $previousProduct["qtyUnit"]
                    ],
                    [
                        "productName"=>$previousProduct["productName"],
                        'quantity' => $remainingQty,
                        $previousProduct["qtyUnit"]
                    ]);
                $message="Deducted ".$enteredQty." ".$previousProduct["qtyUnit"]."  for invoice number".$_POST['invoiceNumberDisplay']." and ".$this->extUserModel->getById($_POST['customer_id'])["fullName"]." order.";
                // inventory Logs
                $this->auditLogModel->createInventorylog(
                    $product["productId"],
                    'update',
                    $message,
                    "Reduced on Sales.",
                    $_SESSION['user_id'],
                    "-".$enteredQty
                );
               
            }
            
            
            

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
            $orderItems = $this->saleModel->getOrderItemsByOrder($id["id"]);
            $products = $this->productModel->getBySaleAble();
            $payments = $this->paymentModel->getByOrderId($id["id"]);
            $deliveryChallans = $this->saleModel->getDeliveryChallansByOrderId($id["id"]);
            $this->view('sales/detail', [
                'sale' => $sale,
                'customer' => $customer,
                'orderItems' => $orderItems,
                'products' => $products,
                'payments' => $payments,
                'deliveryChallans' => $deliveryChallans
            ]);
        });
    }
    public function print($id)
    {
        $this->tryCatch(function () use ($id) {
            $type = $id["type"];
            $challan_id = $id["challan_id"] ?? null;
            $sale = $this->saleModel->getById($id["id"]);
            $delivery_challan = $challan_id ? $this->saleModel->getDeliveryChallanItems($challan_id) : [];
            $customer = $this->extUserModel->getById($sale["customer_id"]);
            $orderItems = $this->saleModel->getOrderItemsByOrder($id["id"]);
            // $products = $this->productModel->getBySaleAble();
            $this->view('sales/printInvoice', [
                'sale' => $sale,
                'customer' => $customer,
                'orderItems' => $orderItems,
                'type' => $type,
                'delivery_challan' => $delivery_challan,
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
                 $data = [
                    'credit' => $credit,
                    'balance' => $remBalance,
                    'orderStatus' => $_POST['orderStatus'],
                    'paymentStatus' => $_POST['paymentStatus'],
                    'updated_by' => $_SESSION['user_id']];
                $previousData=$this->saleModel->getById($id["id"]);

                $this->saleModel->update($id["id"], $data);
    
                // Log the action
                $newData = $this->saleModel->getById($id["id"]);
                $this->auditLogModel->log(
                    'orders',
                    $id["id"],
                    'update',
                    $_SESSION['user_id'],
                    $previousData,
                    $newData);
    
                $_SESSION['success_message'] = 'Sale updated successfully!';
                $this->redirect('/sales/detail/'.$id["id"]);
            }
            // Update sale
            $data = [
                'delivery_date' => date('Y-m-d', strtotime($_POST['delivery_date'])),
                'description' => $_POST['description'],
                'gate_pass'=> !empty($_POST['gate_pass']) ? $_POST['gate_pass'] : null,
                'credit' => $credit,
                'balance' => $remBalance,
                'orderStatus' => $_POST['orderStatus'],
                'paymentStatus' => $_POST['paymentStatus'],
                'purchase_order' => $_POST['purchase_order'],
                'order_date' => date('Y-m-d', strtotime($_POST['order_date'])),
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
                $_SESSION['user_id'],
                $previousData,
                $newData);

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
                $_SESSION['user_id'],
                $sale,
                null);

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

    public function createChallan($id)
    {
        $this->tryCatch(function () use ($id) {
            $data = [
                'orderId' => $_POST['orderId'],
                'challan_date' => $_POST['challan_date'],
                'delivery_status' => $_POST['delivery_status'],
                'created_by' => $_SESSION['user_id']
            ];
            
            $challanId = $this->saleModel->createDeliveryChallan($data);
            foreach ($_POST['items'] as $orderItemId => $quantity) {
                if ($quantity > 0) {
                    $itemData = [
                        'challan_id' => $challanId,
                        'order_item_id' => $orderItemId,
                        'quantity_delivered' => $quantity,
                        'created_by' => $_SESSION['user_id']
                    ];
                    $this->saleModel->createDeliveryChallanItem($itemData);
                }
            }

            $_SESSION['success_message'] = 'Delivery challan created successfully!';
            $this->redirect('/sales/detail/' . $_POST['orderId']);
        });
    }
}