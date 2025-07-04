<!-- header  -->
<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/User.php';
?>
<?php title($usertype); ?>
<!-- main -->
<div class="container-fluid pb-4 animate-fade-in">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left"><?= $usertype == "customer" ? "Customers" : "Vendors" ?> List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/customers/create?type=<?= $usertype ?>" class="btn btn-primary btn-sm"><i class="las la-plus mr-3"></i>Add <span style="text-transform: capitalize;"><?= $usertype ?></span></a>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-1">
                <div class="card-body">
                    <?php
                    if (!empty($ext_users)) { ?>
                        <div class="table-container">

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
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                                    foreach ($ext_users as $user) {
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
                                                    <?php if (allows("parties_customers_ledger")||allows("parties_vendors_ledger")) { ?>
                                                    <a class="badge bg-info mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Ledger"
                                                        href="<?= BASE_URL ?>/customers/ledger/<?= $user['external_user_id'] ?>"><i class="ri-file-list-line mr-0"></i></a>
                                                    <?php } ?>
                                                    <?php if (allows("parties_customers_edit")||allows("parties_vendors_edit")) { ?>
                                                        <a class="edit-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/customers/edit/<?= $user['external_user_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php } ?>
                                                    <?php if (allows("parties_customers_delete") || allows("parties_vendors_delete")) { ?>
                                                        <a class="delete-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/customers/delete/<?= $user['external_user_id'] ?>?type=<?= $user['usertype'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this <?= $user['usertype'] ?>?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>

                            </table>
                            <?php if ($totalPages > 1): ?>
                                <nav aria-label="Page navigation">
                                    <ul class="pagination" style=" justify-self: end;">
                                        <?php if ($currentPage > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage - 1 ?>&type=<?= $usertype ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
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
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        </div>
                    <?php } else { ?>
                        <h5 class="text-center"><?= $usertype ?> not Found</h5>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>