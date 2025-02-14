<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Execution List"); ?>
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-lg-12">
            <div class="card ">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left">Execution List</h5>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($allproduction_plan_execuations)): ?>
                            <table class="data-ttables table table-striped table-sm table-hover">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Product Name</th>
                                        <th>Created Quantity</th>
                                        <th>Execution Date</th>
                                        <th>Description</th>
                                        <th>Created By</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">
                                    <?php
                                    $user = new User;
                                    $product = new Product;
                                    $sr = 0;
                                    foreach ($allproduction_plan_execuations as $item) {
                                        $production_plan = $product->getProduction_planById($item["production_plan_id"]);
                                        $product_id = $production_plan["product_id"] ?? null;
                                        $created_by = $user->getById($production_plan["created_by"])["user_name"] ?? 'Unknown';
                                        $product_name = $product_id ? $product->getById($product_id)["product_name"] : 'Unknown';
                                        ++$sr;
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= $product_name ?></td>
                                            <td><?= $item["quantity"] ?></td>
                                            <td><?= date("d-m-Y", strtotime($item["execution_date"])) ?></td>
                                            <td><?= $item["description"] ?></td>
                                            <td><?= $created_by ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <h5 class="text-center">No production execution found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>
