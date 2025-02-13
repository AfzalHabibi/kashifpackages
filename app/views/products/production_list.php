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
            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">Recipies List</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/products/production?type=addProduction" class="btn btn-primary btn-sm add-list">
                                <i class="ri-file-list-line mr-3"></i>Add Production
                            </a>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($product_recipes)): ?>
                            <table class="data-tables table table-striped table-sm table-hover">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Product Name</th>
                                        <th>Raw Products: Qunatity</th>
                                        <th>Created By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">
                                    <?php
                                    $user = new User;
                                    $product = new Product;
                                    $sr = 0;
                                    $processedRecipes = [];

                                    foreach ($product_recipes as $product_recipe) {
                                        $product_id = $product_recipe["product_id"];
                                        if (isset($processedRecipes[$product_id])) {
                                            continue; // Skip duplicate entries
                                        }

                                        $created_by = $user->getById($product_recipe["created_by"])["user_name"];
                                        $rawProducts = $product->getRawProduct_recipes($product_id);
                                        ++$sr;
                                        $processedRecipes[$product_id] = true; // Mark as processed
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $product->getById($product_id)["product_name"] ?></td>
                                            <td>
                                                <div class="json-data">
                                                    <?php foreach ($rawProducts as $item) { ?>
                                                        <div class="json-item">
                                                            <span class="json-key"><?= $product->getById($item["child_product_id"])["product_name"] ?>: </span>
                                                            <span class="json-value"><?= $item["quantity_required"] . " " . $product->getById($item["child_product_id"])["qty_unit"] ?></span>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <a href="<?= BASE_URL ?>/products/raw_products?id=<?= $product_id ?>" type="button" class="btn btn-primary btn-sm mt-2">
                                                    Execute
                                                </a>
                                            </td>

                                        </tr>
                                    <?php } ?>
                                </tbody>

                            </table>
                        <?php else: ?>
                            <h5 class="text-center">No product Recipies found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>