<?php session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<h1>Your Cart</h1>
<?php if (empty($cart)): ?>
  <p>Your cart is empty. <a href="products.php">Shop now</a></p>
<?php else: ?>
<table border="1" cellpadding="8" cellspacing="0">
  <tr>
    <th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Action</th>
  </tr>
  <?php foreach ($cart as $id => $item):
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
  ?>
  <tr>
    <td>
      <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width:30px; margin-right:8px; vertical-align:middle;">
      <?= htmlspecialchars($item['name']) ?>
    </td>
    <td><?= $item['price'] ?></td>
    <td><?= $item['quantity'] ?></td>
    <td><?= $subtotal ?></td>
    <td>
      <form method="post" action="remove_from_cart.php" style="margin:0;">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
        <button type="submit">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <tr>
    <td colspan="3"><strong>Total</strong></td>
    <td><?= $total ?></td>
    <td></td>
  </tr>
</table>

<!-- Checkout Button -->
<form action="checkout.php" method="post" style="margin-top: 20px;">
  <button type="submit" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer;">Proceed to Checkout</button>
</form>

<p><a href="products.php" style="color:#b85e4b; text-decoration:none; font-weight:bold;">&larr; Look Other Products</a></p>

<?php endif; ?>
