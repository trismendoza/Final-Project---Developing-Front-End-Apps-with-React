<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $index => $qty) {
        $_SESSION['cart'][$index]['quantity'] = max(1, (int)$qty);
    }
}

header("Location: cart.php");
exit;
