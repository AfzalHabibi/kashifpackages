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
                        <a href="<?= BASE_URL ?>/quotations/print/<?=$quotation['quotationId']?>?type=bill" target="_blank" type="button" class="btn btn-primary btn-sm-dark mr-2">
                            <i class="ri-printer-line"></i> Print Bill
                        </a>
                        <a type="button" href="<?= BASE_URL ?>/quotations/print/<?=$quotation['quotationId']?>?type=tax" target="_blank" class="btn btn-primary btn-sm-dark mr-2">
                            <i class="ri-printer-line"></i> Print Tex Bill
                        </a>
                        <a href="<?= BASE_URL ?>/quotations/print/<?=$quotation['quotationId']?>?type=challan" target="_blank" type="button" class="btn btn-primary btn-sm-dark">
                            <i class="ri-file-download-line"></i> Print Challan
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <h5>Customer Details</h5>

                            <div class="table table-responsive table-sm table-stripped table-hover-sm">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Customer Name </th>
                                            <th scope="col">Customer Number </th>
                                            <th scope="col">Customer Email </th>
                                            <th scope="col">Customer Address </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?= $customer["fullName"]?$customer["fullName"]:"-" ?></td>
                                            <td><?= $customer["phone"]?$customer["phone"]:"-" ?></td>
                                            <td><?= $customer["email"]?$customer["email"]:"-" ?></td>
                                            <td><?= $customer["address"]?$customer["address"]:"-"  ?></td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-lg-12">
                            <h5>Quotation Details</h5>

                            <div class="table table-responsive table-sm table-stripped table-hover-sm">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Quotation ID</th>
                                            <th scope="col">Quotation Date</th>
                                            <th scope="col">Valid Until</th>
                                            <th scope="col">Quotation Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?= $quotation['quotationId'] ?></td>
                                            <td><?=date('d-m-Y', strtotime($quotation['quotation_date'])) ?></td>
                                            <td><?=date('d-m-Y', strtotime($quotation['valid_until'])) ?></td>
                                            <td>
                                                <span class="badge <?=
                                                        ($quotation['quotationStatus'] == 'pending') ? 'badge-danger' : (($quotation['quotationStatus'] == 'aproved') ? 'badge-success' : (($quotation['quotationStatus'] == 'cancel') ? 'badge-danger' : 'badge-secondary'))
                                                                    ?>">
                                                    <?= htmlspecialchars($quotation["quotationStatus"]) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <h5 class="mb-3">Quotation Summary</h5>
                            <div class="table table-responsive table-sm table-stripped table-hover-sm">
                                <table class="table">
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
                                        <?php if (!empty($quotationItems)) { ?>
                                            <?php foreach ($quotationItems as $quotationitem) { 
                                                $product=$productModel->getById($quotationitem["productId"])
                                                ?>
                                                <tr>
                                                    <th class="text-center" scope="row"><?= $quotationitem["quotationItemId"] ?></th>
                                                    <td>
                                                        <h6 class="mb-0"><?= $product["productName"] ?></h6>
                                                        <p class="mb-0"><?= $product["description"] ?></p>
                                                    </td>
                                                    <td class="text-center"><?= $product["ply"]?$product["ply"]:"-" ?></td>
                                                    <td class="text-center"><?= $product["size"]?$product["size"]:"-" ?></td>
                                                    <td class="text-center"><?= $quotationitem["quantity"]." ".$product["qtyUnit"] ?></td>
                                                    <td class="text-center"><?= CURRENCY_SYMBOL1 . " " . $quotationitem["sale_price"] ?></td>
                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $quotationitem["subTotal"] ?></b></td>
                                                </tr>
                                            <?php }
                                        } else { ?>
                                            <tr>
                                                <h3>Quotations are not Found</h3>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <b class="text-danger">Notes:</b>
                            <p class="mb-0"><?= $quotation["description"]?$quotation["description"]:"-" ?></p>
                        </div>
                    </div>
                    <div class="row mt-4 mb-3">
                        <div class="offset-lg-8 col-lg-4">
                            <div class="or-detail rounded">
                                <div class="p-3">
                                    <h5 class="mb-3">Quotation Details</h5>
                                    <div class="mb-2">
                                        <h6>Quotation Date</h6>
                                        <p><?=date('d-m-Y', strtotime($quotation['quotation_date'])) ?></p>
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
    <div class="row">
    <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Update Quotation</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/quotations/update/<?= $quotation['quotationId'] ?>" method="POST" data-toggle="validator">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Customer Name</label>
                                    <input maxlength="50"  readonly class="form-control-sm form-control" value="<?= $customer['fullName'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Quotation Number</label>
                                    <input maxlength="50" type="number" step="any" name="quotation_number" class="form-control-sm form-control" placeholder="Enter Quotation Number " value="<?= $quotation['quotation_number'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Quotation Date</label>
                                    <input maxlength="50" type="date" name="quotation_date" class="form-control-sm form-control currentDate" value="<?= $quotation['quotation_date'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Valid Until</label>
                                    <input maxlength="50" type="date" name="valid_until" class="form-control-sm form-control currentDate" value="<?= $quotation['valid_until'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Quotation Status </label>
                                    <select name="quotationStatus" class="selectpicker form-control-sm form-control" data-style="py-0">
                                        <option value="aproved" <?= $quotation['quotationStatus'] == 'aproved' ? 'selected' : '' ?>>Aproved</option>
                                        <option value="pending" <?= $quotation['quotationStatus'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="cancel" <?= $quotation['quotationStatus'] == 'cancel' ? 'selected' : '' ?>>Cancel</option>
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
                        <a href="<?= BASE_URL ?>/quotations/view" class="btn btn-danger btn-sm">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</script>
<?php require_once __DIR__ . '/../layouts/footer.php' ?>