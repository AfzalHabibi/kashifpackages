<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/ExtUser.php';
$user = new User();
$customer = new ExtUser();

?>
<?php title("payments"); ?>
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

                <a href="<?= BASE_URL ?>/payments/create" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Add Payment</a>
            </div>
        </div>
        <?php if (!empty($payments)){ ?>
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
                        <h4 class="card-title text-center">Payments List</h4> 
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($payments)): ?>
                            <table class="data-tables  table mb-0 tbl-server-info">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Customer</th>
                                        <th>Customer type</th>
                                        <th>Payment Amount</th>
                                        <th>Payment Method</th>
                                        <th>Payment Direction</th>
                                        <th>Payment Date</th>
                                        <th>Created By</th>
                                        <th class="hideOnPrint">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">

                                    <?php
                                    $sr=0;
                                    foreach ($payments as $payment):
                                        $sr+=1;
                                        $created_by = $user->getById($payment["created_by"])["userName"];
                                        $customerName = $customer->getById($payment["customer_id"])["fullName"];
                                        $customertype = $customer->getById($payment["customer_id"])["usertype"];
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $customerName ?></td>
                                            <td style="text-transform: capitalize"><?= $customertype ?></td>
                                            <td><?= $payment["amount"] ?></td>
                                            <td><?= $payment["payment_method"] ?></td>
                                            <td><?= $payment["payment_direction"] ?></td>
                                            <td><?= date('d-m-Y', strtotime($payment["payment_date"])) ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                    
                                                    <?php if(allows("payments_edit")){ ?>  
                                                        <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/payments/edit/<?= $payment['payment_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                        <?php } if(allows("payments_delete")){ ?>
                                                            <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/payments/delete/<?= $payment['payment_id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this payment?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                        <?php }?>
                                                    </div>  
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <h5 class="text-center">No payments found.</h5>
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
if(printBtn !=null){
            printBtn.addEventListener("click", function() {
                
                // Set the current date and time in the invoice
                const now = new Date();
                const formattedDateTime = now.toLocaleString(); // Format: "MM/DD/YYYY, HH:MM:SS AM/PM"
                // document.getElementById("invoiceDateTime").textContent = formattedDateTime;

                // Print the invoice
                window.print();
            }); 
}

    
});

</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>