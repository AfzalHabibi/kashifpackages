<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purchase Bill</title>

    <!-- Favicon -->
    
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/backende209.css?v=1.0.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/fontawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/remixicon/fonts/remixicon.css">
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                '../../../../../../www.googletagmanager.com/gtm5445.html?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-WNGH9RL');
        window.tag_manager_event = 'dashboard-free-preview';
        window.tag_manager_product = 'Posdash';
    </script>
    <!-- End Google Tag Manager -->
</head>
<?php
require_once __DIR__ . '/../../../app/models/User.php';
$userModel = new User();
$productModel = new Product;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $user = $userModel->getById($user_id);
    $formattedDate = date('j F, Y', strtotime($user["created_at"]));
}
?>
<?php

function allows($permission)
{
    $Gate = new Gate;
    return $Gate->allows($permission);
}
function title($title)
{
    // Escape the title to prevent JS injection or syntax errors
    // $escapedTitle =   htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $fTitle = "Kashifpackages | $title";
    echo "<script>document.getElementById('title').innerText = '$fTitle';</script>";
}

?>
<?php
$productModel = new Product;
?>
<style>
    .Print-container {
        max-width: 1000px;
        margin: auto;
    }  
    p{
        margin: 0;
        padding: 0;
        font-size: 14px;
    }


    .company-logo img {
        width: 200px;
    }

    @media print {
        body {
            font-size: 14px;
        }

        .Print-container {
            max-width: 100% !important;
            width: 100% !important;
            border: none !important;
        }

        .header-invoice {
            color: #000;
            padding: 10px 0;
        }

        .header-invoice img {
            max-height: 70px;
        }

        .invoice-header {
            display: flex;
        }


        .company-logo img {
            width: 200px;
        }

        .company-name h1 {
            font-size: 3.5rem !important;
            text-transform: uppercase !important;

        }

        .package-name {
            text-transform: uppercase;
            font-size: 24px;
            line-height: 30px;
        }

        .print-button {
            display: none !important;
        }

        .hideOnPrint {
            display: none !important;
            visibility: none !important;
        }

        .QtyInput {
            border: none;
            text-align: center;
        }
    }

    .package-name {
        text-transform: uppercase !important;
        font-size: 24px;
        line-height: 30px;
    }
    table {
        width: 100%;
        border: 1px solid #DCDFE8 !important;
        border-collapse: collapse !important;
    }
    th, td {
        border: 1px solid #DCDFE8 !important;
    }
    #invoice-container{
        position: absolute;
        bottom: 10px;
        right: 20px;
    }
</style>

<body>


    <div class="d-flex justify-content-end  pt-3 print-button" id="printBtnCont"><button type="button" id="printBtn" class="btn btn-secondary btn-sm-dark mr-2">
            <i class="ri-printer-line"></i> Print Purchase Bill
        </button></div>

    <div class="Print-container py-5 card px-3">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                

                <div class="print">
                    <div class=" bg-white header-invoice d-flex justify-content-between border-bottom align-items-center pb-3">
                        <div class="invoice-header">
                            <div class="company-logo">
                                <img width="172" height="87" src="<?= BASE_URL ?>/public/images/logo.png" alt="Logo">
                            </div>
                        </div>
                        <div style="width: 280px; text-align: left;">
                            <h1 class="package-name"><?= PACKAGE_NAME ?></h1>
                            <p><strong>Address: </strong> <?= COMPANY_ADDRESS ?></p>
                            <p><strong>Phone: </strong> <?= COMPANY_PHONE1 ?></p>
                        </div>
                    </div>
                    <div class="w-100 py-3">
                        <div class="d-flex justify-content-between">
                            <div class="col-lg-6 col-sm-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h4 class="card-title text-light">Purchase Bill</h4>
                                        <p class="card-text"><strong>From:</strong> <?= PACKAGE_NAME ?></p>
                                        <p class="card-text"><strong>Date:</strong> <?= date('j F, Y', strtotime($purchase["purchase_date"])) ?></p>
                                        <p class="card-text"><strong>Purchase#</strong> <?= $purchase["purchase_id"] ?></p>
                                        <p class="card-text"><strong>NTN:</strong> <?= COMPANY_NTN ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h4 class="card-title text-light">Vendor Details</h4>
                                        <p class="card-text"><strong>Name:</strong> <?= $customer["fullName"] ?></p>
                                        <?php if ($customer["phone"]) { ?>
                                            <p class="card-text"><strong>Phone:</strong> <?= $customer["phone"] ?></p>
                                        <?php }
                                        if ($customer["email"]) { ?>
                                            <p class="card-text"><strong>Email:</strong> <?= $customer["email"] ?></p>
                                        <?php }
                                        if ($customer["address"]) { ?>
                                            <p class="card-text"><strong>Address:</strong> <?= $customer["address"] ?></p>
                                        <?php }?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="my-3">
                            <div class="">
                                <h5 class="mb-3">Purchase Summary</h5>
                            </div>
                        </div>
                        
                        <div class="col-sm-12">
                            <div class="table-responsive-sm w-100">
                                <table class="table p-1" style="width: 100% !important; table-layout: fixed;border-radius:0">
                                    <thead>
                                        <tr>
                                            <th class="text-center p-1" scope="col" style="width: 7%;">Sr#</th>
                                            <th class="text-center p-1" scope="col" style="width: 10%;">Product</th>
                                            <th class="text-center p-1" scope="col" style="width: 8%;">Ply</th>
                                            <th class="text-center p-1" scope="col" style="width: 15%;">Size</th>
                                            <th class="text-center p-1" scope="col" style="width: 15%;">Quantity</th>
                                            <th class="text-center p-1" scope="col" style="width: 10%;">Price</th>
                                            <th class="text-center p-1" scope="col" style="width: 15%;">Sub Totals</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($purchase_items as $purchaseItem) {
                                            $product = $productModel->getById($purchaseItem["product_id"]);
                                        ?>
                                            <tr>
                                                <th class="text-center p-1" scope="row"><?= $purchaseItem["id"] ?></th>
                                                <td>
                                                    <h6 class="mb-0"><?= $product["product_name"] ?></h6>
                                                    <p class="mb-0"><?= $product["description"] ?></p>
                                                </td>
                                                <td class="text-center p-1"><?= $product["ply"] ? $product["ply"] : "-" ?></td>
                                                <td class="text-center p-1"><?= $product["size"] ? $product["size"] : "-" ?></td>
                                                <td class="text-center p-1"><?= $purchaseItem["quantity"] . " " . $product["qty_unit"] ?></td>
                                                <td class="text-center p-1"><?= CURRENCY_SYMBOL1 . " " . $purchaseItem["purchase_price"] ?></td>
                                                <td class="text-center p-1"><b><?= CURRENCY_SYMBOL1 . " " . $purchaseItem["sub_total"] ?></b></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="mt-4 mb-3 d-flex justify-content-end">
                            <div class="offset-md-7 col-md-5 offset-sm-7 col-sm-5">
                                <div class="or-detail rounded">
                                    <div class="p-3">
                                        <h5 class="mb-3">Purchase Details</h5>
                                        <div class="mb-2">
                                            <h6>Purchase Date</h6>
                                            <p><?= date('d-m-Y', strtotime($purchase["purchase_date"])) ?></p>
                                        </div>
                                        <div class="mb-2">
                                            <h6>Paid</h6>
                                            <p><?= CURRENCY_SYMBOL1 . " " . ($purchase["credit"] ? $purchase["credit"] : "0") ?></p>
                                        </div>
                                        <div>
                                            <h6>Remaining Amount</h6>
                                            <p><?= CURRENCY_SYMBOL1 . " " . ($purchase["balance"] ? $purchase["balance"] : "0") ?></p>
                                        </div>
                                    </div>
                                    <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                        <h6>Total</h6>
                                        <h3 class="text-primary font-weight-700"><?= CURRENCY_SYMBOL1 . " " . $purchase["gross_amount"] ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="invoice-container">
                    <p> <span id="invoiceDateTime"></span></p>
                </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const printBtn = document.getElementById("printBtn");
            printBtn.addEventListener("click", function() {
                document.getElementById("printBtnCont").style.display = "none";
                const now = new Date();
                const formattedDateTime = now.toLocaleString();
                document.getElementById("invoiceDateTime").textContent = formattedDateTime;
                window.print();
                document.getElementById("printBtnCont").style.display = "block";
            });
        });
    </script>
</body>

</html>
