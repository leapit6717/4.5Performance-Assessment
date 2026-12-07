<?php

require_once __DIR__ . '/database.php';

function get_all_products()
{
    $connection = get_db_conn();

    try {
        $connection->set_charset('utf8mb4');
        $result = $connection->query(
            'SELECT ProductNo, Name, Type FROM products ORDER BY ProductNo'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    } finally {
        $connection->close();
    }
}
