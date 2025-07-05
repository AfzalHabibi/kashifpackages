<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/ExtUser.php';
$user = new User();
$extUser = new ExtUser();
?>
<?php title("Sales"); ?>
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
</style>
<div class="container-fluid pb-4 card mt-4 p-3">
    <div class="row">
        <div class="col-6">
            <h3 class="text-left"><?= empty($search) ? "Sales List" : $search ?></h3>
        </div>
        <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
            <div class="d-flex" style="gap: 5px;">
                <button type="button" id="toggleFilter" class="secondary-outline-btn"><i class="ri-filter-line mr-3"></i><span id="filterBtnText">Filter</span></button>
                <a href="<?= BASE_URL ?>/sales/create" class="primary-btn"><i class="ri-file-list-line mr-3"></i>Add Sale</a>
                <button id="print-ladger" class="secondary-btn btn-sm"><i class="ri-printer-line mr-2"></i>Print</button>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12 hideOnPrint">
            <form action="<?= BASE_URL ?>/sales/view?type=search" method="POST" data-toggle="validator" id="saleForm">
                <div class="filter-container" id="filterContainer">
                    <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class=""> Search by Customer:</label>
                            <select name="customer_id" id="customer_id"  class="selectpicker" data-live-search="true" data-style="py-0">
                                <option value="" selected disabled>Select Customer</option>
                                <?php foreach ($customers as $customer) { ?>
                                    <option value="<?= $customer['external_user_id'] ?>"><?= $customer['fullName'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class=""> Search by Status:</label>
                            <select name="sale_status" id="sale_status"  data-style="py-0">
                                <option value="">Select</option>
                                <option value="delivered">Delivered</option>
                                <option value="completed">Completed</option>
                                <option value="pending">Pending</option>
                                <option value="cancel">Cancel</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="">Search by Date:</label>
                            <input type="date" id="sale_date" name="sale_date" >
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end pb-2">
                        <button type="submit" style="width: 100%;" id="searchBtn" class="primary-btn">Search</button>
                    </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
      <div class="row">
        <div class="col-lg-12">
            <div>
                <div class="card-body">
                    <div class="table-container p-0">
                        <?php if (!empty($sales)): ?>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Sale Number</th>
                                        <th>Invoice Number</th>
                                        <th>Customer</th>
                                        <th>Grand Total</th>
                                        <th>Paid</th>
                                        <th>Due</th>
                                        <th>Sale Status</th>
                                        <th>Sale Date</th>
                                        <th class="ladger-action">
                                            <div class="form-actions">
                                                Action
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sales as $sale):
                                        $customer = $extUser->getById($sale["customer_id"]);
                                    ?>
                                        <tr>
                                            <td><?= $sale["sale_id"] ?></td>
                                            <td><?= $sale["invoice_number"]?$sale["invoice_number"]:"-" ?></td>
                                            <td><?= $customer["fullName"] ? $customer["fullName"] : "-" ?></td>
                                            <td><?= $sale["gross_amount"] ? $sale["gross_amount"] : "-" ?></td>
                                            <td><?= $sale["credit"] ? $sale["credit"] : "-" ?></td>
                                            <td><?= $sale["balance"] ? $sale["balance"] : "-" ?></td>
                                            <td><?= $sale["sale_status"] ? $sale["sale_status"] : "-" ?></td>
                                            <td><?= date('d-m-Y', strtotime($sale["sale_date"])) ?></td>
                                            <td>
                                                <div class="form-actions">
                                                    <?php if (allows("sales_detail")) { ?>
                                                        <a class="primary-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Detail"
                                                            href="<?= BASE_URL ?>/sales/detail/<?= $sale['sale_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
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
                            <h5 class="empty-message"><?= empty($search) ? "No sales found." : "No sales found for this search." ?></h5>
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
        const sale_status = document.getElementById("sale_status");
        const customer_id = document.getElementById("customer_id");
        const sale_date = document.getElementById("sale_date");
        const searchBtn = document.getElementById("searchBtn");

        let filtersVisible = false;

        const clearFilters = () => {
            sale_status.value = "";
            customer_id.value = "";
            sale_date.value = "";
        }

        const hasFilters = () => {
            return sale_status.value || customer_id.value || sale_date.value;
        }

        <?php if (!empty($search)): ?>
            // If search is active, show filter open and set button to "Clear Filter"
            filtersVisible = true;
            filterContainer.classList.add("active");
            filterBtnText.textContent = "Clear Filter";
            // Clicking the button redirects to all sales
            toggleBtn.addEventListener("click", function() {
                window.location.href = "<?= BASE_URL ?>/sales/view";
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

        sale_status.addEventListener("change", toggleSearchButton);
        customer_id.addEventListener("change", toggleSearchButton);
        sale_date.addEventListener("input", toggleSearchButton);
        toggleSearchButton();
    });
</script>
<?php require_once __DIR__ . '/../layouts/footer.php' ?>
