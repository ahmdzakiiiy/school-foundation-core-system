<?php

/**
 * Web Routes
 * All HTTP routes are defined here
 */

use App\Core\Router;

/** @var Router $router */

// =============================================
// Public Routes (No Authentication Required)
// =============================================

$router->get('/', 'AuthController@showLogin');
$router->get('/auth/login', 'AuthController@showLogin');
$router->post('/auth/login', 'AuthController@login', ['CsrfMiddleware']);
$router->get('/auth/logout', 'AuthController@logout');

// =============================================
// Protected Routes (Authentication Required)
// =============================================

$router->group([
    'prefix' => '/dashboard',
    'middleware' => ['AuthMiddleware', 'TenantMiddleware'],
], function (Router $router) {
    
    // School Dashboard (default for all roles except Super Admin)
    $router->get('/', 'DashboardController@index');
    
    // Foundation Dashboard (Super Admin only)
    $router->get('/foundation', 'DashboardController@foundation');
    
});

// =============================================
// School Management Routes
// =============================================

$router->group([
    'prefix' => '/schools',
    'middleware' => ['AuthMiddleware', 'TenantMiddleware'],
], function (Router $router) {
    
    $router->get('/', 'SchoolController@index');
    $router->get('/create', 'SchoolController@create');
    $router->post('/', 'SchoolController@store', ['CsrfMiddleware']);
    $router->get('/{id}', 'SchoolController@show');
    $router->get('/{id}/edit', 'SchoolController@edit');
    $router->post('/{id}', 'SchoolController@update', ['CsrfMiddleware']);
    $router->post('/{id}/delete', 'SchoolController@destroy', ['CsrfMiddleware']);
    
});

// =============================================
// User Management Routes
// =============================================

$router->group([
    'prefix' => '/users',
    'middleware' => ['AuthMiddleware', 'TenantMiddleware'],
], function (Router $router) {
    
    $router->get('/', 'UserController@index');
    $router->get('/create', 'UserController@create');
    $router->post('/', 'UserController@store', ['CsrfMiddleware']);
    $router->get('/{id}', 'UserController@show');
    $router->get('/{id}/edit', 'UserController@edit');
    $router->post('/{id}', 'UserController@update', ['CsrfMiddleware']);
    $router->post('/{id}/delete', 'UserController@destroy', ['CsrfMiddleware']);
    
});

// =============================================
// Reports Routes
// =============================================

$router->group([
    'prefix' => '/reports',
    'middleware' => ['AuthMiddleware', 'TenantMiddleware'],
], function (Router $router) {
    
    $router->get('/', 'ReportController@index');
    $router->get('/users', 'ReportController@users');
    $router->get('/activity', 'ReportController@activity');
    
});
