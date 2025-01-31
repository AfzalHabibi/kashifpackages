<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<?php title("Quotaions"); ?>

<!-- header  -->

<!-- main -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/quotations/create" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add Quotation</a>
            </div>
        </div>
        <!-- alert messages start -->
        <?php
        if (isset($_SESSION["success_message"])) {
        ?>
            <div class="alert col-md-6 text-white bg-success" role="alert">
                <div class="iq-alert-text"><?= $_SESSION["success_message"] ?></div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <i class="ri-close-line"></i>
                </button>
            </div>
        <?php
            unset($_SESSION["success_message"]);
        } else if (isset($_SESSION["error_message"])) { ?>
            <div class="alert col-md-6 text-white bg-danger" role="alert">
                <div class="iq-alert-text"><?= $_SESSION["error_message"] ?></div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <i class="ri-close-line"></i>
                </button>
            </div>
        <?php
            unset($_SESSION["error_message"]);
        } ?>
        <!-- alert messages ends -->

        <div class="col-lg-12">
            <div class="table-responsive rounded mb-3">
                <?php if (!empty($quotations)): ?>
                    <table class="data-tables table mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th>Quotation ID</th>
                                <th>Order ID</th>
                                <th>Quotation Number</th>
                                <th>Quotation Date</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="ligth-body">
                            <?php foreach ($quotations as $quotation): ?>
                                <tr>
                                    <td><?= $quotation['quotationId'] ?></td>
                                    <td><?= $quotation['orderId'] ?></td>
                                    <td><?= $quotation['quotationNumber'] ?></td>
                                    <td><?= $quotation['quotationDate'] ?></td>
                                    <td><?= $quotation['totalAmount'] ?></td>
                                    <td><?= $quotation['status'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center list-action">
                                            <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                href="<?= BASE_URL ?>/quotations/edit/<?= $quotation['quotationId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                            <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                href="<?= BASE_URL ?>/quotations/delete/<?= $quotation['quotationId'] ?>"
                                                onclick="return confirm('Are you sure you want to delete this quotation?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <h2>No quotations found.</h2>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>