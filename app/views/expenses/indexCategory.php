<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
$user = new User();

?>
<?php title("Expense Categories"); ?>
<style>
    @media print {
    body * {
        visibility: hidden !important; /* Hide everything by default */
    }
    .table-responsive, 
    .table-responsive table, 
    .table-responsive thead, 
    .table-responsive tbody, 
    .table-responsive tr, 
    .table-responsive td, 
    .table-responsive th {
        visibility: visible !important; /* Ensure table elements are visible */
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
                        <h5 class="text-left">Expense Categories List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <button data-toggle="modal" data-target="#addExpenseCategoryModal" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Add Expense Category</button>
                            <?php if (!empty($exCategories)) { ?>
                                <button id="print-ladger" class="btn btn-secondary btn-sm"><i class="ri-printer-line"></i>Print</button>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($exCategories)): ?>
                            <table class="table table-striped table-sm table-hover">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Name</th>
                                        <th>Created By</th>
                                        <th class="hideOnPrint">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">

                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                                    foreach ($exCategories as $exCategory):
                                        $sr += 1;
                                        $created_by = $user->getById($exCategory["created_by"])["user_name"];
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $exCategory["expense_category_name"] ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                    
                                                    <?php if (allows("finance_expensesCategory_edit")) { ?>
                                                        <button class="badge bg-success mr-2" data-toggle="modal" data-target="#editExpenseCategoryModal" data-id="<?= $exCategory['expense_category_id'] ?>" data-name="<?= $exCategory['expense_category_name'] ?>"><i class="ri-pencil-line mr-0"></i></button>
                                                    <?php }
                                                    if (allows("finance_expensesCategory_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/expensesCategory/delete/<?= $exCategory['expense_category_id'] ?>"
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
                            <h5 class="text-center">No Expense Category found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Page end  -->
</div>


<!-- Add Expense Category Modal -->
<div class="modal fade" id="addExpenseCategoryModal" tabindex="-1" role="dialog" aria-labelledby="addExpenseCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addExpenseCategoryModalLabel">Add Expense Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= BASE_URL ?>/expensesCategory/store" method="post" data-toggle="validator">
                    <div class="row">
                        <div class="form-group col-12">
                            <label>Expense Category Name *</label>
                            <input type="text" name="expense_category_name" class="form-control-sm form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Expense Category Modal -->
<div class="modal fade" id="editExpenseCategoryModal" tabindex="-1" role="dialog" aria-labelledby="editExpenseCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editExpenseCategoryModalLabel">Edit Expense Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editExpenseCategoryForm" method="post" data-toggle="validator">
                    <input type="hidden" name="expense_category_id" id="editExCategoryId">
                    <div class="row">
                        <div class="form-group col-12">
                            <label>Expense Category Name *</label>
                            <input type="text" name="expense_category_name" id="editExCategoryName" class="form-control-sm form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const printBtn = document.getElementById("print-ladger");
        printBtn.addEventListener("click", function() {
            
            // Set the current date and time in the invoice
            const now = new Date();
            const formattedDateTime = now.toLocaleString(); // Format: "MM/DD/YYYY, HH:MM:SS AM/PM"
            // Print the invoice
            window.print();

        });

        $('#editExpenseCategoryModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var name = button.data('name');
            var modal = $(this);
            modal.find('#editExCategoryId').val(id);
            modal.find('#editExCategoryName').val(name);
            // Update the form action dynamically
            modal.find('#editExpenseCategoryForm').attr('action', '<?= BASE_URL ?>/expensesCategory/update/' + id);
        });
    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>