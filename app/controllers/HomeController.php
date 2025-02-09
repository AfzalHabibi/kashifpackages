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
            $this->view('others/stocks');
        });
    }

    public function report()
    {
        $this->tryCatch(function () {
            $this->view('others/reports');
        });
    }

    public function activity_logs()
    {
        
        $this->tryCatch(function () {
            $allLogs = $this->auditLogModel->getAllLogs();
            $this->view('others/showLogs', ['allLogs' => $allLogs]);
        });
    }
    public function inventoryLogs()
{

    $this->tryCatch(function () {
        
        $getAllInventoryLogs = $this->auditLogModel->getAllInventoryLogs();
        $this->view('others/inventory_logs', ['allInventoryLogs' => $getAllInventoryLogs]);
    });
}

    public function challan_detail()
    {
        $this->tryCatch(function () {
            $this->view('others/challan_detail');
        });
    }

    public function delivery_detail()
    {
        $this->tryCatch(function () {
            $this->view('others/delivery_detail');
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