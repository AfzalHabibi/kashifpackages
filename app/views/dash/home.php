<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php title("Dashboard"); ?>

<div class="container-fluid pb-4 animate-fade-in">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-transparent card-block card-stretch card-height border-none">
                <div class="card-body p-0 mt-lg-2 mt-0">
                    <h3 class="mb-3 text-center">Welcome <?= $_SESSION["user_name"] ?> to Kashifpackages</h3>
                    <p class="mb-0 mr-4 text-center">Let's overview your responsibilities in this company.</p>
                </div>
            </div>
        </div>
        <?php if (allows("dashboard")) { ?>
            <div class="col-lg-12">
                <div class="row">
                    <!-- Sales Overview -->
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
                                                <p class="mb-0" id="sales-orders-count">0</p>
                                                <p class="mb-0" id="sales-orders-amount">Rs. 0.00</p>
                                            </div>
                                            <div class="ml-4">
                                                <h5 id="sales-period-label">This Month</h5>
                                                <p class="mb-0">Orders: <span id="sales-orders-count2">0</span></p>
                                                <p class="mb-0" id="sales-orders-amount2">Rs. 0.00</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Purchase Overview -->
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
                                                <p class="mb-0" id="purchase-orders-count">0</p>
                                                <p class="mb-0" id="purchase-orders-amount">Rs. 0.00</p>
                                            </div>
                                            <div class="ml-4">
                                                <h5 id="purchase-period-label">This Month</h5>
                                                <p class="mb-0">Orders: <span id="purchase-orders-count2">0</span></p>
                                                <p class="mb-0" id="purchase-orders-amount2">Rs. 0.00</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Order Summary and Chart -->
            <div class="col-lg-12">
                <div class="card card-block card-stretch card-height">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Order Summary</h4>
                        </div>
                        <div class="card-header-toolbar d-flex align-items-center">
                            <select id="dashboard-filter" style="width:200px">
                                <option value="month" selected>This Month</option>
                                <option value="year">This Year</option>
                                <option value="week">This Week</option>
                                <option value="today">Today</option>
                            </select>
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
                                    <h5 id="avg-sales-amount">Rs. 0.00</h5>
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
                                    <h5 id="avg-purchase-amount">Rs. 0.00</h5>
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
        <?php } ?>
    </div>
    <!-- Page end  -->
</div>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.41.0/dist/apexcharts.min.js"></script>
<script>
function formatCurrency(amount) {
    return 'Rs. ' + Number(amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}

function getPeriodLabel(filter) {
    switch (filter) {
        case 'today': return 'Today';
        case 'week': return 'This Week';
        case 'year': return 'This Year';
        case 'month': default: return 'This Month';
    }
}

function updateDashboard(filter) {
    fetch('/dashboard/data?filter=' + filter)
        .then(res => res.json())
        .then(data => {
            // Sales Overview
            document.getElementById('sales-orders-count').innerText = data.salesStats.count || 0;
            document.getElementById('sales-orders-amount').innerText = formatCurrency(data.salesStats.total_amount);
            document.getElementById('sales-orders-count2').innerText = data.salesStats.count || 0;
            document.getElementById('sales-orders-amount2').innerText = formatCurrency(data.salesStats.total_amount);
            document.getElementById('sales-period-label').innerText = getPeriodLabel(filter);

            // Purchase Overview
            document.getElementById('purchase-orders-count').innerText = data.purchaseStats.count || 0;
            document.getElementById('purchase-orders-amount').innerText = formatCurrency(data.purchaseStats.total_amount);
            document.getElementById('purchase-orders-count2').innerText = data.purchaseStats.count || 0;
            document.getElementById('purchase-orders-amount2').innerText = formatCurrency(data.purchaseStats.total_amount);
            document.getElementById('purchase-period-label').innerText = getPeriodLabel(filter);

            // Averages
            document.getElementById('avg-sales-amount').innerText = formatCurrency(data.avgSales.average_amount);
            document.getElementById('avg-purchase-amount').innerText = formatCurrency(data.avgPurchases.average_amount);

            // Chart Data
            let chartData = [];
            let purchaseChartData = [];
            let categories = [];

            if (filter === 'year') {
                // For year, chartData is by month
                categories = data.chartData.map(row => row.date);
                chartData = data.chartData.map(row => Number(row.total_amount || 0));
                // For purchases, you can fetch purchase chart data similarly if needed
                // purchaseChartData = ...
            } else {
                // For week/month/today, chartData is by day
                categories = data.chartData.map(row => row.date);
                chartData = data.chartData.map(row => Number(row.total_amount || 0));
                // purchaseChartData = ...
            }

            if (window.dashboardChart) {
                window.dashboardChart.updateOptions({
                    xaxis: { categories: categories },
                    series: [
                        { name: 'Sales', data: chartData }
                        // Add purchases series if you want to show both
                        // ,{ name: 'Purchases', data: purchaseChartData }
                    ]
                });
            }
        });
}

document.addEventListener("DOMContentLoaded", function() {
    // Chart setup (initialize with empty data, will update via AJAX)
    window.dashboardChart = new ApexCharts(document.querySelector("#layout1-chart-5"), {
        chart: { id: 'sales-purchases', height: 350, type: 'area', animations: { enabled: true } },
        series: [{ name: 'Sales', data: [] }],
        xaxis: { type: 'category', categories: [] },
        yaxis: { labels: { formatter: function(value) { return 'Rs. ' + Number(value || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}); } } },
        colors: ['#008FFB'],
        stroke: { curve: 'smooth', width: 2 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.3 } },
        dataLabels: { enabled: false },
        tooltip: { shared: true, y: { formatter: function(value) { return 'Rs. ' + Number(value || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}); } } }
    });
    window.dashboardChart.render();

    // Initial load
    updateDashboard('month');

    // Filter change
    document.getElementById('dashboard-filter').addEventListener('change', function() {
        updateDashboard(this.value);
    });
});
</script>