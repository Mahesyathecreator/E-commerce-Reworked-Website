<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/auth/logout', 'AuthController::logout');

$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::store');

// ==================== ADMIN ====================
$routes->group('admin', ['filter' => 'admin'], function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('transactions', 'AdminController::transactions');
    $routes->get('products', 'AdminController::products');
    $routes->get('add-product', 'AdminController::addProduct');
    $routes->post('store-product', 'AdminController::storeProduct');
    $routes->get('edit-product/(:num)', 'AdminController::editProduct/$1');
    $routes->post('update-product/(:num)', 'AdminController::updateProduct/$1');
    $routes->get('delete-product/(:num)', 'AdminController::deleteProduct/$1');
    $routes->get('users', 'AdminController::users');
    $routes->get('add-user', 'AdminController::addUser');
    $routes->post('add-user', 'AdminController::storeUser');
    $routes->get('edit-user/(:num)', 'AdminController::editUser/$1');
    $routes->post('update-user/(:num)', 'AdminController::updateUser/$1');
    $routes->get('delete-user/(:num)', 'AdminController::deleteUser/$1');
    $routes->get('stock', 'AdminController::stock');
    $routes->get('analytics', 'AdminController::analytics');
    $routes->get('security', 'AdminController::security');
    $routes->get('settings', 'AdminController::settings');
    $routes->get('profile', 'AdminController::profile');
    $routes->post('update-profile', 'AdminController::updateProfile');
    $routes->get('add-category', 'AdminController::addCategory');
    $routes->post('store-category', 'AdminController::storeCategory');
    $routes->get('edit-category/(:num)', 'AdminController::editCategory/$1');
    $routes->post('update-category/(:num)', 'AdminController::updateCategory/$1');
    $routes->get('delete-category/(:num)', 'AdminController::deleteCategory/$1');
    $routes->get('dashboard/export_pdf', 'AdminController::export_pdf');
    
});

// ==================== OWNER & PEGAWAI ====================
// ==================== OWNER - FULL CONTROL (INI YANG BENAR!) ====================
$routes->group('owner', ['filter' => 'owner'], function($routes) {

    // Dashboard
    $routes->get('dashboard', 'OwnerController::dashboard');
    // Detail transaksi untuk Owner
    $routes->get('transactions/detail/(:any)', 'OwnerController::transactionDetail/$1');
    // Menu Utama Owner
    $routes->get('sales',        'OwnerController::sales');
    $routes->get('transactions', 'OwnerController::transactions');
    $routes->get('products',     'OwnerController::products');
    $routes->get('customers',    'OwnerController::customers');
    $routes->get('settings',     'OwnerController::settings');

// KELOLA STAFF — OWNER (PAKAI INI SAJA, BERSIH & PASTI JALAN!)
$routes->get('staff', 'OwnerController::staff');
$routes->match(['get', 'post'], 'staff/add', 'OwnerController::addStaff');           // GET = buka form, POST = simpan
$routes->match(['get', 'post'], 'staff/edit/(:num)', 'OwnerController::editStaff/$1');
$routes->get('staff/delete/(:num)', 'OwnerController::deleteStaff/$1');
$routes->get('staff/toggle/(:num)', 'OwnerController::toggleStaffStatus/$1');

    // Tambahan: Export Laporan Penjualan (nanti)
    $routes->get('sales/export/excel', 'OwnerController::exportSalesExcel');
    $routes->get('sales/export/pdf',   'OwnerController::exportSalesPdf');

// Kelola Staff (Admin & Pegawai)
$routes->get('staff',                     'OwnerController::staff');
$routes->match(['get', 'post'], 'staff/add', 'OwnerController::addStaff');     // ← INI YANG BENAR!
$routes->match(['get', 'post'], 'staff/edit/(:num)', 'OwnerController::editStaff/$1');
$routes->post('staff/update/(:num)',      'OwnerController::updateStaff/$1');
$routes->get('staff/delete/(:num)',       'OwnerController::deleteStaff/$1');
$routes->get('staff/toggle/(:num)',       'OwnerController::toggleStaffStatus/$1');
});
$routes->get('/pegawai/dashboard', 'PegawaiController::dashboard', ['filter' => 'pegawai']);

// ==================== CUSTOMER (SUDAH RAPIH, TANPA WISHLIST) ====================
$routes->group('customer', ['filter' => 'customer'], function($routes) {
        // === CHECKOUT FLOW (TAMBAHKAN INI) ===
    $routes->match(['get', 'post'], 'checkout', 'CustomerController::checkout');
    $routes->post('checkout/store-and-pay', 'CustomerController::storeAndPay');
    $routes->get('checkout/review', 'CustomerController::checkoutReview');        // BARU
    $routes->post('checkout/process-payment', 'CustomerController::processPayment');
    $routes->get('dashboard', 'CustomerController::dashboard');
    $routes->get('products', 'CustomerController::products');
  $routes->get('profile', 'CustomerController::profile'); // Lebih simpel & sesuai navbar
    // Profile
    $routes->get('profile', 'CustomerController::profile');
    $routes->match(['get', 'post'], 'profile/update', 'CustomerController::updateProfileCustomer');
    $routes->get('product/(:num)', 'CustomerController::product/$1');
$routes->get('orders', 'CustomerController::profileOrders');
    $routes->get('orders/(:segment)', 'CustomerController::profileOrders/$1');
    $routes->get('orders/detail/(:any)', 'CustomerController::profileOrders/detail/$1');
    $routes->get('wishlist', 'CustomerController::wishlist', ['filter' => 'customer']);
        $routes->post('wishlist/add', 'CustomerController::addToWishlist', ['filter' => 'customer']);
        $routes->post('add-to-wishlist', 'CustomerController::addToWishlist');
    $routes->post('wishlist/remove', 'CustomerController::removeFromWishlist', ['filter' => 'customer']);
// Hapus semua route profile/orders yang lama, ganti jadi ini:
$routes->get('profile/orders', 'CustomerController::profileOrders');
$routes->get('profile/orders/(:segment)', 'CustomerController::profileOrders/$1');
$routes->get('profile/orders/(:segment)/detail/(:any)', 'CustomerController::profileOrders/$1/$2');
$routes->get('profile/wishlist', 'CustomerController::wishlist'); // INI YANG BARU!    
// Kategori Pria
    $routes->get('pria/hoodie', 'CustomerController::hoodie');
    $routes->get('pria/t-shirt', 'CustomerController::tshirt');
    $routes->get('pria/celana', 'CustomerController::celana');
    $routes->get('Pria/index', 'CustomerController::priaIndex');

    // Kategori Wanita
    $routes->get('Wanita/hoodie', 'CustomerController::wanitaHoodie');
    $routes->get('Wanita/t-shirt', 'CustomerController::wanitaTShirt');
    $routes->get('Wanita/Celana', 'CustomerController::wanitaCelana');

    // Kategori Anak
    $routes->get('Anak/hoodie', 'CustomerController::anakHoodie');
    $routes->get('Anak/t-shirt', 'CustomerController::anakTShirt');
    $routes->get('new-arrivals', 'CustomerController::newArrivals');
    $routes->get('Pria/index', 'CustomerController::priaIndex');
    $routes->get('search', 'CustomerController::search');
    $routes->get('ajaxSearch', 'CustomerController::ajaxSearch');
    

    $routes->get('wishlist', 'CustomerController::wishlist', ['filter' => 'customer']);
    $routes->post('wishlist/add', 'CustomerController::addToWishlist', ['filter' => 'customer']);
    $routes->post('wishlist/remove', 'CustomerController::removeFromWishlist', ['filter' => 'customer']);
    
    // Keranjang & Checkout
    $routes->get('cart', 'CustomerController::cart');
    $routes->get('cart-count', 'CustomerController::cartCount');
    $routes->get('remove-from-cart/(:num)', 'CustomerController::removeFromCart/$1');
    $routes->get('checkout', 'CustomerController::checkout');              
    $routes->post('checkout/store-and-pay', 'CustomerController::storeAndPay');
    $routes->get('profile/addresses', 'CustomerController::addresses');
    $routes->post('profile/address/update-primary', 'CustomerController::updatePrimaryAddress');
    $routes->post('checkout/process-payment', 'CustomerController::processPayment');
    // Kategori Anak — TAMBAHKAN BARIS INI!
$routes->get('Anak/Celana', 'CustomerController::anakCelana');
    
});

// ==================== PUBLIC (TANPA LOGIN) ====================
$routes->post('customer/add-to-cart', 'CustomerController::addToCart');
$routes->post('customer/checkout', 'CustomerController::checkout');

// ==================== AJAX ====================
$routes->post('customer/update-cart', 'CustomerController::update_cart');
$routes->post('customer/remove-from-cart-ajax', 'CustomerController::remove_from_cart_ajax');
$routes->post('wishlist/check', 'CustomerController::checkWishlist', ['filter' => 'customer']);

$routes->post('midtrans/notification', 'MidtransController::notification');

// Halaman sukses & pending setelah bayar
$routes->get('customer/order-success/(:any)', 'CustomerController::orderSuccess/$1');
$routes->get('customer/order-pending/(:any)', 'CustomerController::orderPending/$1');

// Kalau mau versi tanpa parameter juga (biar aman)
$routes->get('customer/order-success', 'CustomerController::orderSuccess');
$routes->get('customer/order-pending', 'CustomerController::orderPending');

$routes->get('admin/transactions/detail/(:any)', 'AdminController::transactionDetail/$1');

$routes->post('customer/profile/address/store', 'CustomerController::address_store');
$routes->post('customer/profile/address/update', 'CustomerController::address_update');
$routes->post('customer/profile/address/delete', 'CustomerController::address_delete');

// ==================== PEGAWAI (WAJIB URUTAN INI!) ====================
$routes->group('pegawai', ['filter' => 'pegawai'], function($routes) {
  $routes->get('dashboard', 'PegawaiController::dashboard');
  $routes->get('transactions', 'PegawaiController::transactions');
  
  // Route khusus dengan parameter HARUS DI BAWAH route tanpa parameter!
  $routes->get('transactions/detail/(:any)', 'PegawaiController::transactionDetail/$1');
  $routes->post('transactions/update-delivery/(:any)', 'PegawaiController::updateDeliveryStatus/$1');
$routes->post('customer/order/send-receipt/(:any)', 'CustomerController::sendReceipt/$1');
});
