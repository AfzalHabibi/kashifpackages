<!-- header -->

<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- import purchase class -->
<?php require_once __DIR__ . '/../../models/Purchase.php'; ?>
    
<?php 
title("Dashboard"); 
$sale = new Sale;
$purchase = new Purchase();

// Get sales and purchase statistics
$todaySales = $sale->getTodaySalesStats();
$monthSales = $sale->getMonthSalesStats();
$todayPurchases = $purchase->getTodayPurchaseStats();
$monthPurchases = $purchase->getMonthPurchaseStats();
$avgSales = $sale->getMonthlyAverageSales();
$avgPurchases = $purchase->getMonthlyAveragePurchases();

// Get last 7 days data
$lastSevenDaysSales = $sale->getLastSevenDaysSales();
$lastSevenDaysPurchases = $purchase->getLastSevenDaysPurchases();

// Initialize arrays for last 7 days
$chartData = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chartData[$date] = [
        'date' => date('M d', strtotime($date)),
        'sales' => 0,
        'purchases' => 0
    ];
}

// Fill in actual sales data
foreach ($lastSevenDaysSales as $sale) {
    if (isset($chartData[$sale['date']])) {
        $chartData[$sale['date']]['sales'] = (float)$sale['total_amount'];
    }
}

// Fill in actual purchase data
foreach ($lastSevenDaysPurchases as $purchase) {
    if (isset($chartData[$purchase['date']])) {
        $chartData[$purchase['date']]['purchases'] = (float)$purchase['total_amount'];
    }
}

// Format data for chart
$dates = array_column($chartData, 'date');
$salesData = array_column($chartData, 'sales');
$purchaseData = array_column($chartData, 'purchases');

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
    // Convert PHP data to JavaScript variables and ensure they are numbers
    const dates = <?= json_encode($dates) ?>;
    const salesData = <?= json_encode($salesData) ?>.map(value => Number(value || 0));
    const purchaseData = <?= json_encode($purchaseData) ?>.map(value => Number(value || 0));

    const options = {
        series: [{
            name: 'Sales',
            data: salesData
        }, {
            name: 'Purchases',
            data: purchaseData
        }],
        chart: {
            type: 'area',
            height: 350,
            zoom: {
                enabled: false
            },
            toolbar: {
                show: false
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        colors: ['#008FFB', '#FF4560'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.3,
                stops: [0, 90, 100]
            }
        },
        xaxis: {
            categories: dates,
            type: 'category',
            tickPlacement: 'on',
            labels: {
                rotate: -45,
                rotateAlways: true,
                style: {
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            labels: {
                formatter: function(val) {
                    return '<?= CURRENCY_SYMBOL1 ?> ' + val.toFixed(0);
                }
            }
        },
        tooltip: {
            shared: true,
            y: {
                formatter: function(val) {
                    return '<?= CURRENCY_SYMBOL1 ?> ' + val.toFixed(2);
                }
            }
        },
        legend: {
            position: 'top',
            horizontalAlign: 'right',
            offsetY: -25,
            offsetX: -5
        }
    };

    document.addEventListener("DOMContentLoaded", function() {
        try {
            const chart = new ApexCharts(document.querySelector("#layout1-chart-5"), options);
            chart.render();
        } catch (error) {
            console.error("Chart rendering error:", error);
        }
    });
</script>