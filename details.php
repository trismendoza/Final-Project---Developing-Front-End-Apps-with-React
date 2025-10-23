<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Book Details</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="container" style="margin-top: 50px;">
  <div id="book-details" class="text-center">
    <h1 id="book-title">Loading...</h1>
    <img id="book-image" src="" alt="Book cover" style="width: 200px; margin: 20px auto;" />
    <p id="book-details-text"></p>
  </div>
</div>

<?php include('includes/footer.php'); ?>

<script>
  const params = new URLSearchParams(window.location.search);
  const bookId = params.get("id");

  fetch("books.json")
    .then(response => response.json())
    .then(books => {
      const book = books.find(b => b.id === bookId);

      if (book) {
        document.getElementById("book-title").textContent = `${book.title} by ${book.author}`;
        document.getElementById("book-image").src = book.image;
        document.getElementById("book-details-text").textContent = book.details || "No details available.";
      } else {
        document.getElementById("book-title").textContent = "Book Not Found";
        document.getElementById("book-image").style.display = "none";
        document.getElementById("book-details-text").textContent = "Sorry, this book doesn't exist in our system.";
      }
    })
    .catch(error => {
      document.getElementById("book-title").textContent = "Error loading book details";
      document.getElementById("book-details-text").textContent = "Please try again later.";
      console.error("Error loading book data:", error);
    });
</script>

</body>
</html>
