<!-- header -->
<?php
require_once __DIR__ . '/../../../app/models/User.php';
$userModel = new User();
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $user = $userModel->getById($user_id);
    $formattedDate = date('j F, Y', strtotime($user["created_at"]));
}
function allows($permission)
{
    $Gate = new Gate;
    return $Gate->allows($permission);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $customer["fullName"]  ?>'s Ledger</title>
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
            j.src = '../../../../../../www.googletagmanager.com/gtm5445.html?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-WNGH9RL');
        window.tag_manager_event = 'dashboard-free-preview';
        window.tag_manager_product = 'Posdash';
    </script>
    <!-- End Google Tag Manager -->
    <style>
        :root {
            --blue-color: #000;
        }

        .Print-container {
            max-width: 1000px;
            margin: auto;
        }

        p {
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

            .print-button,
            .hideOnPrint {
                display: none !important;
                visibility: none !important;
            }

            table,
            .table-responsive-sm,
            thead,
            tbody,
            tr {
                width: 100% !important;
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

        th,
        td,
        .table td {
            border: 1px solid #000 !important;
            color: #000;
            word-break: break-word;
            white-space: normal;
            padding: 3px !important;
        }

        td b,
        h6,
        h1,
        h2,
        h3,
        h4,
        h5 {
            color: #000 !important;
        }

        .blue1-text-color {
            color: var(--blue-color);
        }

        #invoice-container {
            position: absolute;
            bottom: 10px;
            right: 20px;
        }

        .or-detail,
        .card,
        .border-bottom,
        hr {
            border-color: #000 !important;
        }
        .border-bottom {
            border-bottom-width: 2px !important;
        }
        hr{
            border-top: 2px solid #000 !important;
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
            background-color: #ff7e41;
            color: #DCDFE8;
        }

        .secondary-btn:hover {
            background: rgb(170, 77, 34);
        }

        strong {
            color: black;
        }

        .footer-line {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .footer-line .footer-heading {
            min-width: 120px;
            font-size: 18px;
            font-weight: 800;
        }

        .footer-line .line {
            flex-grow: 1;
            border-bottom: 1px solid #000;
            margin-left: 10px;
        }
        .sub-table-th,
        .sub-table-td {
            padding: 2px !important;
            border: 1px solid gray !important;
            text-align: center;
            /* font-weight: 600; */
            font-size: 12px;
        }
    </style>
</head>
<body>
    <!-- main -->
    <?php
    $totalDebit = 0;
    $totalCredit = 0;
    $closingBalance = 0;
    if (!empty($ledgerEntries)) {
        foreach ($ledgerEntries as $entry) {
            if($entry["sales_invoice_no"] !== null) {
                $totalDebit += floatval($entry['amout_with_taxes']);
            } else {
                $totalDebit += floatval($entry['gross_amount']);
            }
            $totalCredit += floatval($entry['credit']);
        }
        $closingBalance = $totalDebit - $totalCredit;
    }
    ?>

    <div class="Print-container">
        <div class="d-flex justify-content-end pt-3 print-button mb-1" id="printBtnCont">
            <button type="button" id="printBtn" class="secondary-btn">
                <i class="ri-printer-line"></i> Print Ledger
            </button>
        </div>
        <div class="py-5 border px-2">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="print">
                        <div class="bg-white header-invoice d-flex justify-content-between border-bottom pb-3">
                            <div class="invoice-header">
                                <div class="company-logo">
                                    <img width="172" height="87" src="<?= BASE_URL ?>/public/images/logo.png" alt="Logo">
                                </div>
                            </div>
                            <div>
                                <h1 class="blue1-text-color text-center text-capitalize"><?= ucwords(strtolower($customer["fullName"])) ?>'s Ledger</h1>
                            </div>
                            <div style="width: 280px; text-align: left;">
                                <h1 class="package-name"><?= PACKAGE_NAME ?></h1>
                                <p><strong>Address: </strong> <?= COMPANY_ADDRESS ?></p>
                                <p><strong>Phone: </strong> <?= COMPANY_PHONE1 ?></p>
                            </div>
                        </div>
                        <div class="w-100 pt-3">
                            <div class="d-flex justify-content-between">

                                <div class="col-lg-12 col-sm-12 p-0">
                                    <div>
                                        <div class="card-body p-0">
                                            <h4 class="card-title">Ledger Details</h4>
                                            <div class="row">
                                                <div class="col-6">
                                                    <p class="card-text"><strong>Name:</strong> <?= $customer["fullName"] ? $customer["fullName"]:"-" ?></p>
                                                    <p class="card-text"><strong>Address:</strong> <?= $customer["address"]?$customer["address"]:"-" ?></p>
                                                </div>
                                                <div class="col-6">
                                                    <p class="card-text"><strong>Phone:</strong> <?= $customer["phone"]?$customer["phone"]:"-" ?></p>
                                                    <?php
                                                    if ($customer["email"]) { ?>
                                                        <p class="card-text"><strong>Email:</strong> <?= $customer["email"] ?></p>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="my-3">
                                <h5 class="mb-3">Ledger Summary</h5>
                            </div>
                            <div class="col-12 p-0 w-100">
                                <div class="table-responsive-sm w-100">
                                    <table class="table p-1" style="width: 100% !important; table-layout: fixed; border-radius: 0">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 15%;" scope="col">Date</th>
                                                <th class="text-center" style="width: 15%;" scope="col">Type</th>
                                                <th class="text-center" style="width: 15%;" scope="col">Reference</th>
                                                <th class="text-center" style="width: 15%;" scope="col">Gross Amount</th>
                                                <th class="text-center" style="width: 25%;" scope="col">Debit</th>
                                                <th class="text-center" style="width: 15%;" scope="col">Credit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($ledgerEntries)) { ?>
                                                <?php foreach ($ledgerEntries as $entry) { ?>
                                                    <tr>
                                                        <td class="text-center"><?= date('j F, Y', strtotime($entry["transaction_date"])) ?></td>
                                                        <td class="text-center"><?= ucfirst($entry["type"]) ?: "-" ?></td>
                                                        <td class="text-center"><?= $entry["reference_no"] ?: "-" ?></td>
                                                        <td class="text-center"><?= $entry["gross_amount"] > 0 ?  number_format($entry["gross_amount"], 2) : '-' ?></td>
                                                        <td class="text-center">
                                                            <?php if ($entry["sales_invoice_no"]) { ?>
                                                            <table style="width:100%; border:none;">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="sub-table-th" scope="col">S.T</th>
                                                                        <th class="sub-table-th" scope="col">I.T</th>
                                                                        <th class="sub-table-th" scope="col">With Taxes</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="sub-table-td">
                                                                            <?= $entry["sales_tax"] ? $entry["sales_tax"] . "%" : "18%" ?></td>
                                                                        <td class="sub-table-td">
                                                                            <?= $entry["income_tax"] ? $entry["income_tax"] . "%" : "5.5%" ?>
                                                                        </td>
                                                                        <td class="sub-table-td font-weight-700 font-size-14">
                                                                            <?=
                                                                            $entry["amout_with_taxes"]?$entry["amout_with_taxes"]:"-"
                                                                            ?>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                            <?php } else { ?>
                                                                <?= $entry["gross_amount"] > 0 ?  number_format($entry["gross_amount"], 2) : '-' ?>
                                                            <?php } ?>
                                                        </td>
                                                        <td class="text-center"><?= $entry["credit"] > 0 ?  number_format($entry["credit"], 2) : '-' ?></td>
                                                    </tr>
                                                <?php } ?>
                                            <?php } else { ?>
                                                <tr>
                                                    <td colspan="6" class="text-center">No transactions found</td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="offset-md-7 col-md-5 offset-sm-7 col-sm-5">
                                    <div class="or-detail rounded">
                                        <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                            <h6>Total Debit:</h6>
                                            <h5 class="text-dark font-weight-700"><?= number_format($totalDebit, 2) ?></h5>
                                        </div>
                                        <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                            <h6>Total Credit:</h6>
                                            <h5 class="text-dark font-weight-700"><?= number_format($totalCredit, 2) ?></h5>
                                        </div>
                                        <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                            <h6>Closing Balance:</h6>
                                            <h4 class="text-dark font-weight-700"><?= number_format($closingBalance, 2) ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="print-footer">
                                <div class="mt-5 border-top pt-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="footer-line"><strong class="footer-heading">Issued by:</strong><span class="line"></span></div>
                                            <div class="footer-line"><strong class="footer-heading">Name:</strong><span class="line"></span></div>
                                        </div>
                                        <div class="col-6">
                                            <div class="footer-line"><strong class="footer-heading">Checked by:</strong><span class="line"></span></div>
                                            <div class="footer-line"><strong class="footer-heading">Signature:</strong><span class="line"></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Payment Modal -->
    <div class="modal fade bd-example-modal-lg" id="addPaymentId" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Payment for <?= $customer["fullName"] ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="addPaymentForm" action="<?= BASE_URL ?>/payments/store?type=simplePayment" method="post" data-toggle="validator">
                        <input type="hidden" name="customer_id" id="customer_idId" value="<?= $customer["external_user_id"] ?>">
                        <div class="row">
                            <div class="form-group col-6">
                                <label>Payment Amount *</label>
                                <input type="number" name="amount" required maxlength="20">
                            </div>
                            <div class="form-group col-6">
                                <label>Payment Date </label>
                                <input type="date" name="payment_date" class="form-control-sm form-control currentDate">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Payment Method *</label>
                                <select name="payment_method" required>
                                    <option value="" disabled selected>Select</option>
                                    <option value="cash">Cash</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="online_transfer">Online Transfer</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Reference Number </label>
                                <input type="text" name="reference_number" maxlength="20">
                            </div>
                            <div class="form-group col-12">
                                <label>Description </label>
                                <textarea maxlength="100" name="description" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="secondary-btn" data-dismiss="modal">Close</button>
                            <button type="submit" class="primary-btn btn-sm">Add Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const printBtn = document.getElementById("printBtn");
            printBtn.addEventListener("click", function() {
                document.getElementById("printBtnCont").style.display = "none";
                window.print();
                document.getElementById("printBtnCont").style.display = "block";
            });
        });
    </script>
</body>

</html>