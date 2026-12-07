<?php

function get_db_conn()
{
    $configFile = __DIR__ . '/config.local.php';
    if (!is_file($configFile)) {
        throw new RuntimeException('Copy model/config.example.php to model/config.local.php and enter your local database password.');
    }

    $config = require $configFile;
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    return new mysqli(
        $config['host'],
        $config['username'],
        $config['password'],
        $config['database']
    );
}
