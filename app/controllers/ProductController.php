<?php

class ProductController extends BaseController
{
    private $productModel;
    private $brandModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->productModel = $this->model('Product');
        $this->brandModel = $this->model('Brand');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index()
{
    $this->tryCatch(function () {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = PAGINATION_LIMIT;
        $offset = ($page - 1) * $limit;

        // Collect filters from GET
        $filters = [
            'product_name' => $_GET['product_name'] ?? '',
            'sale_price' => $_GET['sale_price'] ?? '',
            'purchase_price' => $_GET['purchase_price'] ?? '',
            'quantity' => $_GET['quantity'] ?? '',
        ];

        $hasFilters = !empty($filters['product_name']) || !empty($filters['sale_price']) || !empty($filters['purchase_price']) || !empty($filters['quantity']);

        if ($hasFilters) {
            $products = $this->productModel->getFiltered($filters, $limit, $offset);
            $totalProducts = $this->productModel->getFilteredCount($filters);
        } else {
            $products = $this->productModel->getPaginated($limit, $offset);
            $totalProducts = $this->productModel->getTotalCount();
        }
        $totalPages = ceil($totalProducts / $limit);

        $this->view('products/index', [
            'products' => $products,
            'totalPages' => $totalPages,
            'currentPage' => $page,
            'filters' => $filters,
            'hasFilters' => $hasFilters,
        ]);
    });
}

    public function create()
    {
        $this->tryCatch(function () {
            $brands = $this->brandModel->getAll();
            $this->view('products/create', ['brands' => $brands]);
        });
    }


    public function store()
    {
        //print_r($_POST);
        // echo $_POST['sale_price'];
        // exit;   
        $this->tryCatch(function () {
            $purchase_able = isset($_POST["purchase_able"]) ? 1 : 0;
            $sale_able = isset($_POST["sale_able"]) ? 1 : 0;
            $sale_price = 0;
            if (isset($_POST["sale_price"]) && $_POST["sale_price"] != "") {
                $sale_price = $_POST["sale_price"];
            }
            $purchase_price = 0;
            if (isset($_POST["purchase_price"]) && $_POST["purchase_price"] != "") {
                $purchase_price = $_POST["purchase_price"];
            }

            $quantity = isset($_POST["quantity"]) ? $_POST["quantity"] : 0;
            $size = (isset($_POST["size"]) && !empty($_POST["size"])) ? $_POST["size"] : 0;

            // Validate input data
            $rules = [
                'product_name' => [
                    'required' => true,
                    'message' => 'Product Name is required.',
                ]
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $_SESSION['form_data'] = $_POST;
                $_SESSION['errors'] = $errors;
                $brands = $this->brandModel->getAll();
                $this->view('products/create', ['brands' => $brands]);
                return;
            }
            // Check if the username already exists
            if ($this->productModel->getByName($_POST['product_name'])) {
                $_SESSION['errors'] = ['Product  already exists.'];
                $errors['product_name'] = 'Product  already exists.';
                $brands = $this->brandModel->getAll();
                $this->view('products/create', ['brands' => $brands, "errors" => $errors]);
                return;
            }
            $data = [
                'product_name' => $_POST['product_name'],
                'description' => $_POST['description'],
                'sale_price' => $sale_price,
                'qty_unit' => !empty($_POST['qty_unit']) ? $_POST['qty_unit'] : null,
                'purchase_price' =>  $purchase_price,
                'quantity' => $quantity,
                'brand_id' => !empty($_POST['brand_id']) ? $_POST['brand_id'] : null,
                'product_type' => $_POST['product_type'] ?? "NA",
                'ply' => $_POST['ply'],
                'purchase_able' => $purchase_able,
                'sale_able' => $sale_able,
                'size' => $size,
                'created_by' => $_SESSION['user_id'],
            ];
            // print_r($data);
            // die();

            $rowId = $this->productModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'products',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );
            $errors = [];
            unset($_SESSION['form_data']);
            unset($_SESSION['errors']);
            $_SESSION['success_message'] = 'Product created successfully!';
            //$this->redirect('/products/view');
            $this->redirect('/products/edit/' . $rowId);
        });
    }

    public function singleProduct($id)
    {
        $this->tryCatch(function () use ($id) {
            $product = $this->productModel->getById($id["id"]);
            $brand = $this->brandModel->getById($product["brand_id"]);
            $response = [
                'product' => $product,
                'brand' => $brand,
            ];
            echo json_encode($response);
            exit;
        });
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT;
            $offset = ($page - 1) * $limit;

            $product = $this->productModel->getById($id["id"]);
            $getAllInventoryLogs = $this->auditLogModel->getInventoryLogsByProductId($id["id"], $limit, $offset);
            $totalLogs = $this->auditLogModel->getTotalInventoryLogCount($id["id"]);
            $totalPages = ceil($totalLogs / $limit);

            $selectedBrand = $this->brandModel->getById($product["brand_id"]);
            $brands = $this->brandModel->getAll();

            $this->view('products/edit', [
                'product' => $product,
                'selectedBrand' => $selectedBrand,
                'brands' => $brands,
                'allInventoryLogs' => $getAllInventoryLogs,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            if ($id["type"] == "addQty") {
                $product = $this->productModel->getById($id["id"]);
                $previusQty = $product["quantity"];
                $quantity = isset($_POST["quantity"]) ? $_POST["quantity"] : 0;
                if ($_POST["addReduceQty"] == "addition") {
                    $newQty = $previusQty + $quantity;
                    $message = "Manual Update " . $quantity . " quantity added";
                    $qty = "+" . $quantity;
                } else if ($_POST["addReduceQty"] == "reduction") {
                    $newQty = $previusQty - $quantity;
                    $message = "Manual Update " . $quantity . " quantity reduced";
                    $qty = "-" . $quantity;
                }
                $data = [
                    "quantity" => $newQty
                ];
                $description = $_POST["inventoryDesc"] ? $_POST["inventoryDesc"] : "non";
                $this->productModel->update($id["id"], $data);

                $newData = $this->productModel->getById($id["id"]);
                $this->auditLogModel->log(
                    'products',
                    $id["id"],
                    'update',
                    $_SESSION['user_id'],
                    [
                        "product_name" => $product["product_name"],
                        "quantity" => $product["quantity"],
                        "qty_unit" => $product["qty_unit"]
                    ],
                    [
                        "product_name" => $newData["product_name"],
                        "quantity" => $newData["quantity"],
                        "qty_unit" => $newData["qty_unit"],
                        "message" => $message,
                        "description" => $description
                    ]
                );
                $this->auditLogModel->createInventorylog(
                    $id["id"],
                    'update',
                    $message,
                    $description,
                    $_SESSION['user_id'],
                    $qty
                );
                $_SESSION['success_message'] = 'Product Quantity Added successfully!';
                $this->redirect('/products/edit/'.$id["id"]);
                return;
            }
            // Validate input data
            $rules = [];
            if (isset($_POST['product_name'])) {
                $rules['product_name'] = [
                    'required' => true,
                    'message' => 'Product Name is required.'
                ];
                $rules['sale_price'] = [
                    'required' => true,
                    'message' => 'Sale Price is required.',
                    'numeric' => true
                ];
            }

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $_SESSION['form_data'] = $_POST;
                $_SESSION['errors'] = $errors;
                $product = $this->productModel->getById($id["id"]);
                $getAllInventoryLogs = $this->auditLogModel->getAllInventoryLogs();
                $selectedBrand = $this->brandModel->getById($product["brand_id"]);
                $brands = $this->brandModel->getAll();
                $this->view('products/edit', ['product' => $product, 'selectedBrand' => $selectedBrand, 'brands' => $brands, 'allInventoryLogs' => $getAllInventoryLogs]);
                return;
            }
            $existingProduct = $this->productModel->getByName($_POST['product_name']);
            // Check if the ProductName already exists for a different product
            if ($existingProduct) {
                if ($existingProduct["product_id"] != $id["id"]) { // Ensure it's not the same product being updated
                    $_SESSION['errors'] = ['Product already exists.'];
                    $errors['product_name'] = 'Product already exists.';
                    $product = $this->productModel->getById($id["id"]);
                    $getAllInventoryLogs = $this->auditLogModel->getAllInventoryLogs();
                    $selectedBrand = $this->brandModel->getById($product["brand_id"]);
                    $brands = $this->brandModel->getAll();

                    $this->view('products/edit', [
                        'product' => $product,
                        'selectedBrand' => $selectedBrand,
                        'brands' => $brands,
                        'allInventoryLogs' => $getAllInventoryLogs
                    ]);
                    return;
                }
            }


            $product = $this->productModel->getById($id["id"]);
            $purchase_able = isset($_POST["purchase_able"]) ? 1 : 0;
            $sale_able = isset($_POST["sale_able"]) ? 1 : 0;
            $sale_price = isset($_POST["sale_price"]) ? $_POST["sale_price"] : 0;
            $purchase_price = isset($_POST["purchase_price"]) ? $_POST["purchase_price"] : 0;
            $size = (isset($_POST["size"]) && $_POST["size"] > 1) ? $_POST["size"] : 0;
            $data = [
                'product_name' => $_POST['product_name'],
                'description' => $_POST['description'],
                'qty_unit' => !empty($_POST['qty_unit']) ? $_POST['qty_unit'] : null,
                'sale_price' => $sale_price,
                'purchase_price' => $purchase_price,
                'brand_id' => !empty($_POST['brand_id']) ? $_POST['brand_id'] : null,
                'product_type' => $_POST['product_type'] ?? "NA",
                'ply' => $_POST['ply'],
                'purchase_able' => $purchase_able,
                'sale_able' => $sale_able,
                'size' => $size,
                'updated_by' => $_SESSION['user_id']
            ];

            // $description=$_POST["inventoryDesc"]?$_POST["inventoryDesc"]:"non";
            $this->productModel->update($id["id"], $data);

            // Log the action
            $newData = $this->productModel->getById($id["id"]);
            $this->auditLogModel->log(
                'products',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $product,
                $newData
            );

            $_SESSION['success_message'] = 'Product updated successfully!';
            $this->redirect('/products/edit/' . $id["id"]);
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            // Check for references in sale_items
            if ($this->productModel->hasOrderReferences($id["id"])) {
                $_SESSION['errors'] = ['Cannot delete product - it is referenced in sales orders.'];
                $this->redirect('/products/view');
                return;
            }

            // Check for references in purchase_items
            if ($this->productModel->hasPurchaseReferences($id["id"])) {
                $_SESSION['errors'] = ['Cannot delete product - it is referenced in purchase orders.'];
                $this->redirect('/products/view');
                return;
            }

            // Check for references in delivery_challan_items
            if ($this->productModel->hasChallanReferences($id["id"])) {
                $_SESSION['errors'] = ['Cannot delete product - it is referenced in delivery challans.'];
                $this->redirect('/products/view');
                return;
            }

            // If no references exist, proceed with deletion
            $product = $this->productModel->getById($id["id"]);
            $this->productModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'products',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $product,
                null
            );

            $_SESSION['success_message'] = 'Product deleted successfully!';
            $this->redirect('/products/view');
        });
    }
// Productions Methods
    public function productionView()
    {
        $PurchaseAbleproducts = $this->productModel->getByPurchaseAble();
        $SaleAbleproducts = $this->productModel->getByOnlySaleAble();
        $allProduction_plans = $this->productModel->getAllProduction_plans();
        $this->view('products/production_list', ['PurchaseAbleproducts' => $PurchaseAbleproducts, "SaleAbleproducts" => $SaleAbleproducts,"allProduction_plans"=>$allProduction_plans]);
      
    }
    public function productionCreate()
    {
        // logic for creating production plan
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->tryCatch(function () {
                // Validate input data
                $rules = [
                    's_aProductId' => [
                        'required' => true,
                        'message' => 'New  Product Name is required.',
                    ]
                ];
                $errors = $this->validate($rules, $_POST);

                if (!empty($errors)) {
                    $_SESSION['form_data'] = $_POST;
                    $_SESSION['errors'] = $errors;
                    $this->redirectBack();
                    return;
                }
                // createProduction_plans
                $data = [
                    'product_id' => $_POST['s_aProductId'],
                    'description' => $_POST['description'],
                    'created_by' => $_SESSION['user_id']
                ];
                $rowId = $this->productModel->createProduction_plans($data);
                // Log the action
                $this->auditLogModel->log(
                    'production_plans',
                    $rowId,
                    'create',
                    $_SESSION['user_id'],
                    null,
                    $data
                );
                $products = json_decode($_POST['products'], true);
                foreach ($products as $product) {
                    $data = [
                        'production_plan_id' => $rowId,
                        'raw_product_id' => $product['product_id'],
                        'quantity_required' => $product['quantity'],
                        'unit' => $product['purchase_price'],
                        'created_by' => $_SESSION['user_id']
                    ];
                    $rowId = $this->productModel->createProduction_plan_items($data);
                    // Log the action
                    $this->auditLogModel->log(
                        'production_plan_items',
                        $rowId,
                        'create',
                        $_SESSION['user_id'],
                        null,
                        $data
                    );
                }
                $_SESSION['success_message'] = 'Product Recipie Generated successfully!';
                $this->redirect("/production/view");
            });
        }
        // show the form for creating a new production plan
        $PurchaseAbleproducts = $this->productModel->getByPurchaseAble();
        $SaleAbleproducts = $this->productModel->getByOnlySaleAble();
        $allprodution_plans=$this->productModel->getAllProduction_plans();
        $product_id_used_in_production=[];
        foreach($allprodution_plans as $prodution_plan){
            $product_id_used_in_production[]=$prodution_plan["product_id"];
        }
         $this->view('products/production_create',
          ['PurchaseAbleproducts' => $PurchaseAbleproducts,
           "SaleAbleproducts" => $SaleAbleproducts,
           "product_id_used_in_production"=>$product_id_used_in_production
        ]);
        
    }
    

    public function productionEdit($id)
    {
        $this->tryCatch(function () use ($id) {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // Validate input data
                $rules = [
                    's_aProductId' => [
                        'required' => true,
                        'message' => 'New Product Name is required.',
                    ]
                ];
                $errors = $this->validate($rules, $_POST);

                if (!empty($errors)) {
                    $_SESSION['form_data'] = $_POST;
                    $_SESSION['errors'] = $errors;
                    $this->redirectBack();
                    return;
                }

                // Update production plan
                $data = [
                    'product_id' => $_POST['s_aProductId'],
                    'description' => $_POST['description'],
                    'updated_by' => $_SESSION['user_id']
                ];
                $this->productModel->updateProductionPlan($id["id"], $data);

                // Log the action
                $this->auditLogModel->log(
                    'production_plans',
                    $id["id"],
                    'update',
                    $_SESSION['user_id'],
                    null,
                    $data
                );

                // Update production plan items
                $products = json_decode($_POST['products'], true);
                foreach ($products as $product) {
                    $itemData = [
                        'production_plan_id' => $id["id"],
                        'raw_product_id' => $product['product_id'],
                        'quantity_required' => $product['quantity'],
                        'unit' => $product['purchase_price'],
                        'updated_by' => $_SESSION['user_id']
                    ];
                    $this->productModel->updateProductionItems($product['production_plan_item_id'], $itemData);

                    // Log the action
                    $this->auditLogModel->log(
                        'production_plan_items',
                        $product['production_plan_item_id'],
                        'update',
                        $_SESSION['user_id'],
                        null,
                        $itemData
                    );
                }

                $_SESSION['success_message'] = 'Production plan updated successfully!';
                $this->redirect('/production/view');
            } else {
                $productionPlan = $this->productModel->getProduction_planById($id["id"]);
                $productionPlanItems = $this->productModel->getAllProduction_plan_items($id["id"]);
                $PurchaseAbleproducts = $this->productModel->getByPurchaseAble();
                $SaleAbleproducts = $this->productModel->getByOnlySaleAble();
                $this->view('products/production_edit', [
                    'productionPlan' => $productionPlan,
                    'productionPlanItems' => $productionPlanItems,
                    'PurchaseAbleproducts' => $PurchaseAbleproducts,
                    'SaleAbleproducts' => $SaleAbleproducts
                ]);
            }
        });
    }

    public function productionDelete($id)
    {
        $this->tryCatch(function () use ($id) {
            // Get production plan items
            $productionPlanItems = $this->productModel->getAllProduction_plan_items($id["id"]);

            // Delete production plan items
            foreach ($productionPlanItems as $item) {
                $this->productModel->deleteProductionItems($item['production_plan_item_id']);

                // Log the action
                $this->auditLogModel->log(
                    'production_plan_items',
                    $item['production_plan_item_id'],
                    'delete',
                    $_SESSION['user_id'],
                    $item,
                    null
                );
            }

            // Delete production plan
            $productionPlan = $this->productModel->getProduction_planById($id["id"]);
            $this->productModel->deleteProductionPlan($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'production_plans',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $productionPlan,
                null
            );

            $_SESSION['success_message'] = 'Production plan deleted successfully!';
            $this->redirect('/production/view');
        });
    }
    public function executeProduction()
    {
         $this->tryCatch(function () {
                // Validate input data
                $rules = [
                    'quantity' => [
                        'required' => true,
                        'message' => 'Quantity is required.',
                        'numeric' => true
                    ],
                    'execution_date' => [
                        'required' => true,
                        'message' => 'Execution Date is required.',
                    ]
                ];
                $errors = $this->validate($rules, $_POST);

                if (!empty($errors)) {
                    $_SESSION['form_data'] = $_POST;
                    $_SESSION['errors'] = $errors;
                    $this->redirectBack();
                    return;
                }

                $data = [
                    'production_plan_id' => $_POST['production_plan_id'],
                    'quantity' => $_POST['quantity'],
                    'execution_date' => $_POST['execution_date'],
                    'description' => $_POST['description'],
                    'created_by' => $_SESSION['user_id']
                ];
                $rowId = $this->productModel->createProduction_executions($data);
                // Log the action
                $this->auditLogModel->log(
                    'production_plan_execuations',
                    $rowId,
                    'create',
                    $_SESSION['user_id'],
                    null,
                    $data
                );
                // Update product quantity
                $newProductId=$this->productModel->getProduction_planById($_POST['production_plan_id'])["product_id"];
                $newQty = $this->productModel->getById($newProductId)["quantity"] + $_POST['quantity'];
                $data = [
                    "quantity" => $newQty
                ];
                $this->productModel->update($newProductId, $data);
                $newData = $this->productModel->getById($newProductId);
                // Log the action
                $this->auditLogModel->log(
                    'products',
                    $newProductId,
                    'update',
                    $_SESSION['user_id'],
                    [
                        "product_name" => $this->productModel->getById($newProductId)["product_name"],
                        "quantity" => $this->productModel->getById($newProductId)["quantity"],
                        "qty_unit" => $this->productModel->getById($newProductId)["qty_unit"]
                    ],
                    [
                        "product_name" => $newData["product_name"],
                        "quantity" => $newData["quantity"],
                        "qty_unit" => $newData["qty_unit"],
                        "message" => "Added " . $_POST['quantity'] . " " . $newData["qty_unit"] . "  for production plan " . $this->productModel->getById($_POST['production_plan_id'])["product_name"] . " production.",
                        "description" => "Added on Production."
                    ]
                );
                $this->auditLogModel->createInventorylog(
                    $newProductId,
                    'update',
                    "Added " . $_POST['quantity'] . " " . $newData["qty_unit"] . "  for production plan " . $this->productModel->getById($_POST['production_plan_id'])["product_name"] . " production.",
                    "Added on Production.",
                    $_SESSION['user_id'],
                    "+" . $_POST['quantity']
                );


                // Deduct raw products quantity
                $products = $this->productModel->getAllProduction_plan_items($_POST['production_plan_id']);
                foreach ($products as $product) {
                    $productData = $this->productModel->getById($product['raw_product_id']);
                    $newQty = $productData["quantity"] - ($product['quantity_required'] * $_POST['quantity']);
                    $data = [
                        "quantity" => $newQty
                    ];
                    $this->productModel->update($product['raw_product_id'], $data);
                    $newData = $this->productModel->getById($product['raw_product_id']);
                    // Log the action
                    $this->auditLogModel->log(
                        'products',
                        $product['raw_product_id'],
                        'update',
                        $_SESSION['user_id'],
                        [
                            "product_name" => $productData["product_name"],
                            "quantity" => $productData["quantity"],
                            "qty_unit" => $productData["qty_unit"]
                        ],
                        [
                            "product_name" => $newData["product_name"],
                            "quantity" => $newData["quantity"],
                            "qty_unit" => $newData["qty_unit"],
                            "message" => "Deducted " . $product['quantity_required'] * $_POST['quantity'] . " " . $productData["qty_unit"] . "  for production plan " . $this->productModel->getById($_POST['production_plan_id'])["product_name"] . " production.",
                            "description" => "Deducted on Production."
                        ]
                    );
                    $this->auditLogModel->createInventorylog(
                        $product['raw_product_id'],
                        'update',
                        "Deducted " . $product['quantity_required'] * $_POST['quantity'] . " " . $productData["qty_unit"] . "  for production plan " . $this->productModel->getById($_POST['production_plan_id'])["product_name"] . " production.",
                        "Deducted on Production.",
                        $_SESSION['user_id'],
                        "-" . $product['quantity_required'] * $_POST['quantity']
                    );

                }
                $_SESSION['success_message'] = 'Production Executed successfully!';
                $this->redirect("/production/view");
            });
    }
    // executionList
    public function executionList()
    {
        $this->tryCatch(function () {
            $allproduction_plan_execuations = $this->productModel->getAllproduction_plan_execuations();
            $this->view('products/execution_list', [ "allproduction_plan_execuations" => $allproduction_plan_execuations]);
        });
    }

}
