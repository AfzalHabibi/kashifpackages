<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Quotation Invoice</title>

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
        table,.table-responsive-sm,thead,tbody,tr{
            width:100% !important;
        }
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
   td b,h6,h1,h2,h3,h4,h5 {
        color:#000 !important;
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


    <div class="Print-container">
        <div class="d-flex justify-content-end  pt-3 print-button mb-1" id="printBtnCont"><button type="button" id="printBtn" class="secondary-btn ">
            <i class="ri-printer-line"></i> Print Bill
        </button></div>
        <div class=" py-5 border px-3">

            <div class="row justify-content-center">
            <div class="col-lg-10">
              

                <div class="print ">
                    <div class=" bg-white header-invoice d-flex justify-content-between border-bottom pb-3">
                        <div class="invoice-header">
                            <div class="company-logo">
                                <img width="172" height="87" src="<?= BASE_URL ?>/public/images/logo.png" alt="Logo">
                            </div>
                        </div>
                         <div>
                            <h1 class="blue1-text-color">Quotation Bill</h1>
                        </div>
                        <div style="width: 280px; text-align: left;">
                            <h1 class="package-name"><?= PACKAGE_NAME ?></h1>
                            <p><strong>Address: </strong> <?= COMPANY_ADDRESS ?></p>
                            <p><strong>Phone: </strong> <?= COMPANY_PHONE1 ?></p>
                        </div>
                    </div>
                    <div class="w-100 pt-3">
                        <div class="d-flex justify-content-between">
                            <div class="col-lg-6 col-sm-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h4 class="card-title ">Quotation Bill</h4>
                                        <p class="card-text"><strong>From:</strong> <?= PACKAGE_NAME ?></p>
                                        <p class="card-text"><strong>Date:</strong> <?= date('j F, Y', strtotime($quotation["quotation_date"])) ?></p>
                                        <p class="card-text"><strong>Quotation#</strong> <?= $quotation["quotation_id"] ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h4 class="card-title ">Customer Details</h4>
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
                                <h5 class="mb-3">Quotation Summary</h5>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="table-responsive-sm w-100">
                                <table class="table p-1" style="width: 100% !important; table-layout: fixed;border-radius:0">
                                    <thead>
                                        <tr>
                                            <th class="text-center p-1" scope="col" style="width: 7%;">Sr#</th>
                                            <th class="text-center p-1" scope="col" style="width: 10%;">Name</th>
                                            <th class="text-center p-1" scope="col" style="width: 10%;">Ply</th>
                                            <th class="text-center p-1" scope="col" style="width: 8%;">Size</th>
                                            <th class="text-center p-1" scope="col" style="width: 15%;">Qty</th>
                                            <th class="text-center p-1" scope="col" style="width: 10%;">Rate</th>
                                            <th class="text-center p-1" scope="col" style="width: 15%;">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($quotaionItems)) {
                                            $total = 0;
                                            $sr = 0;
                                        ?>
                                            <?php foreach ($quotaionItems as $quotaionItem) {
                                                $total += $quotaionItem["sub_total"];
                                                $sr += 1;
                                                $product = $productModel->getById($quotaionItem["product_id"]);
                                            ?>
                                                <tr class="orders-tr">
                                                    <th class="text-center p-1" scope="row"><?= $sr ?></th>
                                                    <td class="text-center p-1"> <?= $product["product_name"] ? $product["product_name"] : "-" ?></td>
                                                    <td class="text-center p-1"> <?= $product["ply"] ? $product["ply"] : "-" ?></td>
                                                    <td class="text-center p-1"> <?= $product["size"] ? $product["size"] : "-" ?></td>
                                                    <td class="text-center p-1"> <?= $quotaionItem["quantity"] ? $quotaionItem["quantity"] : "-" ?></td>
                                                    <td class="text-center p-1"><?=  $quotaionItem["sale_price"] ?></td>
                                                    <td class="text-center p-1"><b><?=  $quotaionItem["sub_total"] ?></b></td>
                                                </tr>
                                            <?php }
                                        } else { ?>
                                            <tr>
                                                <h3>Quotaions are not Found</h3>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="offset-md-7 col-md-5 offset-sm-7 col-sm-5">
                            <div class="or-detail rounded">
                                <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                    <h6>Total Amount:</h6>
                                    <h3 class="text-dark font-weight-700"><?=CURRENCY_SYMBOL1 . " " . $total ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="print-footer">
                            <div class="mt-5 border-top pt-3">
                                <div class="row">
                                <!-- Left Section -->
                                <div class="col-6">
                                    <div class="footer-line"><strong class="footer-heading">Issued by:</strong><span class="line"></span></div>
                                    <div class="footer-line"><strong class="footer-heading">Name:</strong><span class="line"></span></div>
                                </div>

                                <!-- Right Section -->
                                <div class="col-6">
                                    <div class="footer-line"><strong class="footer-heading">Checked by:</strong><span class="line"></span></div>
                                    <div class="footer-line"><strong class="footer-heading">Signature:</strong><span class="line"></span></div>
                                    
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