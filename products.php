<?php include 'products_data.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Products - Gardenia Bakery</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body { background-color: #fff9f4; color: #333; }

    nav {
      display: flex;
      justify-content: space-between;
      padding: 20px 50px;
      background: rgba(0,0,0,0.5);
      align-items: center;
    }

    .logo img { height: 80px; }

    .nav-links {
      display: flex;
      gap: 20px;
      list-style: none;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: bold;
    }

    .nav-icons {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .nav-icons a {
      position: relative;
      color: chocolate;
      font-size: 22px;
      text-decoration: none;
    }

    .cart-count {
      position: absolute;
      top: -8px;
      right: -10px;
      background: red;
      color: white;
      font-size: 12px;
      padding: 2px 6px;
      border-radius: 50%;
    }

    header {
      text-align: center;
      padding: 30px 0;
    }

    section {
      max-width: 1200px;
      margin: auto;
      padding: 20px;
    }

    .category-section {
      margin-bottom: 50px;
    }

    .products-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .category-title {
      font-size: 1.8rem;
      margin-bottom: 10px;
      color: #b85e4b;
      text-align: center;
    }

    .product-card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s;
    }

    .product-card:hover {
      transform: translateY(-5px);
    }

    .product-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
    }

    .product-card h3, .product-card p {
      margin: 10px 0;
    }

    .product-card form button {
      background: #f4a261;
      border: none;
      color: white;
      padding: 10px 15px;
      border-radius: 5px;
      cursor: pointer;
    }

    .product-card form button:hover {
      background: #e76f51;
    }

    footer {
      background: #f4a261;
      color: white;
      text-align: center;
      padding: 30px 20px;
      margin-top: 50px;
    }
  </style>
</head>

<script>
document.querySelectorAll('form.add-to-cart-form').forEach(form => {
  form.addEventListener('submit', function(e) {
    e.preventDefault(); // Stop normal form submit (no redirect)

    const formData = new FormData(this);

    fetch('add_to_cart.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      // Update cart icon number quietly
      const cartCount = document.querySelector('.cart-count');
      if (cartCount) {
        cartCount.textContent = data.total_items;
      }
    })
    .catch(err => {
      // Optional: silently fail
      console.error('Add to cart error:', err);
    });
  });
});
</script>





<body>
  <nav>
    <div class="logo">
      <a href="gard.html"><img src="pics/GBlogo.png" alt="Gardenia Logo" /></a>
    </div>
    <ul class="nav-links">
      <li><a href="gard.html">Home</a></li>
      <li><a href="products.php">Products</a></li>
      <li><a href="contact.html">Contact</a></li>
    </ul>
   <?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total_items = 0;
foreach ($cart as $item) {
    $total_items += $item['quantity'];
}
?>
<div class="nav-icons">
  <a href="cart.php" class="cart-icon">
    <i class="fas fa-shopping-cart"></i>
    <span class="cart-count"><?= $total_items ?></span>
  </a>
  <a href="profile.html" class="profile-icon">
    <i class="fas fa-user"></i>
  </a>
</div>

  </nav>

  <header>
    <h1 style="font-size: 2.5rem; color: #b85e4b;">Our Products</h1>
    <p>Explore our handcrafted bakery items by category.</p>
  </header>

  <section id="products">
    <!-- <h1 style="text-align:center; color:#b85e4b; margin: 40px 0;">Our Bakery Products</h1> -->

    <?php foreach ($products as $category => $items): ?>
      <div class="category-section">
        <h2 class="category-title"><?= htmlspecialchars($category) ?></h2>
        <div class="products-container">
          <?php foreach ($items as $product): ?>
            <div class="product-card">
              <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
              <h3><?= htmlspecialchars($product['name']) ?></h3>
              <p>Rs. <?= htmlspecialchars($product['price']) ?></p>
              <form method="POST" action="add_to_cart.php" class="add-to-cart-form">
  <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']) ?>">
  <input type="hidden" name="product_price" value="<?= htmlspecialchars($product['price']) ?>">
  <input type="hidden" name="product_image" value="<?= htmlspecialchars($product['image']) ?>">
  <button type="submit">Add to Cart</button>
</form>



            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </section>

  <footer>
    <h2>Contact Us</h2>
    <p>Email: gardeniabakeryUdhyog@gmail.com | Phone: +977-9844244214</p>
    <p>&copy; 2025 Gardenia Bakery. All rights reserved.</p>
  </footer>
</body>
</html>
