<?php

return [
    // Public routes (no permissions required)
    '/login' => null,
    '/logout' => null,
    '/authenticate' => null,
    '/unauthorized' => null,
    '/error_404' => null,
    // Protected routes with permissions
    '/activity_logs/view' => 'activityLogs_view',
    '/activity_logs/delete_all' => 'activityLogs_delete',
    '/inventory_logs/delete/{id}' => 'inventory_logsDelete',
    '/dashboard' => 'dashboard',
    '/settings/general_setting' => 'general_setting',

    // create|edit|delete|view
    // Users routes
    '/users/view' => 'users_view',
    '/users/create' => 'users_create',
    '/users/store' => 'users_create',
    '/users/edit/{id}' => 'users_edit',
    '/users/update/{id}' => 'users_edit',
    '/users/delete/{id}' => 'users_delete',

    // External Users routes
    '/customers/view' => 'customers_view',
    '/customers/create' => 'customers_create',
    '/customers/store' => 'customers_create',
    '/customers/edit/{id}' => 'customers_edit',
    '/customers/update/{id}' => 'customers_edit',
    '/customers/delete/{id}' => 'customers_delete',
    '/customers/ledger/{id}' => 'customers_ledger',
    // Payments routes
    '/payments/view' => 'payments_view',
    '/payments/create' => 'payments_create',
    '/payments/store' => 'payments_create',
    '/payments/edit/{id}' => 'payments_edit',
    '/payments/update/{id}' => 'payments_edit',
    '/payments/delete/{id}' => 'payments_delete',
    // Production routes
    '/production/view' => "production_view",
    '/production/create' => "production_create",
    '/production/edit/{id}' => "production_edit",
    '/production/delete/{id}' => "production_delete",
    '/production/execute_production' => "production_execution",
    '/production/execution_list' => "production_executionList",
    // products routes
    //Expenses  routes
    '/expenses/view' => 'expenses_view',
    '/expenses/create' => 'expenses_create',
    '/expenses/store' => 'expenses_create',
    '/expenses/edit/{id}' => 'expenses_edit',
    '/expenses/update/{id}' => 'expenses_edit',
    '/expenses/delete/{id}' => 'expenses_delete',
    //ExpensesCategory  routes
    '/expensesCategory/view' => 'expensesCategory_view',
    '/expensesCategory/create' => 'expensesCategory_create',
    '/expensesCategory/store' => 'expensesCategory_create',
    '/expensesCategory/edit/{id}' => 'expensesCategory_edit',
    '/expensesCategory/update/{id}' => 'expensesCategory_edit',
    '/expensesCategory/delete/{id}' => 'expensesCategory_delete',
    // Sales/sale  routes
    '/sales/view' => 'sales_view',
    '/sales/create' => 'sales_create',
    '/sales/store' => 'sales_create',
    '/sales/update/{id}' => 'sales_detail',
    '/sales/delete/{id}' => 'sales_delete',
    '/sales/detail/{id}' => 'sales_detail',
    '/sales/print/{id}' => 'sales_print',
    '/sales/create_challan/{id}' => 'sales_create_challan',

    // Products routes

    '/products/view' => 'products_view',
    '/products/create' => 'products_create',
    '/products/store' => 'products_create',
    '/products/edit/{id}' => 'products_edit',
    '/products/update/{id}' => 'products_edit',
    '/products/update/{id}' => 'products_inventoryLogs',
    '/products/delete/{id}' => 'products_delete',


    // Quotation routes
    '/quotations/view' => 'quotations_view',
    '/quotations/create' => 'quotations_create',
    '/quotations/store' => 'quotations_create',
    '/quotations/edit/{id}' => 'quotations_edit',
    '/quotations/update/{id}' => 'quotations_edit',
    '/quotations/delete/{id}' => 'quotations_delete',
    '/quotations/detail/{id}' => 'quotations_detail',
    '/quotations/print/{id}' => 'quotations_print',
    // Purchases routes
    '/purchases/view' => 'purchases_view',
    '/purchases/create' => 'purchases_create',
    '/purchases/store' => 'purchases_create',
    '/purchases/update/{id}' => 'purchases_detail',
    '/purchases/delete/{id}' => 'purchases_delete',
    '/purchases/detail/{id}' => 'purchases_detail',
    '/purchases/print/{id}' => 'purchases_print',

    // Brands routes
    '/brands/view' => 'brands_view',
    '/brands/create' => 'brands_create',
    '/brands/store' => 'brands_create',
    '/brands/edit/{id}' => 'brands_edit',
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


    // HRM start

    // Departments routes
    '/departments/view' => 'departments_view',
    '/departments/create' => 'departments_create',
    '/departments/store' => 'departments_create',
    '/departments/edit/{id}' => 'departments_edit',
    '/departments/update/{id}' => 'departments_edit',
    '/departments/delete/{id}' => 'departments_delete',

    // Employee routes
    '/employees/view' => 'employees_view',
    '/employees/create' => 'employees_create',
    '/employees/store' => 'employees_create',
    '/employees/edit/{id}' => 'employees_edit',
    '/employees/update/{id}' => 'employees_edit',
    '/employees/delete/{id}' => 'employees_delete',

    // Attendance routes
    '/attendance/view' => 'attendance_view',
    '/attendance/mark' => 'attendance_mark',
    '/attendance/report' => 'attendance_report',

    // Payroll Routes
    '/payroll/view' => 'payroll_view',
    '/payroll/generate' => 'payroll_generate',
    '/payroll/pay/{id}' => 'payroll_pay',
    '/payroll/slip/{id}' => 'payroll_slip',

    // Holidays routes
    '/holidays/view' => 'holidays_view',
    '/holidays/create' => 'holidays_create',
    '/holidays/store' => 'holidays_create',
    '/holidays/edit/{id}' => 'holidays_edit',
    '/holidays/update/{id}' => 'holidays_edit',
    '/holidays/delete/{id}' => 'holidays_delete',

    // HRM ends



];
