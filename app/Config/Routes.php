<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('dashboard', 'Home::dashboard');

// Only GET displays a form; only POST submits it. All forms use CSRF protection.
$routes->get('register', 'Auth::registerForm');
$routes->post('register', 'Auth::register', ['filter' => 'csrf']);
$routes->get('login', 'Auth::loginForm');
$routes->post('login', 'Auth::login', ['filter' => 'csrf']);
$routes->post('logout', 'Auth::logout', ['filter' => 'csrf']);

// Public job browsing and job detail.
$routes->get('jobs', 'Jobs::index');
$routes->get('jobs/view/(:num)', 'Jobs::show/$1');

// Employer job CRUD. The controller checks the logged-in role and job owner.
$routes->get('employer/jobs', 'Jobs::manage');
$routes->get('employer/jobs/create', 'Jobs::createForm');
$routes->post('employer/jobs/create', 'Jobs::store', ['filter' => 'csrf']);
$routes->get('employer/jobs/edit/(:num)', 'Jobs::editForm/$1');
$routes->post('employer/jobs/edit/(:num)', 'Jobs::update/$1', ['filter' => 'csrf']);
$routes->post('employer/jobs/delete/(:num)', 'Jobs::delete/$1', ['filter' => 'csrf']);

// Applicant applications.
$routes->post('jobs/apply/(:num)', 'Applications::apply/$1', ['filter' => 'csrf']);
$routes->get('my-applications', 'Applications::mine');
$routes->get('my-applications/view/(:num)', 'Applications::myDetail/$1');

// Employers can review applications for their own jobs and confirm completed work.
$routes->get('employer/applications', 'Applications::review');
$routes->get('employer/applications/view/(:num)', 'Applications::reviewDetail/$1');
$routes->post('employer/applications/status/(:num)', 'Applications::updateStatus/$1', ['filter' => 'csrf']);
$routes->post('employer/applications/complete/(:num)', 'Applications::complete/$1', ['filter' => 'csrf']);

// Bank details are collected only after confirmed job completion.
$routes->get('my-applications/payment/(:num)', 'Payment::form/$1');
$routes->post('my-applications/payment/(:num)', 'Payment::store/$1', ['filter' => 'csrf']);

// Export the employer's filtered application records to PDF.
$routes->get('employer/applications/export', 'Applications::export');
