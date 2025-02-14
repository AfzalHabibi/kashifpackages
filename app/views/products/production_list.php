<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<style>
    .json-data {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #e9ecef;
    }
    .json-item {
        display: flex;
        margin-bottom: 5px;
        gap: 10px;
    }
</style>
<!-- main -->
<?php title("Production Plan"); ?>
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-lg-12">
            <div class="card ">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left">Production Plans List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/production/create" class="btn btn-primary btn-sm add-list">
                                <i class="ri-file-list-line mr-3"></i>Add Production
                            </a>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($allProduction_plans)): ?>
                            <table class="data-tables table table-striped table-sm table-hover">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Product Name</th>
                                        <th>Raw Products: Quantity</th>
                                        <th>Created By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">
                                    <?php
                                    $user = new User;
                                    $product = new Product;
                                    $sr = 0;

                                    foreach ($allProduction_plans as $production_plan) {
                                        $product_id = $production_plan["product_id"];
                                        $created_by = $user->getById($production_plan["created_by"])["user_name"];
                                        $rawProducts = $product->getAllProduction_plan_items($production_plan["production_plan_id"]);
                                        ++$sr;
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $product->getById($product_id)["product_name"] ?></td>
                                            <td>
                                                <div class="json-data">
                                                    <?php foreach ($rawProducts as $item) { ?>
                                                        <div class="json-item">
                                                            <span class="json-key"><?= $product->getById($item["raw_product_id"])["product_name"] ?>: </span>
                                                            <span class="json-value"><?= $item["quantity_required"] . " " . $product->getById($item["raw_product_id"])["qty_unit"] ?></span>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                            <?php if (allows("production_execution")) { ?>
                                                <a data-toggle="modal" data-target="#executeProductionModal" class="btn btn-primary btn-sm mt-2 execute text-white"
                                                    data-product_name="<?= $product->getById($product_id)["product_name"] ?>"
                                                    data-production_plan_id="<?= $production_plan["production_plan_id"] ?>">Execute</a>
                                                    <?php } if (allows("production_edit")) { ?>
                                                        <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                            href="<?= BASE_URL ?>/production/edit/<?= $production_plan["production_plan_id"] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                                    <?php }
                                                    if (allows("production_delete")) { ?>
                                                        <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                            href="<?= BASE_URL ?>/production/delete/<?= $production_plan["production_plan_id"] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this product?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                    <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <h5 class="text-center">No production plans found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>

<!-- Execute Production Modal -->
<div class="modal fade" id="executeProductionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Execute Production</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="executeProductionForm" action="<?= BASE_URL ?>/production/execute_production" method="post" data-toggle="validator">
                    <input type="hidden" name="production_plan_id" id="production_plan_id">
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Product Name</label>
                            <input readonly id="product_name" class="form-control-sm form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Quantity *</label>
                            <input type="number" name="quantity" placeholder="Enter Execution Quantity" class="form-control-sm form-control" required maxlength="20">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Production Date </label>
                            <input type="date" name="execution_date" class="form-control-sm form-control currentDate">
                        </div>
                        <div class="form-group col-12">
                            <label>Description </label>
                            <textarea class="form-control-sm form-control" maxlength="100" name="description" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Execute Production</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const executeButtons = document.querySelectorAll('.execute');
        executeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const productName = this.getAttribute('data-product_name');
                const productionPlanId = this.getAttribute('data-production_plan_id');
                
                document.getElementById('product_name').value = productName;
                document.getElementById('production_plan_id').value = productionPlanId;
            });
        });
    });
</script>