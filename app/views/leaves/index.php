<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
$user = new User();
require_once __DIR__ . '/../../models/Employee.php';
$employee = new Employee();

?>
<?php title("Leaves"); ?>
<style>
    @media print {
        body * {
            visibility: hidden !important;
            /* Hide everything by default */
        }

        .table-responsive,
        .table-responsive table,
        .table-responsive thead,
        .table-responsive tbody,
        .table-responsive tr,
        .table-responsive td,
        .table-responsive th {
            visibility: visible !important;
            /* Ensure table elements are visible */
        }

        .showOnPrint {
            visibility: visible !important;
        }

        /* Ensure correct table positioning */
        .table-responsive {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }

        /* Hide unnecessary elements */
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
                        <h5 class="text-left">Leaves List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <button data-toggle="modal" data-target="#addLeaveModal" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Add Leave</button>
                            <?php if (!empty($leaves)) { ?>
                                <button id="print-ladger" class="btn btn-secondary btn-sm"><i class="ri-printer-line"></i>Print</button>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($leaves)): ?>
                            <table class="table table-striped table-sm table-hover">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Employee</th>
                                        <th>Leave Reason</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Status</th>
                                        <th>Created By</th>
                                        <th class="hideOnPrint">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">

                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                                    foreach ($leaves as $leave):
                                        $sr += 1;
                                        $created_by = $user->getById($leave["created_by"])["user_name"];
                                        $employeeName=$employee->getById($leave["employee_id"])["name"];
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $employeeName ?></td>
                                            <td><?= $leave["leave_reason"] ?></td>
                                            <td><?= date('d-m-Y', strtotime($leave["start_date"])) ?></td>
                                            <td><?= date('d-m-Y', strtotime($leave["end_date"])) ?></td>
                                            <td><?= ucfirst($leave["status"]) ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">

                                                    <?php if (allows("hr_leaves_edit")) { ?>
                                                        <button class="badge bg-success mr-2" data-toggle="modal" data-target="#editLeaveModal" data-id="<?= $leave['id'] ?>" data-employee_id="<?= $leave['employee_id'] ?>" data-leave_reason="<?= $leave['leave_reason'] ?>" data-start_date="<?= date("Y-m-d",strtotime($leave['start_date'])) ?>" data-end_date="<?= date("Y-m-d",strtotime($leave['end_date'])) ?>" data-status="<?= $leave['status'] ?>"><i class="ri-pencil-line mr-0"></i></button>
                                                    <?php }
                                                    if (allows("hr_leaves_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/leaves/delete/<?= $leave['id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this leave?')"><i class="ri-delete-bin-line mr-0"></i></a>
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
                            <h5 class="text-center">No Leaves found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Page end  -->
</div>

<!-- Add Leave Modal -->
<div class="modal fade" id="addLeaveModal" tabindex="-1" role="dialog" aria-labelledby="addLeaveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addLeaveModalLabel">Add Leave</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addLeaveForm" action="<?= BASE_URL ?>/leaves/store" method="post" data-toggle="validator">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Employee *</label>
                            <select name="employee_id" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <?php foreach($employees as $employee): ?>
                                    <option value="<?= $employee["id"] ?>"><?= $employee["name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Leave Reason *</label>
                            <input type="text" name="leave_reason" class="form-control-sm form-control" required maxlength="100">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Start Date *</label>
                            <input type="date" name="start_date" class="form-control-sm form-control currentDate" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>End Date *</label>
                            <input type="date" name="end_date" class="form-control-sm form-control currentDate" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Status *</label>
                            <select name="status" class="form-control-sm form-control" required>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Add Leave</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Leave Modal -->
<div class="modal fade" id="editLeaveModal" tabindex="-1" role="dialog" aria-labelledby="editLeaveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editLeaveModalLabel">Edit Leave</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editLeaveForm" method="post" data-toggle="validator">
                    <input type="hidden" name="id" id="editLeaveId">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Employee *</label>
                            <select name="employee_id" id="editLeaveEmployeeId" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <?php foreach($employees as $employee): ?>
                                    <option value="<?= $employee["id"] ?>"><?= $employee["name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Leave Reason *</label>
                            <input type="text" name="leave_reason" id="editLeaveReason" class="form-control-sm form-control" required maxlength="100">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Start Date *</label>
                            <input type="date" name="start_date" id="editLeaveStartDate" class="form-control-sm form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>End Date *</label>
                            <input type="date" name="end_date" id="editLeaveEndDate" class="form-control-sm form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Status *</label>
                            <select name="status" id="editLeaveStatus" class="form-control-sm form-control" required>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Update Leave</button>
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

        $('#editLeaveModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const id = button.data('id');
            const employee_id = button.data('employee_id');
            const leave_reason = button.data('leave_reason');
            const start_date = button.data('start_date');
            const end_date = button.data('end_date');
            const status = button.data('status');

            const modal = $(this);
            modal.find('#editLeaveId').val(id);
            modal.find('#editLeaveEmployeeId').val(employee_id);
            modal.find('#editLeaveReason').val(leave_reason);
            modal.find('#editLeaveStartDate').val(start_date);
            modal.find('#editLeaveEndDate').val(end_date);
            modal.find('#editLeaveStatus').val(status);

            // Update the form action dynamically
            modal.find('#editLeaveForm').attr('action', '<?= BASE_URL ?>/leaves/update/' + id);
        });
    });
</script>   

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>