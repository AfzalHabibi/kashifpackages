<?php

class DepartmentController extends BaseController
{
    private $departmentModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->departmentModel = $this->model('Department');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            $departments = $this->departmentModel->getPaginated($limit, $offset);
            $totalDepartments = $this->departmentModel->getTotalCount();
            $totalPages = ceil($totalDepartments / $limit);
            $this->view('departments/index', [
                'departments' => $departments,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            $rules = [
                'name' => [
                    'required' => true,
                    'message' => 'Department Name is required.',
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
                'description' => $_POST['description'],
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->departmentModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'departments',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = 'Department created successfully!';
            $this->redirect('/departments/view');
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            $rules = [
                'name' => [
                    'required' => true,
                    'message' => 'Department Name is required.',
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
                'description' => $_POST['description'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $prevData = $this->departmentModel->getById($id["id"]);
            $this->departmentModel->update($id["id"], $data);

            // Log the action
            $this->auditLogModel->log(
                'departments',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $prevData,
                $data
            );

            $_SESSION['success_message'] = 'Department updated successfully!';
            $this->redirect('/departments/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->departmentModel->getById($id["id"]);
            $this->departmentModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'departments',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null
            );

            $_SESSION['success_message'] = 'Department deleted successfully!';
            $this->redirect('/departments/view');
        });
    }
}
