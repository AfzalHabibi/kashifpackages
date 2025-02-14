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
        $this->BaseModel = new BaseModel;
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
                    'sale_date'   => $_POST['sale_date'] ?? '',
                    'customer_id'  => $_POST['customer_id'] ?? '',
                    'sale_status'  => $_POST['sale_status'] ?? ''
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
            $nextsaleId = $this->BaseModel->GenericGetRowId("sales") ?? 1;
            $invoice_number = $this->saleModel->getLatestInvoiceNumber();
            $customers = $this->extUserModel->getByUsertype('customer');
            $products = $this->productModel->getBySaleAble();
            $this->view('sales/create', [
                'customers' => $customers,
                'products' => $products,
                'invoice_number' => $invoice_number,
                'nextsaleId' => $nextsaleId,
            ]);
        });
    }

    public function store($params)
    {
        // Qoutation to Sale Conversion
        if (isset($params["quotation_id"])) {
            //die("Quotation to Sale Conversion");
            $quotation = $this->saleModel->getQuotationById($params["quotation_id"]);

            $quotationItems = $this->saleModel->getQuotationItemsByQuotationId($params["quotation_id"]);
            $invoice_number = $this->saleModel->getLatestInvoiceNumber();

            $data = [
                'customer_id' => $quotation['customer_id'],
                'sale_date' => date('Y-m-d', strtotime($quotation['quotation_date'])),
                'sale_date' => date('Y-m-d', strtotime($quotation['quotation_date'])),
                'description' => "Qotation to Sale Conversion",
                'invoice_number' => $invoice_number,
                'gross_amount' => $quotation["gross_amount"],
                'created_by' => $_SESSION['user_id'],
            ];

            $sale_id = $this->saleModel->create($data);
            // Log the action
            $this->auditLogModel->log(
                'sales',
                $sale_id,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );
            foreach ($quotationItems as $quotationItem) {
                $enteredQty = $quotationItem["quantity"];
                $product_id = $quotationItem["product_id"];
                $previousProduct = $this->productModel->getById($product_id);
                $prodcutQty = $previousProduct["quantity"];
                // Update product quantity
                $remainingQty = $prodcutQty - $enteredQty;
                // Create sale item
                $data = [
                    'customer_id' => $quotation['customer_id'],
                    'sale_id' => intval($sale_id),
                    'product_id' => intval($quotationItem["product_id"]),
                    'quantity' => $enteredQty,
                    'sub_total' => $quotationItem["sub_total"],
                    'sale_price' => $quotationItem["sale_price"],
                    'created_by' => $_SESSION['user_id']
                ];
                $rowId = $this->saleModel->createOrderItem($data);
                $this->auditLogModel->log(
                    'sale_items',
                    $rowId,
                    'create',
                    $_SESSION['user_id'],
                    null,
                    $data
                );

                $data = ['quantity' => $remainingQty];
                $rowId = $this->productModel->updateByOrderPlaced($product["product_id"], $data);
                // Log the action
                $message = "Deducted " . $enteredQty . " " . $previousProduct["qty_unit"] . "  for invoice number" . $invoice_number . " and " . $this->extUserModel->getById($quotation['customer_id'])["fullName"] . " sale.";
                $this->auditLogModel->log(
                    'products',
                    $quotationItem["product_id"],
                    'update',
                    $_SESSION['user_id'],
                    [
                        "product_name" => $previousProduct["product_name"],
                        "quantity" => $prodcutQty,
                        $previousProduct["qty_unit"]
                    ],
                    [
                        "product_name" => $previousProduct["product_name"],
                        'quantity' => $remainingQty,
                        $previousProduct["qty_unit"],
                        $message,
                        "Reduced on Sales.",
                    ]
                );
                // inventory Logs
                $this->auditLogModel->createInventorylog(
                    $previousProduct["product_id"],
                    'update',
                    $message,
                    "Reduced on Sales.",
                    $_SESSION['user_id'],
                    "-" . $enteredQty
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
                //check invoice_number_check if it is set then get the latest invoice number else insert null
                $invoice_number = $this->saleModel->getLatestInvoiceNumber();
                $customers = $this->extUserModel->getByUsertype('customer');
                $products = $this->productModel->getBySaleAble();
                $_SESSION["errors"] = $errors;
                $this->view('sales/create', [
                    'invoice_number' => $invoice_number,
                    'customers' => $customers,
                    'products' => $products,
                    'errors' => $errors,
                ]);
                return;
            }

            $products = json_decode($_POST['products'], true);
            $totalsalePrice = $products[0]["total_price"];
            $credit = isset($_POST['credit']) ? $_POST['credit'] : 0;
            $remBalance = $totalsalePrice - $credit;

            if (isset($_POST['invoice_number_check'])) {
                $invoice_number = $this->saleModel->getLatestInvoiceNumber();
            } else {
                $invoice_number = null;
            }
            // Create sale
            $data = [
                'customer_id' => $_POST['customer_id'],
                'delivery_date' => date('Y-m-d', strtotime($_POST['delivery_date'])),
                'description' => $_POST['description'],
                'invoice_number' => $invoice_number,
                'gate_pass' => !empty($_POST['gate_pass']) ? $_POST['gate_pass'] : null,
                'gross_amount' => $totalsalePrice,
                'credit' => $credit,
                'balance' => $remBalance,
                'purchase_order' => $_POST['purchase_order'],
                'sale_date' => date('Y-m-d', strtotime($_POST['sale_date'])),
                'created_by' => $_SESSION['user_id'],
            ];

            $sale_id = $this->saleModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'sales',
                $sale_id,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );


            foreach ($products as $product) {
                $enteredQty = $product["quantity"];
                $product_id = $product["product_id"];
                $previousProduct = $this->productModel->getById($product_id);
                $prodcutQty = $previousProduct["quantity"];

                // Update product quantity
                $remainingQty = $prodcutQty - $enteredQty;
                // Create sale item
                $data = [
                    'customer_id' => $_POST['customer_id'],
                    'sale_id' => intval($sale_id),
                    'product_id' => intval($product["product_id"]),
                    'quantity' => $enteredQty,
                    'sub_total' => $product["sub_total"],
                    'sale_price' => $product["sale_price"],
                    'description' => $_POST['description'],
                    'created_by' => $_SESSION['user_id']
                ];
                $rowId = $this->saleModel->createOrderItem($data);
                $this->auditLogModel->log(
                    'sale_items',
                    $rowId,
                    'create',
                    $_SESSION['user_id'],
                    null,
                    $data
                );

                $data = ['quantity' => $remainingQty];
                $rowId = $this->productModel->updateByOrderPlaced($product["product_id"], $data);
                // Log the action
                $this->auditLogModel->log(
                    'products',
                    $product["product_id"],
                    'update',
                    $_SESSION['user_id'],
                    [
                        "product_name" => $previousProduct["product_name"],
                        "quantity" => $prodcutQty,
                        $previousProduct["qty_unit"]
                    ],
                    [
                        "product_name" => $previousProduct["product_name"],
                        'quantity' => $remainingQty,
                        $previousProduct["qty_unit"]
                    ]
                );
                $message = "Deducted " . $enteredQty . " " . $previousProduct["qty_unit"] . "  for invoice number" . $_POST['invoiceNumberDisplay'] . " and " . $this->extUserModel->getById($_POST['customer_id'])["fullName"] . " sale.";
                // inventory Logs
                $this->auditLogModel->createInventorylog(
                    $product["product_id"],
                    'update',
                    $message,
                    "Reduced on Sales.",
                    $_SESSION['user_id'],
                    "-" . $enteredQty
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
            // var_dump($sale);
            // die;
            $customer = $this->extUserModel->getById($sale["customer_id"]);
            $saleItems = $this->saleModel->getOrderItemsByOrder($id["id"]);
            $products = $this->productModel->getBySaleAble();
            $payments = $this->paymentModel->getByOrderId($id["id"]);
            $deliveryChallans = $this->saleModel->getDeliveryChallansByOrderId($id["id"]);
            $this->view('sales/detail', [
                'sale' => $sale,
                'customer' => $customer,
                'saleItems' => $saleItems,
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
            $saleItems = $this->saleModel->getOrderItemsByOrder($id["id"]);
            // $products = $this->productModel->getBySaleAble();
            $this->view('sales/printInvoice', [
                'sale' => $sale,
                'customer' => $customer,
                'saleItems' => $saleItems,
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

        $errors = [];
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
            if ($id["type"] == 'updatesale') {
                $data = [
                    'credit' => $credit,
                    'balance' => $remBalance,
                    'sale_status' => $_POST['sale_status'],
                    'payment_status' => $_POST['payment_status'],
                    'updated_by' => $_SESSION['user_id']
                ];
                $previousData = $this->saleModel->getById($id["id"]);

                $this->saleModel->update($id["id"], $data);

                // Log the action
                $newData = $this->saleModel->getById($id["id"]);
                $this->auditLogModel->log(
                    'sales',
                    $id["id"],
                    'update',
                    $_SESSION['user_id'],
                    $previousData,
                    $newData
                );

                $_SESSION['success_message'] = 'Sale updated successfully!';
                $this->redirect('/sales/detail/' . $id["id"]);
            }
            // Update sale
            $data = [
                'delivery_date' => date('Y-m-d', strtotime($_POST['delivery_date'])),
                'description' => $_POST['description'],
                'gate_pass' => !empty($_POST['gate_pass']) ? $_POST['gate_pass'] : null,
                'credit' => $credit,
                'balance' => $remBalance,
                'sale_status' => $_POST['sale_status'],
                'payment_status' => $_POST['payment_status'],
                'purchase_order' => $_POST['purchase_order'],
                'sale_date' => date('Y-m-d', strtotime($_POST['sale_date'])),
                'updated_by' => $_SESSION['user_id'],
            ];

            $previousData = $this->saleModel->getById($id["id"]);

            $this->saleModel->update($id["id"], $data);

            // Log the action
            $newData = $this->saleModel->getById($id["id"]);
            $this->auditLogModel->log(
                'sales',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $previousData,
                $newData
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
                'sales',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $sale,
                null
            );

            $_SESSION['success_message'] = 'Sale deleted successfully!';
            $this->redirect('/sales/view');
        });
    }
    public function logs()
    {

        $this->tryCatch(function () {
            // Fetch logs for sales, products, and purchases
            $salesLogs = $this->auditLogModel->getLogsByTable('sales');
            $saleitemsLogs = $this->auditLogModel->getLogsByTable('sale_items');

            // Combine all logs into a  single array
            $Logs = array_merge($salesLogs, $saleitemsLogs);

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
                'sale_id' => $_POST['sale_id'],
                'challan_date' => $_POST['challan_date'],
                'delivery_status' => $_POST['delivery_status'],
                'created_by' => $_SESSION['user_id']
            ];

            $challanId = $this->saleModel->createDeliveryChallan($data);
            foreach ($_POST['items'] as $sale_item_id => $quantity) {
                if ($quantity > 0) {
                    //get sale item and also save the product_id
                    $saleItem = $this->saleModel->getOrderItemById($sale_item_id);
                    $itemData = [
                        'challan_id' => $challanId,
                        'sale_item_id' => $sale_item_id,
                        'quantity_delivered' => $quantity,
                        'product_id' => $saleItem['product_id'],
                        'created_by' => $_SESSION['user_id']
                    ];
                    $this->saleModel->createDeliveryChallanItem($itemData);
                }
            }

            $_SESSION['success_message'] = 'Delivery challan created successfully!';
            $this->redirect('/sales/detail/' . $_POST['sale_id']);
        });
    }

    public function update_challan()
    {
        $this->tryCatch(function () {
            $data = [
                'challan_date' => $_POST['challan_date'],
                'delivery_status' => $_POST['delivery_status'],
                'updated_by' => $_SESSION['user_id']
            ];

            $challan_id = $_POST['delivery_challan_id'];
            
            // Get previous data for audit log
            $previousData = $this->saleModel->getDeliveryChallanById($challan_id);
            
            // Update the challan
            $this->saleModel->updateDeliveryChallan($challan_id, $data);
            
            // Log the action
            $this->auditLogModel->log(
                'delivery_challans',
                $challan_id,
                'update',
                $_SESSION['user_id'],
                $previousData,
                array_merge(['delivery_challan_id' => $challan_id], $data)
            );

            $_SESSION['success_message'] = 'Delivery challan updated successfully!';
            $this->redirect('/sales/detail/' . $_POST['sale_id']);
        });
    }
}
