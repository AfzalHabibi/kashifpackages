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
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            $products = $this->productModel->getPaginated($limit, $offset);
            $totalProducts = $this->productModel->getTotalCount();
            $totalPages = ceil($totalProducts / $limit);

            $this->view('products/index', [
                'products' => $products,
                'totalPages' => $totalPages,
                'currentPage' => $page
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
                $this->redirect('/products/edit/' . $id["id"]);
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

    public function production($params)
    {
        $PurchaseAbleproducts = $this->productModel->getByPurchaseAble();
        $SaleAbleproducts = $this->productModel->getByOnlySaleAble();
        $product_recipes = $this->productModel->getAllProduct_recipes();
        if ($params["type"] == "prList") {
            $this->view('products/production_list', ['PurchaseAbleproducts' => $PurchaseAbleproducts, "SaleAbleproducts" => $SaleAbleproducts, 'product_recipes' => $product_recipes]);
        } else if ($params["type"] == "addProduction") {
            $this->view('products/production_create', ['PurchaseAbleproducts' => $PurchaseAbleproducts, "SaleAbleproducts" => $SaleAbleproducts, 'product_recipes' => $product_recipes]);
        }
    }

    public function execute_production()
    {
        $this->tryCatch(function () {
            // Validate input data
            $rules = [
                's_aProductId' => [
                    'required' => true,
                    'message' => 'New  Product Name is required.',
                ],
                'other_expenses' => [
                    'required' => true,
                    'message' => 'Other expenses is required.',
                ]
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $_SESSION['form_data'] = $_POST;
                $_SESSION['errors'] = $errors;
                $this->redirectBack();
                return;
            }

            $products = json_decode($_POST['products'], true);
            foreach ($products as $product) {
                $data = [
                    "product_id" => $_POST["s_aProductId"],
                    "child_product_id" => $product["product_id"],
                    "quantity_required" => $product["quantity"],
                    "created_by" => $_SESSION['user_id']
                ];
                $rowId = $this->productModel->createProductRecipie($data);
                // Log the action
                $this->auditLogModel->log(
                    'product_recipes',
                    $rowId,
                    'create',
                    $_SESSION['user_id'],
                    null,
                    $data
                );
            }
            $_SESSION['success_message'] = 'Product Recipie Generated successfully!';
            $this->redirect("/products/production?type=prList");
        });
    }


    public function raw_products()
    {
        $this->tryCatch(function () {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $createdQty = $_POST["createdQty"];
                $newProId = $_POST["id"];
                $newProduct = $this->productModel->getById($newProId);
                $resultQty = $newProduct["quantity"] + $createdQty;
                $data = ['quantity' => $resultQty];

                $this->productModel->updateByOrderPlaced($newProId, $data);
                // Log the action

                $message = "Added " . $createdQty . " " . $newProduct["qty_unit"] . "   during Production.";
                $this->auditLogModel->log(
                    'products',
                    $newProId,
                    'update',
                    $_SESSION['user_id'],
                    [
                        "product_name" => $newProduct["product_name"],
                        "quantity" => $newProduct["quantity"],
                        "qty_unit" => $newProduct["qty_unit"],
                    ],
                    [
                        "product_name" => $newProduct["product_name"],
                        "quantity" => $resultQty,
                        "qty_unit" => $newProduct["qty_unit"],
                        "massage" => $message,
                        "Description" => "Added on Production.",
                    ]
                );
                // inventory Logs
                $this->auditLogModel->createInventorylog(
                    $newProId,
                    'update',
                    $message,
                    "Added on Production.",
                    $_SESSION['user_id'],
                    "+" . $createdQty
                );
                // Get raw products related to the new product ID
                $rawProducts = $this->productModel->getRawProduct_recipes($_POST["id"]);

                foreach ($rawProducts as $rawProduct) {
                    $rawReqQty = $rawProduct["quantity_required"];
                    $rawrawProductId = $rawProduct["child_product_id"];
                    $product_id = $rawProduct["product_id"];
                    $RawPreQty = $this->productModel->getById($rawrawProductId);
                    $newProduct = $this->productModel->getById($product_id);


                    $totalReq = $createdQty * $rawReqQty;
                    $remainingQty = $RawPreQty["quantity"] - $totalReq;


                    $data = ['quantity' => $remainingQty];
                    $this->productModel->updateByOrderPlaced($rawrawProductId, $data);
                    // Log the action

                    $message = "Deducted " . $totalReq . " " . $RawPreQty["qty_unit"] . "  for " . $newProduct["product_name"] . " during Production.";
                    $this->auditLogModel->log(
                        'products',
                        $rawrawProductId,
                        'update',
                        $_SESSION['user_id'],
                        [
                            "product_name" => $RawPreQty["product_name"],
                            "quantity" => $RawPreQty["quantity"],
                            "qty_unit" => $RawPreQty["qty_unit"],
                        ],
                        [
                            "product_name" => $RawPreQty["product_name"],
                            'quantity' => $remainingQty,
                            "qty_unit" => $RawPreQty["qty_unit"],
                            "message" => $message,
                            "Description" => "Reduced on production.",
                        ]
                    );
                    // inventory Logs
                    $this->auditLogModel->createInventorylog(
                        $rawrawProductId,
                        'update',
                        $message,
                        "Reduced on production.",
                        $_SESSION['user_id'],
                        "-" . $totalReq
                    );
                }
                $_SESSION['success_message'] = 'Quantity production successfully execute';
                $this->redirect('/products/production?type=prList');
            }

            $newid = $_GET['id'] ?? null;

            // Get raw products related to the new product ID
            $rawProducts = $this->productModel->getRawProduct_recipes($newid);

            // Combine raw product data with available quantity
            foreach ($rawProducts as &$rawProduct) { // Use & to modify the original array
                $rawAvailQty = $this->productModel->getById($rawProduct["child_product_id"])["quantity"] ?? 0;
                $rawPorductName = $this->productModel->getById($rawProduct["child_product_id"])["product_name"];
                $rawProduct["rawAvailQty"] = $rawAvailQty;  // Add the available quantity to the array
                $rawProduct["rawPorductName"] = $rawPorductName;  // Add the available quantity to the array
            }

            // Convert the updated array to JSON
            $jsonData = json_encode($rawProducts);
            // Get new product details
            $newProduct = $this->productModel->getById($rawProducts[0]["product_id"]);

            // Pass data to the view
            $this->view('products/executeProduction', [
                "jsonData" => $jsonData,
                "newProduct" => $newProduct
            ]);
        });
    }



    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            // Check for references in order_items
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
}
