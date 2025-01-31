<?php
require_once __DIR__ . '/../layouts/header.php';

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Brand.php';
$user = new User();
$Brand = new Brand();

?>
<?php title("Products"); ?>
<!-- header  -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#view-product').on('click', function() {
            var productId = $(this).data('product-id');

            // Fetch product data using AJAX
            $.ajax({
                url: '<?= BASE_URL ?>/products/singleProduct/' + productId,
                method: 'GET',
                success: function(response) {
                    var data = JSON.parse(response);
                    var product = data.product; // Extract the product data
                    var brand = data.brand; // Extract the brand data
                    console.log(brand);
                    // Update modal content with the fetched product data
                    $('#singleProduct .modal-body').html(`
                    <div class="row my-2">
                        <div class="col-md-6"><strong>Product id</strong></div>
                        <div class="col-md-6">${product.productId}</div>
                    </div>
                    <hr>
                    <div class="row my-2">
                        <div class="col-md-6">Product Name</div>
                        <div class="col-md-6">${product.productName}</div>
                    </div>
                    <hr>
                    
                    <div class="row my-2">
                        <div class="col-md-6">Unit/Sale Price</div>
                        <div class="col-md-6">${product.sale_price}</div>
                    </div>
                    <div class="row my-2">
                        <div class="col-md-6">Selected Brand</div>
                        <div class="col-md-6">${brand ? brand.brandName:"-"}</div>
                    </div>
                    <hr>
                    <div class="row my-2">
                        <div class="col-md-6">Quantity</div>
                        <div class="col-md-6">${product.quantity}</div>
                    </div>
                    <hr>
                    <div class="row my-2">
                        <div class="col-md-12">Product Details</div>
                        <div class="col-md-12">${product.description}</div>
                    </div>
                    
                `);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching product data:', error);
                }
            });
        });
    });
</script>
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

                <a href="<?= BASE_URL ?>/products/create" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add Product</a>
            </div>
        </div>
        <?php if (!empty($products)){ ?>
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-end mb-4">
                <button id="print-ladger" class="btn btn-primary-dark add-list"><i class="ri-printer-line"></i>Print</button>
            </div>
        </div>
        <?php }?>
        <div class="col-lg-12">
            <div class="table-responsive rounded mb-3">
                <?php if (!empty($products)): ?>
                    <table class="data-tables table mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th>Product Id</th>
                                <th>Product Name</th>
                                <th>Sale Price</th>
                                <th>Purchase Price</th>
                                <th>Quantity</th>
                                <th class="hideOnPrint">Product type</th>
                                <th>Ply</th>
                                <th>S/P able</th>
                                <th>Created By</th>
                                <th class="hideOnPrint">Action</th>
                            </tr>
                        </thead>
                        <tbody class="ligth-body">

                            <?php

                            foreach ($products as $product):
                                $created_by = $user->getById($product["created_by"])["userName"];
                                $brand = $Brand->getById($product["brandId"]);
                            ?>
                                <tr>
                                    <!-- <td>
                                    <div class="d-flex align-items-center">
                                        <img src="../assets/images/table/product/01.jpg" class="img-fluid rounded avatar-50 mr-3" alt="image">
                                        <div>
                                            Organic Cream
                                            <p class="mb-0"><small>This is test Product</small></p>
                                        </div>
                                    </div>
                                </td> -->
                                    <td><?= $product["productId"] ?></td>
                                    <td><?= $product["productName"] ?></td>
                                    <td><?= $product["sale_price"] ?></td>
                                    <td><?= $product["purchase_price"] ?></td>
                                    <td class="showOnPrint"> <span style="font-size: 14px;" class="showOnPrint <?= $product["quantity"]<=0?'badge badge-danger':'' ?>"><?= $product["quantity"] ?></span></td>
                                    <td class="hideOnPrint"><?= $product["productType"] ?></td>
                                    <td><?= $product["ply"] ?></td>
                                    <td><?php 
                                        if($product["sale_able"]==1 && $product["purchase_able"]==1){
                                            echo"Both";
                                        }
                                        else if($product["sale_able"]==1 && $product["purchase_able"]==0){
                                            echo"Sale Able";
                                        }
                                        else if($product["sale_able"]==0 && $product["purchase_able"]==1){
                                            echo"Purchase Able";
                                        } ?></td>
                                    <td><?= $created_by ?></td>
                                    <td>
                                        <div class="d-flex align-items-center list-action">
                                            <?php if($product["sale_able"]==1 ){
                                            ?>
                                                <a class="badge badge-info mr-2"  data-toggle="tooltip" data-placement="top" title="" data-original-title="Add Quantity"
                                                    href="<?= BASE_URL ?>/products/edit/<?= $product['productId'] ?>?type=editQuant"><i class="ri-pencil-line mr-0"></i></a>
                                            <?php }?>    
                                            <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                href="<?= BASE_URL ?>/products/edit/<?= $product['productId'] ?>?type=edit"><i class="ri-pencil-line mr-0"></i></a>
                                            <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                href="<?= BASE_URL ?>/products/delete/<?= $product['productId'] ?>"
                                                onclick="return confirm('Are you sure you want to delete this product?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <h2>No products found.</h2>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>
<!-- Modal show single product -->
<div class="modal fade" id="singleProduct" tabindex="-1" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Product Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Product details will be dynamically inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
                // document.getElementById("invoiceDateTime").textContent = formattedDateTime;

                // Print the invoice
                window.print();
            });
        });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>