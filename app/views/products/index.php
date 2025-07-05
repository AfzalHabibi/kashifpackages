<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Brand.php';
$user = new User();
$Brand = new Brand();
?>
<?php title("Products"); ?>
<style>
    #invoice {
        display: none;
    }
    .pointer {
        cursor: pointer !important;
    }
    .filter-container {
        display: none;
        transition: all 0.3s ease-in-out;
    }
    .filter-container.active {
        display: block;
    }
    @media print {
        body * {
            visibility: hidden !important;
        }
        .table-responsive,
        .table-responsive table,
        .table-responsive thead,
        .table-responsive tbody,
        .table-responsive tr,
        .table-responsive td,
        .table-responsive th {
            visibility: visible !important;
        }
        .showOnPrint {
            visibility: visible !important;
        }
        .table-responsive {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }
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
<div class="container-fluid pb-4 animate-fade-in">
    <div class="row">
        <div class="col-lg-12">
            <div class="container-fluid pb-4 card mt-4 p-3">
                <div class="row">
                    <div class="col-6">
                        <h3 class="text-left"><?= empty($hasFilters) ? "Products List" : "Filtered Products" ?></h3>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <button type="button" id="toggleFilter" class="secondary-outline-btn"><i class="ri-filter-line mr-3"></i><span id="filterBtnText">Filter</span></button>
                            <a href="<?= BASE_URL ?>/products/create" class="primary-btn">Add Product</a>
                            <?php if (!empty($products)) { ?>
                                <button id="print-ladger" class="secondary-btn btn-sm"><i class="ri-printer-line"></i>Print</button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 hideOnPrint">
                    <form action="<?= BASE_URL ?>/products/view?type=search" method="GET" id="productFilterForm">
                        <div class="filter-container" id="filterContainer">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Product Name:</label>
                                        <input type="text" name="product_name"  value="<?= htmlspecialchars($filters['product_name'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Sale Price:</label>
                                        <input type="number" name="sale_price"  value="<?= htmlspecialchars($filters['sale_price'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Purchase Price:</label>
                                        <input type="number" name="purchase_price"  value="<?= htmlspecialchars($filters['purchase_price'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Quantity:</label>
                                        <input type="number" name="quantity"  value="<?= htmlspecialchars($filters['quantity'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-3 d-flex align-items-end pb-2">
                                    <button type="submit" style="width: 100%;" id="searchBtn" class="primary-btn">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-container p-0">
                        <?php if (!empty($products)): ?>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Sr#</th>
                                        <th>Product Name</th>
                                        <th>Purchase Price</th>
                                        <th>Sale Price</th>
                                        <th>Quantity</th>
                                        <th>Ply</th>
                                        <th>S/P able</th>
                                        <th>Created By</th>
                                        <th class="hideOnPrint">
                                            <div class="form-actions">
                                                Action
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT;
                                    foreach ($products as $product):
                                        $sr += 1;
                                        $created_by = $user->getById($product["created_by"])["user_name"];
                                        $brand = $Brand->getById($product["brand_id"]);
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $product["product_name"] ?></td>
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
                                                <div class="form-actions">
                                                    <?php if (allows("products_edit")) { ?>
                                                        <a class="primary-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/products/edit/<?= $product['product_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php }
                                                    if (allows("products_delete")) { ?>
                                                        <a class="delete-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/products/delete/<?= $product['product_id'] ?>"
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
                                    <ul class="pagination" style="justify-self: end;">
                                        <?php if ($currentPage > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage - 1 ?>" aria-label="Previous">
                                                    <span aria-hidden="true">«</span>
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
                                                    <span aria-hidden="true">»</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        <?php else: ?>
                            <h5 class="empty-message"><?= empty($hasFilters) ? "No products found." : "No products found for this search." ?></h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const toggleBtn = document.getElementById("toggleFilter");
    const filterContainer = document.getElementById("filterContainer");
    const filterBtnText = document.getElementById("filterBtnText");
    const product_name = document.querySelector("input[name='product_name']");
    const sale_price = document.querySelector("input[name='sale_price']");
    const purchase_price = document.querySelector("input[name='purchase_price']");
    const quantity = document.querySelector("input[name='quantity']");
    const searchBtn = document.getElementById("searchBtn");

    let filtersVisible = false;

    const clearFilters = () => {
        product_name.value = "";
        sale_price.value = "";
        purchase_price.value = "";
        quantity.value = "";
    }

    const hasFilters = () => {
        return product_name.value || sale_price.value || purchase_price.value || quantity.value;
    }

    <?php if (!empty($hasFilters)): ?>
        // If search is active, show filter open and set button to "Clear Filter"
        filtersVisible = true;
        filterContainer.classList.add("active");
        filterBtnText.textContent = "Clear Filter";
        // Clicking the button redirects to all products
        toggleBtn.addEventListener("click", function() {
            window.location.href = "<?= BASE_URL ?>/products/view";
        });
    <?php else: ?>
        toggleBtn.addEventListener("click", () => {
            if (filtersVisible && hasFilters()) {
                clearFilters();
                filterBtnText.textContent = "Filter";
            } else {
                filtersVisible = !filtersVisible;
                filterContainer.classList.toggle("active", filtersVisible);
                filterBtnText.textContent = filtersVisible ? "Clear Filter" : "Filter";
            }
        });
    <?php endif; ?>

    function toggleSearchButton() {
        searchBtn.disabled = !hasFilters();
    }

    product_name.addEventListener("input", toggleSearchButton);
    sale_price.addEventListener("input", toggleSearchButton);
    purchase_price.addEventListener("input", toggleSearchButton);
    quantity.addEventListener("input", toggleSearchButton);
    toggleSearchButton();

    const printBtn = document.getElementById("print-ladger");
    if (printBtn != null) {
        printBtn.addEventListener("click", function() {
            window.print();
        });
    }
});
</script>
<?php require_once __DIR__ . '/../layouts/footer.php' ?>