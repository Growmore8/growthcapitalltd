<?php

declare(strict_types=1);

/**
 * Application configuration template.
 *
 * Copy this file to config/config.php and fill in real values for your
 * environment. config/config.php is git-ignored so secrets never reach GitHub.
 *
 *   Windows:  copy config\config.example.php config\config.php
 *   Linux:    cp config/config.example.php config/config.php
 */
return [
    'app' => [
        'name'     => 'GrowCapital',
        'license'  => '09167133',
        // No trailing slash. Local dev default below; set to your domain on the VPS.
        'base_url' => 'http://localhost:8000',
        'env'      => 'local', // local | production
        'debug'    => true,
    ],

    'db' => [
        'host'    => '127.0.0.1',
        'port'    => '3306',
        'name'    => 'growthcapital',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],

    'contact' => [
        'email'    => 'support@growthcapitalltd.com',
        'phone'    => '+44 7451 209400',
        'whatsapp' => '+44 7451 209400',
        'telegram' => '+44 7451 209400',
        'address'  => '143 Station Road, Hampton, Middlesex, England, TW12 2AL',
        'map_query' => '143 Station Road, Hampton TW12 2AL, United Kingdom',
        'offices'  => [
            ['city' => 'Hampton, United Kingdom', 'address' => '143 Station Road, Hampton, Middlesex, England, TW12 2AL', 'map' => '143 Station Road, Hampton TW12 2AL'],
            ['city' => 'Dubai, UAE', 'address' => 'International Business Tower, Al A\'amal Street, Business Bay, Dubai, United Arab Emirates', 'map' => 'International Business Tower, Business Bay, Dubai'],
        ],
    ],

    // External auth/platform links (trading platform client area).
    'links' => [
        'login'         => 'https://trade.growcapitalltd.com/login',
        'register'      => 'https://trade.growcapitalltd.com/register?type=LIVE',
        'platform'      => 'https://trade.growcapitalltd.com/login',
        'webtrader_url' => 'https://trade.growcapitalltd.com/login',
    ],
];
