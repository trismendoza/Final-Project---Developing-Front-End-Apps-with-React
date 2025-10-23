<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cartCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['quantity'];
    }
}
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ReadVelvet</title>
  <link rel="stylesheet" href="./css/style.css" />
  <!-- BOOTSTRAP -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</head>
<body>
<!-- NAVBAR TOP -->
<div class="container">
  <div class="navbar-top">
    <div class="social-link">
      <i><img src="./images/icons8-facebook-50.png" width="30px" /></i>
      <i><img src="./images/icons8-instagram-50.png" width="30px" /></i>
      <i><img src="./images/icons8-twitter-50.png" width="30px" /></i>
    </div>
    <div class="logo">
      <i><img src="./images/storename.svg" alt="ReadVelvet" /></i>
    </div>
    <div class="icons">
      <?php if ($isLoggedIn): ?>
        <button id="btn-login"><a href="auth/logout.php">Logout</a></button>
      <?php else: ?>
        <button id="btn-login"><a href="auth/login.php">Login</a></button>
      <?php endif; ?>

      <i><img src="./images/search.png" width="20px" /></i>
      <i><img src="./images/heart.png" width="20px" /></i>

      <a href="<?= $isLoggedIn ? 'cart.php' : 'auth/login.php' ?>" title="<?= $isLoggedIn ? 'View Cart' : 'Login to access cart' ?>" style="position: relative; display: inline-block;">
        <i style="position: relative;">
          <img src="./images/shopping-cart.png" width="20px" />
          <span id="cart-count" class="badge badge-pill badge-danger"
                style="position: absolute; top: -8px; right: -10px; font-size: 10px; padding: 2px 5px; min-width: 18px; height: 18px; line-height: 14px;">
            <?= $cartCount ?>
          </span>
        </i>
      </a>
    </div>
  </div>
</div>

<!-- MAIN NAVBAR -->
<div class="main-content" style="background: none; height:auto;">
  <nav class="navbar navbar-expand-md" id="navbar-color">
    <div class="container">
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
        <span><i><img src="./images/menu.png" width="30px" /></i></span>
      </button>
      <div class="collapse navbar-collapse" id="collapsibleNavbar">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="bestselling.php">Best Selling</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>
</div>

