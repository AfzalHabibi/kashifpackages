<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/User.php';
?>
<?php title($usertype); ?>
<style>
    .filter-container {
        display: none;
        transition: all 0.3s ease-in-out;
    }
    .filter-container.active {
        display: block;
    }
    .pointer {
        cursor: pointer !important;
    }
</style>
<div class="container-fluid pb-4 animate-fade-in">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mt-4 p-3">
                <div class="row">
                    <div class="col-6">
                        <h3 class="text-left"><?= empty($search) ? ($usertype == "customer" ? "Customers" : "Vendors") . " List" : "Filtered " . ($usertype == "customer" ? "Customers" : "Vendors") ?></h3>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <button type="button" id="toggleFilter" class="secondary-outline-btn"><i class="ri-filter-line mr-3"></i><span id="filterBtnText">Filter</span></button>
                            <a href="<?= BASE_URL ?>/customers/create?type=<?= $usertype ?>" class="primary-btn btn-sm"><i class="las la-plus mr-3"></i>Add <span style="text-transform: capitalize;"><?= $usertype ?></span></a>
                            
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 hideOnPrint">
                        <form action="<?= BASE_URL ?>/customers/view?type=search" method="GET" id="extUserFilterForm">
                            <input type="hidden" name="type" value="<?= htmlspecialchars($usertype) ?>">
                            <div class="filter-container" id="filterContainer">
                                <div class="row">
                                    <div class="col-md-9">
                                        <div class="form-group">
                                            <label>Search by Name, Email, Phone, or Address:</label>
                                            <input type="text" name="search" id="searchInput" value="<?= htmlspecialchars($search ?? '') ?>">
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
                <div class="card-body">
                    <?php if (!empty($ext_users)): ?>
                        <div class="table-container p-0">
                            <table class="data-table table mb-0 tbl-server-info">
                                <thead>
                                    <tr>
                                        <th>Sr#</th>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Address</th>
                                        <th>Created By</th>
                                        <th>
                                            <div class="form-actions">
                                                Action
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $User = new User();
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT;
                                    foreach ($ext_users as $user):
                                        $userName = $User->getById($user["created_by"]);
                                        $sr += 1;
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $user["fullName"] ? $user["fullName"] : "-" ?></td>
                                            <td><?= $user["email"] ? $user["email"] : "-" ?></td>
                                            <td><?= $user["phone"] ? $user["phone"] : "-" ?></td>
                                            <td><?= $user["address"] ? $user["address"] : "-" ?></td>
                                            <td><?= $userName["user_name"] ? $userName["user_name"] : "-" ?></td>
                                            <td>
                                                <div class="form-actions">
                                                    <?php if (allows("parties_customers_ledger") || allows("parties_vendors_ledger")): ?>
                                                        <a class="primary-outline-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Ledger"
                                                            href="<?= BASE_URL ?>/customers/ledger/<?= $user['external_user_id'] ?>"><i class="ri-file-list-line mr-0"></i></a>
                                                    <?php endif; ?>
                                                    <?php if (allows("parties_customers_edit") || allows("parties_vendors_edit")): ?>
                                                        <a class="primary-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/customers/edit/<?= $user['external_user_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php endif; ?>
                                                    <?php if (allows("parties_customers_delete") || allows("parties_vendors_delete")): ?>
                                                        <a class="delete-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/customers/delete/<?= $user['external_user_id'] ?>?type=<?= $user['usertype'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this <?= $user['usertype'] ?>?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                    <?php endif; ?>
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
                                                <a class="page-link" href="?page=<?= $currentPage - 1 ?>&type=<?= $usertype ?>" aria-label="Previous">
                                                    <span aria-hidden="true">«</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                        <li class="page-item <?= $currentPage == 1 ? 'active' : '' ?>"><a class="page-link" href="?page=1&type=<?= $usertype ?>">1</a></li>
                                        <?php if ($currentPage > 3): ?>
                                            <li class="page-item"><span class="page-link">...</span></li>
                                        <?php endif; ?>
                                        <?php for ($i = max(2, $currentPage - 1); $i <= min($totalPages - 1, $currentPage + 1); $i++): ?>
                                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                                <a class="page-link" href="?page=<?= $i ?>&type=<?= $usertype ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>
                                        <?php if ($currentPage < $totalPages - 2): ?>
                                            <li class="page-item"><span class="page-link">...</span></li>
                                        <?php endif; ?>
                                        <li class="page-item <?= $currentPage == $totalPages ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $totalPages ?>&type=<?= $usertype ?>"><?= $totalPages ?></a></li>
                                        <?php if ($currentPage < $totalPages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage + 1 ?>&type=<?= $usertype ?>" aria-label="Next">
                                                    <span aria-hidden="true">»</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <h5 class="empty-message"><?= empty($search) ? ($usertype == "customer" ? "No customers found." : "No vendors found.") : "No " . ($usertype == "customer" ? "customers" : "vendors") . " found for this search." ?></h5>
                    <?php endif; ?>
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
    const searchInput = document.getElementById("searchInput");
    const searchBtn = document.getElementById("searchBtn");

    let filtersVisible = false;

    const clearFilters = () => {
        searchInput.value = "";
    }

    const hasFilters = () => {
        return searchInput.value.trim() !== "";
    }

    <?php if (!empty($search)): ?>
        // If search is active, show filter open and set button to "Clear Filter"
        filtersVisible = true;
        filterContainer.classList.add("active");
        filterBtnText.textContent = "Clear Filter";
        // Clicking the button redirects to all customers/vendors
        toggleBtn.addEventListener("click", function() {
            window.location.href = "<?= BASE_URL ?>/customers/view?type=<?= $usertype ?>";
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

    searchInput.addEventListener("input", toggleSearchButton);
    toggleSearchButton();
});
</script>
<?php require_once __DIR__ . '/../layouts/footer.php' ?>