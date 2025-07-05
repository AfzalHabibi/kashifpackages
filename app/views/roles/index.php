<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<?php 
?>
<?php title("Roles"); ?>

<!-- main -->
<div class="container-fluid pb-4 animate-fade-in">
        <div class="row">
            <div class="col-lg-12">
                        
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h3 class="text-left">Roles List</h3>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            
                    <a href="<?=BASE_URL?>/roles/create" class="primary-btn btn-sm"><i class="ri-file-list-line mr-3"></i>Add Role</a>

                        </div>
                    </div>
                </div>
                <hr class="m-1">
                <div class="card-body">
                        <div class="table-container p-0">
                            <?php if (!empty($roles)): ?>
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="checkbox d-inline-block">
                                                    <input maxlength="50" type="checkbox" class="checkbox-input" id="checkbox1">
                                                    <label for="checkbox1" class="mb-0"></label>
                                                </div>
                                            </th>
                                            <th>Role Id</th>
                                            <th>Role Name</th>
                                            <th>Role Descriptions</th>
                                             <th>
                                            <div class="form-actions">
                                                Action
                                            </div>
                                        </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($roles as $role): ?>
                                        <tr>

                                            <td>
                                                <div class="checkbox d-inline-block">
                                                    <input maxlength="50" type="checkbox" class="checkbox-input" id="checkbox2">
                                                    <label for="checkbox2" class="mb-0"></label>
                                                </div>
                                            </td>
                                            <td><?=$role["id"]?></td>
                                            <td><?=$role["name"]?></td>
                                            <td><?=$role["description"]?></td>
                                            <td>
                                                <div class="form-actions">
                                                <?php if(allows("roles_assign_permissions")){?>
                                                    <a class="badge badge-info mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Change Permissions"
                                                        href="<?= BASE_URL ?>/roles/assignPermissions/<?= $role['id'] ?>"><i class="ri-eye-line mr-0"></i>
                                                    </a>
                                                <?php } 
                                                if(allows("roles_edit") && strtolower($role['name']) !== 'admin'){?>
                                                    <a class="primary-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                    href="<?= BASE_URL ?>/roles/edit/<?= $role['id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                <?php } 
                                                if(allows("roles_delete") && strtolower($role['name']) !== 'admin'){?>
                                                    <a class="delete-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                    href="<?= BASE_URL ?>/roles/delete/<?= $role['id'] ?>" 
                                                    onclick="return confirm('Are you sure you want to delete this role?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                <?php }?>
                                                </div>

                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <h5 class="empty-message">No roles found.</h5>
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