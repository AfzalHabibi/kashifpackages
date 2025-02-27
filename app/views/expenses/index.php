<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Expense.php';
$user = new User();
$expenseModel = new Expense();

?>
<?php title("Expenses"); ?>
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
                        <h5 class="text-left">Expenses List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <button data-toggle="modal" data-target="#addExpenseModal" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Add Expense</button>
                            <?php if (!empty($expenses)) { ?>
                                <button id="print-ladger" class="btn btn-secondary btn-sm"><i class="ri-printer-line"></i>Print</button>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($expenses)): ?>
                            <table class="table table-striped table-sm table-hover">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Date</th>
                                        <th>Category</th>
                                        <th>Expense Amount</th>
                                        <th>Description</th>
                                        <th>Created By</th>
                                        <th class="hideOnPrint">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">

                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                                    foreach ($expenses as $expense_category_name):
                                        $sr += 1;
                                        $created_by = $user->getById($expense_category_name["created_by"])["user_name"];
                                        $categoryName = $expenseModel->getExCategoryById($expense_category_name["expense_category_id"])["expense_category_name"];
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= date('d-m-Y', strtotime($expense_category_name["expense_date"])) ?></td>
                                            <td><?= $categoryName ?></td>
                                            <td><?= $expense_category_name["expense_amount"] ?></td>
                                            <td><?= $expense_category_name["description"] ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">

                                                    <?php if (allows("finance_expenses_edit")) { ?>
                                                        <button class="badge bg-success mr-2" data-toggle="modal" data-target="#editExpenseModal" data-id="<?= $expense_category_name['expense_id'] ?>" data-category="<?= $expense_category_name['expense_category_id'] ?>" data-amount="<?= $expense_category_name['expense_amount'] ?>" data-date="<?= date("Y-m-d",strtotime($expense_category_name['expense_date'])) ?>" data-description="<?= $expense_category_name['description'] ?>"><i class="ri-pencil-line mr-0"></i></button>
                                                    <?php }
                                                    if (allows("finance_expenses_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/expenses/delete/<?= $expense_category_name['expense_id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this expense_category_name?')"><i class="ri-delete-bin-line mr-0"></i></a>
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
                            <h5 class="text-center">No Expenses found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Page end  -->
</div>

<!-- Add Expense Modal -->
<div class="modal fade" id="addExpenseModal" tabindex="-1" role="dialog" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addExpenseModalLabel">Add Expense</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addExpenseForm" action="<?= BASE_URL ?>/expenses/store" method="post" data-toggle="validator">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Expense Category *</label>
                            <select name="expense_category_id" id="addExCategoryId" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <?php foreach($exCategories as $exCategory): ?>
                                    <option value="<?= $exCategory["expense_category_id"] ?>"><?= $exCategory["expense_category_name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Expense Amount *</label>
                            <input type="number" name="expense_amount" class="form-control-sm form-control" required maxlength="20">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Expense Date *</label>
                            <input type="date" name="expense_date" class="form-control-sm form-control currentDate" required>
                        </div>
                        <div class="form-group col-12">
                            <label>Description </label>
                            <textarea class="form-control-sm form-control" maxlength="100" name="description" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Add Expense</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Expense Modal -->
<div class="modal fade" id="editExpenseModal" tabindex="-1" role="dialog" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editExpenseModalLabel">Edit Expense</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editExpenseForm" method="post" data-toggle="validator">
                    <input type="hidden" name="expense_id" id="editExpenseId">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Expense Category *</label>
                            <select name="expense_category_id" id="editExCategoryId" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <?php foreach($exCategories as $exCategory): ?>
                                    <option value="<?= $exCategory["expense_category_id"] ?>"><?= $exCategory["expense_category_name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Expense Amount *</label>
                            <input type="number" name="expense_amount" id="editExpenseAmount" class="form-control-sm form-control" required maxlength="20">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Expense Date *</label>
                            <input type="date" name="expense_date" id="editExpenseDate" class="form-control-sm form-control currentDate" required>
                        </div>
                        <div class="form-group col-12">
                            <label>Description </label>
                            <textarea class="form-control-sm form-control" id="editDescription" maxlength="100" name="description" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Update Expense</button>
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

        $('#editExpenseModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const id = button.data('id');
            const category = button.data('category');
            const amount = button.data('amount');
            const date = button.data('date');
            const description = button.data('description');

            const modal = $(this);
            modal.find('#editExpenseId').val(id);
            modal.find('#editExCategoryId').val(category);
            modal.find('#editExpenseAmount').val(amount);
            modal.find('#editExpenseDate').val(date);
            modal.find('#editDescription').val(description);

            // Update the form action dynamically
            modal.find('#editExpenseForm').attr('action', '<?= BASE_URL ?>/expenses/update/' + id);
        });

        $('#addExpenseModal').on('show.bs.modal', function () {
            const select = $('#addExCategoryId');
            select.empty();
            select.append('<option value="" disabled selected>Select</option>');
            <?php foreach($exCategories as $exCategory): ?>
                select.append('<option value="<?= $exCategory["expense_category_id"] ?>"><?= $exCategory["expense_category_name"] ?></option>');
            <?php endforeach; ?>
        });
    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>