<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Brand.php';
$user = new User();
$Brand = new Brand();

?>
<?php title("Products"); ?>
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
        <div class="container-fluid card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">Products List</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/products/create" class="btn btn-primary btn-sm mr-0">Add Product</a>
                            <?php if (!empty($products)) { ?>
                                <button id="print-ladger" class="btn btn-primary btn-sm dark add-list"><i class="ri-printer-line"></i>Print</button>
                            
                        <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($products)): ?>
                            <table class="table mb-0 tbl-server-info">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Product Name</th>
                                        <th>Purchase Price</th>
                                        <th>Sale Price</th>
                                        <th>Quantity</th>
                                        <th>Ply</th>
                                        <th>S/P able</th>
                                        <th>Created By</th>
                                        <th class="hideOnPrint">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">

                                    <?php
                                    $sr = 0;
                                    foreach ($products as $product):
                                        $sr += 1;
                                        $created_by = $user->getById($product["created_by"])["userName"];
                                        $brand = $Brand->getById($product["brandId"]);
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $product["productName"] ?></td>
                                            <td><?= $product["purchase_price"] ?></td>
                                            <td><?= $product["sale_price"] ?></td>
                                            <td class="showOnPrint"> <span style="font-size: 14px;" class="showOnPrint <?= $product["quantity"] <= 0 ? 'badge badge-danger' : '' ?>"><?= $product["quantity"] ?></span></td>
                                            <td><?= $product["ply"] ? $product["ply"] : "-" ?></td>
                                            <td><?php
                                                if ($product["sale_able"] == 1 && $product["purchase_able"] == 1) {
                                                    echo "Both";
                                                } else if ($product["sale_able"] == 1 && $product["purchase_able"] == 0) {
                                                    echo "Sale Able";
                                                } else if ($product["sale_able"] == 0 && $product["purchase_able"] == 1) {
                                                    echo "Purchase Able";
                                                } ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">

                                                    <?php if (allows("products_edit")) { ?>
                                                        <button type="button" class="btn btn-primary btn-sm mr-1 addProductQty"
                                                            data-availqty="<?= $product['quantity'] ?>"
                                                            data-productid="<?= $product['productId'] ?>"
                                                            data-productName="<?= $product['productName'] ?>"
                                                            data-toggle="modal"
                                                            data-target="#addQty">
                                                            Add Quantity
                                                        </button>
                                                        <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/products/edit/<?= $product['productId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php }
                                                    if (allows("products_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/products/delete/<?= $product['productId'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this product?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php if ($totalPages > 1): ?>
                                <nav aria-label="Page navigation">
                                    <ul class="pagination">
                                        <?php if ($currentPage > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage - 1 ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php
                                        $start = max(1, $currentPage - 2);
                                        $end = min($totalPages, $currentPage + 2);
                                        for ($i = $start; $i <= $end; $i++): ?>
                                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>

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
                            <h5 class="text-center">No products found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Page end  -->
</div>



<!-- Modal -->
<div class="modal fade" id="addQty" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalScrollableTitle">Add Quantity</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="addQtyForm" action="" method="post" data-toggle="validator">
                    <input type="hidden" name="productId" id="productId" value=""> <!-- Hidden field for Product ID -->
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Product Name</label>
                            <input readonly id="productName" class="form-control-sm form-control">
                        </div>
                        <div class="form-group col-6">
                            <label>Available Quantity</label>
                            <input readonly id="availQty" class="form-control-sm form-control">
                        </div>

                        <div class="form-group col-12">
                            <label>Quantity Add/Reduce *</label>
                            <select name="addReduceQty" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <option value="addition">Add Quantity</option>
                                <option value="reduction">Reduce Quantity</option>
                            </select>
                        </div>

                        <div class="form-group col-12">
                            <label>Quantity *</label>
                            <input type="number" name="quantity" min="1" class="form-control-sm form-control" required>
                        </div>

                        <div class="form-group col-12">
                            <label>Reason *</label>
                            <input type="text" name="inventoryDesc" class="form-control-sm form-control" placeholder="Product Lost/Produced/Steal" required>
                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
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

                // Set the current date and time in the invoice
                const now = new Date();
                const formattedDateTime = now.toLocaleString(); // Format: "MM/DD/YYYY, HH:MM:SS AM/PM"
                // document.getElementById("invoiceDateTime").textContent = formattedDateTime;

                // Print the invoice
                window.print();
            });
        }

        const addProductQtyButtons = document.querySelectorAll(".addProductQty");
        const modal = document.getElementById("addQty");
        const availQtyfeild = document.getElementById("availQty");
        const productNameField = document.getElementById("productName");
        const productIdInput = document.getElementById("productId");
        const form = document.getElementById("addQtyForm");

        addProductQtyButtons.forEach(button => {
            button.addEventListener("click", function() {
                const availQty = this.getAttribute("data-availqty");
                const productName = this.getAttribute("data-productName");
                const productId = this.getAttribute("data-productid");

                // Set values in the modal
                availQtyfeild.value = availQty;
                productNameField.value = productName;
                productIdInput.value = productId;

                // Dynamically set the form action
                form.action = `<?= BASE_URL ?>/products/update/${productId}?type=addQty`;
            });
        });
    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>