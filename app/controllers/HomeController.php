<?php

class HomeController extends BaseController
{
    private $homeModel;

    public function __construct()
    {
        $this->homeModel = $this->model('Home');
    }
    public function index()
    {   
        $this->tryCatch(function () {
            $this->view('dash/home', ['title' => "index method"]);
        });
    }

    public function error_404()
    {
        $this->tryCatch(function () {
            $this->view('error_pages/err_404');
        });
    }


    public function unauthorized()
    {
        $this->tryCatch(function () {
            $this->view('error_pages/unauthorized');
        });
    }
    public function general_setting()
    {
        $this->tryCatch(function () {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $varNames = $_POST['var_name'];
                $varValues = $_POST['var_value'];

                // Combine var_name and var_value into an associative array
                $settings = [];
                for ($i = 0; $i < count($varNames); $i++) {
                    $settings[] = [
                        'var_name' => $varNames[$i],
                        'var_value' => $varValues[$i]
                    ];
                }
                
                foreach ($settings as $setting) {
                   
                    $this->homeModel->updateSetting($setting["var_name"], $setting);
                }
            }
            $allsettings = $this->homeModel->getAllSetting();
            $this->view('others/general_setting', ["allsettings" => $allsettings]);
        });
    }

public function dashboard_data()
{
    $this->tryCatch(function () {
        require_once __DIR__ . '/../models/Purchase.php';
        require_once __DIR__ . '/../models/Sale.php';
        $sale = new Sale;
        $purchase = new Purchase();

        $filter = $_GET['filter'] ?? 'month'; // default: this month

        // Helper to get date ranges
        function getDateRange($filter) {
            $today = date('Y-m-d');
            switch ($filter) {
                case 'today':
                    return [$today, $today];
                case 'week':
                    $start = date('Y-m-d', strtotime('monday this week'));
                    $end = date('Y-m-d', strtotime('sunday this week'));
                    return [$start, $end];
                case 'year':
                    $start = date('Y-01-01');
                    $end = date('Y-12-31');
                    return [$start, $end];
                case 'month':
                default:
                    $start = date('Y-m-01');
                    $end = date('Y-m-t');
                    return [$start, $end];
            }
        }

        [$start, $end] = getDateRange($filter);

        // Sales stats
        $salesStats = $sale->getStatsByRange($start, $end);
        $avgSales = $sale->getAverageByRange($start, $end);

        // Purchase stats
        $purchaseStats = $purchase->getStatsByRange($start, $end);
        $avgPurchases = $purchase->getAverageByRange($start, $end);

        // Chart data (last 7 days or by filter)
        $chartData = $sale->getChartData($filter);

        echo json_encode([
            'salesStats' => $salesStats,
            'avgSales' => $avgSales,
            'purchaseStats' => $purchaseStats,
            'avgPurchases' => $avgPurchases,
            'chartData' => $chartData,
        ]);
        exit;
    });
}
}