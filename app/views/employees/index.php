<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
$user = new User();

?>
<?php title("Employees"); ?>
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
                        <h5 class="text-left">Employees List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <button data-toggle="modal" data-target="#addEmployeeModal" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Add Employee</button>
                            <?php if (!empty($employees)) { ?>
                                <button id="print-ladger" class="btn btn-secondary btn-sm"><i class="ri-printer-line"></i>Print</button>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($employees)): ?>
                            <table class="table table-striped table-sm table-hover">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Salary</th>
                                        <th>Hire Date</th>
                                        <th>Department</th>
                                        <th>Status</th>
                                        <th>Created By</th>
                                        <th class="hideOnPrint">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">

                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                                    foreach ($employees as $employee):
                                        $sr += 1;
                                        $created_by = $user->getById($employee["created_by"])["user_name"];
                                        $department = array_filter($departments, function($dept) use ($employee) {
                                            return $dept['id'] == $employee['department_id'];
                                        });
                                        $departmentName = !empty($department) ? array_values($department)[0]['name'] : '-';
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $employee["name"] ?></td>
                                            <td><?= $employee["email"] ?></td>
                                            <td><?= $employee["phone"] ?></td>
                                            <td><?= $employee["salary"] ?></td>
                                            <td><?= date('d-m-Y', strtotime($employee["hire_date"])) ?></td>
                                            <td><?= $departmentName ?></td>
                                            <td><?= ucfirst($employee["status"]) ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">

                                                    <?php if (allows("employees_edit")) { ?>
                                                        <button class="badge bg-success mr-2" data-toggle="modal" data-target="#editEmployeeModal" data-id="<?= $employee['id'] ?>" data-name="<?= $employee['name'] ?>" data-email="<?= $employee['email'] ?>" data-phone="<?= $employee['phone'] ?>" data-salary="<?= $employee['salary'] ?>" data-hire_date="<?= date("Y-m-d",strtotime($employee['hire_date'])) ?>" data-department_id="<?= $employee['department_id'] ?>" data-status="<?= $employee['status'] ?>"><i class="ri-pencil-line mr-0"></i></button>
                                                    <?php }
                                                    if (allows("employees_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/employees/delete/<?= $employee['id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this employee?')"><i class="ri-delete-bin-line mr-0"></i></a>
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
                            <h5 class="text-center">No Employees found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Page end  -->
</div>

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEmployeeModalLabel">Add Employee</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addEmployeeForm" action="<?= BASE_URL ?>/employees/store" method="post" data-toggle="validator">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Employee Name *</label>
                            <input type="text" name="name" class="form-control-sm form-control" required maxlength="255">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control-sm form-control" required maxlength="255">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Phone *</label>
                            <input type="text" name="phone" class="form-control-sm form-control" required maxlength="20">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Salary *</label>
                            <input type="number" name="salary" class="form-control-sm form-control" required step="0.01">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Hire Date *</label>
                            <input type="date" name="hire_date" class="form-control-sm form-control currentDate" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Department *</label>
                            <select name="department_id" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <?php foreach($departments as $department): ?>
                                    <option value="<?= $department["id"] ?>"><?= $department["name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Status *</label>
                            <select name="status" class="form-control-sm form-control" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Add Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Employee Modal -->
<div class="modal fade" id="editEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="editEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editEmployeeModalLabel">Edit Employee</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editEmployeeForm" method="post" data-toggle="validator">
                    <input type="hidden" name="id" id="editEmployeeId">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Employee Name *</label>
                            <input type="text" name="name" id="editEmployeeName" class="form-control-sm form-control" required maxlength="255">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Email *</label>
                            <input type="email" name="email" id="editEmployeeEmail" class="form-control-sm form-control" required maxlength="255">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Phone *</label>
                            <input type="text" name="phone" id="editEmployeePhone" class="form-control-sm form-control" required maxlength="20">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Salary *</label>
                            <input type="number" name="salary" id="editEmployeeSalary" class="form-control-sm form-control" required step="0.01">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Hire Date *</label>
                            <input type="date" name="hire_date" id="editEmployeeHireDate" class="form-control-sm form-control currentDate" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Department *</label>
                            <select name="department_id" id="editEmployeeDepartmentId" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <?php foreach($departments as $department): ?>
                                    <option value="<?= $department["id"] ?>"><?= $department["name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Status *</label>
                            <select name="status" id="editEmployeeStatus" class="form-control-sm form-control" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Update Employee</button>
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

        $('#editEmployeeModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const id = button.data('id');
            const name = button.data('name');
            const email = button.data('email');
            const phone = button.data('phone');
            const salary = button.data('salary');
            const hire_date = button.data('hire_date');
            const department_id = button.data('department_id');
            const status = button.data('status');

            const modal = $(this);
            modal.find('#editEmployeeId').val(id);
            modal.find('#editEmployeeName').val(name);
            modal.find('#editEmployeeEmail').val(email);
            modal.find('#editEmployeePhone').val(phone);
            modal.find('#editEmployeeSalary').val(salary);
            modal.find('#editEmployeeHireDate').val(hire_date);
            modal.find('#editEmployeeDepartmentId').val(department_id);
            modal.find('#editEmployeeStatus').val(status);

            // Update the form action dynamically
            modal.find('#editEmployeeForm').attr('action', '<?= BASE_URL ?>/employees/update/' + id);
        });
    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>