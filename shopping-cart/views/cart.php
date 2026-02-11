<?php
$items = $cart->getItems();
?>

<h2>Your Cart</h2>

<?php if (empty($items)): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Product ID</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
            <th>Action</th>
        </tr>

        <?php foreach ($items as $id => $item): ?>
            <tr>
                <td><?= $id ?></td>
                <td>
                    <form method="post" action="index.php?action=update">
                        <input type="hidden" name="product_id" value="<?= $id ?>">
                        <input type="number" name="qty" value="<?= $item['qty'] ?>" min="1">
                        <button type="submit" class="btn">Update</button>
                    </form>
                </td>
                <td><?= number_format($item['price'], 2) ?> EGP</td>
                <td><?= number_format($item['qty'] * $item['price'], 2) ?> EGP</td>
                <td>
                    <a href="index.php?action=remove&product_id=<?= $id ?>" class="btn btn-danger">Remove</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Total: <?= number_format($cart->getTotal(), 2) ?> EGP</h3>
    <a href="index.php?action=clear" class="btn btn-danger">Clear Cart</a>
<?php endif; ?>
