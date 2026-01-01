<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Summary</title>
    <?php require('include/links.php'); ?>
</head>
<body>
<?php require('include/header.php'); ?>
<?php
//session_start();
//require_once('admin/include/db_config.php');
//require_once('admin/include/essentials.php');

if (!isset($_SESSION['invoice'])) {
    redirect('rooms.php');
}

$data = $_SESSION['invoice'];
?>
<div class="container my-5">
    <div class="card shadow p-4">
        <h2 class="mb-3">Booking Confirmed ✅</h2>
        <p><strong>Booking ID:</strong> <?php echo htmlspecialchars($data['book_id']); ?></p>
        <p><strong>Room:</strong> <?php echo htmlspecialchars($data['room_name']); ?></p>
        <p><strong>Check‑in:</strong> <?php echo htmlspecialchars($data['checkin']); ?></p>
        <p><strong>Check‑out:</strong> <?php echo htmlspecialchars($data['checkout']); ?></p>
        <p><strong>Days:</strong> <?php echo htmlspecialchars($data['days']); ?></p>
        <p><strong>Total Amount:</strong> ₹<?php echo htmlspecialchars($data['amount']); ?></p>
        <p><strong>Order ID:</strong> <?php echo htmlspecialchars($data['order_id']); ?></p>
        <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($data['txn_id']); ?></p>

        <a href="rooms.php" class="btn btn-primary mt-3">Book Another Room</a>
    </div>
</div>
<?php require('include/footer.php'); ?>
</body>
</html>

<?php
// optionally clear invoice after display
unset($_SESSION['invoice']);
?>
