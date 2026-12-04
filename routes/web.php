<?php

declare(strict_types=1);

/**
 * Web routes.
 *
 * @var \GrowthCapital\Core\Router $router  Provided by public/index.php.
 */

use GrowthCapital\Core\View;

// ---------------------------------------------------------------------------
// Public marketing pages
// ---------------------------------------------------------------------------
$router->get('/', static fn (): string => View::render('home', [
    'title' => 'GrowCapital — Trade Forex, Metals, Indices & Crypto',
]));

$router->get('/about', static fn (): string => View::render('about', [
    'title' => 'About Us — GrowCapital',
]));

$router->get('/markets', static fn (): string => View::render('markets', [
    'title' => 'Markets — GrowCapital',
]));

$router->get('/platforms', static fn (): string => View::render('platforms', [
    'title' => 'Trading Platforms — GrowCapital',
]));

$router->get('/accounts', static fn (): string => View::render('accounts', [
    'title' => 'Account Types — GrowCapital',
]));

$router->get('/mutual-funds', static fn (): string => View::render('mutual-funds', [
    'title' => 'Mutual Funds & SIP Calculator — GrowCapital',
]));

$router->get('/contact', static fn (): string => View::render('contact', [
    'title' => 'Contact Us — GrowCapital',
]));

// ---------------------------------------------------------------------------
// Authentication (routing prepared; full logic to be implemented later)
// ---------------------------------------------------------------------------
$router->get('/login', static fn (): string => View::render('login', [
    'title' => 'Client Login — GrowCapital',
]));

$router->post('/login', static fn (): string => View::render('login', [
    'title'  => 'Client Login — GrowCapital',
    'notice' => 'Login processing will be enabled soon. No credentials are stored yet.',
]));

$router->get('/register', static fn (): string => View::render('register', [
    'title' => 'Open an Account — GrowCapital',
]));

$router->post('/register', static fn (): string => View::render('register', [
    'title'  => 'Open an Account — GrowCapital',
    'notice' => 'Registration processing will be enabled soon. No data is stored yet.',
]));

// Standalone trading-platform login (rendered without the marketing layout).
$router->get('/platform', static fn (): string => View::render('platform-login', [
    'title' => 'Platform Login — GrowCapital',
], false));

// Mutual Fund login — temporary animated "Coming Soon" (standalone).
$router->get('/fund-login', static fn (): string => View::render('fund-coming-soon', [
    'title' => 'Mutual Funds — Coming Soon | GrowCapital',
], false));
