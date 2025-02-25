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
            $currentWeekStart = isset($_GET['week_start']) 
                ? date('Y-m-d', strtotime($_GET['week_start']))
                : date('Y-m-d', strtotime('monday this week'));
            
            $currentWeekEnd = date('Y-m-d', strtotime($currentWeekStart . ' +6 days'));
            $employees = $this->employeeModel->getAll();
            $weekAttendanceRecords = $this->attendanceModel->getAttendanceForWeek($currentWeekStart, $currentWeekEnd);

            if (isset($_GET['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode([
                    'attendanceRecords' => $weekAttendanceRecords,
                    'weekStart' => $currentWeekStart,
                    'success' => true
                ]);
                exit;
            }

            $this->view('attendance/index', [
                'attendanceRecords' => $weekAttendanceRecords,
                'employees' => $employees,
                'currentWeekStart' => $currentWeekStart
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
