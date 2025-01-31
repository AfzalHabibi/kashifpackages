<!-- header  -->
<?php 
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/Role.php';
 ?>
<?php title("Users"); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#view-brand').on('click', function() {
            var brandId = $(this).data('brand-id');

            // Fetch brand data using AJAX
            $.ajax({
                url: '<?= BASE_URL ?>/brands/singleBrand/' + brandId,
                method: 'GET',
                success: function(response) {
                    var brand = JSON.parse(response);

                    // Update modal content with the fetched brand data
                    $('#singleBrand .modal-body').html(`
                    <div class="row my-2">
                        <div class="col-md-6"><strong>Brand id</strong></div>
                        <div class="col-md-6">${brand.brandId}</div>
                    </div>
                    <hr>
                    <div class="row my-2">
                        <div class="col-md-6">Brand Name</div>
                        <div class="col-md-6">${brand.brandName}</div>
                    </div>
                    
                `);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching brand data:', error);
                }
            });
        });
    });
</script>
<!-- main -->
<?php
$Role = new Role();

?>
<div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="mb-3">User List</h4>
                    </div>
                    <a href="<?= BASE_URL?>/users/create" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add User</a>
                </div>
            </div>
            <!-- alert massages start -->
            <?php 
             if(isset($_SESSION["success_message"])){
             ?>
            <div class="alert col-md-6 text-white bg-success" role="alert">
                <div class="iq-alert-text"><?= $_SESSION["success_message"]?></div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <i class="ri-close-line"></i>
                </button>
            </div>
            <?php 
            unset($_SESSION["success_message"]);
            }else if(isset($_SESSION["error_message"])){?>
            <div class="alert col-md-6 text-white bg-denger" role="alert">
                <div class="iq-alert-text"><?= $_SESSION["error_message"]?></div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <i class="ri-close-line"></i>
                </button>
            </div>
            <?php
            unset($_SESSION["error_message"]);
             }?>
            <div class="col-lg-12">
                <div class="table-responsive rounded mb-3">
                <table class="data-table table mb-0 tbl-server-info">
                <? 
                if(empty($users)): ?>
                    <thead class="bg-white text-uppercase">
                        <tr class="ligth ligth-data">
                            <!-- <th>
                                <div class="checkbox d-inline-block">
                                    <input type="checkbox" class="checkbox-input" id="checkbox1">
                                    <label for="checkbox1" class="mb-0"></label>
                                </div>
                            </th> -->
                            <th>User Id</th>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created By</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="ligth-body">
                        <?php foreach($users as $user){
                            $role=$Role->getById($user["role_id"]);
                            ?>
                            <tr>
                                <td><?= $user["user_id"]?></td>
                                <td><?= $user["userName"]?></td>
                                <td><?= $user["email"]?></td>
                                <td><?= $role["name"]?></td>
                                <td><?= $user["created_by"] ? $user["created_by"]:"-" ?></td>
                            <td>
                                <div class="d-flex align-items-center list-action">
                                   
                                <a id="view-product" class="badge badge-info mr-2" data-toggle="modal" data-target="#singleProduct" data-placement="top" title="" data-original-title="View"
                                    href="#" data-product-id="<?= $user['user_id'] ?>">
                                    <i class="ri-eye-line mr-0"></i>
                                </a>
                                <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                href="<?= BASE_URL ?>/users/edit/<?= $user['user_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                href="<?= BASE_URL ?>/users/delete/<?= $user['user_id'] ?>" 
                                onclick="return confirm('Are you sure you want to delete this Users?')"><i class="ri-delete-bin-line mr-0"></i></a>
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
        <!-- Page end  -->
</div>






<!-- Modal show single brand -->





<div class="modal fade" id="singleBrand" tabindex="-1" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Brand Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Brand details will be dynamically inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>