<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
$user = new User();

?>
<?php title("Payrolls"); ?>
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
                        <h5 class="text-left">Payrolls List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <button data-toggle="modal" data-target="#addPayrollModal" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Add Payroll</button>
                            <?php if (!empty($payrolls)) { ?>
                                <button id="print-ladger" class="btn btn-secondary btn-sm"><i class="ri-printer-line"></i>Print</button>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($payrolls)): ?>
                            <table class="table table-striped table-sm table-hover">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Employee</th>
                                        <th>Month</th>
                                        <th>Year</th>
                                        <th>Basic Salary</th>
                                        <th>Bonus</th>
                                        <th>Deductions</th>
                                        <th>Net Salary</th>
                                        <th>Payment Date</th>
                                        <th>Created By</th>
                                        <th class="hideOnPrint">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">

                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                                    foreach ($payrolls as $payroll):
                                        $sr += 1;
                                        $created_by = $user->getById($payroll["created_by"])["user_name"];
                                        $employee = array_filter($employees, function($emp) use ($payroll) {
                                            return $emp['id'] == $payroll['employee_id'];
                                        });
                                        $employeeName = !empty($employee) ? array_values($employee)[0]['name'] : '-';
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $employeeName ?></td>
                                            <td><?= $payroll["month"] ?></td>
                                            <td><?= $payroll["year"] ?></td>
                                            <td><?= $payroll["basic_salary"] ?></td>
                                            <td><?= $payroll["bonus"] ?></td>
                                            <td><?= $payroll["deductions"] ?></td>
                                            <td><?= $payroll["net_salary"] ?></td>
                                            <td><?= date('d-m-Y', strtotime($payroll["payment_date"])) ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">

                                                    <?php if (allows("finance_payroll_edit")) { ?>
                                                        <button class="badge bg-success mr-2" data-toggle="modal" data-target="#editPayrollModal" data-id="<?= $payroll['id'] ?>" data-employee_id="<?= $payroll['employee_id'] ?>" data-month="<?= $payroll['month'] ?>" data-year="<?= $payroll['year'] ?>" data-basic_salary="<?= $payroll['basic_salary'] ?>" data-bonus="<?= $payroll['bonus'] ?>" data-deductions="<?= $payroll['deductions'] ?>" data-net_salary="<?= $payroll['net_salary'] ?>" data-payment_date="<?= date("Y-m-d",strtotime($payroll['payment_date'])) ?>"><i class="ri-pencil-line mr-0"></i></button>
                                                    <?php }
                                                    if (allows("finance_payroll_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/payroll/delete/<?= $payroll['id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this payroll?')"><i class="ri-delete-bin-line mr-0"></i></a>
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
                            <h5 class="text-center">No Payrolls found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Page end  -->
</div>

<!-- Add Payroll Modal -->
<div class="modal fade" id="addPayrollModal" tabindex="-1" role="dialog" aria-labelledby="addPayrollModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPayrollModalLabel">Add Payroll</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addPayrollForm" action="<?= BASE_URL ?>/payroll/generate" method="post" data-toggle="validator">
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
                            <label>Month *</label>
                            <select name="month" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select Month</option>
                                <?php 
                                $months = [
                                    "01" => "January", "02" => "February", "03" => "March", "04" => "April",
                                    "05" => "May", "06" => "June", "07" => "July", "08" => "August",
                                    "09" => "September", "10" => "October", "11" => "November", "12" => "December"
                                ];
                                foreach ($months as $key => $value): ?>
                                    <option value="<?= $key ?>"><?= $value ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Year *</label>
                            <select name="year" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select Year</option>
                                <?php 
                                $currentYear = date("Y");
                                for ($i = $currentYear; $i >= $currentYear - 20; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Basic Salary *</label>
                            <input type="number" name="basic_salary" id="basic_salary" class="form-control-sm form-control" required step="0.01" disabled>
                            <input type="hidden" name="basic_salary" id="hidden_basic_salary">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Bonus</label>
                            <input type="number" name="bonus" class="form-control-sm form-control" step="0.01">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Deductions</label>
                            <input type="number" name="deductions" class="form-control-sm form-control" step="0.01">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Net Salary *</label>
                            <input type="number" name="net_salary" id="net_salary" class="form-control-sm form-control" required step="0.01" disabled>
                            <input type="hidden" name="net_salary" id="hidden_net_salary">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Date *</label>
                            <input type="date" name="payment_date" class="form-control-sm form-control currentDate" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Add Payroll</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Payroll Modal -->
<div class="modal fade" id="editPayrollModal" tabindex="-1" role="dialog" aria-labelledby="editPayrollModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPayrollModalLabel">Edit Payroll</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editPayrollForm" method="post" data-toggle="validator">
                    <input type="hidden" name="id" id="editPayrollId">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Employee *</label>
                            <select name="employee_id" id="editPayrollEmployeeId" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <?php foreach($employees as $employee): ?>
                                    <option value="<?= $employee["id"] ?>"><?= $employee["name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Month *</label>
                            <select name="month" id="editPayrollMonth" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select Month</option>
                                <?php foreach ($months as $key => $value): ?>
                                    <option value="<?= $key ?>"><?= $value ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Year *</label>
                            <select name="year" id="editPayrollYear" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select Year</option>
                                <?php for ($i = $currentYear; $i >= $currentYear - 20; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Basic Salary *</label>
                            <input type="number" name="basic_salary" id="editPayrollBasicSalary" class="form-control-sm form-control" required step="0.01">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Bonus</label>
                            <input type="number" name="bonus" id="editPayrollBonus" class="form-control-sm form-control" step="0.01">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Deductions</label>
                            <input type="number" name="deductions" id="editPayrollDeductions" class="form-control-sm form-control" step="0.01">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Net Salary *</label>
                            <input type="number" name="net_salary" id="editPayrollNetSalary" class="form-control-sm form-control" required step="0.01">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Date *</label>
                            <input type="date" name="payment_date" id="editPayrollPaymentDate" class="form-control-sm form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Update Payroll</button>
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

        $('#editPayrollModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const id = button.data('id');
            const employee_id = button.data('employee_id');
            const month = button.data('month');
            const year = button.data('year');
            const basic_salary = button.data('basic_salary');
            const bonus = button.data('bonus');
            const deductions = button.data('deductions');
            const net_salary = button.data('net_salary');
            const payment_date = button.data('payment_date');

            const modal = $(this);
            modal.find('#editPayrollId').val(id);
            modal.find('#editPayrollEmployeeId').val(employee_id);
            modal.find('#editPayrollMonth').val(month);
            modal.find('#editPayrollYear').val(year);
            modal.find('#editPayrollBasicSalary').val(basic_salary);
            modal.find('#editPayrollBonus').val(bonus);
            modal.find('#editPayrollDeductions').val(deductions);
            modal.find('#editPayrollNetSalary').val(net_salary);
            modal.find('#editPayrollPaymentDate').val(payment_date);

            // Update the form action dynamically
            modal.find('#editPayrollForm').attr('action', '<?= BASE_URL ?>/payroll/update/' + id);
        });

        const employees = <?= json_encode($employees) ?>;
        const basicSalaryInput = document.getElementById("basic_salary");
        const hiddenBasicSalaryInput = document.getElementById("hidden_basic_salary");
        const bonusInput = document.querySelector("input[name='bonus']");
        const deductionsInput = document.querySelector("input[name='deductions']");
        const netSalaryInput = document.getElementById("net_salary");
        const hiddenNetSalaryInput = document.getElementById("hidden_net_salary");

        function calculateNetSalary() {
            const basicSalary = parseFloat(basicSalaryInput.value) || 0;
            const bonus = parseFloat(bonusInput.value) || 0;
            const deductions = parseFloat(deductionsInput.value) || 0;
            const netSalary = basicSalary + bonus - deductions;
            netSalaryInput.value = netSalary.toFixed(2);
            hiddenNetSalaryInput.value = netSalary.toFixed(2);
        }

        document.querySelector("select[name='employee_id']").addEventListener("change", function() {
            const selectedEmployee = employees.find(emp => emp.id == this.value);
            if (selectedEmployee) {
                basicSalaryInput.value = selectedEmployee.salary;
                hiddenBasicSalaryInput.value = selectedEmployee.salary;
                calculateNetSalary();
            }
        });

        bonusInput.addEventListener("input", calculateNetSalary);
        deductionsInput.addEventListener("input", calculateNetSalary);
    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>