<?php
$products = $productModel->getAll();
?>

<h2>Products</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

    <?php foreach ($products as $product): ?>
        <tr>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td><?= number_format($product['price'], 2) ?> EGP</td>
            <td>
                <form method="post" action="index.php?action=add">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="number" name="qty" value="1" min="1">
                    <button type="submit" class="btn">Add to Cart</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
