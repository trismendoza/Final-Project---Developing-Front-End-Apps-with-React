<?php
session_start();

// Load book data
$books = json_decode(file_get_contents('books.json'), true);

// Initialize session cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $bookId = $_POST['book_id'];
    $book = array_values(array_filter($books, fn($b) => $b['id'] == $bookId))[0] ?? null;

    if ($book) {
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $bookId) {
                $item['quantity'] += 1;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $book['id'],
                'title' => $book['title'],
                'price' => $book['price'],
                'quantity' => 1
            ];
        }
    }
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ReadVelvet - Cart</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Your Shopping Cart</h2>

  <form id="cart-form" method="POST" action="update_cart.php">
    <div class="table-responsive">
      <table class="table table-bordered text-center">
        <thead>
          <tr>
            <th>Book</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Remove</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $grandTotal = 0;
          foreach ($_SESSION['cart'] as $index => $item):
              $itemTotal = $item['price'] * $item['quantity'];
              $grandTotal += $itemTotal;
          ?>
            <tr>
              <td><?= htmlspecialchars($item['title']) ?></td>
              <td>₱<?= number_format($item['price'], 2) ?></td>
              <td>
                <input type="number" name="quantities[<?= $index ?>]" value="<?= $item['quantity'] ?>" min="1" class="form-control text-center" style="width: 80px; margin: auto;">
              </td>
              <td>₱<?= number_format($itemTotal, 2) ?></td>
              <td>
                <a href="remove_from_cart.php?index=<?= $index ?>" class="btn btn-danger btn-sm">Remove</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="text-right mb-3">
      <h4>Grand Total: ₱<?= number_format($grandTotal, 2) ?></h4>
    </div>

    <div class="text-center">
      <button type="submit" class="btn btn-success">Update Cart</button>
    </div>
  </form>
</div>

<?php include('includes/footer.php'); ?>
</body>
</html>
