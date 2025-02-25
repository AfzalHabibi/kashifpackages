<?php

class LeaveController extends BaseController
{
    private $leaveModel;
    private $employeeModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->leaveModel = $this->model('Leave');
        $this->employeeModel = $this->model('Employee');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            $leaves = $this->leaveModel->getPaginated($limit, $offset);
            $totalLeaves = $this->leaveModel->getTotalCount();
            $totalPages = ceil($totalLeaves / $limit);
            $employees = $this->employeeModel->getAll();
            $this->view('leaves/index', [
                'leaves' => $leaves,
                'totalPages' => $totalPages,
                'currentPage' => $page,
                'employees' => $employees,
            ]);
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            $rules = [
                'employee_id' => [
                    'required' => true,
                    'message' => 'Employee ID is required.',
                ],
                'leave_reason' => [
                    'required' => true,
                    'message' => 'Leave Reason is required.',
                ],
                'start_date' => [
                    'required' => true,
                    'message' => 'Start Date is required.',
                ],
                'end_date' => [
                    'required' => true,
                    'message' => 'End Date is required.',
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
                'leave_reason' => $_POST['leave_reason'],
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
                'status' => $_POST['status'],
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->leaveModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'leaves',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = 'Leave created successfully!';
            $this->redirect('/leaves/view');
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            $rules = [
                'employee_id' => [
                    'required' => true,
                    'message' => 'Employee ID is required.',
                ],
                'leave_reason' => [
                    'required' => true,
                    'message' => 'Leave Reason is required.',
                ],
                'start_date' => [
                    'required' => true,
                    'message' => 'Start Date is required.',
                ],
                'end_date' => [
                    'required' => true,
                    'message' => 'End Date is required.',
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
                'leave_reason' => $_POST['leave_reason'],
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
                'status' => $_POST['status'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $prevData = $this->leaveModel->getById($id["id"]);
            $this->leaveModel->update($id["id"], $data);

            // Log the action
            $this->auditLogModel->log(
                'leaves',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $prevData,
                $data
            );

            $_SESSION['success_message'] = 'Leave updated successfully!';
            $this->redirect('/leaves/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->leaveModel->getById($id["id"]);
            $this->leaveModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'leaves',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null
            );

            $_SESSION['success_message'] = 'Leave deleted successfully!';
            $this->redirect('/leaves/view');
        });
    }

    public function getEmployees()
    {
        return $this->employeeModel->getAll();
    }
}
