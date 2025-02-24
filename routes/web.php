<?php

return [
    // Public routes (no middleware or permission required)
    '/login' => ['controller' => 'AuthController', 'method' => 'login'],
    '/logout' => ['controller' => 'AuthController', 'method' => 'logout'],
    '/authenticate' => ['controller' => 'AuthController', 'method' => 'authenticate'],
    '/unauthorized' => ['controller' => 'HomeController', 'method' => 'unauthorized'],
    '/error_404' => ['controller' => 'HomeController', 'method' => 'error_404'],
    '/activity_logs/view' => ['controller' => 'AuditLogController', 'middleware' => ['auth'], 'method' => 'activity_logs_view'],
    '/activity_logs/delete_all' => ['controller' => 'AuditLogController', 'middleware' => ['auth'], 'method' => 'activity_logs_delete'],
    '/inventory_logs/delete/{id}' => ['controller' => 'AuditLogController', 'middleware' => ['auth'], 'method' => 'deleteInventoryLogsByRowId'],
    // other routes
    '/dashboard' => ['controller' => 'HomeController', 'middleware' => ['auth'], 'method' => 'index'],
    '/' => ['controller' => 'HomeController', 'middleware' => ['auth'], 'method' => 'index'],
    // Users routes
    '/users/view' => ['controller' => 'UserController', 'middleware' => ['auth'], 'method' => 'index'],
    '/users/create' => ['controller' => 'UserController', 'middleware' => ['auth'], 'method' => 'create'],
    '/users/store' => ['controller' => 'UserController', 'middleware' => ['auth'], 'method' => 'store'],
    '/users/edit/{id}' => ['controller' => 'UserController', 'middleware' => ['auth'], 'method' => 'edit'],
    '/users/update/{id}' => ['controller' => 'UserController', 'middleware' => ['auth'], 'method' => 'update'],
    '/users/delete/{id}' => ['controller' => 'UserController', 'middleware' => ['auth'], 'method' => 'delete'],
    //External Users routes
    '/customers/view' => ['controller' => 'ExtUserController', 'middleware' => ['auth'], 'method' => 'index'],
    '/customers/create' => ['controller' => 'ExtUserController', 'middleware' => ['auth'], 'method' => 'create'],
    '/customers/store' => ['controller' => 'ExtUserController', 'middleware' => ['auth'], 'method' => 'store'],
    '/customers/edit/{id}' => ['controller' => 'ExtUserController', 'middleware' => ['auth'], 'method' => 'edit'],
    '/customers/update/{id}' => ['controller' => 'ExtUserController', 'middleware' => ['auth'], 'method' => 'update'],
    '/customers/delete/{id}' => ['controller' => 'ExtUserController', 'middleware' => ['auth'], 'method' => 'delete'],
    '/customers/ledger/{id}' => ['controller' => 'ExtUserController', 'middleware' => ['auth'], 'method' => 'ledger'],
    //Payments routes
    '/payments/view' => ['controller' => 'PaymentController', 'middleware' => ['auth'], 'method' => 'index'],
    '/payments/create' => ['controller' => 'PaymentController', 'middleware' => ['auth'], 'method' => 'create'],
    '/payments/store' => ['controller' => 'PaymentController', 'middleware' => ['auth'], 'method' => 'store'],
    '/payments/edit/{id}' => ['controller' => 'PaymentController', 'middleware' => ['auth'], 'method' => 'edit'],
    '/payments/update/{id}' => ['controller' => 'PaymentController', 'middleware' => ['auth'], 'method' => 'update'],
    '/payments/delete/{id}' => ['controller' => 'PaymentController', 'middleware' => ['auth'], 'method' => 'delete'],
    //Expenses routes
    '/expenses/view' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'index'],
    '/expenses/create' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'create'],
    '/expenses/store' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'store'],
    '/expenses/edit/{id}' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'edit'],
    '/expenses/update/{id}' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'update'],
    '/expenses/delete/{id}' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'delete'],
    //ExpenseCategory routes
    '/expensesCategory/view' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'indexCategory'],
    '/expensesCategory/create' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'createCategory'],
    '/expensesCategory/store' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'storeCategory'],
    '/expensesCategory/edit/{id}' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'editCategory'],
    '/expensesCategory/update/{id}' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'updateCategory'],
    '/expensesCategory/delete/{id}' => ['controller' => 'ExpenseController', 'middleware' => ['auth'], 'method' => 'deleteCategory'],
    //  production routes
    '/production/view' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'productionView'],
    '/production/create' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'productionCreate'],
    '/production/edit/{id}' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'productionEdit'],
    '/production/delete/{id}' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'productionDelete'],
    '/production/execute_production' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'executeProduction'],
    '/production/execution_list' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'executionList'],
    // products routes
    '/products/view' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'index'],
    '/products/create' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'create'],
    '/products/store' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'store'],
    '/products/edit/{id}' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'edit'],
    '/products/update/{id}' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'update'],
    '/products/delete/{id}' => ['controller' => 'ProductController', 'middleware' => ['auth'], 'method' => 'delete'],
    // sales/sale routes
    '/sales/view' => ['controller' => 'SaleController', 'middleware' => ['auth'], 'method' => 'index'],
    '/sales/create_challan/{id}' => [
        'controller' => 'SaleController',
        'middleware' => ['auth'],
        'method' => 'createChallan'
    ],
    '/sales/create' => ['controller' => 'SaleController', 'middleware' => ['auth'], 'method' => 'create'],
    '/sales/store' => ['controller' => 'SaleController', 'middleware' => ['auth'], 'method' => 'store'],
    '/sales/update/{id}' => ['controller' => 'SaleController', 'middleware' => ['auth'], 'method' => 'update'],
    '/sales/delete/{id}' => ['controller' => 'SaleController', 'middleware' => ['auth'], 'method' => 'delete'],
    '/sales/detail/{id}' => ['controller' => 'SaleController', 'middleware' => ['auth'], 'method' => 'detail'],
    '/sales/print/{id}' => ['controller' => 'SaleController', 'middleware' => ['auth'], 'method' => 'print'],
    // quatation routes
    '/quotations/view' => ['controller' => 'QuotationController', 'middleware' => ['auth'], 'method' => 'index'],
    '/quotations/create' => ['controller' => 'QuotationController', 'middleware' => ['auth'], 'method' => 'create'],
    '/quotations/store' => ['controller' => 'QuotationController', 'middleware' => ['auth'], 'method' => 'store'],
    '/quotations/edit/{id}' => ['controller' => 'QuotationController', 'middleware' => ['auth'], 'method' => 'edit'],
    '/quotations/update/{id}' => ['controller' => 'QuotationController', 'middleware' => ['auth'], 'method' => 'update'],
    '/quotations/delete/{id}' => ['controller' => 'QuotationController', 'middleware' => ['auth'], 'method' => 'delete'],
    '/quotations/detail/{id}' => ['controller' => 'QuotationController', 'middleware' => ['auth'], 'method' => 'detail'],
    '/quotations/print/{id}' => ['controller' => 'QuotationController', 'middleware' => ['auth'], 'method' => 'print'],

    // Purchases routes
    '/purchases/view' => ['controller' => 'PurchaseController', 'middleware' => ['auth'], 'method' => 'index'],
    '/purchases/create' => ['controller' => 'PurchaseController', 'middleware' => ['auth'], 'method' => 'create'],
    '/purchases/store' => ['controller' => 'PurchaseController', 'middleware' => ['auth'], 'method' => 'store'],
    '/purchases/update/{id}' => ['controller' => 'PurchaseController', 'middleware' => ['auth'], 'method' => 'update'],
    '/purchases/delete/{id}' => ['controller' => 'PurchaseController', 'middleware' => ['auth'], 'method' => 'delete'],
    '/purchases/detail/{id}' => ['controller' => 'PurchaseController', 'middleware' => ['auth'], 'method' => 'detail'],
    '/purchases/print/{id}' => ['controller' => 'PurchaseController', 'middleware' => ['auth'], 'method' => 'print'],
    // Brands routes
    '/brands/view' => ['controller' => 'BrandController', 'middleware' => ['auth'], 'method' => 'index'],
    '/brands/create' => ['controller' => 'BrandController', 'middleware' => ['auth'], 'method' => 'create'],
    '/brands/store' => ['controller' => 'BrandController', 'middleware' => ['auth'], 'method' => 'store'],
    '/brands/edit/{id}' => ['controller' => 'BrandController', 'middleware' => ['auth'], 'method' => 'edit'],
    '/brands/update/{id}' => ['controller' => 'BrandController', 'middleware' => ['auth'], 'method' => 'update'],
    '/brands/delete/{id}' => ['controller' => 'BrandController', 'middleware' => ['auth'], 'method' => 'delete'],
    // Permissions
    '/roles/view' => ['controller' => 'RoleController', 'middleware' => ['auth'], 'method' => 'index'],
    '/roles/create' => ['controller' => 'RoleController', 'middleware' => ['auth'], 'method' => 'create'],
    '/roles/store' => ['controller' => 'RoleController', 'middleware' => ['auth'], 'method' => 'store'],
    '/roles/edit/{id}' => ['controller' => 'RoleController',     'middleware' => ['auth'], 'method' => 'edit'],
    '/roles/update/{id}' => ['controller' => 'RoleController',     'middleware' => ['auth'], 'method' => 'update'],
    '/roles/delete/{id}' => ['controller' => 'RoleController', 'middleware' => ['auth'], 'method' => 'delete'],
    '/roles/assignPermissions/{id}' => ['controller' => 'RoleController', 'middleware' => ['auth'], 'method' => 'assignPermissions'],
    // settings
    '/settings/general_setting' => ['controller' => 'HomeController', 'middleware' => ['auth'], 'method' => 'general_setting'],

    // HRM start

    // Departments routes
    '/departments/view' => ['controller' => 'DepartmentController', 'middleware' => ['auth'], 'method' => 'index'],
    '/departments/create' => ['controller' => 'DepartmentController', 'middleware' => ['auth'], 'method' => 'create'],
    '/departments/store' => ['controller' => 'DepartmentController', 'middleware' => ['auth'], 'method' => 'store'],
    '/departments/edit/{id}' => ['controller' => 'DepartmentController', 'middleware' => ['auth'], 'method' => 'edit'],
    '/departments/update/{id}' => ['controller' => 'DepartmentController', 'middleware' => ['auth'], 'method' => 'update'],
    '/departments/delete/{id}' => ['controller' => 'DepartmentController', 'middleware' => ['auth'], 'method' => 'delete'],

    // Employee routes
    '/employees/view' => ['controller' => 'EmployeeController', 'middleware' => ['auth'], 'method' => 'index'],
    '/employees/create' => ['controller' => 'EmployeeController', 'middleware' => ['auth'], 'method' => 'create'],
    '/employees/store' => ['controller' => 'EmployeeController', 'middleware' => ['auth'], 'method' => 'store'],
    '/employees/edit/{id}' => ['controller' => 'EmployeeController', 'middleware' => ['auth'], 'method' => 'edit'],
    '/employees/update/{id}' => ['controller' => 'EmployeeController', 'middleware' => ['auth'], 'method' => 'update'],
    '/employees/delete/{id}' => ['controller' => 'EmployeeController', 'middleware' => ['auth'], 'method' => 'delete'],

    // attendance routes
    '/attendance/view' => ['controller' => 'AttendanceController', 'middleware' => ['auth'], 'method' => 'index'],
    '/attendance/mark' => ['controller' => 'AttendanceController', 'middleware' => ['auth'], 'method' => 'mark'],
    '/attendance/report' => ['controller' => 'AttendanceController', 'middleware' => ['auth'], 'method' => 'report'],
    // Payroll Routes
    '/payroll/view' => ['controller' => 'PayrollController', 'middleware' => ['auth'], 'method' => 'index'],
    '/payroll/generate' => ['controller' => 'PayrollController', 'middleware' => ['auth'], 'method' => 'store'],
    '/payroll/pay/{id}' => ['controller' => 'PayrollController', 'middleware' => ['auth'], 'method' => 'pay'],
    '/payroll/slip/{id}' => ['controller' => 'PayrollController', 'middleware' => ['auth'], 'method' => 'slip'],
    // Holidays routes
    '/holidays/view' => ['controller' => 'HolidayController', 'middleware' => ['auth'], 'method' => 'index'],
    '/holidays/create' => ['controller' => 'HolidayController', 'middleware' => ['auth'], 'method' => 'create'],
    '/holidays/store' => ['controller' => 'HolidayController', 'middleware' => ['auth'], 'method' => 'store'],
    '/holidays/edit/{id}' => ['controller' => 'HolidayController', 'middleware' => ['auth'], 'method' => 'edit'],
    '/holidays/update/{id}' => ['controller' => 'HolidayController', 'middleware' => ['auth'], 'method' => 'update'],
    '/holidays/delete/{id}' => ['controller' => 'HolidayController', 'middleware' => ['auth'], 'method' => 'delete'],
    // HRM ends
  
];
