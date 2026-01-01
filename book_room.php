<?php
session_start();

require_once('admin/include/db_config.php');
require_once('admin/include/essentials.php');

header('Content-Type: application/json'); // Tell client we return JSON

// Check login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    echo json_encode(['status' => 'not_logged_in']);
    exit;
}

// Make sure room was marked available
if (!isset($_SESSION['room']['available']) || $_SESSION['room']['available'] !== true) {
    echo json_encode(['status' => 'room_unavailable']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = $_SESSION['room']['id'];
    $user_id = $_SESSION['uId'];
    $name = $_POST['name'] ?? '';
    $phonenum = $_POST['phonenum'] ?? '';
    $address = $_POST['address'] ?? '';
    $checkin = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';
    $payment = $_SESSION['room']['payment'];
    $room_name = $_SESSION['room']['name'];
    $price = $_SESSION['room']['price'];

    // Validate again, check quantity
    $room_q = select("SELECT quantity FROM rooms WHERE id=? AND status=1 AND removed=0 LIMIT 1", [$room_id], 'i');
    if (mysqli_num_rows($room_q) == 0) {
        echo json_encode(['status' => 'room_not_found']);
        exit;
    }

    $room_data = mysqli_fetch_assoc($room_q);
    if ($room_data['quantity'] <= 0) {
        echo json_encode(['status' => 'room_unavailable']);
        exit;
    }

    // Generate order & transaction IDs
    $order_id = 'ORD' . strtoupper(uniqid());
    $txn_id = 'TXN' . strtoupper(uniqid());

    // Insert booking into main bookings table
    $sql = "INSERT INTO bookings (user_id, room_id, checkin, checkout, name, phonenum, address, price, order_id, txn_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    insert($sql, [
        $user_id,
        $room_id,
        $checkin,
        $checkout,
        $name,
        $phonenum,
        $address,
        $payment,
        $order_id,
        $txn_id
    ], 'iissssssss');

    // Get the newly inserted booking ID
    global $con; // Ensure $con is in scope
    $book_id_new = mysqli_insert_id($con);

    // Insert into booking_details table
    $room_no = NULL;
    $insert_details = "INSERT INTO booking_details (booking_id, room_name, price, total_pay, room_no, user_name, phoneno, address) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    insert($insert_details, [
        $book_id_new,
        $room_name,
        $price,
        $payment,
        $room_no,
        $name,
        $phonenum,
        $address
    ], 'isiissss');

    // Reduce room quantity
    update("UPDATE rooms SET quantity = quantity - 1 WHERE id=? AND quantity > 0", [$room_id], 'i');

    // Store invoice info including book_id
    $_SESSION['invoice'] = [
        'book_id' => $book_id_new,
        'order_id' => $order_id,
        'txn_id' => $txn_id,
        'room_name' => $room_name,
        'checkin' => $checkin,
        'checkout' => $checkout,
        'days' => ($payment / $price),
        'amount' => $payment,
    ];

    // Clear session room
    unset($_SESSION['room']);

    // Return success + redirect url
    echo json_encode([
        'status' => 'success',
        'redirect' => 'invoice.php'
    ]);
    exit;

} else {
    echo json_encode(['status' => 'invalid_request']);
    exit;
}
?>