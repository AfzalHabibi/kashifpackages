<?php

class HomeController extends BaseController
{
    private $auditLogModel;
    private $homeModel;
    private $saleModel;
    private $baseModel;

    public function __construct()
    {
        $this->auditLogModel = $this->model('AuditLog');
        $this->homeModel = $this->model('Home');
        $this->saleModel = $this->model('Sale');
        $this->baseModel = new BaseModel;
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

    public function stock()
    {
        $this->tryCatch(function () {
            $this->view('others/stock');
        });
    }

    public function report()
    {
        $this->tryCatch(function () {
            $this->view('others/report');
        });
    }

    public function showLogs()
    {
        
        $this->tryCatch(function () {
            $allLogs = $this->auditLogModel->getAllLogs();
            $this->view('others/showLogs', ['allLogs' => $allLogs]);
        });
    }
    public function inventoryLogs()
{

    $this->tryCatch(function () {
        // Fetch logs for orders, products, and purchases
        $orderLogs = $this->auditLogModel->getLogsByTable('orders');
        $orderitemsLogs = $this->auditLogModel->getLogsByTable('orderitems');
        $purchaseitemsLogs = $this->auditLogModel->getLogsByTable('purchaseitems');
        $purchaseLogs = $this->auditLogModel->getLogsByTable('purchase');

        // Combine all logs into a  single array
        $inventoryLogs = array_merge($orderLogs, $orderitemsLogs,$purchaseitemsLogs, $purchaseLogs);

        // Sort logs by created_at timestamp (most recent first)
        usort($inventoryLogs, function ($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        // Pass logs to the view
        $this->view('inventory/logs', ['logs' => $inventoryLogs]);
    });
}

    public function challanDetail()
    {
        $this->tryCatch(function () {
            $this->view('others/challanDetail');
        });
    }

    public function deliveryDetail()
    {
        $this->tryCatch(function () {
            $this->view('others/deliveryDetail');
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
}