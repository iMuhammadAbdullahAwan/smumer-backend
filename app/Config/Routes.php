<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// API Routes
$routes->group('api', function($routes) {
    // Catch-all for CORS OPTIONS requests
    $routes->options('(:any)', function() {
        return \Config\Services::response()
            ->setStatusCode(204)
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE, PATCH')
            ->setHeader('Access-Control-Allow-Headers', 'Origin, X-Requested-With, Content-Type, Accept, Authorization');
    });

    $routes->get('health', function() {
        return \Config\Services::response()->setJSON(['status' => 'ok', 'message' => 'Smumer API is running']);
    });
    
    // Custom Monitor Endpoints (Matching React Native App)
    $routes->get('monitor/list', 'MonitorController::list');
    $routes->get('monitor/history/(:segment)', 'MonitorController::history/$1');
    $routes->delete('monitor/delete/(:segment)', 'MonitorController::deleteArea/$1');
    $routes->post('monitor/simulate-data', 'MonitorController::simulateData');
    $routes->post('monitor/save-analysis', 'MonitorController::saveAnalysis');

    // Standard REST Endpoints
    $routes->resource('users', ['controller' => 'Users']);
    $routes->resource('areas', ['controller' => 'MonitoredAreas']);
    $routes->resource('analyses', ['controller' => 'Analyses']);
    $routes->resource('history', ['controller' => 'MonitoringHistory']);
});
