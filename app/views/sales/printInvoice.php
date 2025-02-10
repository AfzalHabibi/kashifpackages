<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sales Bill</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="https://templates.iqonic.design/product/lite/posdash/htmlassets/images/favicon.ico" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/backende209.css?v=1.0.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/%40fortawesome/fontawesome-free/css/all.min.css">
    <!-- <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/line-awesome/dist/line-awesome/css/line-awesome.min.css"> -->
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

        /* table { */
            /* width: 100% !important; */
        /* } */

        /* tr { */
            /* width: 100% !important; */
            /* display: flex !important; */
            /* justify-content: space-between !important; */
        /* } */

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

        .company-logo {
            /* align-self: center; */
        }

        .company-logo img {
            /* text-align: center; */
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
</style>

<body>


    <div class="d-flex justify-content-end  pt-3 print-button" id="printBtnCont"><button type="button" id="printBtn" class="btn btn-primary btn-sm-dark mr-2">
            <i class="ri-printer-line"></i> Print <?= ($type == "bill") ? "Sale Bill" : (($type == "tax") ? "tax Bill" : (($type == "challan") ? "Delivery Challan" : "None")) ?>
        </button></div>

    <div class="Print-container py-5 card px-3">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div id="invoice">
                    <p> <span id="invoiceDateTime"></span></p>
                </div>

                <div class="print rounded">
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
                                    <!-- array(1) { [0]=> array(9) { ["delivery_challan_item_id"]=> int(1) ["challan_id"]=> int(3) ["order_item_id"]=> int(1) ["product_id"]=> NULL ["quantity_delivered"]=> string(4) "9.00" ["created_by"]=> int(1) ["updated_by"]=> NULL ["created_at"]=> string(19) "2025-02-10 22:35:25" ["updated_at"]=> string(19) "2025-02-10 22:35:25" } } -->
                                        <h4 class="card-title text-dark"><?= ($type == "bill") ? "Order Bill" : (($type == "tax") ? "Invoice" : (($type == "challan") ? "Delivery Challan" : "None")) ?></h4>
                                        <p class="card-text"><strong>From:</strong> <?= PACKAGE_NAME ?></p>
                                        <p class="card-text"><strong>Date:</strong> <?= date('j F, Y', strtotime($sale["order_date"])) ?></p>
                                        <p class="card-text"><strong>Order#</strong> <?= $sale["orderId"] ?></p>
                                        <?php if ($type == "challan") { ?>
                                            <p class="card-text"><strong>Challan#</strong> <?= $delivery_challan[0]["challan_id"] ?? '-' ?></p>

                                        <?php } ?>
                                        <?php if ($type == "tax") { ?>
                                            <p class="card-text"><strong>Invoice#</strong> <?= $sale["invoiceNumber"] ?></p>
                                            <p class="card-text"><strong>GST:</strong> <?= COMPANY_GST ?></p>
                                            <p class="card-text"><strong>NTN:</strong> <?= COMPANY_NTN ?></p>
                                        <?php } ?>
                            
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h4 class="card-title text-dark">Customer Details</h4>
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
                                        <?php if ($type == "tax") { ?>
                                        <?php if ($customer["gst"]) { ?>
                                            <p class="card-text"><strong>GST:</strong> <?= $customer["gst"] ?></p>
                                        <?php }
                                        if ($customer["ntn"]) { ?>
                                            <p class="card-text"><strong>NTN:</strong> <?= $customer["ntn"] ?></p>
                                        <?php } }?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="my-3">
                            <div class="">
                                <h5 class="mb-3">Order Summary</h5>
                            </div>
                        </div>
                        <?php if ($type == "tax") { ?>
                            <div class="table-responsive-sm">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center" scope="col">Sr#</th>
                                            <th class="text-center" scope="col">Name</th>
                                            <th class="text-center" scope="col">Qty</th>
                                            <th class="text-center" scope="col">Price</th>
                                            <th class="text-center" scope="col">Total</th>
                                            <th class="text-center" scope="col">Sales Tax</th>
                                            <th class="text-center" scope="col">Total including S.T</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($orderItems)) {
                                            $total = 0;
                                            $sr = 0;
                                        ?>
                                            <?php foreach ($orderItems as $orderItem) {
                                                $sr += 1;
                                                $total += $orderItem["subTotal"];
                                                $product = $productModel->getById($orderItem["productId"]);
                                            ?>
                                                <tr>
                                                    <th class="text-center" scope="row"><?= $sr ?></th>
                                                    <th class="text-center" scope="row"><?= $product["productName"] ?></th>
                                                    <td class="text-center"><?= $orderItem["quantity"] . " " . $product["qtyUnit"] ?></td>
                                                    <td class="text-center"><?= CURRENCY_SYMBOL1 . " " . $orderItem["sale_price"] ?></td>
                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $orderItem["subTotal"] ?></b></td>
                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $orderItem["subTotal"] * 0.18 ?></b></td>
                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . ($orderItem["subTotal"] * 0.18 + $orderItem["subTotal"]) ?></b></td>
                                                </tr>
                                            <?php }
                                        } else { ?>
                                            <tr>
                                                <h3>Orders are not Found</h3>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-4 mb-3 d-flex justify-content-end w-100">
                                <div class="offset-md-7 col-md-5 offset-sm-7 col-sm-5">
                                    <div class="or-detail rounded">
                                        <div class="p-3">
                                            
                                            <div class="mb-2 d-flex" style="justify-content: space-between;">
                                                <h6>Total:</h6>
                                                <p><?= CURRENCY_SYMBOL1 . " " . $total ?></p>
                                            </div>
                                            <div class="mb-2 d-flex" style="justify-content: space-between;">
                                                <h6>Tax:</h6>
                                                <p><?= CURRENCY_SYMBOL1 . " " . $total * 0.18 ?></p>
                                            </div>
                                            <div class="mb-2 d-flex" style="justify-content: space-between;">
                                                <h6>Total including S.T</h6>
                                                <h4 class="text-primary font-weight-700"><?= CURRENCY_SYMBOL1 . " " . ($total + $total * 0.18) ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if ($type == "bill" || $type == "challan") { ?>
                            <div class="col-sm-12">
                                <div class="table-responsive-sm w-100">
                                    <table class="table" style="width: 100% !important; table-layout: fixed;">
                                        <thead>
                                            <tr>
                                                <th class="text-center" scope="col" style="width: 7%;">Sr#</th>
                                                <th class="text-center" scope="col" style="width: 10%;">Name</th>
                                                <th class="text-center" scope="col" style="width: 10%;">Ply</th>
                                                <th class="text-center" scope="col" style="width: 8%;">Size</th>
                                                <?php if ($type == "bill") { ?>
                                                    <th class="text-center delQtyHeading" scope="col" style="width: 15%;">Qty</th>
                                                <?php } ?>
                                                <th class="text-center" scope="col" style="width: 10%;">Rate</th>
                                                <th class="text-center" scope="col" style="width: 15%;">Amount</th>
                                                <?php if ($type == "challan") { ?>
                                                    <th class="text-center" scope="col" style="width: 15%;">Delivered Qty</th>
                                                    <th class="text-center" scope="col" style="width: 15%;">Remaining Qty</th>
                                                <?php }?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($orderItems)) {
                                                $total = 0;
                                                $sr = 0;
                                            ?>
                                                <?php foreach ($orderItems as $index => $orderItem) {
                                                    $total += $orderItem["subTotal"];
                                                    $sr += 1;
                                                    $product = $productModel->getById($orderItem["productId"]);
                                                    $deliveredQty = $delivery_challan[$index]["quantity_delivered"] ?? 0;
                                                    $remainingQty = $orderItem["quantity"] - $deliveredQty;
                                                ?>
                                                    <tr class="orders-tr">
                                                        <th class="text-center" scope="row"><?= $sr ?></th>
                                                        <td class="text-center"> <?= $product["productName"] ? $product["productName"] : "-" ?></td>
                                                        <td class="text-center"> <?= $product["ply"] ? $product["ply"] : "-" ?></td>
                                                        <td class="text-center"> <?= $product["size"] ? $product["size"] : "-" ?></td>
                                                        <?php if ($type == "bill") { ?>
                                                            <td class="text-center"> <?= $orderItem["quantity"] ? $orderItem["quantity"] : "-" ?></td>
                                                        <?php } ?>
                                                       
                                                        <td class="text-center"><?= CURRENCY_SYMBOL1 . " " . $orderItem["sale_price"] ?></td>
                                                        <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $orderItem["subTotal"] ?></b></td>
                                                        <?php if ($type == "challan") { ?>
                                                            <td class="text-center"><?= $deliveredQty ?></td>
                                                            <td class="text-center"><?= $remainingQty ?></td>
                                                        <?php } ?>
                                                    </tr>
                                                <?php }
                                            } else { ?>
                                                <tr>
                                                    <h3>Orders are not Found</h3>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php if ($type == "bill") { ?>
                            <div class="mt-4 mb-3 d-flex justify-content-end">
                                <div class="offset-md-7 col-md-5 offset-sm-7 col-sm-5">
                                    <div class="or-detail rounded">
                                        <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                            <h6>Total Amount:</h6>
                                            <h3 class="text-primary font-weight-700"><?= CURRENCY_SYMBOL1 . " " . $total ?></h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (document.querySelectorAll(".delQty") && document.querySelector(".delQtyHeading")) {
                let delQtyElements = document.querySelectorAll(".delQty");
                let delQtyHeading = document.querySelector(".delQtyHeading"); // Select the first .delQtyHeading

                function checkAndHideDelQty() {
                    let allFull = true; // Assume all inputs are at totalQty
                    document.querySelectorAll(".QtyInput").forEach(QtyInput => {
                        let totalQty = +QtyInput.dataset.totalQty;

                        if (QtyInput.value == totalQty) {
                            delQtyElements.forEach(el => el.classList.add("hideOnPrint"));
                        } else {
                            delQtyElements.forEach(el => el.classList.remove("hideOnPrint"));
                            allFull = false; // At least one input is not at totalQty
                        }
                    });

                    // If all inputs are at totalQty, hide the heading, otherwise show it
                    if (allFull) {
                        delQtyHeading.classList.add("hideOnPrint");
                    } else {
                        delQtyHeading.classList.remove("hideOnPrint");
                    }
                }

                // Initial check on page load
                checkAndHideDelQty();
                document.querySelectorAll(".QtyInput").forEach(QtyInput => {
                    QtyInput.addEventListener("input", function() {
                        let totalQty = +this.dataset.totalQty;
                        if (this.value < 0) {
                            this.value = 0;
                        }
                        checkAndHideDelQty();
                    });
                });

            }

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