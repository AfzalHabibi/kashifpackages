<html lang="en">
<?php
require_once __DIR__ . '/../../../config/config.php';


?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title id="title"></title>
    <!-- Favicon -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/backende209.css?v=1.0.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/fontawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/remixicon/fonts/remixicon.css">
     <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/global-custom.css">
    <style>
        @media (max-width: 500px) {
            .sm-full-width {
                width: 100% !important;
            }
        }
    </style>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                '../../../../../../www.googletagmanager.com/gtm5445.html?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-WNGH9RL');
        window.tag_manager_event = 'dashboard-free-preview';
        window.tag_manager_product = 'Posdash';
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const dateInputs = document.getElementsByClassName('currentDate');
            for (let i = 0; i < dateInputs.length; i++) {
                dateInputs[i].value = today;
            }
        });
    </script>
    <!-- End Google Tag Manager -->
</head>
<?php
require_once __DIR__ . '/../../../app/models/User.php';
$userModel = new User();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $user = $userModel->getById($user_id);
    $formattedDate = date('j F, Y', strtotime($user["created_at"]));

    $loginHistory = $userModel->getLoginHistory($_SESSION['user_id']);

    if (!empty($loginHistory) && isset($loginHistory[0]["login_time"])) {
        $date_current = new DateTime($loginHistory[0]["login_time"]);
        $currentLoginTime = $date_current->format("h:i A, d M Y");
    } else {
        $currentLoginTime = "No login history found";
    }

    if (isset($loginHistory[1]["login_time"])) {
        $date_last = new DateTime($loginHistory[1]["login_time"]);
        $lastLoginTime = $date_last->format("h:i A, d M Y");
    } else {
        $lastLoginTime = "No previous login record";
    }
}

function isActive($paths = []) {
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $basePath = parse_url(BASE_URL, PHP_URL_PATH);
    if ($basePath && strpos($currentPath, $basePath) === 0) {
        $currentPath = substr($currentPath, strlen($basePath));
    }
    $currentPath = '/' . trim($currentPath, '/');

    foreach ($paths as $path) {
        if (strpos($currentPath, $path) === 0) {
            return 'active';
        }
    }
    return '';
}

function isSubmenuActive($path) {
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $basePath = parse_url(BASE_URL, PHP_URL_PATH);
    if ($basePath && strpos($currentPath, $basePath) === 0) {
        $currentPath = substr($currentPath, strlen($basePath));
    }
    $currentPath = '/' . trim($currentPath, '/');
    return $currentPath === $path ? 'text-primary-color' : '';
}

function isSubmenuParentOpen($paths = []) {
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $basePath = parse_url(BASE_URL, PHP_URL_PATH);
    if ($basePath && strpos($currentPath, $basePath) === 0) {
        $currentPath = substr($currentPath, strlen($basePath));
    }
    $currentPath = '/' . trim($currentPath, '/');

    foreach ($paths as $path) {
        if (strpos($currentPath, $path) === 0) {
            return 'show';
        }
    }
    return '';
}
?>
<?php

function allows($permission)
{
    $Gate = new Gate;
    return $Gate->allows($permission);
}
function title($title)
{
    $fTitle = "Kashifpackages | $title";
    echo "<script>document.getElementById('title').innerText = '$fTitle';</script>";
}

function allowAny(array $permissions)
{
    $Gate = new Gate;
    return $Gate->allowAny($permissions);
}
?>


<body>
    <!-- loader Start -->
    <div id="loading" className="loading-container flex justify-center items-center h-64">
          <div className="spinner border-t-4 border-blue-500 rounded-full w-12 h-12 animate-spin" id="loading-center"> </div>
    </div>
    <!-- loader END -->
    <!-- Wrapper Start -->
    <div class="wrapper">
        <div class="iq-sidebar  sidebar-default ">
            <div class="iq-sidebar-logo d-flex align-items-center justify-content-between">
                <a href="<?= BASE_URL ?>/dashboard" class="header-logo">
                    <img src="<?= BASE_URL ?>/public/assets/images/logo.png" class="img-fluid rounded-normal light-logo" alt="logo">
                    <h5 class="logo-title light-logo ml-3 mb-0">Kashifpackages</h5>
                </a>
                <div class="iq-menu-bt-sidebar ml-0">
                    <i class="ri-menu-line wrapper-menu"></i>
                </div>
            </div>
            <div class="data-scrollbar" data-scroll="1">
                 <nav class="iq-sidebar-menu">
                    <ul id="iq-sidebar-toggle" class="iq-menu">
                        <li class="<?= isActive(['/dashboard']) ?>">
                            <a href="<?= BASE_URL ?>/dashboard" class="svg-icon">
                                <svg class="svg-icon" id="dashboard-icon" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="7" rx="1" ry="1"></rect>
                                    <rect x="14" y="3" width="7" height="7" rx="1" ry="1"></rect>
                                    <rect x="14" y="14" width="7" height="7" rx="1" ry="1"></rect>
                                    <rect x="3" y="14" width="7" height="7" rx="1" ry="1"></rect>
                                </svg>
                                <span class="ml-4">Dashboards</span>
                            </a>
                        </li>
                        <?php if (allowAny([
                            "products_view",
                            "products_create",
                            "products_edit",
                            "products_delete",
                            "brands_view",
                            "brands_create",
                            "brands_edit",
                            "brands_delete",
                        ])) { ?>
                            <li class="<?= isActive(['/products', '/brands']) ?>">
                                <a href="#product" class="collapsed" data-toggle="collapse" aria-expanded="<?= isActive(['/products', '/brands']) ? 'true' : 'false' ?>">
                                    <svg class="svg-icon" id="inventory-product-icon" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                        <rect x="8" y="14" width="8" height="6" rx="1" ry="1"></rect>
                                    </svg>
                                    <span class="ml-4">Inventory</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="product" class="iq-submenu collapse <?= isSubmenuParentOpen(['/products/view', '/products/create', '/brands/view', '/brands/create']) ?>" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("products_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/products/view" class="<?= isSubmenuActive('/products/view') ?>">
                                                <i class="ri-minus-line"></i><span>Products List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("products_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/products/create" class="<?= isSubmenuActive('/products/create') ?>">
                                                <i class="ri-minus-line"></i><span>Add Product</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("brands_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/brands/view" class="<?= isSubmenuActive('/brands/view') ?>">
                                                <i class="ri-minus-line"></i><span>Brands List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("brands_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/brands/create" class="<?= isSubmenuActive('/brands/create') ?>">
                                                <i class="ri-minus-line"></i><span>Add Brand</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny(["sales_view", "sales_create", "sales_edit", "sales_delete"])) { ?>
                            <li class="<?= isActive(['/sales']) ?>">
                                <a href="#sale" class="collapsed" data-toggle="collapse" aria-expanded="<?= isActive(['/sales']) ? 'true' : 'false' ?>">
                                    <svg class="svg-icon" id="sales-order-icon" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 2l1.5 4h9L18 2"></path>
                                        <path d="M3 6h18l-1.5 14h-15z"></path>
                                        <circle cx="9" cy="20" r="1"></circle>
                                        <circle cx="15" cy="20" r="1"></circle>
                                    </svg>
                                    <span class="ml-4">Sales</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="sale" class="iq-submenu collapse <?= isSubmenuParentOpen(['/sales/view', '/sales/create']) ?>" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("sales_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/sales/view" class="<?= isSubmenuActive('/sales/view') ?>">
                                                <i class="ri-minus-line"></i><span>Sales List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("sales_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/sales/create" class="<?= isSubmenuActive('/sales/create') ?>">
                                                <i class="ri-minus-line"></i><span>Add Sale</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny(["purchases_view", "purchases_create", "purchases_edit", "purchases_delete"])) { ?>
                            <li class="<?= isActive(['/purchases']) ?>">
                                <a href="#purchase" class="collapsed" data-toggle="collapse" aria-expanded="<?= isActive(['/purchases']) ? 'true' : 'false' ?>">
                                    <svg class="svg-icon" id="purchases-icon" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="9" cy="21" r="1"></circle>
                                        <circle cx="20" cy="21" r="1"></circle>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                        <path d="M16 10l-2 2-2-2"></path>
                                        <path d="M14 12V8"></path>
                                    </svg>
                                    <span class="ml-4">Purchases</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="purchase" class="iq-submenu collapse <?= isSubmenuParentOpen(['/purchases/view', '/purchases/create']) ?>" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("purchases_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/purchases/view" class="<?= isSubmenuActive('/purchases/view') ?>">
                                                <i class="ri-minus-line"></i><span>Purchases List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("purchases_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/purchases/create" class="<?= isSubmenuActive('/purchases/create') ?>">
                                                <i class="ri-minus-line"></i><span>Add Purchase</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny(["users_view", "users_create", "users_edit", "users_delete", 
                            "parties_customers_view", "parties_customers_create", "parties_customers_edit", "parties_customers_delete",
                            "parties_vendors_view", "parties_vendors_create", "parties_vendors_edit", "parties_vendors_delete"
                        ])) { ?>
                            <li class="<?= isActive(['/customers', '/users']) ?>">
                                <a href="#people" class="collapsed" data-toggle="collapse" aria-expanded="<?= isActive(['/customers', '/users']) ? 'true' : 'false' ?>">
                                    <svg class="svg-icon" id="p-dash8" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <span class="ml-4">People</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke1406.6
-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="people" class="iq-submenu collapse <?= isSubmenuParentOpen(['/customers/view?type=customer', '/customers/create?type=customer', '/customers/view?type=vendor', '/customers/create?type=vendor', '/users/view', '/users/create']) ?>" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("parties_customers_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/customers/view?type=customer" class="<?= isSubmenuActive('/customers/view?type=customer') ?>">
                                                <i class="ri-minus-line"></i><span>Customers List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("parties_customers_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/customers/create?type=customer" class="<?= isSubmenuActive('/customers/create?type=customer') ?>">
                                                <i class="ri-minus-line"></i><span>Add Customer</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("parties_vendors_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/customers/view?type=vendor" class="<?= isSubmenuActive('/customers/view?type=vendor') ?>">
                                                <i class="ri-minus-line"></i><span>Vendors List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("parties_vendors_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/customers/create?type=vendor" class="<?= isSubmenuActive('/customers/create?type=vendor') ?>">
                                                <i class="ri-minus-line"></i><span>Add Vendor</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("users_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/users/view" class="<?= isSubmenuActive('/users/view') ?>">
                                                <i class="ri-minus-line"></i><span>Users List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("users_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/users/create" class="<?= isSubmenuActive('/users/create') ?>">
                                                <i class="ri-minus-line"></i><span>Add User</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny([
                            "production_view",
                            "production_create",
                            "production_execution",
                            "production_executionList",
                        ])) { ?>
                            <li class="<?= isActive(['/production']) ?>">
                                <a href="#manufacture" class="collapsed" data-toggle="collapse" aria-expanded="<?= isActive(['/production']) ? 'true' : 'false' ?>">
                                    <svg class="svg-icon" id="manufacturing-icon" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="10" width="18" height="11" rx="2" ry="2"></rect>
                                        <rect x="5" y="4" width="3" height="6"></rect>
                                        <circle cx="16" cy="15.5" r="3"></circle>
                                        <line x1="16" y1="12" x2="16" y2="19"></line>
                                        <line x1="13" y1="15.5" x2="19" y2="15.5"></line>
                                    </svg>
                                    <span class="ml-4">Manufacturing</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="manufacture" class="iq-submenu collapse <?= isSubmenuParentOpen(['/production/view', '/production/execution_list', '/production/create']) ?>" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("production_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/production/view" class="<?= isSubmenuActive('/production/view') ?>">
                                                <i class="ri-minus-line"></i><span>Productions List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("production_executionList")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/production/execution_list" class="<?= isSubmenuActive('/production/execution_list') ?>">
                                                <i class="ri-minus-line"></i><span>Executions List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("production_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/production/create" class="<?= isSubmenuActive('/production/create') ?>">
                                                <i class="ri-minus-line"></i><span>Add Production</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny(["finance_expenses_view", "finance_expenses_create", "finance_expenses_edit", "finance_expenses_delete", "finance_expensesCategory_view", "finance_expensesCategory_create", "finance_expensesCategory_edit", "finance_expensesCategory_delete"])) { ?>
                            <li class="<?= isActive(['/expensesCategory', '/expenses']) ?>">
                                <a href="#expenses" class="collapsed" data-toggle="collapse" aria-expanded="<?= isActive(['/expensesCategory', '/expenses']) ? 'true' : 'false' ?>">
                                    <svg class="svg-icon" id="expenses-icon" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                        <path d="M7 9h10"></path>
                                        <path d="M7 13h7"></path>
                                        <path d="M16 16l3-3-3-3"></path>
                                    </svg>
                                    <span class="ml-4">Expenses</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="expenses" class="iq-submenu collapse <?= isSubmenuParentOpen(['/expensesCategory/view', '/expenses/view']) ?>" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("finance_expensesCategory_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/expensesCategory/view" class="<?= isSubmenuActive('/expensesCategory/view') ?>">
                                                <i class="ri-minus-line"></i><span>Expense Categories</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("finance_expenses_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/expenses/view" class="<?= isSubmenuActive('/expenses/view') ?>">
                                                <i class="ri-minus-line"></i><span>Expenses List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny(["quotations_view", "quotations_create", "quotations_edit", "quotations_delete"])) { ?>
                            <li class="<?= isActive(['/quotations']) ?>">
                                <a href="#quotations" class="collapsed" data-toggle="collapse" aria-expanded="<?= isActive(['/quotations']) ? 'true' : 'false' ?>">
                                    <svg class="svg-icon" id="quotations-icon" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                        <path d="M7 9h5"></path>
                                        <path d="M7 13h7"></path>
                                        <path d="M15 8c0.5-1 2-1 2 0s-1 2-2 2"></path>
                                        <path d="M15 12c0.5-1 2-1 2 0s-1 2-2 2"></path>
                                        <path d="M5 8c0.5-1 2-1 2 0s-1 2-2 2"></path>
                                        <path d="M5 12c0.5-1 2-1 2 0s-1 2-2 2"></path>
                                    </svg>
                                    <span class="ml-4">Quotations</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="quotations" class="iq-submenu collapse <?= isSubmenuParentOpen(['/quotations/view', '/quotations/create']) ?>" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("quotations_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/quotations/view" class="<?= isSubmenuActive('/quotations/view') ?>">
                                                <i class="ri-minus-line"></i><span>Quotations List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("quotations_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/quotations/create" class="<?= isSubmenuActive('/quotations/create') ?>">
                                                <i class="ri-minus-line"></i><span>Add Quotation</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny([
                            "hr_employees_view",
                            "hr_employees_create",
                            "hr_employees_edit",
                            "hr_employees_delete",
                            "hr_attendance_view",
                            "hr_attendance_mark",
                            "hr_attendance_report",
                            "finance_payroll_view",
                            "finance_payroll_generate",
                            "finance_payroll_pay",
                            "finance_payroll_slip",
                            "hr_leaves_view",
                            "hr_leaves_create",
                            "hr_leaves_edit",
                            "hr_leaves_delete"
                        ])) { ?>
                            <li class="<?= isActive(['/employees', '/attendance', '/payroll', '/leaves']) ?>">
                                <a href="#hrm" class="collapsed" data-toggle="collapse" aria-expanded="<?= isActive(['/employees', '/attendance', '/payroll', '/leaves']) ? 'true' : 'false' ?>">
                                    <svg class="svg-icon" id="hrm-icon" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 21v-2a4 4 0 0 0-8 0v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                        <rect x="2" y="16" width="20" height="6" rx="2" ry="2"></rect>
                                    </svg>
                                    <span class="ml-4">HRM</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="hrm" class="iq-submenu collapse <?= isSubmenuParentOpen(['/employees/view', '/attendance/view', '/payroll/view', '/leaves/view']) ?>" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("hr_employees_view")) { ?>
                                        <li>
                                            <a href="<?= BASE_URL ?>/employees/view" class="<?= isSubmenuActive('/employees/view') ?>">
                                                <i class="ri-minus-line"></i><span>Employees</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("hr_attendance_view")) { ?>
                                        <li>
                                            <a href="<?= BASE_URL ?>/attendance/view" class="<?= isSubmenuActive('/attendance/view') ?>">
                                                <i class="ri-minus-line"></i><span>Attendance</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("finance_payroll_view")) { ?>
                                        <li>
                                            <a href="<?= BASE_URL ?>/payroll/view" class="<?= isSubmenuActive('/payroll/view') ?>">
                                                <i class="ri-minus-line"></i><span>Payroll</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("hr_leaves_view")) { ?>
                                        <li>
                                            <a href="<?= BASE_URL ?>/leaves/view" class="<?= isSubmenuActive('/leaves/view') ?>">
                                                <i class="ri-minus-line"></i><span>Leaves</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny(["roles_view", "activityLogs_view", "general_setting", "activityLogs_delete"])) { ?>
                            <li class="<?= isActive(['/settings', '/roles', '/activity_logs']) ?>">
                                <a href="#setting" class="collapsed" data-toggle="collapse" aria-expanded="<?= isActive(['/settings', '/roles', '/activity_logs']) ? 'true' : 'false' ?>">
                                    <svg class="svg-icon" id="gear-icon" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="3"></circle>
                                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                    </svg>
                                    <span class="ml-4">Setting</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="setting" class="iq-submenu collapse <?= isSubmenuParentOpen(['/roles/view', '/activity_logs/view', '/settings/general_setting']) ?>" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("roles_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/roles/view" class="<?= isSubmenuActive('/roles/view') ?>">
                                                <i class="ri-minus-line"></i><span>Roles and Permission</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("activityLogs_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/activity_logs/view" class="<?= isSubmenuActive('/activity_logs/view') ?>">
                                                <i class="ri-minus-line"></i><span>Activity Logs</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("general_setting")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/settings/general_setting" class="<?= isSubmenuActive('/settings/general_setting') ?>">
                                                <i class="ri-minus-line"></i><span>General Setting</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                    </ul>
                </nav>
                <div class="p-3"></div>
            </div>
        </div>
        <div class="iq-top-navbar">
            <div class="iq-navbar-custom">
                <nav class="navbar navbar-expand-lg navbar-light p-0">
                    <div class="iq-navbar-logo d-flex align-items-center justify-content-between">
                        <i class="ri-menu-line wrapper-menu"></i>
                        <a href="<?= BASE_URL ?>/dashboard" class="header-logo">
                            <img src="<?= BASE_URL ?>/public/assets/images/logo.png" class="img-fluid rounded-normal" alt="logo">
                            <h5 class="logo-title ml-3">Kashifpackages</h5>

                        </a>
                    </div>
                    <div class="iq-search-bar device-search">
                        <div class="iq-search-bar device-search">
                            <h5 class="m-0">
                                <?php
                                if (isset($pageTitle)) {
                                    echo htmlspecialchars($pageTitle);
                                } else {
                                    // Get current URL path
                                    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
                                    // Remove base path if exists
                                    $basePath = parse_url(BASE_URL, PHP_URL_PATH);
                                    if ($basePath !== null) {
                                        $path = str_replace($basePath, '', $path);
                                    }
                                    // Clean and format the path
                                    $path = trim($path, '/');
                                    $path = ucwords(str_replace(['/', '-', '_'], ' ', $path));
                                    echo htmlspecialchars($path);
                                }
                                ?>
                            </h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-label="Toggle navigation">
                            <i class="ri-menu-3-line"></i>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ml-auto navbar-list align-items-center">
                                <li><?= $user["user_name"] ?></li>
                                <li class="nav-item nav-icon dropdown caption-content">

                                    <a href="#" class="search-toggle dropdown-toggle" id="dropdownMenuButton4"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <img src="<?= BASE_URL ?>/public/assets/images/user/07.jpg" class="img-fluid rounded" alt="user">
                                    </a>
                                    <div class="iq-sub-dropdown dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <div class="card shadow-none m-0">
                                            <div class="card-body p-0 text-center">
                                                <div class="media-body profile-detail text-center">
                                                    <img src="<?= BASE_URL ?>/public/assets/images/user/07.jpg" alt="profile-bg"
                                                        class="rounded-top img-fluid mb-4">
                                                </div>
                                                <div class="p-3">
                                                    <h5 class="mb-1"><?= $user["user_name"] ?></h5>
                                                    <p class="mb-0">Since: <?= $formattedDate ?></p>
                                                    <p class="mb-0">Current Session: <?= $currentLoginTime ?></p>
                                                    <?php if ($lastLoginTime) { ?>
                                                        <p class="mb-0">Last Login: <?= $lastLoginTime ?></p>
                                                    <?php } ?>
                                                    <div class="d-flex align-items-center justify-content-center mt-3">
                                                        <a href="<?= BASE_URL ?>/logout" class="btn border">Sign Out</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <div class="modal fade" id="new-order" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="popup text-left">
                            <h4 class="mb-3">New Sale</h4>
                            <div class="content create-workform bg-body">
                                <div class="pb-3">
                                    <label class="mb-2">Email</label>
                                    <input type="text"  placeholder="Enter Name or Email">
                                </div>
                                <div class="col-lg-12 mt-4">
                                    <div class="d-flex flex-wrap align-items-ceter justify-content-center">
                                        <div class="btn btn-primary btn-sm mr-4" data-dismiss="modal">Cancel</div>
                                        <div class="btn btn-outline-primary" data-dismiss="modal">Create</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <main style="min-height: 70vh;">
            <div class="content-page">
                <div style="display: flex;justify-content:end">
                    <?php
                    if (isset($_SESSION["success_message"])) {
                    ?>
                        <div class="alert col-md-6 text-white bg-success" role="alert">
                            <div class="iq-alert-text"><?= $_SESSION["success_message"] ?></div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>
                    <?php
                        unset($_SESSION["success_message"]);
                    } else if (isset($_SESSION["error_message"])) { ?>
                        <div class="alert col-md-6 text-white bg-danger" role="alert">
                            <div class="iq-alert-text"><?= $_SESSION["error_message"] ?></div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>
                    <?php
                        unset($_SESSION["error_message"]);
                    } ?>
                    <?php if (isset($_SESSION['errors']) && is_array($_SESSION['errors'])): ?>
                        <div class="alert col-md-6 text-white bg-danger" role="alert">
                            <ul class="mb-0">
                                <?php foreach ($_SESSION['errors'] as $field => $error): ?>
                                    <li><?= $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>
                        <?php unset($_SESSION['errors']); // Clear errors after displaying 
                        ?>
                    <?php endif; ?>

                </div>