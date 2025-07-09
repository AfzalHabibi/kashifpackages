<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kashifpackages | <?= $customer["fullName"] ?>'s <?= ($type == "bill") ? "Sale Bill" : (($type == "tax") ? "Invoice" : (($type == "challan") ? "Delivery Challan" : "None")) ?></title>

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

?>
<?php
$productModel = new Product;
?>
<style>
    :root{
        --blue-color: #000;
    }
    .Print-container {
        max-width: 1000px;
        margin: auto;
    }  
    p{
        margin: 0;
        padding: 0;
        font-size: 18px;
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
        .pices_in_box_input { display: none !important; }
        .pices_in_box_print { display: inline !important; }
    }

    .package-name {
        text-transform: uppercase !important;
        font-size: 24px;
        line-height: 30px;
    }

    table {
        width: 100%;
        border: none !important;
        border-collapse: collapse !important;
    }
   td b,h6 {
        color:#000;
    }
    th, td,.table td {
        border: 1px solid  #000 !important;
        color:#000;
    }
    .blue1-text-color{
        color:var(var(--blue-color));
    }
    #invoice-container{
        position: absolute;
        bottom: 10px;
        right: 20px;
    }
    .or-detail,.card,.border-bottom,hr  {
        border-color:#000 !important;
    }
    .secondary-btn {
  padding: 10px 12px;
  text-transform: capitalize;
  font-size: 14px;
  font-weight: 600;
  line-height: 1;
  text-align: center;
  white-space: nowrap;
  vertical-align: baseline;
  border-radius: 5px;
  transition: all 0.3s ease-in-out;
  border: 1px solid transparent;
  outline: none;
  cursor: pointer;
}

.secondary-btn:hover {
    background:rgb(170, 77, 34);
}
.secondary-btn {
  background-color: #ff7e41;
  color: #DCDFE8;
}
strong{
    color:black;
}
.footer-line {
  display: flex;
  align-items: center;
  margin-bottom: 8px;
}

.footer-line .footer-heading {
  min-width: 120px; /* Adjust as needed */
   
}
.footer-heading {
     font-size: 18px;
    font-weight: 800;
}

.footer-line .line {
  flex-grow: 1;
  border-bottom: 1px solid #000;
  margin-left: 10px;
}

</style>

<body>


    

    <div class="Print-container ">
        <div class="d-flex justify-content-end  pt-3 print-button mb-2" id="printBtnCont">
            <button type="button" id="printBtn" class="secondary-btn ">
            <i class="ri-printer-line"></i> Print <?= ($type == "bill") ? "Sale Bill" : (($type == "tax") ? "tax Bill" : (($type == "challan") ? "Delivery Challan" : "None")) ?>
        </button></div>
        <div class="py-5 px-3 border">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    

                    <div class="print">
                        <div class=" bg-white header-invoice d-flex justify-content-between border-bottom  pb-3">
                            <div class="invoice-header">
                                <div class="company-logo">
                                    <img width="172" height="87" src="<?= BASE_URL ?>/public/images/logo.png" alt="Logo">
                                </div>
                            </div>
                            <div>
                                <h1 class="blue1-text-color"><?= ($type == "bill") ? "Sale Bill" : (($type == "tax") ? "Invoice" : (($type == "challan") ? "Delivery Challan" : "None")) ?></h1>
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
                                    <div class="card mb-3 h-100">
                                        <div class="card-body">
                                            <h4 class="card-title text-dark"><?= ($type == "bill") ? "Sale Bill" : (($type == "tax") ? "Invoice" : (($type == "challan") ? "Delivery Challan" : "None")) ?></h4>
                                            <?php if ($type == "tax") { 
                                                if ($sale["invoice_number"]) { ?>
                                                <p class="card-text"><strong>Invoice#</strong> <?= $sale["invoice_number"] ?></p>
                                            <?php } }?>
                                            <p class="card-text"><strong>From:</strong> <?= PACKAGE_NAME ?></p>
                                            <p class="card-text"><strong>Date:</strong> <?= date('j F, Y', strtotime($sale["sale_date"])) ?></p>
                                            <?php if ($type != "tax") { ?>
                                                <p class="card-text"><strong>Sale#</strong> <?= $sale["sale_id"] ?></p>
                                                <?php }?>
                                            <?php if ($type == "challan") { ?>
                                                <p class="card-text"><strong>Challan#</strong> <?= $delivery_challan[0]["challan_id"] ?? '-' ?></p>

                                            <?php } ?>
                                            <?php if ($type == "tax") {  ?>

                                                <p class="card-text"><strong>HS Code:</strong> 4819.1000</p>
                                                <p class="card-text"><strong>GST:</strong> <?= COMPANY_GST ?></p>
                                                <p class="card-text"><strong>NTN:</strong> <?= COMPANY_NTN ?></p>
                                            <?php } ?>
                                
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6">
                                    <div class="card mb-3 h-100">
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
                                    <h5 class="mb-3 text-dark">Sale Summary</h5>
                                </div>
                            </div>
                            <?php if ($type == "tax") { ?>
                                <div class="col-sm-12">
                                    <div class="table-responsive-sm w-100">
                                        <table class="table p-1" style="width: 100% !important; table-layout: fixed;border-radius:0;">
                                        <thead>
                                                <tr>
                                                    <th class="text-center p-1" scope="col" style="width: 7%; ">Sr#</th>
                                                    <th class="text-center p-1" scope="col" style="width:10%; ">Name</th>
                                                    <th class="text-center p-1" scope="col" style="width: 8%; ">Qty</th>
                                                    <th class="text-center p-1" scope="col" style="width: 15%;">Price</th>
                                                    <th class="text-center p-1" scope="col" style="width: 15%;">Total</th>
                                                    <th class="text-center p-1" scope="col" style="width: 10%;">Sales Tax @ 18%</th>
                                                    <th class="text-center p-1" scope="col" style="width: 15%;">Total including S.T @ 18%</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($saleItems)) {
                                                    $total = 0;
                                                    $sr = 0;
                                                ?>
                                                    <?php foreach ($saleItems as $saleItem) {
                                                        $sr += 1;
                                                        $total += $saleItem["sub_total"];
                                                        $product = $productModel->getById($saleItem["product_id"]);
                                                    ?>
                                                        <tr>
                                                            <th class="text-center p-1" scope="row"><?= $sr ?></th>
                                                            <th class="text-center p-1" scope="row"><?= $product["product_name"] ?></th>
                                                            <td class="text-center p-1"><?= $saleItem["quantity"] . " " . $product["qty_unit"] ?></td>
                                                            <td class="text-center p-1"><?=  $saleItem["sale_price"] ?></td>
                                                            <td class="text-center p-1"><b><?=  $saleItem["sub_total"] ?></b></td>
                                                            <td class="text-center p-1"><b><?=  $saleItem["sub_total"] * 0.18 ?></b></td>
                                                            <td class="text-center p-1"><b><?=  ($saleItem["sub_total"] * 0.18 + $saleItem["sub_total"]) ?></b></td>
                                                        </tr>
                                                    <?php }
                                                } else { ?>
                                                    <tr>
                                                        <h3>Sales are not Found</h3>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="mb-1 d-flex justify-content-end w-100">
                                    <div class="offset-md-7 col-md-5 offset-sm-7 col-sm-5">
                                        <div class="or-detail rounded">
                                            <div class="p-3">
                                                
                                                <div class="mb-2 d-flex" style="justify-content: space-between;">
                                                    <h6>Total:</h6>
                                                    <p><?= CURRENCY_SYMBOL1 . " " . $total ?></p>
                                                </div>
                                                <div class="mb-2 d-flex" style="justify-content: space-between;">
                                                    <h6>Tax @ 18%:</h6>
                                                    <p><?=  $total * 0.18 ?></p>
                                                </div>
                                                <div class="mb-2 d-flex" style="justify-content: space-between;">
                                                    <h6>Total including S.T</h6>
                                                    <h4 class="text-dark font-weight-700"><?= CURRENCY_SYMBOL1 . " " . ($total + $total * 0.18) ?></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php if ($type == "bill" || $type == "challan") { ?>
                                <div class="col-sm-12">
                                    <div class="table-responsive-sm w-100">
                                        <table class="table p-1" style="width: 100% !important; table-layout: fixed;border-radius:0">
                                            <thead>
                                                <tr>
                                                    <th class="text-center p-1" scope="col" style="width: 7%;">Sr#</th>
                                                    <th class="text-center p-1" scope="col" style="width: 10%;">Name</th>
                                                    <th class="text-center p-1" scope="col" style="width: 10%;">Particullars</th>
                                                    <th class="text-center p-1" scope="col" style="width: 10%;">Ply</th>
                                                    <th class="text-center p-1" scope="col" style="width: 8%;">Size</th>
                                                    <?php if ($type == "bill") { ?>
                                                        <th class="text-center p-1 delQtyHeading" scope="col" style="width: 15%;">Qty</th>
                                                    <?php } ?>
                                                    
                                                    <?php if ($type != "challan") { ?>
                                                        <th class="text-center p-1" scope="col" style="width: 10%;">Rate</th>
                                                        <th class="text-center p-1" scope="col" style="width: 15%;">Amount</th>
                                                    <?php }?>
                                                    <?php if ($type == "challan") { ?>
                                                        <th class="text-center p-1" scope="col" style="width: 15%;">Unit</th>
                                                        <th class="text-center p-1" scope="col" style="width: 15%;">Qty/Wieght</th>
                                                    <?php }?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($saleItems)) {
                                                    $total = 0;
                                                    $sr = 0;
                                                ?>
                                                    <?php foreach ($saleItems as $index => $saleItem) {
                                                        $total += $saleItem["sub_total"];
                                                        $sr += 1;
                                                        $product = $productModel->getById($saleItem["product_id"]);
                                                        $deliveredQty = $delivery_challan[$index]["quantity_delivered"] ?? 0;
                                                        $remainingQty = $saleItem["quantity"] - $deliveredQty;
                                                    ?>
                                                        <tr class="orders-tr">
                                                            <th class="text-center p-1" scope="row"><?= $sr ?></th>
                                                            
                                                            <td class="text-center p-1"> <?= $product["product_name"] ? $product["product_name"] : "-" ?></td>
                                                            <th class="text-center p-1" scope="row"></th>
                                                            <td class="text-center p-1"> <?= $product["ply"] ? $product["ply"] : "-" ?></td>
                                                            <td class="text-center p-1"> <?= $product["size"] ? $product["size"] : "-" ?></td>
                                                            <?php if ($type == "bill") { ?>
                                                                <td class="text-center p-1 delQtyHeading"> <?= $saleItem["quantity"] ? $saleItem["quantity"] : "-" ?></td>
                                                            <?php } ?>
                                                            <?php if ($type != "challan") { ?>
                                                            <td class="text-center p-1"><?=  $saleItem["sale_price"] ?></td>
                                                            <td class="text-center p-1"><b><?=  $saleItem["sub_total"] ?></b></td>
                                                            <?php }?>
                                                           <?php if ($type == "challan") { ?>
                                                                <td class="text-center p-1">
                                                                    <div class="d-flex align-items-center justify-content-center">
                                                                        <span class="pices_in_box_print d-none">1</span>
                                                                        <input type="number" min="1" value="1" class="pices_in_box_input" style="width: 50%; padding: 2px; font-size: 14px; height: 25px;">
                                                                        <span style="margin: 0 2px;">X</span>
                                                                        <span class="totalPieces" data-delivered="<?= $deliveredQty ?>"><?= $deliveredQty ?></span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-center p-1">
                                                                    <span class="deliveredQtyValue"><?= $deliveredQty ?></span>
                                                                </td>
                                                        <?php } ?>
                                                        </tr>
                                                    <?php }
                                                } else { ?>
                                                    <tr>
                                                        <h3>Sales are not Found</h3>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <?php if ($type == "bill") { ?>
                                <div class="d-flex justify-content-end">
                                    <div class="offset-md-7 col-md-5 offset-sm-7 col-sm-5">
                                        <div class="or-detail rounded">
                                            <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                                <h5 class="text-dark">Total Amount:</h5>
                                                <h3 class="text-dark font-weight-700"><?= CURRENCY_SYMBOL1 . " " . $total ?></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php } ?>
                        </div>
                        <div class="print-footer">
                            <div class="mt-5 border-top pt-3">
                                <div class="row">
                                <!-- Left Section -->
                                <div class="col-6">
                                    <div class="footer-line"><strong class="footer-heading">Issued by:</strong><span class="line"></span></div>
                                    <?php if ($type == "challan") { ?>
                                    <div class="footer-line"><strong class="footer-heading">Driver Name:</strong><span class="line"></span></div>
                                    <?php } ?>
                                    
                                    <div class="footer-line"><strong class="footer-heading">Name:</strong><span class="line"></span></div>
                                </div>

                                <!-- Right Section -->
                                <div class="col-6">
                                    <div class="footer-line"><strong class="footer-heading">Checked by:</strong><span class="line"></span></div>
                                    <?php if ($type == "challan") { ?>
                                    <div class="footer-line"><strong class="footer-heading">Vehicle No:</strong><span class="line"></span></div>
                                     <?php } ?>
                                    <div class="footer-line"><strong class="footer-heading">Signature:</strong><span class="line"></span></div>
                                    
                                </div>
                                </div>
                            </div>
                        </div>


                    </div>
                
                </div>
            </div>
            <div  id="invoice-container">
                <p class="text-end"> <span id="invoiceDateTime"></span></p>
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
                    // if (allFull) {
                    //     delQtyHeading.classList.add("hideOnPrint");
                    // } else {
                    //     delQtyHeading.classList.remove("hideOnPrint");
                    // }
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
                // Save original title
                const originalTitle = document.title;
                // Replace spaces with underscores for print
                document.title = originalTitle.replace(/\s+/g, '_');
                window.print();
                // Restore original title after printing
                setTimeout(function() {
                    document.title = originalTitle;
                    document.getElementById("printBtnCont").style.display = "block";
                }, 500);
            });

            
        });
    </script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.pices_in_box_input').forEach(function(input) {
        input.addEventListener('input', function() {
            var row = input.closest('tr');
            var totalPiecesSpan = row.querySelector('.totalPieces');
            var deliveredQty = parseInt(totalPiecesSpan.getAttribute('data-delivered')) || 0;
            var pieces = parseInt(input.value) || 0;
            var pices_in_box_print = row.querySelector('.pices_in_box_print');
            // Only update deliveredQtyValue with the multiplication
            var deliveredQtyValueSpan = row.querySelector('.deliveredQtyValue');
            if (deliveredQtyValueSpan) {
                deliveredQtyValueSpan.textContent = pieces * deliveredQty;
            }
            // totalPiecesSpan always shows deliveredQty (original)
            totalPiecesSpan.textContent = deliveredQty;
            pices_in_box_print.textContent = pieces;
        });
    });
});
</script>
</body>

</html>