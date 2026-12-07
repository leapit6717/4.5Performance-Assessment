<?php

require_once __DIR__ . '/../controller/products_controller.php';

$page = get_products();
if ($page['error'] !== '') {
    http_response_code(500);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Week4 PA - Leah Pittman</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Current Products:</h2>

    <?php if ($page['error'] !== ''): ?>
        <p role="alert"><?= htmlspecialchars($page['error'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th scope="col">Product #</th>
                    <th scope="col">Name</th>
                    <th scope="col">Type</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($page['products'] as $product): ?>
                    <tr>
                        <td><?= (int) $product['ProductNo'] ?></td>
                        <td><?= htmlspecialchars($product['Name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($product['Type'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($page['products'] === []): ?>
                    <tr><td colspan="3">No products have been added.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
