<?php
require_once __DIR__ . '/../layouts/header.php';

?>
<?php title("Attendance"); ?>
<style>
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
<!-- main -->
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
                            <button data-toggle="modal" data-target="#markAttendanceModal" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Mark Attendance</button>
                            <?php if (!empty($attendanceRecords)) { ?>
                                <button id="print-ladger" class="btn btn-secondary btn-sm"><i class="ri-printer-line"></i>Print</button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($attendanceRecords)): ?>
                            <table class="table table-striped table-sm table-hover">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Employee</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                        <th class="hideOnPrint">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">
                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT;
                                    foreach ($attendanceRecords as $record):
                                        $sr += 1;
                                        $employee = array_filter($employees, function($emp) use ($record) {
                                            return $emp['id'] == $record['employee_id'];
                                        });
                                        $employeeName = !empty($employee) ? array_values($employee)[0]['name'] : '-';
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $employeeName ?></td>
                                            <td><?= date('d-m-Y', strtotime($record["date"])) ?></td>
                                            <td><?= ucfirst($record["status"]) ?></td>
                                            <td><?= $record["check_in"] ?></td>
                                            <td><?= $record["check_out"] ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                    <?php if (allows("attendance_edit")) { ?>
                                                        <button class="badge bg-success mr-2" data-toggle="modal" data-target="#editAttendanceModal" data-id="<?= $record['id'] ?>" data-employee_id="<?= $record['employee_id'] ?>" data-date="<?= date("Y-m-d",strtotime($record['date'])) ?>" data-status="<?= $record['status'] ?>" data-check_in="<?= $record['check_in'] ?>" data-check_out="<?= $record['check_out'] ?>"><i class="ri-pencil-line mr-0"></i></button>
                                                    <?php }
                                                    if (allows("attendance_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/attendance/delete/<?= $record['id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this record?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php if ($totalPages > 1): ?>
                                <nav aria-label="Page navigation">
                                    <ul class="pagination" style=" justify-self: end;">
                                        <?php if ($currentPage > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage - 1 ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <li class="page-item <?= $currentPage == 1 ? 'active' : '' ?>"><a class="page-link" href="?page=1">1</a></li>
                                        <?php if ($currentPage > 3): ?>
                                            <li class="page-item"><span class="page-link">...</span></li>
                                        <?php endif; ?>

                                        <?php for ($i = max(2, $currentPage - 1); $i <= min($totalPages - 1, $currentPage + 1); $i++): ?>
                                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>
                                        <?php if ($currentPage < $totalPages - 2): ?>
                                            <li class="page-item"><span class="page-link">...</span></li>
                                        <?php endif; ?>
                                        <li class="page-item <?= $currentPage == $totalPages ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $totalPages ?>"><?= $totalPages ?></a></li>

                                        <?php if ($currentPage < $totalPages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage + 1 ?>" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        <?php else: ?>
                            <h5 class="text-center">No Attendance records found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Mark Attendance Modal -->
<div class="modal fade" id="markAttendanceModal" tabindex="-1" role="dialog" aria-labelledby="markAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="markAttendanceModalLabel">Mark Attendance</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="markAttendanceForm" action="<?= BASE_URL ?>/attendance/mark" method="post" data-toggle="validator">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Employee *</label>
                            <select name="employee_id" id="markEmployeeId" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <?php foreach($employees as $employee): ?>
                                    <option value="<?= $employee["id"] ?>"><?= $employee["name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Date *</label>
                            <input type="date" name="date" class="form-control-sm form-control currentDate" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Status *</label>
                            <select name="status" class="form-control-sm form-control" required>
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="leave">Leave</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Check In</label>
                            <input type="time" name="check_in" class="form-control-sm form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Check Out</label>
                            <input type="time" name="check_out" class="form-control-sm form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Mark Attendance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Attendance Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" role="dialog" aria-labelledby="editAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAttendanceModalLabel">Edit Attendance</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editAttendanceForm" method="post" data-toggle="validator">
                    <input type="hidden" name="id" id="editAttendanceId">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Employee *</label>
                            <select name="employee_id" id="editEmployeeId" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <?php foreach($employees as $employee): ?>
                                    <option value="<?= $employee["id"] ?>"><?= $employee["name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Date *</label>
                            <input type="date" name="date" id="editDate" class="form-control-sm form-control currentDate" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Status *</label>
                            <select name="status" id="editStatus" class="form-control-sm form-control" required>
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="leave">Leave</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Check In</label>
                            <input type="time" name="check_in" id="editCheckIn" class="form-control-sm form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Check Out</label>
                            <input type="time" name="check_out" id="editCheckOut" class="form-control-sm form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Update Attendance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const printBtn = document.getElementById("print-ladger");
        if (printBtn != null) {
            printBtn.addEventListener("click", function() {
                const now = new Date();
                const formattedDateTime = now.toLocaleString();
                window.print();
            });
        }

        $('#editAttendanceModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const id = button.data('id');
            const employee_id = button.data('employee_id');
            const date = button.data('date');
            const status = button.data('status');
            const check_in = button.data('check_in');
            const check_out = button.data('check_out');

            const modal = $(this);
            modal.find('#editAttendanceId').val(id);
            modal.find('#editEmployeeId').val(employee_id);
            modal.find('#editDate').val(date);
            modal.find('#editStatus').val(status);
            modal.find('#editCheckIn').val(check_in);
            modal.find('#editCheckOut').val(check_out);

            // Update the form action dynamically
            modal.find('#editAttendanceForm').attr('action', '<?= BASE_URL ?>/attendance/update/' + id);
        });
    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>