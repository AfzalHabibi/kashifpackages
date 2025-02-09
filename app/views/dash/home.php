

<!-- header  -->

<?php require_once __DIR__ . '/../layouts/header.php' ?>
    
<?php title("Dashboard"); 
$sale= new Sale;
$totalSales=count($sale->getAll());
$thisMonthSales=count($sale->getOrdersByDateMonthWise());
$allOrderItems=$sale->getAllOrderItems();
$soldProducts=0;
foreach($allOrderItems as $item){
    $soldProducts+=$item["quantity"];
}
$allSoldProd=round($soldProducts);
// Avoid division by zero
$salesPercentage = $totalSales > 0 ? ($thisMonthSales / $totalSales) * 100 : 0;

// Round the percentage to avoid long decimals
$salesPercentage = round($salesPercentage);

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
                                            <p class="mb-2">Total Sales</p>
                                            <h4><?= $totalSales ?></h4>
                                        </div>
                                    </div>                                
                                    <div class="iq-progress-bar mt-2">
                                        <span class="bg-info iq-progress progress-1" data-percent="100">
                                        </span>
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
                                            <p class="mb-2">This Month Sales</p>
                                            <h4><?= $thisMonthSales ?></h4>
                                        </div>
                                    </div>
                                    <div class="iq-progress-bar mt-2">
                                        <span class="bg-danger iq-progress progress-1" data-percent="<?= $salesPercentage?>">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="card card-block card-stretch card-height">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-4 card-total-sale">
                                        <div class="icon iq-icon-box-2 bg-success-light">
                                            <img src="<?= BASE_URL ?>/public/assets/images/product/3.png" class="img-fluid" alt="image">
                                        </div>
                                        <div>
                                            <p class="mb-2">Product Sold</p>
                                            <h4><?= $allSoldProd ?></h4>
                                        </div>
                                    </div>
                                    <div class="iq-progress-bar mt-2">
                                        <span class="bg-success iq-progress progress-1" data-percent="75">
                                        </span>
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
                                        <h5>$12,6598</h5>
                                        <p class="mb-0">Average Orders</p>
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
                                        <h5>$59,8478</h5>
                                        <p class="mb-0">Top Orders</p>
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