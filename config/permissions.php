<?php

return [
    // Public routes (no permissions required)
    '/login' => null,
    '/logout' => null,
    '/authenticate' => null,
    '/unauthorized' => null,
    '/error_404' => null,
    // Protected routes with permissions
    '/showLogs' => 'show_logs',
    '/inventory/logs' => 'inventory_logs',
    '/stock' => 'stock',
    '/report' => 'report',
    '/challanDetail' => 'challan_detail',
    '/deliveryDetail' => 'delivery_detail',
    '/dashboard' => 'dashboard',
    '/settings/general_setting' => 'general_setting',
    
    // create|edit|delete|view
    // Users routes
    '/users/view' => 'users_view',
    '/users/create' => 'users_create',
    '/users/store' => 'users_create',
    '/users/edit/{id}' => 'users_edit',
    '/users/single/{id}' => 'users_single',
    '/users/update/{id}' => 'users_edit',
    '/users/delete/{id}' => 'users_delete',

    // External Users routes
    '/ext_users/view' => 'ext_users_view',
    '/ext_users/create' => 'ext_users_create',
    '/ext_users/store' => 'ext_users_create',
    '/ext_users/edit/{id}' => 'ext_users_edit',
    '/ext_users/single/{id}' => 'ext_users_single',
    '/ext_users/update/{id}' => 'ext_users_edit',
    '/ext_users/delete/{id}' => 'ext_users_delete',
     // Sales/Order  routes
     '/sales/view' => 'sales_view',
     '/sales/create' => 'sales_create',
     '/sales/store' => 'sales_create',
     '/sales/edit/{id}' => 'sales_edit',
     '/sales/single/{id}' => 'sales_single',
     '/sales/update/{id}' => 'sales_edit',
     '/sales/delete/{id}' => 'sales_delete',
     '/sales/detail/{id}' => 'sales_detail',
     '/sales/print/{id}' => 'sales_print',
     '/sales/ladger' => 'sales_ladger',
    
    // Products routes
    '/products/production' => 'products_production',
    '/products/productionCreate' => 'products_production_create',
    '/products/view' => 'products_view',
    '/products/create' => 'products_create',
    '/products/store' => 'products_create',
    '/products/edit/{id}' => 'products_edit',
    '/products/singleProduct/{id}' => 'products_single',
    '/products/update/{id}' => 'products_edit',
    '/products/delete/{id}' => 'products_delete',
    '/products/getRawProductData'=>'products_getRawProductData',
   

    // Quotation routes
    '/quotations/view' => 'quotations_view',
    '/quotations/create' => 'quotations_create',
    '/quotations/store' => 'quotations_create',
    '/quotations/edit/{id}' => 'quotations_edit',
    '/quotations/single/{id}' => 'quotations_single',
    '/quotations/update/{id}' => 'quotations_edit',
    '/quotations/delete/{id}' => 'quotations_delete',
    '/quotations/detail/{id}' => 'quotations_detail',
    '/quotations/print/{id}' => 'quotations_print',
    // Purchases routes
    '/purchases/view' => 'purchases_view',
    '/purchases/create' => 'purchases_create',
    '/purchases/store' => 'purchases_create',
    '/purchases/edit/{id}' => 'purchases_edit',
    '/purchases/single/{id}' => 'purchases_single',
    '/purchases/update/{id}' => 'purchases_edit',
    '/purchases/delete/{id}' => 'purchases_delete',
    '/purchases/detail/{id}' => 'purchases_detail',

    // Brands routes
    '/brands/view' => 'brands_view',
    '/brands/create' => 'brands_create',
    '/brands/store' => 'brands_create',
    '/brands/edit/{id}' => 'brands_edit',
    '/brands/singleBrand/{id}' => 'brands_single',
    '/brands/update/{id}' => 'brands_edit',
    '/brands/delete/{id}' => 'brands_delete',

    // Roles and Permissions routes
    '/roles/view' => 'roles_view',
    '/roles/create' => 'roles_create',
    '/roles/store' => 'roles_create',
    '/roles/edit/{id}' => 'roles_edit',
    '/roles/update/{id}' => 'roles_edit',
    '/roles/delete/{id}' => 'roles_delete',
    '/roles/assignPermissions/{id}' => 'roles_assign_permissions',
];