<?php

// Copy this file to app.local.php and enter your own database settings.
// Never commit the private copy to Git.
return [
    // Use development locally and production on the live server.
    'environment' => 'development',

    // Connection details for the MySQL database.
    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'home_maintenance_tracker',
        'username' => 'hmt_app',
        'password' => 'CHANGE_ME'
    ]
];