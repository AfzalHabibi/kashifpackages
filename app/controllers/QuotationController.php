<?php

class QuotationController extends BaseController
{
    private $saleModel;
    private $extUserModel;
    private $productModel;
    private $auditLogModel;
    private $BaseModel;

    public function __construct()
    {
        $this->saleModel = $this->model('Sale');
        $this->extUserModel = $this->model('ExtUser');
        $this->productModel = $this->model('Product');
        $this->auditLogModel = $this->model('AuditLog');
        $this->BaseModel=new BaseModel;
    }

    public function index()
    {
        $this->tryCatch(function () {

            $quotations = $this->saleModel->getAllQuotations();
            $customers=$this->extUserModel->getByUsertype("customer");
            $this->view('quotations/index', ['quotations' => $quotations,"customers"=>$customers]);
        });
    }

    public function create()
    {  
        $this->tryCatch(function () {
            $nextquotationId = $this->BaseModel->GenericGetRowId("quotations");
            $customers = $this->extUserModel->getByUsertype('customer');
            $products = $this->productModel->getBySaleAble();
            $this->view('quotations/create', [
                'customers' => $customers,
                'products' => $products,
                'nextquotationId'=>$nextquotationId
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
                
                $customers = $this->extUserModel->getByUsertype('customer');
                $products = $this->productModel->getBySaleAble();
                $_SESSION["errors"]=$errors;
                $this->view('quotations/create', [
                    'customers' => $customers,
                    'products' => $products,
                    'errors' => $errors,
                ]);
                return;
            }
            $totalQoutationPrice = 0;
            $credit = isset($_POST['credit']) ? $_POST['credit'] : 0;
            $products = json_decode($_POST['products'], true);
            foreach ($products as $product) {
                $totalQoutationPrice += $product["subTotal"];
                 // Create order item
                 $data=[
                    'customer_id' => $_POST['customer_id'],
                    'quotationId' => $_POST['nextquotationId'],
                    'productId' => $product["productId"],
                    'quantity' => $product["quantity"],
                    'subTotal' => $product["subTotal"],
                    'sale_price' => $product["sale_price"],
                    'p_desc' => $_POST['description'],
                    'created_by' => $_SESSION['user_id'],
                ];
                $rowId=$this->saleModel->createQuotationItem($data);
                $this->auditLogModel->log(
                    'quotationitems',
                    $rowId,
                    'create',
                    $_SESSION['user_id'],
                    null,
                    $data,
                );
               
            }
            
            
            $remBalance = $totalQoutationPrice - $credit;

            // Create sale
            $data = [
                'customer_id' => $_POST['customer_id'],
                'quotation_date' => $_POST['quotation_date'],
                'description' => $_POST['description'],
                'quotation_number' => $_POST['quotation_number'],
                'gross_amount' => $totalQoutationPrice,
                'credit' => $credit,
                'balance' => $remBalance,
                'valid_until' => $_POST['valid_until'],
                'created_by' => $_SESSION['user_id'],
            ];
            
            $rowId = $this->saleModel->createQuotation($data);

            // Log the action
            $this->auditLogModel->log(
                'quotations',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data,
            );
            $_SESSION['success_message'] = 'Sale created successfully!';
            $this->redirect('/quotations/view');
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
            $quotation = $this->saleModel->getQuotationById($id["id"]);
            $customer = $this->extUserModel->getById($quotation["customer_id"]);
            $products = $this->productModel->getBySaleAble();
            $this->view('quotations/edit', [
                'quotation' => $quotation,
                'customer' => $customer,
                'products' => $products,
            ]);
        });
    }

    public function update($id)
    { 
        
        $errors=[];
        $this->tryCatch(function () use ($id) {
            
            if (!empty($errors)) {
                
                $quotation = $this->saleModel->getQuotationById($id["id"]);
                $customer = $this->extUserModel->getQuotationById($quotation["customer_id"]);
                $products = $this->productModel->getQuotationById();
                $this->view('quotations/edit', [
                    'quotation' => $quotation,
                    'customer' => $customer,
                    'products' => $products,
                    'errors' => $errors,
                ]);
                return;
            }
             
            $credit = (!empty($_POST['credit'])) ? $_POST['credit'] : 0;
            $remBalance = intval($_POST['gross_amount']) - intval($credit);
            if($id["type"]=='updateQuotation'){
                 $data = [
                    'credit' => $credit,
                    'balance' => $remBalance,
                    'quotationStatus' => $_POST['quotationStatus'],
                    'updated_by' => $_SESSION['user_id'],
                ];
                $previousData=$this->saleModel->getQuotationById($id["id"]);

                $this->saleModel->updateQuotation($id["id"], $data);
    
                // Log the action
                $newData = $this->saleModel->getQuotationById($id["id"]);
                $this->auditLogModel->log(
                    'orders',
                    $id["id"],
                    'update',
                    $_SESSION['user_id'],
                    $previousData,
                    $newData,
                );
    
                $_SESSION['success_message'] = 'Quotation updated successfully!';
                $this->redirect('/quotations/detail/'.$id["id"]);
            }
            
             $data = [
                'valid_until' => $_POST['valid_until'],
                'description' => $_POST['description'],
                'credit' => $credit,
                'balance' => $remBalance,
                'quotationStatus' => $_POST['quotationStatus'],
                'quotation_number' => intval($_POST['quotation_number']),
                'quotation_date' => $_POST['quotation_date'],
                'updated_by' => $_SESSION['user_id'],
            ];
            
            
            $previousData=$this->saleModel->getQuotationById($id["id"]);
            
            $this->saleModel->updateQuotation($id["id"], $data);
            
            // Log the action
            $newData = $this->saleModel->getQuotationById($id["id"]);
            $this->auditLogModel->log(
                'orders',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $previousData,
                $newData,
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
                $_SESSION['user_id'],
                $oldData,
                $data,
            );
            
            $_SESSION['success_message'] = 'Quotations updated successfully!';
            $this->redirect('/quotations/view');
        });
    }
    public function detail($id)
    {
        $this->tryCatch(function () use ($id) {
            $quotation = $this->saleModel->getQuotationById($id["id"]);
            $customer = $this->extUserModel->getById($quotation["customer_id"]);
            $quotationItems=$this->saleModel->getQuotationItemsByQuotationId($id["id"]);
            
            // $products = $this->productModel->getBySaleAble();
            $this->view('quotations/detail', [
                'quotation' => $quotation,
                'customer' => $customer,
                'quotationItems' => $quotationItems,
            ]);
        });
    }
    public function print($id)
    {
        
        
        $this->tryCatch(function () use ($id) {
            $type=$id["type"];
            $quotation = $this->saleModel->getQuotationById($id["id"]);
            $customer = $this->extUserModel->getById($quotation["customer_id"]);
            $quotaionItems=$this->saleModel->getQuotationItemsByQuotationId($id["id"]);
            // $products = $this->productModel->getBySaleAble();
            $this->view('quotations/printInvoice', [
                'quotation' => $quotation,
                'customer' => $customer,
                'quotaionItems' => $quotaionItems,
                'type'=>$type,
            ]);
        });
    }
   

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $sale = $this->saleModel->getQuotationById($id["id"]);
            $this->saleModel->deleteQuotation($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'quotations',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $sale,
                null,
            );

            $_SESSION['success_message'] = 'Quotation deleted successfully!';
            $this->redirect('/quotations/view');
        });
    }
}