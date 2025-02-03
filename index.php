<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);


require_once 'core/App.php';
require_once 'core/Gate.php';
require_once 'core/BaseController.php';
require_once 'core/BaseModel.php';
require_once 'core/Controller.php';
require_once 'core/Model.php';
require_once 'core/Database.php';
require_once 'config/config.php';
session_start();

$app = new App();
