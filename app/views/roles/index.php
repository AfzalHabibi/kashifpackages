<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<?php 
?>
<?php title("Roles"); ?>

<!-- main -->
<div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                        
            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">Roles List</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            
                    <a href="<?=BASE_URL?>/roles/create" class="btn btn-primary btn-sm add-list"><i class="ri-file-list-line mr-3"></i>Add Role</a>

                        </div>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                        <div class="table-responsive rounded mb-3">
                            <?php if (!empty($roles)): ?>
                                <table class="data-ttables table table-striped table-sm table-hover">
                                    <thead class="bg-white text-uppercase">
                                        <tr class="ligth ligth-data">
                                            <th>
                                                <div class="checkbox d-inline-block">
                                                    <input maxlength="50" type="checkbox" class="checkbox-input" id="checkbox1">
                                                    <label for="checkbox1" class="mb-0"></label>
                                                </div>
                                            </th>
                                            <th>Role Id</th>
                                            <th>Role Name</th>
                                            <th>Role Descriptions</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="ligth-body">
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
                                                <div class="d-flex align-items-center list-action">
                                                <?php if(allows("roles_assign_permissions")){?>
                                                    <a class="badge badge-info mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Change Permissions"
                                                        href="<?= BASE_URL ?>/roles/assignPermissions/<?= $role['id'] ?>"><i class="ri-eye-line mr-0"></i>
                                                    </a>
                                                <?php } 
                                                if(allows("roles_edit") && strtolower($role['name']) !== 'admin'){?>
                                                    <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                    href="<?= BASE_URL ?>/roles/edit/<?= $role['id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                <?php } 
                                                if(allows("roles_delete") && strtolower($role['name']) !== 'admin'){?>
                                                    <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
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
                                <h5 class="text-center">No roles found.</h5>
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