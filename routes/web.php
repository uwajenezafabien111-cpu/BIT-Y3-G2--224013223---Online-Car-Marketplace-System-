<?php
/**
 * Simple route map: route name => [Controller, method].
 * All routes are accessed via index.php?route=NAME.
 */
return [
    // Public
    'home'              => ['PublicController', 'home'],
    'about'             => ['PublicController', 'about'],
    'contact'           => ['PublicController', 'contact'],
    'browse'            => ['CarController', 'browse'],
    'car_details'       => ['CarController', 'details'],

    // Auth
    'register'          => ['AuthController', 'showRegister'],
    'register_post'     => ['AuthController', 'register'],
    'login'             => ['AuthController', 'showLogin'],
    'login_post'        => ['AuthController', 'login'],
    'logout'            => ['AuthController', 'logout'],

    // Seller
    'seller_dashboard'  => ['CarController', 'sellerDashboard'],
    'seller_my_cars'    => ['CarController', 'myCars'],
    'seller_add_car'    => ['CarController', 'showAdd'],
    'seller_add_post'   => ['CarController', 'add'],
    'seller_edit_car'   => ['CarController', 'showEdit'],
    'seller_edit_post'  => ['CarController', 'edit'],
    'seller_delete_car' => ['CarController', 'delete'],
    'seller_enquiries'  => ['EnquiryController', 'sellerList'],

    // Buyer
    'buyer_dashboard'   => ['PublicController', 'buyerDashboard'],
    'buyer_enquiries'   => ['EnquiryController', 'buyerList'],
    'enquiry_create'    => ['EnquiryController', 'create'],
    'report_create'     => ['ReportController', 'create'],

    // Profile
    'profile'           => ['UserController', 'profile'],
    'profile_post'      => ['UserController', 'updateProfile'],

    // Admin
    'admin_dashboard'   => ['AdminController', 'dashboard'],
    'admin_users'       => ['AdminController', 'users'],
    'admin_user_update' => ['AdminController', 'updateUser'],
    'admin_user_delete' => ['AdminController', 'deleteUser'],
    'admin_cars'        => ['AdminController', 'cars'],
    'admin_car_update'  => ['AdminController', 'updateCar'],
    'admin_car_delete'  => ['AdminController', 'deleteCar'],
    'admin_enquiries'   => ['AdminController', 'enquiries'],
    'admin_enq_delete'  => ['AdminController', 'deleteEnquiry'],
    'admin_reports'     => ['AdminController', 'reports'],
    'admin_rep_update'  => ['AdminController', 'updateReport'],
    'admin_rep_delete'  => ['AdminController', 'deleteReport'],
];