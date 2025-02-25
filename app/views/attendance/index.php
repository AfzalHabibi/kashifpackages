<?php
require_once __DIR__ . '/../layouts/header.php';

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
    table {
        width: 100%;
        border: 1px solid #DCDFE8 !important;
        border-collapse: collapse !important;
    }
    th, td {
        border: 1px solid #DCDFE8 !important;
    }
    .mark-attendance-btn {
        padding: 8px !important;
        text-align: center;
        min-width: 100px;
    }
    .mark-attendance-btn .small {
        font-size: 0.8rem;
        line-height: 1.2;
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
                        <table class="table table-striped table-sm table-hover" style="border-radius: 0;">
                            <thead>
                                <tr>
                                    <th class="p-2">Staff</th>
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
                                            $attendance = $attendanceRecords[$employee['id']][$date][0] ?? null;
                                            ?>
                                            <td class="mark-attendance-btn" data-employee-id="<?= $employee['id'] ?>" data-date="<?= $date ?>" style="cursor:pointer">
                                                <?php if ($attendance): ?>
                                                    <div class="small">
                                                        <div>In: <?= date('h:i A', strtotime($attendance['check_in'])) ?></div>
                                                        <div>Out: <?= date('h:i A', strtotime($attendance['check_out'])) ?></div>
                                                    </div>
                                                <?php endif; ?>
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
                        <div class="form-group col-md-6">
                            <label>Check In</label>
                            <input type="time" class="form-control-sm form-control" id="clockIn" name="check_in">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Check Out</label>
                            <input type="time" class="form-control-sm form-control" id="clockOut" name="check_out">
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
        const clockInInput = document.getElementById("clockIn");
        const clockOutInput = document.getElementById("clockOut");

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

        const weekRange = document.getElementById("week-range");
        let currentWeekStart = new Date("<?= $currentWeekStart ?>");

        function loadAttendanceData(weekStart) {
            // Show loading indicator if needed
            const formattedDate = weekStart.toISOString().split('T')[0];
            fetch(`${BASE_URL}/attendance/index?ajax=1&week_start=${formattedDate}`)
                .then(response => response.json())
                .then(data => {
                    updateAttendanceGrid(data.attendanceRecords);
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Handle error - show message to user if needed
                });
        }

        function updateAttendanceGrid(attendanceRecords) {
            document.querySelectorAll('tbody tr').forEach(row => {
                const employeeId = row.querySelector('.mark-attendance-btn').dataset.employeeId;
                row.querySelectorAll('.mark-attendance-btn').forEach((cell, index) => {
                    const date = new Date(currentWeekStart);
                    date.setDate(date.getDate() + index);
                    const dateStr = date.toISOString().split('T')[0];
                    
                    // Update the cell's date attribute
                    cell.setAttribute('data-date', dateStr);
                    
                    const attendance = attendanceRecords[employeeId]?.[dateStr]?.[0];
                    cell.innerHTML = attendance ? `
                        <div class="small">
                            <div>In: ${formatTime(attendance.check_in)}</div>
                            <div>Out: ${formatTime(attendance.check_out)}</div>
                        </div>
                    ` : '';
                });
            });
        }

        function formatTime(timeStr) {
            if (!timeStr) return '';
            return new Date('2000-01-01T' + timeStr).toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }

        document.querySelector(".back-one-week").addEventListener("click", function() {
            currentWeekStart.setDate(currentWeekStart.getDate() - 7);
            updateWeekRange();
            updateTableDates();
            loadAttendanceData(currentWeekStart);
        });

        document.querySelector(".forward-one-week").addEventListener("click", function() {
            currentWeekStart.setDate(currentWeekStart.getDate() + 7);
            updateWeekRange();
            updateTableDates();
            loadAttendanceData(currentWeekStart);
        });

        document.querySelector(".go-to-today").addEventListener("click", function() {
            currentWeekStart = new Date();
            currentWeekStart.setDate(currentWeekStart.getDate() - currentWeekStart.getDay() + 1);
            updateWeekRange();
            updateTableDates();
            loadAttendanceData(currentWeekStart);
        });

        function updateWeekRange() {
            const weekEnd = new Date(currentWeekStart);
            weekEnd.setDate(weekEnd.getDate() + 6);
            weekRange.textContent = `${currentWeekStart.toLocaleDateString()} - ${weekEnd.toLocaleDateString()}`;
        }

        function updateTableDates() {
            const days = [];
            const current = new Date(currentWeekStart);
            for (let i = 0; i < 7; i++) {
                const date = new Date(current);
                date.setDate(date.getDate() + i);
                days.push(date.toLocaleDateString('en-US', { weekday: 'short', day: 'numeric', month: 'short' }));
            }
            
            // Update header dates
            const headers = document.querySelectorAll('thead th');
            for (let i = 1; i <= 7; i++) {
                headers[i].textContent = days[i - 1];
            }
            
            // Load new attendance data
            loadAttendanceData(currentWeekStart);
        }

        updateWeekRange();
        updateTableDates();
        loadAttendanceData(currentWeekStart);
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php' ?>