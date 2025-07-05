<!-- header  -->
<?php 
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/Role.php';
 ?>
<?php title("Users"); ?>

<?php
$Role = new Role();

?>
<div class="container-fluid pb-4 animate-fade-in">
        <div class="row">
            <div class="col-lg-12">
                        
            <div class="card p-3">
                <div class="row">
                    <div class="col-6">
                        <h3 class="text-left">Users List</h3>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            
                    <a href="<?= BASE_URL?>/users/create" class="primary-btn btn-sm"><i class="ri-file-list-line mr-3"></i>Add User</a>

                        </div>
                    </div>
                </div>
                <hr class="m-1">
                <div class="card-body">
                        <div class="table-container p-0">
                        <?php if (!empty($users)): ?>
                             <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Sr#</th>
                                        <th>User Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Last Login</th>
                                        <th>Status</th>
                                         <th>
                                            <div class="form-actions">
                                                Action
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT; // Calculate the starting Sr# based on the current page
                                    foreach ($users as $user):
                                        $sr += 1;
                                        $role = $Role->getById($user["role_id"]);
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $user["user_name"] ?></td>
                                            <td><?= $user["email"] ?></td>
                                            <td><?= $role["name"] ?></td>
                                            <td><?= $user["last_login_date"] ? date('Y-m-d H:i', strtotime($user["last_login_date"])) : '-' ?></td>
                                            <td><span class="badge <?= $user["active"] ? 'bg-success' : 'bg-danger' ?>"><?= $user["active"] ? 'Active' : 'Inactive' ?></span></td>
                                            <td>
                                                <div class="form-actions">
                                                    <?php if (allows("users_edit") && $_SESSION['user_name']=="admin") { ?>
                                                        <a class="primary-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/users/edit/<?= $user['user_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php }
                                                    if (allows("users_delete") && $user["user_name"] !== 'admin') { ?>
                                                        <a class="delete-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/users/delete/<?= $user['user_id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this user?')"><i class="ri-delete-bin-line mr-0"></i></a>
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
                            <h5 class="empty-message">No users found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>