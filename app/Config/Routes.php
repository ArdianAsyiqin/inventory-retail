<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Auth
$routes->get('/',      'AuthController::login');
$routes->get('login',  'AuthController::login');
$routes->post('login', 'AuthController::loginProcess');
$routes->get('logout', 'AuthController::logout');

// Dashboard
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Master Data
$routes->group('master', ['filter' => 'auth'], function ($routes) {

    $routes->get('supplier',                 'Master\SupplierController::index');
    $routes->get('supplier/create',          'Master\SupplierController::create');
    $routes->post('supplier/store',          'Master\SupplierController::store');
    $routes->get('supplier/edit/(:num)',     'Master\SupplierController::edit/$1');
    $routes->post('supplier/update/(:num)', 'Master\SupplierController::update/$1');
    $routes->get('supplier/delete/(:num)',  'Master\SupplierController::delete/$1');

    $routes->get('category',                 'Master\CategoryController::index');
    $routes->get('category/create',          'Master\CategoryController::create');
    $routes->post('category/store',          'Master\CategoryController::store');
    $routes->get('category/edit/(:num)',     'Master\CategoryController::edit/$1');
    $routes->post('category/update/(:num)', 'Master\CategoryController::update/$1');
    $routes->get('category/delete/(:num)',  'Master\CategoryController::delete/$1');

    $routes->get('product',                  'Master\ProductController::index');
    $routes->get('product/create',           'Master\ProductController::create');
    $routes->post('product/store',           'Master\ProductController::store');
    $routes->get('product/edit/(:num)',      'Master\ProductController::edit/$1');
    $routes->post('product/update/(:num)',  'Master\ProductController::update/$1');
    $routes->get('product/delete/(:num)',   'Master\ProductController::delete/$1');

    $routes->get('location',                 'Master\LocationController::index');
    $routes->get('location/create',          'Master\LocationController::create');
    $routes->post('location/store',          'Master\LocationController::store');
    $routes->get('location/edit/(:num)',     'Master\LocationController::edit/$1');
    $routes->post('location/update/(:num)', 'Master\LocationController::update/$1');
    $routes->get('location/delete/(:num)',  'Master\LocationController::delete/$1');
});

// Purchasing
$routes->group('purchasing', ['filter' => 'auth'], function ($routes) {

    $routes->get('po',                     'Purchasing\PurchaseOrderController::index');
    $routes->get('po/create',              'Purchasing\PurchaseOrderController::create');
    $routes->post('po/store',              'Purchasing\PurchaseOrderController::store');
    $routes->get('po/show/(:num)',         'Purchasing\PurchaseOrderController::show/$1');
    $routes->post('po/status/(:num)',      'Purchasing\PurchaseOrderController::updateStatus/$1');
    $routes->get('po/delete/(:num)',       'Purchasing\PurchaseOrderController::delete/$1');

    $routes->get('receiving',              'Purchasing\ReceivingController::index');
    $routes->get('receiving/create',       'Purchasing\ReceivingController::create');
    $routes->get('receiving/po-items',     'Purchasing\ReceivingController::getPoItems');
    $routes->post('receiving/store',       'Purchasing\ReceivingController::store');
    $routes->get('receiving/show/(:num)',  'Purchasing\ReceivingController::show/$1');
});

// Inventory
$routes->group('inventory', ['filter' => 'auth'], function ($routes) {

    // Stok
    $routes->get('stok',            'Inventory\StokController::index');
    $routes->get('stok/per-produk', 'Inventory\StokController::perProduk');
    $routes->get('stok/per-lokasi', 'Inventory\StokController::perLokasi');

    // Transfer Request
    $routes->get('transfer',                 'Inventory\TransferController::index');
    $routes->get('transfer/create',          'Inventory\TransferController::create');
    $routes->post('transfer/store',          'Inventory\TransferController::store');
    $routes->get('transfer/show/(:num)',     'Inventory\TransferController::show/$1');
    $routes->get('transfer/approve/(:num)', 'Inventory\TransferController::approve/$1');
    $routes->get('transfer/cancel/(:num)',  'Inventory\TransferController::cancel/$1');
    $routes->get('transfer/approve/(:num)',  'Inventory\TransferController::approve/$1');
    $routes->post('transfer/reject/(:num)', 'Inventory\TransferController::reject/$1');
    $routes->get('transfer/cancel/(:num)',  'Inventory\TransferController::cancel/$1');

    // Picking List
    $routes->get('picking',                  'Inventory\TransferController::pickingIndex');
    $routes->get('picking/show/(:num)',      'Inventory\TransferController::pickingShow/$1');
    $routes->get('picking/complete/(:num)', 'Inventory\TransferController::pickingComplete/$1');
});