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
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
        <a href="<?= BASE_URL ?>/products/production?type=addProduction" class="btn btn-primary btn-sm add-list">
            <i class="las la-plus mr-3"></i>Add Production
        </a>
    </div>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title text-center">  
                        <h4 class="card-title text-center">Recipies List</h4> 
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($product_recipes)): ?>
                            <table class="data-tables table mb-0 tbl-server-info">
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
                                        $newProductId = $product_recipe["newProductId"];
                                        if (isset($processedRecipes[$newProductId])) {
                                            continue; // Skip duplicate entries
                                        }

                                        $created_by = $user->getById($product_recipe["created_by"])["userName"];
                                        $rawProducts = $product->getRawProduct_recipes($newProductId);
                                        ++$sr;
                                        $processedRecipes[$newProductId] = true; // Mark as processed
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $product->getById($newProductId)["productName"] ?></td>
                                            <td>
                                                <div class="json-data">
                                                    <?php foreach ($rawProducts as $item) { ?>
                                                        <div class="json-item">
                                                            <span class="json-key"><?= $product->getById($item["rawProductId"])["productName"] ?>: </span>
                                                            <span class="json-value"><?= $item["quantity_required"] . " " . $product->getById($item["rawProductId"])["qtyUnit"] ?></span>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                            <a href="<?= BASE_URL?>/products/raw_products?id=<?=$newProductId?>"  type="button" class="btn btn-primary btn-sm mt-2" >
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