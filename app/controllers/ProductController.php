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
            $products = $this->productModel->getAll();
            $this->view('products/index', ['products' => $products]);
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
        $this->tryCatch(function () {
            $purchase_able = isset($_POST["purchse_able"]) ? 1 : 0;
            $sale_able = isset($_POST["sale_able"]) ? 1 : 0;
            $quantity = isset($_POST["quantity"]) ? $_POST["quantity"] : 0;
            $size = (isset($_POST["size"]) && $_POST["size"] > 1) ? $_POST["size"] : 1;

            // Validate input data
            $rules = [
                'productName' => [
                    'required' => true,
                    'message' => 'Product Name is required.',
                ],
                'productType' => [
                    'required' => true,
                    'message' => 'Product Type is required.',
                ],
                'sale_price' => [
                    'required' => true,
                    'message' => 'Sale Price is required.',
                    'numeric' => true,
                ],
                'purchase_price' => [
                    'required' => true,
                    'message' => 'Purchase Price is required.',
                    'numeric' => true,
                ],
                'qtyUnit' => [
                    'required' => true,
                    'message' => 'Qunatity unit is required.',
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
                'productName' => $_POST['productName'],
                'description' => $_POST['description'],
                'sale_price' => $_POST['sale_price'],
                'qtyUnit' => $_POST['qtyUnit'],
                'purchase_price' => $_POST['purchase_price'],
                'quantity' => $quantity,
                'brandId' => $_POST['brandId'],
                'productType' => $_POST['productType'],
                'ply' => $_POST['ply'],
                'purchase_able' => $purchase_able,
                'sale_able' => $sale_able,
                'size' => $size,
                'created_by' => $_SESSION['user_id'],
            ];
            
            $rowId = $this->productModel->create($data);
           
            // Log the action
            $this->auditLogModel->log(
                'products',
                $rowId,
                'create',
                null,
                $data,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Product created successfully!';
            $this->redirect('/products/view');
        });
    }

    public function singleProduct($id)
    {
        $this->tryCatch(function () use ($id) {
            $product = $this->productModel->getById($id["id"]);
            $brand = $this->brandModel->getById($product["brandId"]);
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
            $type = $id['type'];
            $_SESSION["edittype"] = $type;
            $product = $this->productModel->getById($id["id"]);
            $getAllInventoryLogs = $this->auditLogModel->getAllInventoryLogs();
            $selectedBrand = $this->brandModel->getById($product["brandId"]);
            $brands = $this->brandModel->getAll();
            $this->view('products/edit', ['product' => $product, 'selectedBrand' => $selectedBrand, 'brands' => $brands, 'type' => $type,'allInventoryLogs'=>$getAllInventoryLogs]);
        });
    }
    public function production()
    {
        $this->tryCatch(function () {
            $PurchaseAbleproducts = $this->productModel->getByPurchaseAble();
            $SaleAbleproducts = $this->productModel->getByOnlySaleAble();
            $product_recipes = $this->productModel->getAllProduct_recipes();
            $this->view('products/production', ['PurchaseAbleproducts' => $PurchaseAbleproducts,"SaleAbleproducts"=>$SaleAbleproducts,'product_recipes'=>$product_recipes]);
        });
    }
    public function productionCreate()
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
            foreach($products as $product){
                $data=[
                    "newProductId"=>$_POST["s_aProductId"],
                    "rawProductId"=>$product["productId"],
                    "quantity_required"=>$product["quantity"],
                    "created_by"=>$_SESSION['user_id']
                ];
            $rowId = $this->productModel->createProductRecipie($data);
            // Log the action
            $this->auditLogModel->log(
                'product_recipes',
                $rowId,
                'create',
                null,
                $data,
                $_SESSION['user_id']
            );
            }
            $_SESSION['success_message'] = 'Product Recipie Generated successfully!';
            $this->redirect('/products/view');
        });
    }

    public function update($id)
    {
        
        
        $this->tryCatch(function () use ($id) {
            $product = $this->productModel->getById($id["id"]);
            $previusQty = $product["quantity"];
            $purchase_able = isset($_POST["purchse_able"]) ? 1 : 0;
            $sale_able = isset($_POST["sale_able"]) ? 1 : 0;
            $quantity = isset($_POST["quantity"]) ? $_POST["quantity"] : 0;
            $newQty = $previusQty + $quantity;
            $size = (isset($_POST["size"]) && $_POST["size"] > 1) ? $_POST["size"] : 1;

            // Validate input data
            $rules = [];
            if (isset($_POST['productName'])) {
                $rules['productName'] = [
                    'required' => true,
                    'message' => 'Product Name is required.',
                ];
                $rules['sale_price'] = [
                    'required' => true,
                    'message' => 'Sale Price is required.',
                    'numeric' => true,
                ];
            }

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $_SESSION['form_data'] = $_POST;
                $_SESSION['errors'] = $errors;
                $this->redirectBack();
                return;
            }

            if ($_SESSION["edittype"] == "edit") {
                $data = [
                    'productName' => $_POST['productName'],
                    'description' => $_POST['description'],
                    'qtyUnit' => $_POST['qtyUnit'],
                    'sale_price' => $_POST['sale_price'],
                    'purchase_price' => $_POST['purchase_price'],
                    'brandId' => $_POST['brandId'],
                    'productType' => $_POST['productType'],
                    'ply' => $_POST['ply'],
                    'purchase_able' => $purchase_able,
                    'sale_able' => $sale_able,
                    'size' => $size,
                    'updated_by' => $_SESSION['user_id'],
                ];
            } else if ($_SESSION["edittype"] == "editQuant") {
                $data = [
                    'quantity' => $newQty,
                    'description' => $_POST["inventoryDesc"],
                    'updated_by' => $_SESSION['user_id'],
                ];
            }
            
            $description=$_POST["inventoryDesc"]?$_POST["inventoryDesc"]:"non";
            $this->productModel->update($id["id"], $data);

            // Log the action
            $newData = $this->productModel->getById($id["id"]);
            $this->auditLogModel->log(
                'products',
                $id["id"],
                'update',
                $product,
                $newData,
                $_SESSION['user_id']
            );
            $this->auditLogModel->createInventorylog(
                'products',
                $id["id"],
                'update',
                $description,
                [
                    "productName"=>$product["productName"],
                    "description"=> $product["description"],
                   "quantity"=> $product["quantity"],
                   "qtyUnit"=> $product["qtyUnit"]
                ]
                ,
                [
                    "productName"=>$newData["productName"],
                    "description"=>$newData["description"],
                    "quantity"=> $newData["quantity"],
                    "qtyUnit"=> $newData["qtyUnit"],
                    
                ],
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Product updated successfully!';
            $this->redirect('/products/view');
        });
    }

    public function getRawProductData()
    {
        $this->tryCatch(function () {
            if($_SERVER["REQUEST_METHOD"]="POST"){
                // die;
            }
            $newid = $_GET['id'] ?? null;
            
            $rawProducts = $this->productModel->getRawProduct_recipes($newid);
            
            $jsonData = json_encode($rawProducts);
            $newProduct=$this->productModel->getById($rawProducts[0]["newProductId"]);
    
            $this->view('products/executeProduction',["jsonData"=>$jsonData,"newProduct"=>$newProduct]);
        });
    }


    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $product = $this->productModel->getById($id["id"]);
            $this->productModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'products',
                $id["id"],
                'delete',
                $product,
                null,
                $_SESSION['user_id']
            );

            $_SESSION['success_message'] = 'Product deleted successfully!';
            $this->redirect('/products/view');
        });
    }
    public function logs()
    {
    
        $this->tryCatch(function () {
            // Fetch logs for orders, products, and purchases
            $productsLogs = $this->auditLogModel->getLogsByTable('products');
    
            // Combine all logs into a  single array
            $productsLogs = array_merge($productsLogs);
    
            // Sort logs by created_at timestamp (most recent first)
            usort($productsLogs, function ($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            // Pass logs to the view
            $this->view('products/logs', ['logs' => $productsLogs]);
        });
    }
}