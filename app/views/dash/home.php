<!-- header -->

<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- import purchase class -->
<?php require_once __DIR__ . '/../../models/Purchase.php'; ?>
    
<?php 
title("Dashboard"); 
$sale = new Sale;
$purchase = new Purchase();

// Get sales statistics
$todaySales = $sale->getTodaySalesStats();
$monthSales = $sale->getMonthSalesStats();

// Get purchase statistics
$todayPurchases = $purchase->getTodayPurchaseStats();
$monthPurchases = $purchase->getMonthPurchaseStats();

// Get average statistics
$avgSales = $sale->getMonthlyAverageSales();
$avgPurchases = $purchase->getMonthlyAveragePurchases();

// Get chart data
$lastSevenDaysSales = $sale->getLastSevenDaysSales();
$lastSevenDaysPurchases = $purchase->getLastSevenDaysPurchases();

// Format data for chart
$dates = [];
$salesData = [];
$purchaseData = [];

// Get last 7 days
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $dates[] = date('M d', strtotime($date));
    $salesData[$date] = 0;
    $purchaseData[$date] = 0;
}

// Fill in actual data
foreach ($lastSevenDaysSales as $sale) {
    $salesData[$sale['date']] = (float)$sale['total_amount'];
}

foreach ($lastSevenDaysPurchases as $purchase) {
    $purchaseData[$purchase['date']] = (float)$purchase['total_amount'];
}

// Helper function to format currency
function formatCurrency($amount) {
    return 'Rs. ' . number_format($amount ?? 0, 2);
}
?>
<script>
const currentDate = new Date();

// Get the current month (0-based index, so add 1)
const currentMonth = currentDate.getMonth() + 1;

</script>
<!-- main -->
<div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-transparent card-block card-stretch card-height border-none">
                    <div class="card-body p-0 mt-lg-2 mt-0">
                        <h3 class="mb-3 text-center">Well come <?= $_SESSION["userName"]?> to the Kashifpackages</h3>
                        <p class="mb-0 mr-4 text-center">Lets Overview of your responsibilies in this Company.</p>
                    </div>
                </div>
            </div>
            <?php if(allows("dashboard")){?>
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-4">
                            <div class="card card-block card-stretch card-height">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-4 card-total-sale">
                                        <div class="icon iq-icon-box-2 bg-info-light">
                                            <img src="<?= BASE_URL ?>/public/assets/images/product/1.png" class="img-fluid" alt="image">
                                        </div>
                                        <div>
                                            <p class="mb-2">Sales Overview</p>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <h5>Today</h5>
                                                    <p class="mb-0">Orders: <?= $todaySales['count'] ?? 0 ?></p>
                                                    <p class="mb-0"><?= formatCurrency($todaySales['total_amount']) ?></p>
                                                </div>
                                                <div class="ml-4">
                                                    <h5>This Month</h5>
                                                    <p class="mb-0">Orders: <?= $monthSales['count'] ?? 0 ?></p>
                                                    <p class="mb-0"><?= formatCurrency($monthSales['total_amount']) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="card card-block card-stretch card-height">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-4 card-total-sale">
                                        <div class="icon iq-icon-box-2 bg-danger-light">
                                            <img src="<?= BASE_URL ?>/public/assets/images/product/2.png" class="img-fluid" alt="image">
                                        </div>
                                        <div>
                                            <p class="mb-2">Purchase Overview</p>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <h5>Today</h5>
                                                    <p class="mb-0">Orders: <?= $todayPurchases['count'] ?? 0 ?></p>
                                                    <p class="mb-0"><?= formatCurrency($todayPurchases['total_amount']) ?></p>
                                                </div>
                                                <div class="ml-4">
                                                    <h5>This Month</h5>
                                                    <p class="mb-0">Orders: <?= $monthPurchases['count'] ?? 0 ?></p>
                                                    <p class="mb-0"><?= formatCurrency($monthPurchases['total_amount']) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">  
                    <div class="card card-block card-stretch card-height">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Order Summary</h4>
                            </div>                        
                            <div class="card-header-toolbar d-flex align-items-center">
                                <div class="dropdown">
                                    <span class="dropdown-toggle dropdown-bg btn" id="dropdownMenuButton005"
                                        data-toggle="dropdown">
                                        This Month<i class="ri-arrow-down-s-line ml-1"></i>
                                    </span>
                                    <div class="dropdown-menu dropdown-menu-right shadow-none"
                                        aria-labelledby="dropdownMenuButton005">
                                        <a class="dropdown-item" href="#">Year</a>
                                        <a class="dropdown-item" href="#">Month</a>
                                        <a class="dropdown-item" href="#">Week</a>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        <div class="card-body">
                            <div class="d-flex flex-wrap align-items-center mt-2">
                                <div class="d-flex align-items-center progress-order-left">
                                    <div class="progress progress-round m-0 orange conversation-bar" data-percent="46">
                                        <span class="progress-left">
                                            <span class="progress-bar"></span>
                                        </span>
                                        <span class="progress-right">
                                            <span class="progress-bar"></span>
                                        </span>
                                        <div class="progress-value text-secondary">46%</div>
                                    </div>
                                    <div class="progress-value ml-3 pr-5 border-right">
                                        <h5><?= formatCurrency($avgSales['average_amount']) ?></h5>
                                        <p class="mb-0">Average Sales</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center ml-5 progress-order-right">
                                    <div class="progress progress-round m-0 primary conversation-bar" data-percent="46">
                                        <span class="progress-left">
                                            <span class="progress-bar"></span>
                                        </span>
                                        <span class="progress-right">
                                            <span class="progress-bar"></span>
                                        </span>
                                        <div class="progress-value text-primary">46%</div>
                                    </div>
                                    <div class="progress-value ml-3">
                                        <h5><?= formatCurrency($avgPurchases['average_amount']) ?></h5>
                                        <p class="mb-0">Average Purchases</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div id="layout1-chart-5"></div>
                        </div>
                    </div>
                </div>
            <?php }?>
        </div>
        <!-- Page end  -->
    </div>
    </div>
</div>

<!-- footer -->
 
<?php require_once __DIR__ . '/../layouts/footer.php' ?>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    var options = {
        series: [{
            name: 'Sales',
            data: <?= json_encode(array_values($salesData)) ?>
        }, {
            name: 'Purchases',
            data: <?= json_encode(array_values($purchaseData)) ?>
        }],
        chart: {
            height: 350,
            type: 'area',
            toolbar: { show: false }
        },
        dataLabels: { enabled: false },
        stroke: {
            curve: 'smooth'
        },
        xaxis: {
            categories: <?= json_encode($dates) ?>,
        },
        yaxis: {
            labels: {
                formatter: function(value) {
                    return '<?= CURRENCY_SYMBOL1 ?> ' + value.toFixed(2);
                }
            }
        },
        tooltip: {
            y: {
                formatter: function(value) {
                    return '<?= CURRENCY_SYMBOL1 ?> ' + value.toFixed(2);
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#layout1-chart-5"), options);
    chart.render();
</script>