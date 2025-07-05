<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php';
$BaseModel = new BaseModel();
?>
<?php title("Brands"); ?>
<!-- main -->
<div class="container-fluid pb-4 animate-fade-in">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h3 class="text-left">Brands List</h3>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <?php if (allows("brands_create")) { ?>
                                <a href="<?= BASE_URL ?>/brands/create" class="primary-btn btn-sm"><i class="ri-file-list-line mr-3"></i>Add Brand</a>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-1">
                <div class="card-body">
                    <div class="table-container p-0">
                        <?php if (!empty($brands)): ?>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Brand Id</th>
                                        <th>Brand Name</th>
                                        <th>Created By</th>
                                         <th>
                                            <div class="form-actions">
                                                Action
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php foreach ($brands as $brand):
                                        $created_by = $BaseModel->getUserNameById($brand["created_by"]);

                                    ?>
                                        <tr>
                                            <td><?= $brand["brand_id"] ?></td>
                                            <td><?= $brand["brand_name"] ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="form-actions">
                                                    <?php if (allows("brands_edit")) { ?>
                                                        <a class="primary-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/brands/edit/<?= $brand['brand_id'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php } ?>
                                                    <?php if (allows("brands_delete")) { ?>
                                                        <a class="delete-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/brands/delete/<?= $brand['brand_id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this brand?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <h5 class="empty-message">No brands found.</h5>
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