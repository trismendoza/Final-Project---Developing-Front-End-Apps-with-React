<?php
$books = json_decode(file_get_contents('books.json'), true);

// Filter only bestselling books
$bestselling_books = array_filter($books, function($book) {
    return isset($book['category']) && $book['category'] === 'bestselling';
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ReadVelvet - Best Selling</title>
  <link rel="stylesheet" href="style.css">
  <!-- BOOTSTRAP -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="container">
  <h3 class="text-center" style="padding-top: 30px;">OUR BEST SELLING</h3>

  <div class="row mt-5">
    <?php foreach ($bestselling_books as $index => $book): ?>
      <div class="col-md-4 d-flex align-items-stretch mb-4">
        <div class="card w-100">
          <img src="<?= htmlspecialchars($book['image']) ?>" alt="" class="card-img-top book-img" height="200px">
          <div class="card-body d-flex flex-column">
            <h4 class="card-title text-center">
              <?= htmlspecialchars($book['title']) ?>
              <h6 class="card-title text-center">by <?= htmlspecialchars($book['author']) ?></h6>
            </h4>
            <p class="text-center"><?= htmlspecialchars($book['description']) ?></p>
            <div class="mt-auto text-center">
              <a href="details.php?id=<?= urlencode($book['id']) ?>" class="view-more-btn">View More</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include('includes/footer.php'); ?>
</body>
</html>
