<?php
// routes/routes.php
return [
    '/' => ['controller' => 'HomeController', 'action' => 'index'],
    '/about' => ['controller' => 'HomeController', 'action' => 'about'],
    '/products' => ['controller' => 'ProductController', 'action' => 'index'],
    '/products/(\d+)' => ['controller' => 'ProductController', 'action' => 'show'],
    '/products/(\d+)/add-review' => ['controller' => 'ProductController', 'action' => 'addReview'],
    '/products/(\d+)/update-review' => ['controller' => 'ProductController', 'action' => 'updateReview'],
    '/products/(\d+)/delete-review' => ['controller' => 'ProductController', 'action' => 'deleteReview'],
    '/categories/(\d+)' => ['controller' => 'ProductController', 'action' => 'category'],
    '/login' => ['controller' => 'AuthController', 'action' => 'login'],
    '/register' => ['controller' => 'AuthController', 'action' => 'register'],
    '/pre-register' => ['controller' => 'AuthController', 'action' => 'preRegister'],
    '/logout' => ['controller' => 'AuthController', 'action' => 'logout'],
    '/forgot-password' => ['controller' => 'AuthController', 'action' => 'forgotPassword'],
    '/dashboard' => ['controller' => 'DashboardController', 'action' => 'index'],
    '/profile' => ['controller' => 'DashboardController', 'action' => 'profile'],
    '/profile/edit' => ['controller' => 'DashboardController', 'action' => 'editProfile'],
];
