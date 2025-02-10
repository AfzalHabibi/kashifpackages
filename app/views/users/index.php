<!-- header  -->
<?php 
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/Role.php';
 ?>
<?php title("Users"); ?>

<?php
$Role = new Role();

?>
<div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                    <a href="<?= BASE_URL?>/users/create" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Add User</a>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title text-center">  
                            <h4 class="card-title text-center">Users List</h4> 
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive rounded mb-3">
                            <table class="data-table table mb-0 tbl-server-info">
                            <? 
                            
                            if(empty($users)): 
                                
                            ?>
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>User Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Created By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">
                                    <?php 
                                    $sr=0;
                                    foreach($users as $user){
                                        $role=$Role->getById($user["role_id"]);
                                        $sr+=1;
                                        ?>
                                        <tr>
                                            <td><?= $sr?></td>
                                            <td><?= $user["userName"]?></td>
                                            <td><?= $user["email"]?></td>
                                            <td><?= $role["name"]?></td>
                                            <td><?= $user["created_by"] ? $user["created_by"]:"-" ?></td>
                                        <td>
                                            <div class="d-flex align-items-center list-action">
                                            <?php if(allows("users_edit")){?>
                                            <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                            href="<?= BASE_URL ?>/users/edit/<?= $user['user_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                            <?php } if(allows("user_delete")){?>
                                            <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                            href="<?= BASE_URL ?>/users/delete/<?= $user['user_id'] ?>" 
                                            onclick="return confirm('Are you sure you want to delete this Users?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                            <?php }?>
                                            </div>
                                        </td>
                                        </tr>
                                    <?php }?>
                                    
                                </tbody>
                                <? else: ?>
                                    <!-- <tr>User not Found</tr> -->
                                <? endif; ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
</div>




<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>