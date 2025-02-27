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
                            <a href="<?= BASE_URL ?>/attendance/view?week_start=<?= date('Y-m-d', strtotime($currentWeekStart . ' -7 days')) ?>" class="btn btn-primary btn-default back-one-week btn_refresh"><i class="ri-arrow-left-s-line"></i></a>
                            <a href="<?= BASE_URL ?>/attendance/view" class="btn btn-default go-to-today btn_refresh">Today</a>
                            <button class="btn btn-default btn_refresh" type="button" id="week-range"></button>
                            <a href="<?= BASE_URL ?>/attendance/view?week_start=<?= date('Y-m-d', strtotime($currentWeekStart . ' +7 days')) ?>" class="btn btn-primary btn-default forward-one-week btn_refresh"><i class="ri-arrow-right-s-line"></i></a>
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
                                            $attendances = $attendanceRecords[$employee['id']][$date] ?? [];
                                            ?>
                                            <td class="mark-attendance-btn" data-employee-id="<?= $employee['id'] ?>" data-date="<?= $date ?>" style="cursor:pointer">
                                                <?php if ($attendances): ?>
                                                    <div class="small">
                                                        <?php foreach ($attendances as $attendance): ?>
                                                            <div>In: <?= date('h:i A', strtotime($attendance['check_in'])) ?></div>
                                                            <div>Out: <?= date('h:i A', strtotime($attendance['check_out'])) ?></div>
                                                            <?php if (allows("hr_attendance_mark")) { ?>
                                                                <button class="badge bg-success mr-2" data-toggle="modal" data-target="#editAttendanceModal" data-id="<?= $attendance['id'] ?>" data-employee_id="<?= $attendance['employee_id'] ?>" data-date="<?= $attendance['date'] ?>" data-check_in="<?= $attendance['check_in'] ?>" data-check_out="<?= $attendance['check_out'] ?>"><i class="ri-pencil-line mr-0"></i></button>
                                                            <?php }
                                                            if (allows("hr_attendance_delete")) { ?>
                                                                <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                                    href="<?= BASE_URL ?>/attendance/delete/<?= $attendance['id'] ?>"
                                                                    onclick="return confirm('Are you sure you want to delete this attendance record?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                            <?php } ?>
                                                        <?php endforeach; ?>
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
                            <input type="time" class="form-control-sm form-control" id="clockIn" name="check_in" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Check Out</label>
                            <input type="time" class="form-control-sm form-control" id="clockOut" name="check_out" required>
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
        const BASE_URL = `<?=BASE_URL?>`;
        let previousCheckOutTime = null;

        function parseTime(timeStr) {
            const [timePart, modifier] = timeStr.split(' ');
            let [hours, minutes] = timePart.split(':').map(num => parseInt(num, 10));
            if (modifier === 'PM' && hours !== 12) {
                hours += 12;
            } else if (modifier === 'AM' && hours === 12) {
                hours = 0;
            }
            return hours * 60 + minutes;
        }

        function formatTime(totalMinutes) {
            const hours = Math.floor(totalMinutes / 60);
            const minutes = totalMinutes % 60;
            return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
        }

        clockInInput.addEventListener("change", function() {
            if (clockInInput.value) {
                clockOutInput.min = clockInInput.value;
                if (previousCheckOutTime && clockInInput.value < previousCheckOutTime) {
                    alert("Next check-in time should be after the previous check-out time.");
                    clockInInput.value = previousCheckOutTime;
                    clockOutInput.min = previousCheckOutTime;
                }
            }
        });

        clockOutInput.addEventListener("change", function() {
            if (clockOutInput.value) {
                previousCheckOutTime = clockOutInput.value;
            }
        });

        document.querySelectorAll('.mark-attendance-btn').forEach(button => {
            button.addEventListener('click', function() {
                const employeeId = this.getAttribute('data-employee-id');
                const date = this.getAttribute('data-date');
                const modal = new bootstrap.Modal(document.getElementById('attendanceModal'));
                document.getElementById('employeeId').value = employeeId;
                document.getElementById('attendanceDate').value = date;

                // Reset previous check out time
                previousCheckOutTime = null;

                // Get existing check-out times
                const outEntries = this.querySelectorAll('.small div:nth-child(2)');
                const outTimes = Array.from(outEntries).map(div => {
                    const timeStr = div.textContent.replace('Out:', '').trim();
                    return parseTime(timeStr);
                });

                if (outTimes.length > 0) {
                    const latestOutTime = Math.max(...outTimes);
                    previousCheckOutTime = formatTime(latestOutTime);
                    clockInInput.min = previousCheckOutTime;
                    clockInInput.value = previousCheckOutTime;
                } else {
                    clockInInput.min = '';
                    clockInInput.value = '';
                }

                clockOutInput.min = clockInInput.value;
                clockOutInput.value = '';
                modal.show();
            });
        });

        const weekRange = document.getElementById("week-range");
        let currentWeekStart = new Date("<?= $currentWeekStart ?>");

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
            
            const headers = document.querySelectorAll('thead th');
            for (let i = 1; i <= 7; i++) {
                headers[i].textContent = days[i - 1];
            }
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

        updateWeekRange();
        updateTableDates();
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php' ?>