<!-- header -->

<?php

 require_once __DIR__ . '/../layouts/header.php'
  ?>
<?php 
require_once __DIR__ . '/../../models/Purchase.php'; 
require_once __DIR__ . '/../../models/Sale.php'; 
?>
    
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
                        <h3 class="mb-3 text-center">Well come <?= $_SESSION["user_name"]?> to the Kashifpackages</h3>
                        <p class="mb-0 mr-4 text-center">Lets Overview of your responsibilies in this Company.</p>
                    </div>
                </div>
            </div>
            <?php if(allows("dashboard")){?>
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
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
                                                    <p class="mb-0">Sales: <?= $todaySales['count'] ?? 0 ?></p>
                                                    <p class="mb-0"><?= formatCurrency($todaySales['total_amount']) ?></p>
                                                </div>
                                                <div class="ml-4">
                                                    <h5>This Month</h5>
                                                    <p class="mb-0">Sales: <?= $monthSales['count'] ?? 0 ?></p>
                                                    <p class="mb-0"><?= formatCurrency($monthSales['total_amount']) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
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
                                    <div class="progress progress-round m-0 orange conversation-bar" data-percent="100">
                                        <span class="progress-left">
                                            <span class="progress-bar"></span>
                                        </span>
                                        <span class="progress-right">
                                            <span class="progress-bar"></span>
                                        </span>
                                        <div class="progress-value text-secondary">100%</div>
                                    </div>
                                    <div class="progress-value ml-3 pr-5 border-right">
                                        <h5><?= formatCurrency($avgSales['average_amount']) ?></h5>
                                        <p class="mb-0">Average Sales</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center ml-5 progress-order-right">
                                    <div class="progress progress-round m-0 primary conversation-bar" data-percent="100">
                                        <span class="progress-left">
                                            <span class="progress-bar"></span>
                                        </span>
                                        <span class="progress-right">
                                            <span class="progress-bar"></span>
                                        </span>
                                        <div class="progress-value text-primary">100%</div>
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

<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.41.0/dist/apexcharts.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Ensure data is properly formatted
    const dates = <?= json_encode(array_values($dates)) ?>;
    const salesData = <?= json_encode(array_values($salesData)) ?>.map(v => Number(v || 0));
    const purchaseData = <?= json_encode(array_values($purchaseData)) ?>.map(v => Number(v || 0));

    // Create chart configuration
    const options = {
        chart: {
            id: 'sales-purchases',
            height: 350,
            type: 'area',
            animations: {
                enabled: true
            }
        },
        series: [
            {
                name: 'Sales',
                data: salesData
            },
            {
                name: 'Purchases',
                data: purchaseData
            }
        ],
        xaxis: {
            type: 'category',
            categories: dates,
            labels: {
                rotate: -45,
                style: {
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            labels: {
                formatter: function(value) {
                    if (value === null || value === undefined) return '<?= CURRENCY_SYMBOL1 ?> 0';
                    return '<?= CURRENCY_SYMBOL1 ?> ' + parseFloat(value).toLocaleString('en-US', {
                        maximumFractionDigits: 2,
                        minimumFractionDigits: 2
                    });
                }
            }
        },
        colors: ['#008FFB', '#FF4560'],
        stroke: {
            curve: 'smooth',
            width: 2
        },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.3
            }
        },
        dataLabels: {
            enabled: false
        },
        tooltip: {
            shared: true,
            y: {
                formatter: function(value) {
                    if (value === null || value === undefined) return '<?= CURRENCY_SYMBOL1 ?> 0.00';
                    return '<?= CURRENCY_SYMBOL1 ?> ' + parseFloat(value).toLocaleString('en-US', {
                        maximumFractionDigits: 2,
                        minimumFractionDigits: 2
                    });
                }
            }
        }
    };

    try {
        // Initialize chart
        const chartElement = document.querySelector("#layout1-chart-5");
        if (chartElement) {
            const chart = new ApexCharts(chartElement, options);
            chart.render();
        } else {
            console.error("Chart container not found");
        }
    } catch (error) {
        console.error("Chart initialization error:", error);
    }
});
</script>