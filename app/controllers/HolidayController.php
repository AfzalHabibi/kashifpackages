<?php

class HolidayController extends BaseController
{
    private $holidayModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->holidayModel = $this->model('Holiday');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            $holidays = $this->holidayModel->getPaginated($limit, $offset);
            $totalHolidays = $this->holidayModel->getTotalCount();
            $totalPages = ceil($totalHolidays / $limit);
            $this->view('holidays/index', [
                'holidays' => $holidays,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            $rules = [
                'start_date' => [
                    'required' => true,
                    'message' => 'Start Date is required.',
                ],
                'end_date' => [
                    'required' => true,
                    'message' => 'End Date is required.',
                ],
                'title' => [
                    'required' => true,
                    'message' => 'Title is required.',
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
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->holidayModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'holidays',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = 'Holiday created successfully!';
            $this->redirect('/holidays/view');
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            $rules = [
                'start_date' => [
                    'required' => true,
                    'message' => 'Start Date is required.',
                ],
                'end_date' => [
                    'required' => true,
                    'message' => 'End Date is required.',
                ],
                'title' => [
                    'required' => true,
                    'message' => 'Title is required.',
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
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $prevData = $this->holidayModel->getById($id["id"]);
            $this->holidayModel->update($id["id"], $data);

            // Log the action
            $this->auditLogModel->log(
                'holidays',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $prevData,
                $data
            );

            $_SESSION['success_message'] = 'Holiday updated successfully!';
            $this->redirect('/holidays/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->holidayModel->getById($id["id"]);
            $this->holidayModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'holidays',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null
            );

            $_SESSION['success_message'] = 'Holiday deleted successfully!';
            $this->redirect('/holidays/view');
        });
    }
}
