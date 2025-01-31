<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title id="title"></title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="https://templates.iqonic.design/product/lite/posdash/htmlassets/images/favicon.ico" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/backende209.css?v=1.0.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/%40fortawesome/fontawesome-free/css/all.min.css">
    <!-- <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/line-awesome/dist/line-awesome/css/line-awesome.min.css"> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/remixicon/fonts/remixicon.css">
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
    <!-- End Google Tag Manager -->
</head>
<?php
require_once __DIR__ . '/../../../app/models/User.php';
$userModel = new User();
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $user = $userModel->getById($user_id);
    $formattedDate = date('j F, Y', strtotime($user["created_at"]));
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
    // Escape the title to prevent JS injection or syntax errors
    // $escapedTitle =   htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $fTitle= "Kashifpackages | $title";
    echo "<script>document.getElementById('title').innerText = '$fTitle';</script>";
}

function allowAny(array $permissions)
{
    $Gate = new Gate;
    return $Gate->allowAny($permissions);
}
?>


<body class="  ">
    <!-- loader Start -->
    <div id="loading">
        <div id="loading-center">
        </div>
    </div>
    <!-- loader END -->
    <!-- Wrapper Start -->
    <div class="wrapper">

        <div class="iq-sidebar  sidebar-default ">
            <div class="iq-sidebar-logo d-flex align-items-center justify-content-between">
                <a href="<?= BASE_URL ?>/dashboard" class="header-logo">
                    <img src="<?= BASE_URL ?>/public/assets/images/logo.png" class="img-fluid rounded-normal light-logo" alt="logo">
                    <h5 class="logo-title light-logo ml-3">Kashifpackages</h5>
                </a>
                <div class="iq-menu-bt-sidebar ml-0">
                    <i class="ri-menu-line wrapper-menu"></i>
                </div>
            </div>
            <div class="data-scrollbar" data-scroll="1">
                <nav class="iq-sidebar-menu">
                    <ul id="iq-sidebar-toggle" class="iq-menu">
                        <li class="active">
                            <a href="<?= BASE_URL ?>/dashboard" class="svg-icon">
                                <svg class="svg-icon" id="p-dash1" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                </svg>
                                <span class="ml-4">Dashboards</span>
                            </a>
                        </li>
                        <?php if (allowAny([
                            "products_view",
                            "products_create",
                            "products_edit",
                            "products_single",
                            "products_delete",
                            "brands_view",
                            "brands_create",
                            "brands_edit",
                            "brands_single",
                            "brands_delete",
                            "stock",
                            "inventory_logs"
                        ])) { ?>
                            <li class=" ">
                                <a href="#product" class="collapsed" data-toggle="collapse" aria-expanded="false">
                                    <svg class="svg-icon" id="p-dash2" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="9" cy="21" r="1"></circle>
                                        <circle cx="20" cy="21" r="1"></circle>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                    </svg>
                                    <span class="ml-4">Inventory</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="product" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("products_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/products/view">
                                                <i class="las la-minus"></i><span>Product List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("products_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/products/create">
                                                <i class="las la-minus"></i><span>Add Product</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("brands_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/brands/view">
                                                <i class="las la-minus"></i><span>Brand List </span>
                                            </a>
                                        </li>
                                    <?php }
                                    if (allows("brands_create")) {
                                    ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/brands/create">
                                                <i class="las la-minus"></i><span>Add Brand</span>
                                            </a>
                                        </li>
                                    <?php }
                                    if (allows("stock")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/stock">
                                                <i class="las la-minus"></i><span>Stock Details</span>
                                            </a>
                                        </li>
                                    <?php }
                                    if (allows("inventory_logs")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/products/production">
                                                <i class="las la-minus"></i><span>Production Plan</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny(["sales_view", "sales_create","sales_ladger", "sales_edit", "sales_delete"])) { ?>
                            <li class=" ">
                                <a href="#sale" class="collapsed" data-toggle="collapse" aria-expanded="false">
                                    <svg class="svg-icon" id="p-dash4" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
                                        <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                                    </svg>
                                    <span class="ml-4">Sale</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="sale" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("sales_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/sales/view/">
                                                <i class="las la-minus"></i><span>List Sale</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("sales_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/sales/create">
                                                <i class="las la-minus"></i><span>Add Sale</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("challan_detail")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/challanDetail">
                                                <i class="las la-minus"></i><span>Challan List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("delivery_detail")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/deliveryDetail">
                                                <i class="las la-minus"></i><span>Delivery List</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("sales_ladger")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/sales/ladger">
                                                <i class="las la-minus"></i><span>Sales Ladgers</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny(["purchases_view", "purchases_create", "purchases_edit", "purchases_delete"])) { ?>
                            <li class=" ">
                                <a href="#purchase" class="collapsed" data-toggle="collapse" aria-expanded="false">
                                    <svg class="svg-icon" id="p-dash5" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                        <line x1="1" y1="10" x2="23" y2="10"></line>
                                    </svg>
                                    <span class="ml-4">Purchases</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="purchase" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("purchases_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/purchases/view">
                                                <i class="las la-minus"></i><span>List Purchases</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("purchases_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/purchases/create">
                                                <i class="las la-minus"></i><span>Add Purchase</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                        <?php if (allowAny(["quotations_view", "quotations_create", "quotations_edit", "quotations_delete"])) { ?>
                            <li class=" ">
                                <a href="#quotations" class="collapsed" data-toggle="collapse" aria-expanded="false">
                                    <svg class="svg-icon" id="p-dash5" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                        <line x1="1" y1="10" x2="23" y2="10"></line>
                                    </svg>
                                    <span class="ml-4">Quotations</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="quotations" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("quotations_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/quotations/view">
                                                <i class="las la-minus"></i><span>List Quotations</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("quotations_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/quotations/create">
                                                <i class="las la-minus"></i><span>Add Quotation</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php if (allowAny(["returns_view", "returns_create", "returns_edit", "returns_delete"])) { ?>
                            <li class=" ">
                                <a href="#return" class="collapsed" data-toggle="collapse" aria-expanded="false">
                                    <svg class="svg-icon" id="p-dash6" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="4 14 10 14 10 20"></polyline>
                                        <polyline points="20 10 14 10 14 4"></polyline>
                                        <line x1="14" y1="10" x2="21" y2="3"></line>
                                        <line x1="3" y1="21" x2="10" y2="14"></line>
                                    </svg>
                                    <span class="ml-4">Returns</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="return" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("returns_view")) { ?>
                                        <li class="">
                                            <a href="page-list-returns.html">
                                                <i class="las la-minus"></i><span>List Returns</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("returns_create")) { ?>
                                        <li class="">
                                            <a href="page-add-return.html">
                                                <i class="las la-minus"></i><span>Add Return</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php if (allowAny(["users_view", "users_create", "ext_users_view", "ext_users_create"])) { ?>
                            <li class=" ">
                                <a href="#people" class="collapsed" data-toggle="collapse" aria-expanded="false">
                                    <svg class="svg-icon" id="p-dash8" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <span class="ml-4">People</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="people" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("users_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/users/view">
                                                <i class="las la-minus"></i><span>Users</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("users_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/users/create">
                                                <i class="las la-minus"></i><span>Add Users</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("ext_users_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/ext_users/view?type=customer">
                                                <i class="las la-minus"></i><span>Customers</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("ext_users_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/ext_users/create?type=customer">
                                                <i class="las la-minus"></i><span>Add Customers</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("ext_users_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/ext_users/view?type=vendor">
                                                <i class="las la-minus"></i><span>Vendors</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("ext_users_create")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/ext_users/create?type=vendor">
                                                <i class="las la-minus"></i><span>Add Vendor</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php if (allowAny(["production_view", "production_create"])) { ?>
                            <li class=" ">
                                <a href="#production" class="collapsed" data-toggle="collapse" aria-expanded="false">
                                    <svg class="svg-icon" id="p-dash8" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <span class="ml-4">Production Plan</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="production" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("production_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/products/production">
                                                <i class="las la-minus"></i><span>Productions</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php if (allowAny(["inventory_logs_view"])) { ?>
                            <li class=" ">
                                <a href="#inventory" class="collapsed" data-toggle="collapse" aria-expanded="false">
                                    <svg class="svg-icon" id="p-dash8" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <span class="ml-4">Inventory(IMS)</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="inventory" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("inventory_logs_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/inventory/logs">
                                                <i class="las la-minus"></i><span>Inventory Logs</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php if (allowAny(["roles_view", "activity_logs_view", "general_setting"])) { ?>
                            <li class=" ">
                                <a href="#setting" class="collapsed" data-toggle="collapse" aria-expanded="false">
                                    <svg class="svg-icon" id="p-dash8" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <span class="ml-4">Setting</span>
                                    <svg class="svg-icon iq-arrow-right arrow-active" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="10 15 15 20 20 15"></polyline>
                                        <path d="M4 4h7a4 4 0 0 1 4 4v12"></path>
                                    </svg>
                                </a>
                                <ul id="setting" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                    <?php if (allows("roles_view")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/roles/view">
                                                <i class="las la-minus"></i><span>Roles and Permission</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if (allows("show_logs")) { ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/showLogs">
                                                <i class="las la-minus"></i><span>Activity Logs</span>
                                            </a>
                                        </li>
                                    <?php } ?>
                                        <li class="">
                                            <a href="<?= BASE_URL ?>/settings/general_setting">
                                                <i class="las la-minus"></i><span>General Setting</span>
                                            </a>
                                        </li>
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
                    <div class="iq-search-bar device-search" style="visibility: hidden;">
                      <form action="#" class="searchbox">
                          <a class="search-link" href="#"><i class="ri-search-line"></i></a>
                          <input type="text" class="text search-input" placeholder="Search here...">
                      </form>
                  </div>
                    <div class="d-flex align-items-center">
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-label="Toggle navigation">
                            <i class="ri-menu-3-line"></i>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ml-auto navbar-list align-items-center">
                                <li><?= $user["userName"] ?></li>
                                <li class="nav-item nav-icon dropdown caption-content">

                                    <a href="#" class="search-toggle dropdown-toggle" id="dropdownMenuButton4"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <img src="<?= BASE_URL ?>/public/assets/images/user/1.png" class="img-fluid rounded" alt="user">
                                    </a>
                                    <div class="iq-sub-dropdown dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <div class="card shadow-none m-0">
                                            <div class="card-body p-0 text-center">
                                                <div class="media-body profile-detail text-center">
                                                    <img src="<?= BASE_URL ?>/public/assets/images/page-img/profile-bg.jpg" alt="profile-bg"
                                                        class="rounded-top img-fluid mb-4">
                                                    <img src="<?= BASE_URL ?>/public/assets/images/user/1.png" alt="profile-img"
                                                        class="rounded profile-img img-fluid avatar-70">
                                                </div>
                                                <div class="p-3">
                                                    <h5 class="mb-1"><?= $user["userName"] ?></h5>
                                                    <p class="mb-0">Since <?= $formattedDate ?></p>
                                                    <div class="d-flex align-items-center justify-content-center mt-3">
                                                        <a href="https://templates.iqonic.design/product/lite/posdash/html/app/user-profile.html" class="btn border mr-2">Profile</a>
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
                            <h4 class="mb-3">New Order</h4>
                            <div class="content create-workform bg-body">
                                <div class="pb-3">
                                    <label class="mb-2">Email</label>
                                    <input type="text" class="form-control" placeholder="Enter Name or Email">
                                </div>
                                <div class="col-lg-12 mt-4">
                                    <div class="d-flex flex-wrap align-items-ceter justify-content-center">
                                        <div class="btn btn-primary mr-4" data-dismiss="modal">Cancel</div>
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
                        <div class="alert col-md-6 text-white bg-denger" role="alert">
                            <div class="iq-alert-text"><?= $_SESSION["error_message"] ?></div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>
                    <?php
                        unset($_SESSION["error_message"]);
                    } ?>
                    <?php if (isset($_SESSION['errors'])): ?>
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