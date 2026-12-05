<?php

/*
|--------------------------------------------------------------------------
| RBAC matrix: ability => roles that are allowed to perform it
|--------------------------------------------------------------------------
| Every ability is registered as a Gate in AppServiceProvider and is used
| by routes (middleware "can:ability"), controllers and Blade (@can).
*/

return [
    'dashboard.view'   => ['admin', 'librarian', 'member'],
    'reports.view'     => ['admin', 'librarian'],
    'books.view'       => ['admin', 'librarian', 'member'],
    'books.manage'     => ['admin', 'librarian'],
    'books.delete'     => ['admin'],
    'catalog.manage'   => ['admin', 'librarian'],
    'loans.view'       => ['admin', 'librarian', 'member'],
    'loans.view-all'   => ['admin', 'librarian'],
    'loans.manage'     => ['admin', 'librarian'],
    'users.manage'     => ['admin'],
];
