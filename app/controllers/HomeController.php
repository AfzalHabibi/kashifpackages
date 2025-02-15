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
}