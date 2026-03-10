<?php
session_start();
require_once 'config.php';

if (!isset($_GET['payment_id'])) {
    die("Payment Failed");
}

$payment_id = $_GET['payment_id'];
$data = $_SESSION['booking_data'];

// Save to database
$stmt = $conn->prepare("
INSERT INTO seva_bookings
(booking_id, full_name, phone, email, seva_id, booking_date, people, total_amount, payment_id, payment_status)
VALUES (?,?,?,?,?,?,?,?,?,?)
");

$status = "PAID";

$stmt->bind_param(
    "sssssidsss",
    $data['booking_id'],
    $data['full_name'],
    $data['phone'],
    $data['email'],
    $data['seva_id'],
    $data['booking_date'],
    $data['no_of_people'],
    $data['net_amount'],
    $payment_id,
    $status
);
$stmt->execute();
$stmt->close();

unset($_SESSION['booking_data']);
?>

<h2>🙏 Payment Successful</h2>
<p>Your Seva is confirmed.</p>
<p><b>Payment ID:</b> <?php echo $payment_id; ?></p>
<p><b>Booking ID:</b> <?php echo $data['booking_id']; ?></p>
