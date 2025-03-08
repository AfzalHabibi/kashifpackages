<?php

class PayrollController extends BaseController
{
    private $payrollModel;
    private $employeeModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->payrollModel = $this->model('Payroll');
        $this->employeeModel = $this->model('Employee');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;
            
            $payrolls = $this->payrollModel->getPaginated($limit, $offset);
            $totalPayrolls = $this->payrollModel->getTotalCount();
            $totalPages = ceil($totalPayrolls / $limit);
            $employees = $this->employeeModel->getAll();
            $this->view('payrolls/index', [
                'payrolls' => $payrolls,
                'totalPages' => $totalPages,
                'currentPage' => $page,
                'employees' => $employees
            ]);
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            $rules = [
                'employee_id' => [
                    'required' => true,
                    'message' => 'Employee is required.',
                ],
                'month' => [
                    'required' => true,
                    'message' => 'Month is required.',
                ],
                'year' => [
                    'required' => true,
                    'message' => 'Year is required.',
                ],
                'basic_salary' => [
                    'required' => true,
                    'message' => 'Basic Salary is required.',
                ],
                'net_salary' => [
                    'required' => true,
                    'message' => 'Net Salary is required.',
                ],
                'payment_date' => [
                    'required' => true,
                    'message' => 'Payment Date is required.',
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
                'employee_id' => $_POST['employee_id'],
                'month' => $_POST['month'],
                'year' => $_POST['year'],
                'basic_salary' => $_POST['basic_salary'],
                'bonus' => $_POST['bonus'],
                'deductions' => $_POST['deductions'],
                'net_salary' => $_POST['net_salary'],
                'payment_date' => $_POST['payment_date'],
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->payrollModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'payroll',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = 'Payroll created successfully!';
            $this->redirect('/payroll/view');
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            $rules = [
                'employee_id' => [
                    'required' => true,
                    'message' => 'Employee is required.',
                ],
                'month' => [
                    'required' => true,
                    'message' => 'Month is required.',
                ],
                'year' => [
                    'required' => true,
                    'message' => 'Year is required.',
                ],
                'basic_salary' => [
                    'required' => true,
                    'message' => 'Basic Salary is required.',
                ],
                'net_salary' => [
                    'required' => true,
                    'message' => 'Net Salary is required.',
                ],
                'payment_date' => [
                    'required' => true,
                    'message' => 'Payment Date is required.',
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
                'employee_id' => $_POST['employee_id'],
                'month' => $_POST['month'],
                'year' => $_POST['year'],
                'basic_salary' => $_POST['basic_salary'],
                'bonus' => $_POST['bonus'],
                'deductions' => $_POST['deductions'],
                'net_salary' => $_POST['net_salary'],
                'payment_date' => $_POST['payment_date'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $prevData = $this->payrollModel->getById($id["id"]);
            $this->payrollModel->update($id["id"], $data);

            // Log the action
            $this->auditLogModel->log(
                'payroll',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $prevData,
                $data
            );

            $_SESSION['success_message'] = 'Payroll updated successfully!';
            $this->redirect('/payroll/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->payrollModel->getById($id["id"]);
            $this->payrollModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'payroll',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null
            );

            $_SESSION['success_message'] = 'Payroll deleted successfully!';
            $this->redirect('/payroll/view');
        });
    }
}
