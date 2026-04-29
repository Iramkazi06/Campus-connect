<?php
// Base config. Do not put secrets here. Use config/local.php for local overrides.

return [
  'app' => [
    'name' => 'Lost & Found Campus Portal',
    // If you install under htdocs/lostfound-portal, base_url is usually:
    // http://localhost/lostfound-portal/public
    'base_url' => 'http://localhost/lostfound-portal/public',
  ],
  'db' => [
    'host' => '127.0.0.1',
    'port' => 3306,
    'name' => 'lostfound_portal',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
  ],
];

