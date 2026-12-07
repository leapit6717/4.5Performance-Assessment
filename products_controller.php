<?php

require_once __DIR__ . '/../model/products_db.php';

function get_products()
{
    try {
        return ['products' => get_all_products(), 'error' => ''];
    } catch (mysqli_sql_exception $exception) {
        return [
            'products' => [],
            'error' => 'Could not load products. Check MySQL, the setup.sql import, and your database password.',
        ];
    } catch (RuntimeException $exception) {
        return ['products' => [], 'error' => $exception->getMessage()];
    }
}
