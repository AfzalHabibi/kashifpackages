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
    '/general' => 'dashboard',
    '/settings/general_setting' => 'general_setting',

    // create|edit|delete|view
    // Users routes
    '/users/view' => 'users_view',
    '/users/create' => 'users_create',
    '/users/store' => 'users_create',
    '/users/edit/{id}' => 'users_edit',
    '/users/update/{id}' => 'users_edit',
    '/users/delete/{id}' => 'users_delete',

    // Production routes
    '/production/view' => "production_view",
    '/production/create' => "production_create",
    '/production/edit/{id}' => "production_edit",
    '/production/delete/{id}' => "production_delete",
    '/production/execute_production' => "production_execution",
    '/production/execution_list' => "production_executionList",
    // products routes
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

    // Nested permissions
        // External Users routes
        '/customers/view?type=customer' => 'parties_customers_view',
        '/customers/create?type=customer' => 'parties_customers_create',
        '/customers/store?type=customer' => 'parties_customers_create',
        '/customers/edit/{id}?type=customer' => 'parties_customers_edit',
        '/customers/update/{id}?type=customer' => 'parties_customers_edit',
        '/customers/delete/{id}?type=customer' => 'parties_customers_delete',
        '/customers/ledger/{id}?type=customer' => 'parties_customers_ledger',
        // Vendors
        '/customers/view?type=vendor' => 'parties_vendors_view',
        '/customers/create?type=vendor' => 'parties_vendors_create',
        '/customers/store?type=vendor' => 'parties_vendors_create',
        '/customers/edit/{id}?type=vendor' => 'parties_vendors_edit',
        '/customers/update/{id}?type=vendor' => 'parties_vendors_edit',
        '/customers/delete/{id}?type=vendor' => 'parties_vendors_delete',
        '/customers/ledger/{id}?type=vendor' => 'parties_vendors_ledger',
    
        // Employee routes
        '/employees/view' => 'hr_employees_view',
        '/employees/create' => 'hr_employees_create',
        '/employees/store' => 'hr_employees_create',
        '/employees/edit/{id}' => 'hr_employees_edit',
        '/employees/update/{id}' => 'hr_employees_edit',
        '/employees/delete/{id}' => 'hr_employees_delete',
        // Leaves routes
        '/leaves/view' => 'hr_leaves_view',
        '/leaves/create' => 'hr_leaves_create',
        '/leaves/store' => 'hr_leaves_create',
        '/leaves/edit/{id}' => 'hr_leaves_edit',
        '/leaves/update/{id}' => 'hr_leaves_edit',
        '/leaves/delete/{id}' => 'hr_leaves_delete',
        // Attendance routes
        '/attendance/view' => 'hr_attendance_view',
        '/attendance/mark' => 'hr_attendance_mark',
        '/attendance/report' => 'hr_attendance_report',
    

        // Payroll Routes
        '/payroll/view' => 'finance_payroll_view',
        '/payroll/generate' => 'finance_payroll_generate',
        '/payroll/pay/{id}' => 'finance_payroll_pay',
        '/payroll/slip/{id}' => 'finance_payroll_slip',
        // Expenses routes
        '/expenses/view' => 'finance_expenses_view',
        '/expenses/create' => 'finance_expenses_create',
        '/expenses/store' => 'finance_expenses_create',
        '/expenses/edit/{id}' => 'finance_expenses_edit',
        '/expenses/update/{id}' => 'finance_expenses_edit',
        '/expenses/delete/{id}' => 'finance_expenses_delete',
        // ExpensesCategory routes
        '/expensesCategory/view' => 'finance_expensesCategory_view',
        '/expensesCategory/create' => 'finance_expensesCategory_create',
        '/expensesCategory/store' => 'finance_expensesCategory_create',
        '/expensesCategory/edit/{id}' => 'finance_expensesCategory_edit',
        '/expensesCategory/update/{id}' => 'finance_expensesCategory_edit',
        '/expensesCategory/delete/{id}' => 'finance_expensesCategory_delete',
        // Payments routes
        '/payments/view' => 'finance_payments_view',
        '/payments/create' => 'finance_payments_create',
        '/payments/store' => 'finance_payments_create',
        '/payments/edit/{id}' => 'finance_payments_edit',
        '/payments/update/{id}' => 'finance_payments_edit',
        '/payments/delete/{id}' => 'finance_payments_delete',
   
];

