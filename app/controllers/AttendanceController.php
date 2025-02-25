<?php

class AttendanceController extends BaseController
{
    private $attendanceModel;
    private $employeeModel;
    private $auditLogModel;
    public function __construct()
    {
        $this->attendanceModel = $this->model('Attendance');
        $this->employeeModel = $this->model('Employee');
        $this->auditLogModel = $this->model('AuditLog');
    }
    public function index()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT;
            $offset = ($page - 1) * $limit;
            $attendanceRecords = $this->attendanceModel->getPaginated($limit, $offset);
            $totalRecords = $this->attendanceModel->getTotalCount();
            $totalPages = ceil($totalRecords / $limit);
            $employees = $this->employeeModel->getAll();

            // Fetch attendance records for the current week dynamically
            $currentWeekStart = new DateTime(date('Y-m-d', strtotime('monday this week')));
            $currentWeekEnd = clone $currentWeekStart;
            $currentWeekEnd->modify('+6 days');
            $weekAttendanceRecords = $this->attendanceModel->getAttendanceForWeek($currentWeekStart->format('Y-m-d'), $currentWeekEnd->format('Y-m-d'));

            // print_r($weekAttendanceRecords);
            // die();
            $this->view('attendance/index', [
                'attendanceRecords' => $weekAttendanceRecords,
                'totalPages' => $totalPages,
                'currentPage' => $page,
                'employees' => $employees,
                'currentWeekStart' => $currentWeekStart->format('Y-m-d')
            ]);
        });
    }

    public function mark()
    {
        $this->tryCatch(function () {
            $rules = [
                'employee_id' => [
                    'required' => true,
                    'message' => 'Employee is required.',
                ],
                'date' => [
                    'required' => true,
                    'message' => 'Date is required.',
                ],
                // 'status' => [
                //     'required' => true,
                //     'message' => 'Status is required.',
                // ],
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
                'date' => $_POST['date'],
                // 'status' => $_POST['status'],
                'check_in' => $_POST['check_in'] ?? null,
                'check_out' => $_POST['check_out'] ?? null,
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->attendanceModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'attendance',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = 'Attendance marked successfully!';
            $this->redirect('/attendance/view');
        });
    }

    public function report()
    {
        $this->tryCatch(function () {
            $employeeId = $_GET['employee_id'] ?? null;
            $startDate = $_GET['start_date'] ?? null;
            $endDate = $_GET['end_date'] ?? null;

            $attendanceReport = $this->attendanceModel->getReport($employeeId, $startDate, $endDate);
            $employees = $this->employeeModel->getAll();

            $this->view('attendance/report', [
                'attendanceReport' => $attendanceReport,
                'employees' => $employees,
                'selectedEmployee' => $employeeId,
                'startDate' => $startDate,
                'endDate' => $endDate
            ]);
        });
    }
}
