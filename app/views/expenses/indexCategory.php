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
    <?php if(allows("expensesCategory_create")){ ?> 
        <div class="col-lg-6">
            <div class="d-flex  flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                <a data-toggle="modal" data-target="#addExpense" class="btn btn-primary btn-sm add-list" 
                ><i class="las la-plus mr-3"></i>Add Expense Category</a>
        </div>
        </div>
        <?php }?>
        <?php if (!empty($exCategories)){ ?>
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
                        <h4 class="card-title text-center">Expense Categories List</h4> 
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($exCategories)): ?>
                            <table class="data-tables  table mb-0 tbl-server-info">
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
                                    $sr=0;
                                    foreach ($exCategories as $exCategory):
                                        $sr+=1;
                                        $created_by = $user->getById($exCategory["created_by"])["userName"];
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $exCategory["exCategoryName"] ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                    
                                                    <?php if(allows("expensesCategory_edit")){ ?>  
                                                        <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/expensesCategory/edit/<?= $exCategory['exCategoryId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                        <?php } if(allows("expensesCategory_delete")){ ?>
                                                            <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/expensesCategory/delete/<?= $exCategory['exCategoryId'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this expense?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                        <?php }?>
                                                    </div>  
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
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


<div class="modal fade bd-example-modal-lg" id="addExpense" tabindex="-1" role="dialog"  aria-hidden="true">
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Add Expense Category </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
        <form  action="<?= BASE_URL?>/expensesCategory/store" method="post" data-toggle="validator">
            <div class="row">
                <div class="form-group col-12">
                    <label>Expense Category Name </label>
                    <input type="text" name="exCategoryName" class="form-control-sm form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary btn-sm">Add Category</button>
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
    
});

</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>