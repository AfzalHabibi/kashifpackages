<?php

class ExpenseController extends BaseController
{
    private $expenseModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->expenseModel = $this->model('Expense');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            $expenses = $this->expenseModel->getPaginated($limit, $offset);
            $totalExpenses = $this->expenseModel->getTotalCount();
            $exCategories = $this->expenseModel->getAllExCategory();
            $totalPages = ceil($totalExpenses / $limit);
            $this->view('expenses/index', [
                'expenses' => $expenses,
                'totalPages' => $totalPages,
                'currentPage' => $page,
                'exCategories' => $exCategories
            ]);
        });
    }

    public function create()
    {
        $this->tryCatch(function () {
            $exCategories = $this->expenseModel->getAllExCategory();
            $this->view('expenses/create', ["exCategories" => $exCategories]);
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            $rules = [
                'expense_category_id' => [
                    'required' => true,
                    'message' => 'Expense Category is required.',
                ],
                'expense_amount' => [
                    'required' => true,
                    'message' => 'Expense Amount is required.',
                ],
                'expense_date' => [
                    'required' => true,
                    'message' => 'Expense Date is required.',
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
                'expense_category_id' => $_POST['expense_category_id'],
                'expense_amount' => $_POST['expense_amount'],
                'expense_date' => $_POST['expense_date'],
                'description' => $_POST['description'],
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->expenseModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'expenses',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = 'Expense created successfully!';
            $this->redirect('/expenses/view');
        });
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $expense_category_name = $this->expenseModel->getById($id["id"]);
            $exCategories = $this->expenseModel->getAllExCategory();
            $this->view('expenses/edit', ['expense_category_name' => $expense_category_name, 'exCategories' => $exCategories]);
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            $rules = [
                'expense_category_id' => [
                    'required' => true,
                    'message' => 'Expense Category is required.',
                ],
                'expense_amount' => [
                    'required' => true,
                    'message' => 'Expense Amount is required.',
                ],
                'expense_date' => [
                    'required' => true,
                    'message' => 'Expense Date is required.',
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
                'expense_category_id' => $_POST['expense_category_id'],
                'expense_amount' => $_POST['expense_amount'],
                'expense_date' => $_POST['expense_date'],
                'description' => $_POST['description'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $prevData = $this->expenseModel->getById($id["id"]);
            $this->expenseModel->update($id["id"], $data);

            // Log the action
            $this->auditLogModel->log(
                'expenses',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $prevData,
                $data
            );

            $_SESSION['success_message'] = 'Expense updated successfully!';
            $this->redirect('/expenses/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->expenseModel->getById($id["id"]);
            $this->expenseModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'expenses',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null
            );

            $_SESSION['success_message'] = 'Expense deleted successfully!';
            $this->redirect('/expenses/view');
        });
    }

    public function indexCategory()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            $exCategories = $this->expenseModel->getPaginatedExCategory($limit, $offset);
            $totalExCategories = $this->expenseModel->getTotalExCategoryCount();
            $totalPages = ceil($totalExCategories / $limit);
            $this->view('expenses/indexCategory', [
                'exCategories' => $exCategories,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        });
    }

    public function createCategory()
    {
        $this->tryCatch(function () {
            $exCategories = $this->expenseModel->getAllExCategory();
            $this->view('expenses/createCategory', ["exCategories" => $exCategories]);
        });
    }

    public function storeCategory()
    {
        $this->tryCatch(function () {
            $rules = [
                'expense_category_name' => [
                    'required' => true,
                    'message' => 'Expense Category Name is required.',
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
                'expense_category_name' => $_POST['expense_category_name'],
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->expenseModel->createExCategory($data);

            // Log the action
            $this->auditLogModel->log(
                'expense_categories',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = 'Expense Category created successfully!';
            $this->redirect('/expensesCategory/view');
        });
    }

    public function editCategory($id)
    {
        $this->tryCatch(function () use ($id) {
            $exCategory = $this->expenseModel->getExCategoryById($id["id"]);
            $this->view('expenses/editCategory', ['exCategory' => $exCategory]);
        });
    }

    public function updateCategory($id)
    {
        $this->tryCatch(function () use ($id) {
            $rules = [
                'expense_category_name' => [
                    'required' => true,
                    'message' => 'Expense Category Name is required.',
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
                'expense_category_name' => $_POST['expense_category_name'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $prevData = $this->expenseModel->getExCategoryById($id["id"]);
            $this->expenseModel->updateExCategory($id["id"], $data);

            // Log the action
            $this->auditLogModel->log(
                'expense_categories',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $prevData,
                $data
            );

            $_SESSION['success_message'] = 'Expense Category updated successfully!';
            $this->redirect('/expensesCategory/view');
        });
    }

    public function deleteCategory($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->expenseModel->getExCategoryById($id["id"]);
            $this->expenseModel->deleteExCategory($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'expense_categories',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null
            );

            $_SESSION['success_message'] = 'Expense Category deleted successfully!';
            $this->redirect('/expensesCategory/view');
        });
    }
}
