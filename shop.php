<?php
session_start();

// Load books from JSON
$books = json_decode(file_get_contents('books.json'), true);

// Filter shop category books
$shop_books = array_filter($books, function ($book) {
    return isset($book['category']) && $book['category'] === 'shop';
});

// Check login status
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ReadVelvet - Shop</title>
  <link rel="stylesheet" href="style.css">
  <!-- BOOTSTRAP -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="main-content" style="background: none; height:auto;">
  <div class="container mt-5">
    <h2 class="text-center mb-4" style="color: rgb(56, 180, 114);">Browse Our Books</h2>
    <div class="row" id="book-list">
      <?php foreach ($shop_books as $book): ?>
        <div class="col-md-4 mb-4 py-3 py-md-0">
          <div class="card h-100">
            <img src="<?= htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="card-img-top book-img" height="200px">
            <div class="card-body">
              <h4 class="card-title text-center"><?= htmlspecialchars($book['title']) ?></h4>
              <h6 class="text-center">by <?= htmlspecialchars($book['author']) ?></h6>
              <p class="text-center"><?= htmlspecialchars($book['desc']) ?></p>
              <p class="text-center font-weight-bold">₱<?= number_format($book['price'], 2) ?></p>

              <!-- Add to Cart Form -->
              <div class="text-center">
                <?php if ($isLoggedIn): ?>
                  <form method="POST" action="cart.php">
                    <input type="hidden" name="book_id" value="<?= htmlspecialchars($book['id']) ?>">
                    <button type="submit" class="btn btn-dark">Add to Cart</button>
                  </form>
                <?php else: ?>
                  <a href="auth/login.php" class="btn btn-outline-secondary">Login to Add to Cart</a>
                <?php endif; ?>
              </div>

            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
</body>
</html>
