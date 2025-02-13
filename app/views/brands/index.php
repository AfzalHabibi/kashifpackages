<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php';
$BaseModel = new BaseModel();
?>
<?php title("Brands"); ?>
<!-- main -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">Brands List</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <?php if (allows("brands_create")) { ?>

                                <a href="<?= BASE_URL ?>/brands/create" class="btn btn-primary btn-sm add-list"><i class="ri-file-list-line mr-3"></i>Add Brand</a>
                            <?php } ?>

                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table table-responsive table-sm table-stripped table-hover rounded mb-3">
                        <?php if (!empty($brands)): ?>
                            <table class="data-tables table mb-0 tbl-server-info">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Brand Id</th>
                                        <th>Brand Name</th>
                                        <th>Created By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">

                                    <?php foreach ($brands as $brand):
                                        $created_by = $BaseModel->getUserNameById($brand["created_by"]);

                                    ?>
                                        <tr>
                                            <td><?= $brand["brandId"] ?></td>
                                            <td><?= $brand["brandName"] ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                    <?php if (allows("brands_edit")) { ?>
                                                        <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/brands/edit/<?= $brand['brandId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php } ?>
                                                    <?php if (allows("brands_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/brands/delete/<?= $brand['brandId'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this brand?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <h5 class="text-center">No brands found.</h5>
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