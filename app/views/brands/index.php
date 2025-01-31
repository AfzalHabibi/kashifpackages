

<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php';
$BaseModel = new BaseModel();
?>
<?php title("Brands"); ?>
<!-- main -->
<div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="d-flex  flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                   
                    <a href="<?=BASE_URL?>/brands/create" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add Brand</a>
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
            <!-- alert massages ends -->

            <div class="col-lg-12">
                <div class="table-responsive rounded mb-3">
                <?php if (!empty($brands)): ?>
                    <table class="data-tables table mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th>
                                    <div class="checkbox d-inline-block">
                                        <input type="checkbox" class="checkbox-input" id="checkbox1">
                                        <label for="checkbox1" class="mb-0"></label>
                                    </div>
                                </th>
                                <th>Brand Id</th>
                                <th>Brand Name</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="ligth-body">
                            
                            <?php  foreach($brands as $brand):
                            $created_by = $BaseModel->getUserNameById($brand["created_by"]);
                                
                                ?>
                            <tr>

                                <td>
                                    <div class="checkbox d-inline-block">
                                        <input type="checkbox" class="checkbox-input" id="checkbox2">
                                        <label for="checkbox2" class="mb-0"></label>
                                    </div>
                                </td>
                                <!-- <td>
                                    <div class="d-flex align-items-center">
                                        <img src="../assets/images/table/brand/01.jpg" class="img-fluid rounded avatar-50 mr-3" alt="image">
                                        <div>
                                            Organic Cream
                                            <p class="mb-0"><small>This is test brand</small></p>
                                        </div>
                                    </div>
                                </td> -->
                                <td><?=$brand["brandId"]?></td>
                                <td><?=$brand["brandName"]?></td>
                                <td><?=$created_by?></td>
                                <td>
                                    <div class="d-flex align-items-center list-action">
                                        <!-- <a id="view-brand" class="badge badge-info mr-2" data-toggle="modal" data-target="#singleBrand" data-placement="top" title="" data-original-title="View"
                                            href="#" data-brand-id="">
                                            <i class="ri-eye-line mr-0"></i>
                                        </a> -->
                                        <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                        href="<?= BASE_URL ?>/brands/edit/<?= $brand['brandId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                        href="<?= BASE_URL ?>/brands/delete/<?= $brand['brandId'] ?>" 
                                        onclick="return confirm('Are you sure you want to delete this brand?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <h2>No brands found.</h2>
                <?php endif; ?>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>



    <!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>