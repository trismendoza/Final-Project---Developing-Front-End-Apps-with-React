<?php
session_start();

// Handle form submission
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $subject && $message) {
        $logEntry = "Name: $name\nEmail: $email\nSubject: $subject\nMessage: $message\nDate: " . date("Y-m-d H:i:s") . "\n--------------------------\n";
        file_put_contents('messages.txt', $logEntry, FILE_APPEND);
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ReadVelvet - Contact</title>
  <link rel="stylesheet" href="style.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"/>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"/>
</head>
<body class="d-flex flex-column min-vh-100">

<?php include('includes/header.php'); ?>

<main class="flex-grow-1">
  <div class="container mt-5">
    <h2 class="text-center mb-4" style="color: #38b472;">Contact Us</h2>

    <?php if ($success): ?>
      <div class="alert alert-success text-center">Thank you! Your message has been sent.</div>
    <?php endif; ?>

    <!-- Contact Details -->
    <div class="row text-center mb-5">
      <div class="col-md-4">
        <i class="bx bx-map-pin bx-lg mb-2"></i>
        <h5>Our Address</h5>
        <p>143 Book Street, Manila, Philippines</p>
      </div>
      <div class="col-md-4">
        <i class="bx bx-envelope bx-lg mb-2"></i>
        <h5>Email</h5>
        <p>support@readvelvet.com</p>
      </div>
      <div class="col-md-4">
        <i class="bx bx-phone bx-lg mb-2"></i>
        <h5>Call Us</h5>
        <p>+63 912 345 6789</p>
      </div>
    </div>

    <!-- FAQ -->
    <h4 class="mb-3 text-center">Frequently Asked Questions</h4>
    <div id="faqAccordion" class="mb-5">
      <div class="card">
        <div class="card-header" id="faq1">
          <h5 class="mb-0">
            <button class="btn btn-link" data-toggle="collapse" data-target="#collapse1">How do I track my order?</button>
          </h5>
        </div>
        <div id="collapse1" class="collapse show" data-parent="#faqAccordion">
          <div class="card-body">After placing your order, you’ll receive a confirmation email with a tracking link.</div>
        </div>
      </div>
      <div class="card">
        <div class="card-header" id="faq2">
          <h5 class="mb-0">
            <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse2">Can I return a book?</button>
          </h5>
        </div>
        <div id="collapse2" class="collapse" data-parent="#faqAccordion">
          <div class="card-body">Yes! Returns are accepted within 7 days of delivery with the original receipt.</div>
        </div>
      </div>
    </div>

    <!-- Contact Form -->
    <h4 class="mb-3 text-center">Send Us a Message</h4>
    <form method="POST" action="contact.php">
      <div class="form-row">
        <div class="form-group col-md-6">
          <label for="contactName">Name</label>
          <input type="text" name="name" class="form-control" id="contactName" required />
        </div>
        <div class="form-group col-md-6">
          <label for="contactEmail">Email</label>
          <input type="email" name="email" class="form-control" id="contactEmail" required />
        </div>
      </div>
      <div class="form-group">
        <label for="contactSubject">Subject</label>
        <input type="text" name="subject" class="form-control" id="contactSubject" required />
      </div>
      <div class="form-group">
        <label for="contactMessage">Message</label>
        <textarea name="message" class="form-control" id="contactMessage" rows="4" required></textarea>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-success px-4">Send Message</button>
      </div>
    </form>
  </div>
</main>

<?php include('includes/footer.php'); ?>
</body>
</html>
