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
        <div class="col-lg-6">
            <div class="d-flex  flex-wrap flex-wrap align-items-center justify-content-between mb-4">

                <a href="<?= BASE_URL ?>/expenses/create" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Add Expense</a>
            </div>
        </div>
        <?php if (!empty($expenses)){ ?>
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-end mb-4">
                <button id="print-ladger" class="btn btn-primary btn-sm dark add-list"><i class="ri-printer-line"></i>Print</button>
            </div>
        </div>
        <?php }?>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title text-center">  
                        <h4 class="card-title text-center">Expenses List</h4> 
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($expenses)): ?>
                            <table class="data-tables  table mb-0 tbl-server-info">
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
                                    $sr=0;
                                    foreach ($expenses as $expense):
                                        $sr+=1;
                                        $created_by = $user->getById($expense["created_by"])["userName"];
                                        $categoryName = $expenseModel->getExCategoryById($expense["exCategoryId"])["exCategoryName"];
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= date('d-m-Y', strtotime($expense["expense_date"])) ?></td>
                                            <td><?= $categoryName ?></td>
                                            <td><?= $expense["expense_amount"] ?></td>
                                            <td><?= $expense["description"] ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                    
                                                    <?php if(allows("expenses_edit")){ ?>  
                                                        <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/expenses/edit/<?= $expense['expenseId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                        <?php } if(allows("expenses_delete")){ ?>
                                                            <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/expenses/delete/<?= $expense['expenseId'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this expense?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                        <?php }?>
                                                    </div>  
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
            const printBtn = document.getElementById("print-ladger");
            printBtn.addEventListener("click", function() {
                
                // Set the current date and time in the invoice
                const now = new Date();
                const formattedDateTime = now.toLocaleString(); // Format: "MM/DD/YYYY, HH:MM:SS AM/PM"
                // document.getElementById("invoiceDateTime").textContent = formattedDateTime;

                // Print the invoice
                window.print();

            });
    
});

</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>