<?php


@session_start();







define('ROOT_PATH', dirname(__DIR__));
ini_set('xdebug.max_nesting_level', 200);
ini_set("display_errors", "on");
error_reporting(1);

require_once 'DBConnection.php';
include("DataModel.php");
include("utilities.class.php");
include_once(ROOT_PATH . '/models/User.php');
include_once(ROOT_PATH . '/models/branch.php');
include_once(ROOT_PATH . '/models/payment.php');
include_once(ROOT_PATH . '/models/s.php');
include_once(ROOT_PATH . '/models/Brand.php');
include_once(ROOT_PATH . '/models/Product.php');


include_once(ROOT_PATH . '/models/Cart.php');
include_once(ROOT_PATH . '/models/Order.php');


$data_model		=	new DataModel();
if (isset($_SESSION['objUser'])) {
	$objUser = unserialize($_SESSION['objUser']);
} else {
	$objUser = new User();
}






$util					=		new utilities();
$get					=	$_GET;
$post 					=	$_POST;
$util->add_css("bootstrap.min.css", $util->conf['site_url'] . "bootstrap/css");
$util->add_css("font-awesome.min.css", $util->conf['site_url'] . "bootstrap/css");
$util->add_css("ionicons.min.css", $util->conf['site_url'] . "bootstrap/css");
$util->add_css("AdminLTE.min.css", $util->conf['site_url'] . "dist/css");
$util->add_css("_all-skins.min.css", $util->conf['site_url'] . "dist/css/skins");
$util->add_css("blue.css", $util->conf['site_url'] . "plugins/iCheck/flat");
$util->add_css("morris.css", $util->conf['site_url'] . "plugins/morris");
$util->add_css("jquery-jvectormap-1.2.2.css", $util->conf['site_url'] . "plugins/jvectormap");
$util->add_css("datepicker3.css", $util->conf['site_url'] . "plugins/datepicker");
$util->add_css("daterangepicker.css", $util->conf['site_url'] . "plugins/daterangepicker");
$util->add_css("bootstrap3-wysihtml5.min.css", $util->conf['site_url'] . "plugins/bootstrap-wysihtml5");
$util->add_css("select2.min.css", $util->conf['site_url'] . "plugins/select2");
$util->add_css("all.css", $util->conf['site_url'] . "plugins/iCheck");



$util->add_js("jquery-2.2.3.min.js", $util->conf['site_url'] . "plugins/jQuery");

$util->add_js("jquery-ui.min.js", $util->conf['site_url'] . "bootstrap/js");

$util->add_js("bootstrap.min.js", $util->conf['site_url'] . "bootstrap/js");

$util->add_js("raphael-min.js", $util->conf['site_url'] . "bootstrap/js");

//

$util->add_js("jquery.sparkline.min.js", $util->conf['site_url'] . "plugins/sparkline");

$util->add_js("jquery-jvectormap-1.2.2.min.js", $util->conf['site_url'] . "plugins/jvectormap");

$util->add_js("jquery-jvectormap-world-mill-en.js", $util->conf['site_url'] . "plugins/jvectormap");

$util->add_js("jquery.knob.js", $util->conf['site_url'] . "plugins/knob");

$util->add_js("moment.min.js", $util->conf['site_url'] . "bootstrap/js");

$util->add_js("daterangepicker.js", $util->conf['site_url'] . "plugins/daterangepicker");

$util->add_js("bootstrap-datepicker.js", $util->conf['site_url'] . "plugins/datepicker");

$util->add_js("bootstrap3-wysihtml5.all.min.js", $util->conf['site_url'] . "plugins/bootstrap-wysihtml5");

$util->add_js("jquery.slimscroll.min.js", $util->conf['site_url'] . "plugins/slimScroll");
$util->add_js("Chart.min.js", $util->conf['site_url'] . "plugins/chartjs/");



$util->add_js("fastclick.min.js", $util->conf['site_url'] . "plugins/fastclick");

//$util->add_js("app.min.js",$util->conf['site_url']."dist/js/");

$util->add_js("dashboard.js", $util->conf['site_url'] . "dist/js/pages");

//$util->add_js("jquery.slimscroll.min.js",$util->conf['site_url']."plugins/slimScroll/");

//$util->add_js("fastclick.min.js",$util->conf['site_url']."plugins/fastclick/");

$util->add_js("app.min.js", $util->conf['site_url'] . "dist/js");



$util->add_js("demo.js", $util->conf['site_url'] . "dist/js");
$util->add_js("select2.full.min.js", $util->conf['site_url'] . "plugins/select2");
$util->add_js("jquery.inputmask.js", $util->conf['site_url'] . "plugins/input-mask");
$util->add_js("jquery.inputmask.date.extensions.js", $util->conf['site_url'] . "plugins/input-mask");
$util->add_js("jquery.inputmask.extensions.js", $util->conf['site_url'] . "plugins/input-mask");

$util->add_js("icheck.min.js", $util->conf['site_url'] . "plugins/iCheck");

$util->add_js("custom.js", $util->conf['site_url'] . "dist/js");


function checkRoleAccess()
{
	$userRole = $_SESSION["userrole"];
	if ($userRole != 1 && $userRole == 0) {
		// 	header("Location: login.php");
		$url = explode('/', $_SERVER['PHP_SELF']);
		if ($url[2] != "index.php" && $url[2] != "add_order.php" && $url[2] != "orders.php" && $url[2] != "order_details.php" && $url[2] != "tax_bill.php" && $url[2] != "bill.php" && $url[2] != "challan.php" && $url[2] != "logout.php" ) {
			echo "<script>
           		 alert('You do not have access to this page. Redirecting to the home page...');
            	window.location.href = 'index.php';
          </script>";
    exit(); 
		}
	}
}
// Skip role check for login.php
if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
	// Default role check: Only role = 1 can access files by default
	checkRoleAccess();
}
