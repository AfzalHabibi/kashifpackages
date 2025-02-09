<?php

class ExpenseController extends BaseController
{
    private $expenseModel;

    public function __construct()
    {
        $this->expenseModel = $this->model('Expense');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $expenses = $this->expenseModel->getAll();
            $this->view('expenses/index', ['expenses' => $expenses]);
        });
    }
    public function create()
    {
        $this->tryCatch(function () {
            $exCategories = $this->expenseModel->getAllExCategory();
            $this->view('expenses/create',["exCategories"=>$exCategories]);
        });
    }
    public function store($params)
    {
            $rules = [
                'amount' => [
                    'required' => true,
                    'message' => 'expense Amount is required.',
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
            }
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $customers = $this->expenseModel->getAll();
            $expense = $this->expenseModel->getById($id["id"]);
            $this->view('expenses/edit', ['expense' => $expense,"customers"=>$customers]);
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
                'message' => 'expense Name  is required.',
            ],
            'expense_method' => [
                'required' => true,
                'message' => 'expense Method  is required.',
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
            $prevData = $this->expenseModel->getById($id["id"]);// array(8) { ["customer_id"]=> string(1) "1" ["amount"]=> string(8) "12000.00" ["expense_date"]=> string(10) "2025-02-02" ["expense_method"]=> string(13) "bank_transfer" ["expense_direction"]=> string(6) "credit" ["expense_status"]=> string(4) "paid" ["reference_number"]=> string(4) "1222" ["description"]=> string(11) "description" }
            $customer=$this->expenseModel->getById($_POST["customer_id"]);
            $expense_type=$customer["usertype"]=="customer"?"sale":"purchase";
            $data=[
                "expense_type"=>$expense_type,
                "expense_direction"=>"credit",
                "customer_id"=>$_POST["customer_id"],
                "amount"=>$_POST["amount"],
                "expense_date"=>$_POST["expense_date"],
                "expense_method"=>$_POST["expense_method"],
                "status"=>$_POST["expense_status"],
                "reference_number"=>$_POST["reference_number"],
                "description"=>$_POST["description"],
                "updated_by"=>$_SESSION['user_id'],
            ];
        
            $rowId= $this->expenseModel->update($id["id"], $data);
                // Log the action
                $this->auditLog->log(
                    'expenses',
                    $rowId,
                    'update',
                    $_SESSION['user_id'],
                    $prevData,
                    $data
                );
                $_SESSION['success_message'] = 'Expense Updated successfully!';
                unset($_SESSION['form_data']);
                unset($_SESSION['errors']);
                $this->redirect('/expenses/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->expenseModel->getById($id["id"]);
            $this->expenseModel->delete($id["id"]);

            // Log the action
            $this->auditLog->log(
                'expenses',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null,
            );

            $_SESSION['success_message'] = 'Expense deleted successfully!';
            $this->redirect('/expenses/view');
        });
    }
    public function indexCategory()
    {
        $this->tryCatch(function () {
            $exCategories = $this->expenseModel->getAllExCategory();
            $this->view('expenses/indexCategory',["exCategories"=>$exCategories]);
        });
    }
    public function createCategory()
    {
        $this->tryCatch(function () {
            $exCategories = $this->expenseModel->getAllExCategory();
            $this->view('expenses/createCategory',["exCategories"=>$exCategories]);
        });
    }
    public function storeCategory($params)
    {
        var_dump($_POST);
        die;
            $rules = [
                'amount' => [
                    'required' => true,
                    'message' => 'expense Amount is required.',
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
            }
            $this->tryCatch(function () use ($id) {
                $customers = $this->expenseModel->getAll();
                $expense = $this->expenseModel->getById($id["id"]);
                $this->view('expenses/createCategory', ['expense' => $expense,"customers"=>$customers]);
            });
    }

    public function editCategory($id)
    {
        $this->tryCatch(function () use ($id) {
            $customers = $this->expenseModel->getAll();
            $expense = $this->expenseModel->getById($id["id"]);
            $this->view('expenses/edit', ['expense' => $expense,"customers"=>$customers]);
        });
    }

    public function updateCategory($id)
    {
        $rules = [
            'customer_id' => [
                'required' => true,
                'message' => 'Customer Name is required.',
            ],
            'amount' => [
                'required' => true,
                'message' => 'expense Name  is required.',
            ],
            'expense_method' => [
                'required' => true,
                'message' => 'expense Method  is required.',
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
            $prevData = $this->expenseModel->getById($id["id"]);// array(8) { ["customer_id"]=> string(1) "1" ["amount"]=> string(8) "12000.00" ["expense_date"]=> string(10) "2025-02-02" ["expense_method"]=> string(13) "bank_transfer" ["expense_direction"]=> string(6) "credit" ["expense_status"]=> string(4) "paid" ["reference_number"]=> string(4) "1222" ["description"]=> string(11) "description" }
            $customer=$this->expenseModel->getById($_POST["customer_id"]);
            $expense_type=$customer["usertype"]=="customer"?"sale":"purchase";
            $data=[
                "expense_type"=>$expense_type,
                "expense_direction"=>"credit",
                "customer_id"=>$_POST["customer_id"],
                "amount"=>$_POST["amount"],
                "expense_date"=>$_POST["expense_date"],
                "expense_method"=>$_POST["expense_method"],
                "status"=>$_POST["expense_status"],
                "reference_number"=>$_POST["reference_number"],
                "description"=>$_POST["description"],
                "updated_by"=>$_SESSION['user_id'],
            ];
        
            $rowId= $this->expenseModel->update($id["id"], $data);
                // Log the action
                $this->auditLog->log(
                    'expenses',
                    $rowId,
                    'update',
                    $_SESSION['user_id'],
                    $prevData,
                    $data
                );
                $_SESSION['success_message'] = 'Expense Updated successfully!';
                unset($_SESSION['form_data']);
                unset($_SESSION['errors']);
                $this->redirect('/expenses/view');
        });
    }

    public function deleteCategory($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->expenseModel->getById($id["id"]);
            $this->expenseModel->delete($id["id"]);

            // Log the action
            $this->auditLog->log(
                'expenses',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null,
            );

            $_SESSION['success_message'] = 'Expense deleted successfully!';
            $this->redirect('/expenses/view');
        });
    }
}
