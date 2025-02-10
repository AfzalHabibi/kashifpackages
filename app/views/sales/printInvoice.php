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
    .Print-container{
        max-width: 1000px;
        margin: auto;
    }
    .company-logo img{
        width: 200px;
    }
    @media print {
        body {
            font-size: 14px;
        }
        .Print-container{
            max-width: 100% !important;
            width: 100% !important;
        }
        table{
            width: 100% !important;
        }
        tr{ 
            width: 100% !important;
            display: flex !important ;
            justify-content: space-between !important;
        }
        .header-invoice {
            color: #000;
            text-align: center;
            padding: 10px 0;
        }

        .header-invoice img {
            max-height: 70px;
        }
        .invoice-header {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .company-logo {
            align-self: center;
        }

        .company-logo img {
            text-align: center;
            width: 200px;
        }

        .company-name h1 {
            font-size: 3.5rem !important;
            text-transform: uppercase !important;

        }
        .package-name{
            text-transform: uppercase;
            font-size: 55px;
            line-height: 80px;
            letter-spacing: 3px;
        }
        .print-button{
            display: none !important;
        }
        .hideOnPrint{
            display: none !important;
            visibility: none !important;
        }
        .QtyInput{
            border: none;
            text-align: center;
        }
            }
            .package-name{
            text-transform: uppercase !important;
            font-size: 55px;
            line-height: 80px;
            letter-spacing: 3px;
        }
</style>

<body>


    <div class="Print-container py-3">
        <div class="row">
            <div class="col-lg-12">
                    <div id="invoice">
                        <p> <span id="invoiceDateTime"></span></p>
                    </div>

                <div class="card card-block card-stretch card-height print rounded">
                    <div class="d-flex justify-content-end  pt-3 print-button" id="printBtnCont"><button type="button" id="printBtn"  class="btn btn-primary btn-sm-dark mr-2">
                            <i class="ri-printer-line"></i> Print <?=($type == "bill") ? "Sale Bill" : (($type == "tex") ? "Tex Bill" : (($type == "challan") ? "Delivery Challan" : "None"))?>
                    </button></div>
                    <div class="pt-3">
                        <h4 class="text-center">
                        <?=($type == "bill") ? "Order Bill" : (($type == "tex") ? "Sales Tex Invoice" : (($type == "challan") ? "Delivery Challan" : "None"))?>
                        </h4>
                    </div>
                    <div class="card-header d-flex justify-content-center bg-white header-invoice">
                        <div class="invoice-header d-flex justify-content-center align-items-center">
                            <div class="company-logo"><img width="172" height="87" src="<?= BASE_URL ?>/public/images/logo.jpeg" alt="Logo"></div>
                            <div class="company-name">
                                <h1 class="text-primary package-name"><?= PACKAGE_NAME ?></h1>
                            </div>
                        </div>
                        
                    </div>
                    <div class="">
                            <h5 class="text-center my-3 px-3"> <?= COMPANY_FULL_ADDRESS ?></h5>
                            <h6 class="text-center my-3">Deal in: <?= COMPANY_DETAIL?></h6>
                        </div>
                    <div class="">
                            <h6 class="text-center text-primary">Invoice Number: <?= $sale["invoiceNumber"]?></h6>
                        </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6 col-sm-6">
                                <h4>Company Details</h4>
                                <p><strong>Company Name:</strong> <?= PACKAGE_NAME ?></p>
                                <p><strong>Phone: </strong> <?= COMPANY_PHONE1 ?></p>
                                <p><strong>Tel: </strong> <?= COMPANY_PHONE2 ?></p>
                                <?php  if($customer["gst"]){ ?>
                                <p><strong>GST: </strong> <?= COMPANY_GST ?></p>
                                <?php }if($customer["ntn"]){?>
                                <p><strong>NTN: </strong><?= COMPANY_NTN ?></p>
                                <?php }?>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <h4>Customer Details</h4>
                                <p><strong>Name:</strong> <?= $customer["fullName"] ?></p>
                                <?php  if($customer["phone"]){ ?>
                                <p><strong>Phone:</strong> <?= $customer["phone"] ?></p>
                                <?php } if($customer["email"]){ ?>
                                    <p><strong>Email:</strong> <?= $customer["email"] ?></p>
                                <?php }if($customer["address"]){?>
                                <p><strong>Address:</strong> <?= $customer["address"] ?></p>
                                <?php }if($customer["gst"]){?>
                                <p><strong>Address:</strong> <?= $customer["gst"] ?></p>
                                <?php }if($customer["ntn"]){?>
                                <p><strong>Address:</strong> <?= $customer["ntn"] ?></p>
                                <?php }?>
                            </div>
                        </div>
                        <hr>
                        <div class="row my-3">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <h5 class="mb-3">Order Summary</h5>
                            <?php if($type=="tex"){?>
                                            <div class="table-responsive-sm">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center" scope="col">Sr#</th>
                                                            <th class="text-center" scope="col">Name</th>
                                                            <th class="text-center" scope="col">QTY</th>
                                                            <th class="text-center" scope="col">Unit Price</th>
                                                            <th class="text-center" scope="col">Value Exclusive</th>
                                                            <th class="text-center" scope="col">Sales Tax @ 18%</th>
                                                            <th class="text-center" scope="col">Value including S.T & FED</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (!empty($orderItems)) {
                                                            $total=0;
                                                            $sr=0;
                                                            ?>
                                                            <?php foreach ($orderItems as $orderItem) { 
                                                                $sr+=1;
                                                                $total+=$orderItem["subTotal"];
                                                                $product=$productModel->getById($orderItem["productId"]);
                                                                ?>
                                                                <tr>
                                                                    <th class="text-center" scope="row"><?= $sr ?></th>
                                                                    <th class="text-center" scope="row"><?= $product["productName"] ?></th>
                                                                    <td class="text-center"><?= $orderItem["quantity"]." ".$product["qtyUnit"] ?></td>
                                                                    <td class="text-center"><?= CURRENCY_SYMBOL1 . " " . $orderItem["sale_price"] ?></td>
                                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $orderItem["subTotal"] ?></b></td>
                                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $orderItem["subTotal"]*0.18 ?></b></td>
                                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $orderItem["subTotal"]*0.18+$orderItem["subTotal"] ?></b></td>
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
                                    </div>
                                    <div class="row mt-4 mb-3">
                                        <div class="offset-md-7 col-md-5 offset-sm-7 col-sm-5">
                                            <div class="or-detail rounded">
                                                <div class="p-3">
                                                    <h5 class="mb-3">Order Details</h5>
                                                    <div class="mb-2">
                                                        <h6>Total Tex:</h6>
                                                        <p><?= CURRENCY_SYMBOL1 . " " . $total*0.18?></p>
                                                    </div>
                                                    <div class="mb-2">
                                                        <h6>Total Value Exclusive:</h6>
                                                        <p ><?=CURRENCY_SYMBOL1 . " " . $total ?></p>
                                                            
                                                </div>
                                                <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                                    <h6>Total Value including S.T & FED:</h6>
                                                    <h5 class="text-primary font-weight-700"><?= CURRENCY_SYMBOL1 . " " .$total + $total*0.18 ?></h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                             <?php }?>
                            <?php if($type=="bill"|| $type=="challan"){?>
                                        <div class="table-responsive-sm ">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" scope="col">Sr#</th>
                                                        <th class="text-center" scope="col">PARTICULARS</th>
                                                        <th class="text-center" scope="col">Ply</th>
                                                        <th class="text-center delQtyHeading" scope="col">Delivered Quantity</th>
                                                        <th class="text-center" scope="col">Size</th>
                                                        <th class="text-center" scope="col">Order Quantity</th>
                                                        <th class="text-center" scope="col">Rate</th>
                                                        <th class="text-center" scope="col">Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($orderItems)) {
                                                        $total=0;
                                                        $sr=0;
                                                        ?>
                                                        <?php foreach ($orderItems as $orderItem) { 
                                                            $total+=$orderItem["subTotal"];
                                                            $sr+=1;
                                                            $product=$productModel->getById($orderItem["productId"]);
                                                            ?>
                                                            <tr class="orders-tr">
                                                                <th class="text-center" scope="row"><?= $sr ?></th>
                                                                <td class="text-center"> <?= $orderItem["p_desc"]?$orderItem["p_desc"]:"-" ?></td>
                                                                <td class="text-center"> <?= $product["ply"]?$product["ply"]:"-" ?></td>

                                                                <td class="text-center delQty">
                                                                <input maxlength="50" type="number" step="any" name="QtyInput" class="QtyInput form-control-sm form-control" data-total-qty="<?= $orderItem['quantity'] ?>" value="<?= $orderItem['quantity'] ?>"></td>
                                                                <td class="text-center"> <?= $product["size"]?$product["size"]:"-" ?></td>
                                                                <td class="text-center" class="total-quantity"><?= $orderItem["quantity"]." ".$product["qtyUnit"] ?></td>
                                                                <td class="text-center"><?= CURRENCY_SYMBOL1 . " " . $orderItem["sale_price"] ?></td>
                                                                <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $orderItem["subTotal"] ?></b></td>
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
                                </div>
                                <div class="row mt-4 mb-3">
                                    <div class="offset-md-7 col-md-5 offset-sm-7 col-sm-5">
                                        <div class="or-detail rounded">
                                            <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                                <h6>Total Amount:</h6>
                                                <h3 class="text-primary font-weight-700"><?=CURRENCY_SYMBOL1 . " " . $total ?></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
       if(document.querySelectorAll(".delQty") && document.querySelector(".delQtyHeading")){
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