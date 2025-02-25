<?php
require_once __DIR__ . '/../layouts/header.php';

// Define the current week start date dynamically
$currentWeekStart = isset($currentWeekStart) ? $currentWeekStart : date('Y-m-d', strtotime('monday this week'));
?>

<style>
    .attendance-table {
        overflow-x: auto;
    }

    .attendance-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    @media print {
        body * {
            visibility: hidden !important;
        }

        .table-responsive,
        .table-responsive table,
        .table-responsive thead,
        .table-responsive tbody,
        .table-responsive tr,
        .table-responsive td,
        .table-responsive th {
            visibility: visible !important;
        }

        .showOnPrint {
            visibility: visible !important;
        }

        .table-responsive {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }

        .list-action,
        .add-list,
        .btn,
        .pagination,
        .dataTables_filter,
        #print-ladger,
        .dataTables_length,
        .dataTables_info,
        .dataTables_paginate,
        .hideOnPrint {
            display: none !important;
        }
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left">Attendance List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <button class="btn btn-primary btn-default back-one-week btn_refresh"><i class="ri-arrow-left-s-line"></i>
                            </button>
                            <button class="btn btn-default go-to-today btn_refresh">Today</button>
                            <button class="btn btn-default btn_refresh" type="button" id="week-range"></button>
                            <button class="btn btn-primary btn-default forward-one-week btn_refresh"><i class="ri-arrow-right-s-line"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <table class="table table-striped table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Staff</th>
                                    <script>
                                        const currentWeekStart = new Date("<?= $currentWeekStart ?>");
                                        const days = [];
                                        for (let i = 0; i < 7; i++) {
                                            const day = new Date(currentWeekStart);
                                            day.setDate(day.getDate() + i);
                                            days.push(day.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric', month: 'short' }));
                                        }
                                        for (let i = 0; i < 7; i++) {
                                            document.write(`<th>${days[i]}</th>`);
                                        }
                                    </script>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employees as $employee): ?>
                                    <tr>
                                        <td><?= $employee['name'] ?></td>
                                        <?php for ($i = 0; $i < 7; $i++): ?>
                                            <?php
                                            $date = date('Y-m-d', strtotime($currentWeekStart . " +$i days"));
                                            $attendance = $attendanceRecords[$employee['id']][$date] ?? null;
                                            ?>
                                            <td>
                                                <?php if ($attendance): ?>
                                                    <?php foreach ($attendance as $entry): ?>
                                                        <div class="attendance-entry" data-employee-id="<?= $employee['id'] ?>" data-date="<?= $date ?>">
                                                            <?= $entry['check_in'] ?> - <?= $entry['check_out'] ?>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                                <button class="btn btn-sm btn-light mark-attendance-btn" data-employee-id="<?= $employee['id'] ?>" data-date="<?= $date ?>">Mark</button>
                                            </td>
                                        <?php endfor; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Modal -->
<div class="modal fade" id="attendanceModal" tabindex="-1" role="dialog" aria-labelledby="attendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="attendanceModalLabel">Mark Attendance</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="attendanceForm" action="<?= BASE_URL ?>/attendance/mark" method="post" data-toggle="validator">
                    <input type="hidden" id="employeeId" name="employee_id">
                    <input type="hidden" id="attendanceDate" name="date">
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label>Status *</label>
                            <select class="form-control-sm form-control" id="status" name="status" required>
                                <option value="">Select one of them </option>
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="leave">Leave</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Check In</label>
                            <input type="time" class="form-control-sm form-control" id="clockIn" name="check_in" disabled>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Check Out</label>
                            <input type="time" class="form-control-sm form-control" id="clockOut" name="check_out" disabled>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const statusInput = document.getElementById("status");
        const clockInInput = document.getElementById("clockIn");
        const clockOutInput = document.getElementById("clockOut");

        statusInput.addEventListener("change", function() {
            if (statusInput.value === "present") {
                clockInInput.disabled = false;
                clockInInput.required = true;
                clockOutInput.disabled = false;
                clockOutInput.required = true;
            } else {
                clockInInput.disabled = true;
                clockInInput.required = false;
                clockInInput.value = "";
                clockOutInput.disabled = true;
                clockOutInput.required = false;
                clockOutInput.value = "";
            }
        });

        clockInInput.addEventListener("change", function() {
            if (clockInInput.value) {
                clockOutInput.min = clockInInput.value;
            }
        });

        document.querySelectorAll('.mark-attendance-btn, .attendance-entry').forEach(button => {
            button.addEventListener('click', function() {
                const employeeId = this.getAttribute('data-employee-id');
                const date = this.getAttribute('data-date');

                const modal = new bootstrap.Modal(document.getElementById('attendanceModal'));
                document.getElementById('employeeId').value = employeeId;
                document.getElementById('attendanceDate').value = date;
                modal.show();
            });
        });

        // Handle week navigation
        const weekRange = document.getElementById("week-range");
        let currentWeekStart = new Date("<?= $currentWeekStart ?>");

        function updateWeekRange() {
            const weekEnd = new Date(currentWeekStart);
            weekEnd.setDate(weekEnd.getDate() + 6);
            weekRange.textContent = `${currentWeekStart.toLocaleDateString()} - ${weekEnd.toLocaleDateString()}`;
        }

        document.querySelector(".back-one-week").addEventListener("click", function() {
            currentWeekStart.setDate(currentWeekStart.getDate() - 7);
            updateWeekRange();
            updateTableDates();
        });

        document.querySelector(".forward-one-week").addEventListener("click", function() {
            currentWeekStart.setDate(currentWeekStart.getDate() + 7);
            updateWeekRange();
            updateTableDates();
        });

        document.querySelector(".go-to-today").addEventListener("click", function() {
            currentWeekStart = new Date();
            currentWeekStart.setDate(currentWeekStart.getDate() - currentWeekStart.getDay() + 1);
            updateWeekRange();
            updateTableDates();
        });

        function updateTableDates() {
            const days = [];
            const current = new Date(currentWeekStart);
            for (let i = 0; i < 7; i++) {
                days.push(current.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }));
                current.setDate(current.getDate() + 1);
            }

            const headers = document.querySelectorAll('thead th');
            for (let i = 1; i <= 7; i++) {
                headers[i].textContent = days[i - 1].substring(0, days[i - 1].lastIndexOf(",")); // Display without year
            }

            document.querySelectorAll('tbody tr').forEach(row => {
                const buttons = row.querySelectorAll('td button, .attendance-entry');
                for (let i = 0; i < 7; i++) {
                    if (buttons[i]) {
                        buttons[i].setAttribute('data-date', days[i]); // Store full date with year
                    }
                }
            });
        }

        updateWeekRange();
        updateTableDates();
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php' ?>