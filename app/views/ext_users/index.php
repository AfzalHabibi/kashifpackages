<!-- header  -->
<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/User.php';

?>
<?php title($usertype); ?>
<!-- main -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="mb-3"><?= $usertype ?> List</h4>
                </div>
                <a href="<?= BASE_URL ?>/ext_users/create?type=<?= $usertype ?>" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>Add <?= $usertype ?></a>
            </div>
        </div>
        <!-- alert massages start -->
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
            <div class="alert col-md-6 text-white bg-denger" role="alert">
                <div class="iq-alert-text"><?= $_SESSION["error_message"] ?></div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <i class="ri-close-line"></i>
                </button>
            </div>
        <?php
            unset($_SESSION["error_message"]);
        } ?>
        <div class="col-lg-12">
            <?php
            if (!empty($ext_users)) { ?>
                <div class="table-responsive rounded mb-3">

                    <table class="data-table table mb-0 tbl-server-info">

                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <!-- <th>
                                <div class="checkbox d-inline-block">
                                    <input type="checkbox" class="checkbox-input" id="checkbox1">
                                    <label for="checkbox1" class="mb-0"></label>
                                </div>
                            </th> -->
                                <th> Id</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Address</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="ligth-body">
                            <?php
                            $User = new User();

                            foreach ($ext_users as $user) {
                                $userName = $User->getById($user["created_by"]);
                            ?>
                                <tr>
                                    <td><?= $user["ext_userId"] ?></td>
                                    <td><?= $user["fullName"] ? $user["fullName"] : "-" ?></td>
                                    <td><?= $user["email"] ? $user["email"] : "-" ?></td>
                                    <td><?= $user["phone"] ? $user["phone"] : "-" ?></td>
                                    <td><?= $user["address"] ? $user["address"] : "-" ?></td>
                                    <td><?= $userName["userName"] ? $userName["userName"] : "-" ?></td>
                                    <td>
                                        <div class="d-flex align-items-center list-action">

                                            <a id="view-product" class="badge badge-info mr-2" data-toggle="modal" data-target="#singleProduct" data-placement="top" title="" data-original-title="View"
                                                href="#" data-product-id="<?= $user['ext_userId'] ?>">
                                                <i class="ri-eye-line mr-0"></i>
                                            </a>
                                            <a class="badge bg-success mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"
                                                href="<?= BASE_URL ?>/ext_users/edit/<?= $user['ext_userId'] ?>"><i class="ri-pencil-line mr-0"></i></a>
                                            <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                href="<?= BASE_URL ?>/ext_users/delete/<?= $user['ext_userId'] ?>?type=<?= $user['usertype'] ?>"
                                                onclick="return confirm('Are you sure you want to delete this <?= $user['usertype'] ?>?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>

                        </tbody>

                    </table>

                </div>
            <?php } else { ?>
                <h3 class="text-center"><?= $usertype ?> not Found</h3>
            <?php } ?>
        </div>
    </div>
    <!-- Page end  -->
</div>





<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>