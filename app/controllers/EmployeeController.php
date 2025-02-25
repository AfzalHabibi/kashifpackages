<?php

class EmployeeController extends BaseController
{
    private $employeeModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->employeeModel = $this->model('Employee');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            $employees = $this->employeeModel->getPaginated($limit, $offset);
            $totalEmployees = $this->employeeModel->getTotalCount();
            $totalPages = ceil($totalEmployees / $limit);
            $this->view('employees/index', [
                'employees' => $employees,
                'totalPages' => $totalPages,
                'currentPage' => $page,
            ]);
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            $rules = [
                'name' => [
                    'required' => true,
                    'message' => 'Employee Name is required.',
                ],
                'email' => [
                    'required' => true,
                    'message' => 'Email is required.',
                ],
                'phone' => [
                    'required' => true,
                    'message' => 'Phone is required.',
                ],
                'salary' => [
                    'required' => true,
                    'message' => 'Salary is required.',
                ],
                'hire_date' => [
                    'required' => true,
                    'message' => 'Hire Date is required.',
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
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'salary' => $_POST['salary'],
                'hire_date' => $_POST['hire_date'],
                'status' => $_POST['status'],
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->employeeModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'employees',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = 'Employee created successfully!';
            $this->redirect('/employees/view');
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            $rules = [
                'name' => [
                    'required' => true,
                    'message' => 'Employee Name is required.',
                ],
                'email' => [
                    'required' => true,
                    'message' => 'Email is required.',
                ],
                'phone' => [
                    'required' => true,
                    'message' => 'Phone is required.',
                ],
                'salary' => [
                    'required' => true,
                    'message' => 'Salary is required.',
                ],
                'hire_date' => [
                    'required' => true,
                    'message' => 'Hire Date is required.',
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
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'salary' => $_POST['salary'],
                'hire_date' => $_POST['hire_date'],
                'status' => $_POST['status'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $prevData = $this->employeeModel->getById($id["id"]);
            $this->employeeModel->update($id["id"], $data);

            // Log the action
            $this->auditLogModel->log(
                'employees',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $prevData,
                $data
            );

            $_SESSION['success_message'] = 'Employee updated successfully!';
            $this->redirect('/employees/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->employeeModel->getById($id["id"]);
            $this->employeeModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'employees',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null
            );

            $_SESSION['success_message'] = 'Employee deleted successfully!';
            $this->redirect('/employees/view');
        });
    }
}
