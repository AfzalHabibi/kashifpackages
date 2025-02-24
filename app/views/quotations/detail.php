<?php
require_once __DIR__ . '/../layouts/header.php';
$productModel = new Product;
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-block card-stretch card-height print rounded">
                <div class="card-header d-flex justify-content-between bg-primary header-invoice">
                    <div class="iq-header-title">
                        <h4 class="card-title mb-0">Quotation Number: <?= $quotation["quotation_number"] ?></h4>
                    </div>
                    <div class="invoice-btn">
                        <a href="<?= BASE_URL ?>/quotations/print/<?=$quotation['quotation_id']?>?type=bill" target="_blank" type="button" class="btn btn-secondary btn-sm-dark mr-2">
                            <i class="ri-printer-line"></i> Print Bill
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="d-flex">
                                <p><small>Quotation# </small> <strong class="text-dark"><?= $quotation["quotation_id"] ?></strong></p>
                                <p class="ml-3"><small>Date</small> <strong class="text-dark"><?= date('j F, Y', strtotime($quotation["quotation_date"])) ?></strong></p>
                            </div>
                            <div class="d-flex">
                                <p><small>Customer</small> <strong class="text-dark"><?= $customer["fullName"] ? $customer["fullName"] : "-" ?></strong></p>
                                <p class="ml-3"><small>Customer Number </small> <strong class="text-dark"><?= $customer["phone"] ? $customer["phone"] : "-" ?></strong></p>
                                <p class="ml-3"><small>Customer Email </small> <strong class="text-dark"><?= $customer["email"] ? $customer["email"] : "-" ?></strong></p>
                                <p class="ml-3"><small>Address </small> <strong class="text-dark"><?= $customer["address"] ? $customer["address"] : "-" ?></strong></p>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <div class="header-title">
                                        <h4 class="card-title text-dark">Update Quotation</h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <form action="<?= BASE_URL ?>/quotations/update/<?= $quotation['quotation_id'] ?>" method="POST" data-toggle="validator">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Customer Name</label>
                                                    <input maxlength="50" readonly class="form-control-sm form-control" value="<?= $customer['fullName'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Quotation Number</label>
                                                    <input maxlength="50" type="number" step="any" name="quotation_number" class="form-control-sm form-control" placeholder="Enter Quotation Number" value="<?= $quotation['quotation_number'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Quotation Date</label>
                                                    <input maxlength="50" type="date" name="quotation_date" class="form-control-sm form-control" value="<?= date('Y-m-d', strtotime($quotation['quotation_date'])) ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Valid Until</label>
                                                    <input maxlength="50" type="date" name="valid_until" class="form-control-sm form-control" value="<?= date('Y-m-d', strtotime($quotation['valid_until'])) ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Quotation Status </label>
                                                    <select name="quotation_status" class="selectpicker form-control-sm form-control" data-style="py-0">
                                                        <option value="aproved" <?= $quotation['quotation_status'] == 'aproved' ? 'selected' : '' ?>>Aproved</option>
                                                        <option value="pending" <?= $quotation['quotation_status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                        <option value="cancel" <?= $quotation['quotation_status'] == 'cancel' ? 'selected' : '' ?>>Cancel</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Description</label>
                                                    <textarea class="form-control-sm form-control" name="description" rows="2"><?= $quotation['description'] ?></textarea>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm mr-0">Update Quotation</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <h5 class="mb-3">Quotation Summary</h5>
                            <div class="table-responsive-sm">
                                <table class="table">
                                    <?php if (!empty($quotationItems)) { ?>
                                        <thead>
                                            <tr>
                                                <th class="text-center" scope="col">#</th>
                                                <th scope="col">Product</th>
                                                <th class="text-center" scope="col">Ply</th>
                                                <th class="text-center" scope="col">Size</th>
                                                <th class="text-center" scope="col">Quantity</th>
                                                <th class="text-center" scope="col">Price</th>
                                                <th class="text-center" scope="col">Sub Totals</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($quotationItems as $quotationitem) { 
                                                $product = $productModel->getById($quotationitem["product_id"]);
                                            ?>
                                                <tr>
                                                    <th class="text-center" scope="row"><?= $quotationitem["quotation_item_id"] ?></th>
                                                    <td>
                                                        <h6 class="mb-0"><?= $product["product_name"] ?></h6>
                                                        <p class="mb-0"><?= $product["description"] ?></p>
                                                    </td>
                                                    <td class="text-center"><?= $product["ply"] ? $product["ply"] : "-" ?></td>
                                                    <td class="text-center"><?= $product["size"] ? $product["size"] : "-" ?></td>
                                                    <td class="text-center"><?= $quotationitem["quantity"] . " " . $product["qty_unit"] ?></td>
                                                    <td class="text-center"><?= CURRENCY_SYMBOL1 . " " . $quotationitem["sale_price"] ?></td>
                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $quotationitem["sub_total"] ?></b></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    <?php
                                    } else { ?>
                                    <tr><td colspan="5" class="text-center">Quotations are not Found</td></tr>
                                    <?php } ?>
                                </table>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <b class="text-danger">Notes:</b>
                            <p class="mb-0"><?= $quotation["description"] ? $quotation["description"] : "-" ?></p>
                        </div>
                    </div>
                    <div class="row mt-4 mb-3">
                        <div class="offset-lg-8 col-lg-4">
                            <div class="or-detail rounded">
                                <div class="p-3">
                                    <h5 class="mb-3">Quotation Details</h5>
                                    <div class="mb-2">
                                        <h6>Quotation Date</h6>
                                        <p><?= date('d-m-Y', strtotime($quotation['quotation_date'])) ?></p>
                                    </div>
                                </div>
                                <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                    <h6>Total</h6>
                                    <h3 class="text-primary font-weight-700"><?= CURRENCY_SYMBOL1 . " " . $quotation["gross_amount"] ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php' ?>