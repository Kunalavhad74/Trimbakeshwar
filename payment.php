<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['booking_data'])) {
    header("Location: book_seva.php");
    exit();
}

$data = $_SESSION['booking_data'];
$amount = $data['net_amount'] * 100; // Razorpay uses paise
?>
<!DOCTYPE html>
<html>
<head>
<title>Pay for Seva</title>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<style>
body{
    font-family: Arial;
    background:#f3f4f6;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.paybox{
    background:white;
    padding:30px;
    border-radius:15px;
    width:350px;
    text-align:center;
    box-shadow:0 0 30px rgba(0,0,0,.2);
}
button{
    background:#4f46e5;
    color:white;
    border:none;
    padding:15px 25px;
    border-radius:10px;
    font-size:18px;
    cursor:pointer;
}
</style>
</head>

<body>
<div class="paybox">
    <h2>🛕 Trimbakeshwar Seva</h2>
    <p><b>Seva:</b> <?php echo $data['seva_name']; ?></p>
    <p><b>Name:</b> <?php echo $data['full_name']; ?></p>
    <p><b>Total:</b> ₹<?php echo $data['net_amount']; ?></p>
    <br>
    <button id="payBtn">Pay Now</button>
</div>

<script>
var options = {
    "key": "<?php echo RAZORPAY_KEY_ID; ?>",
    "amount": "<?php echo $amount; ?>",
    "currency": "INR",
    "name": "Trimbakeshwar Temple",
    "description": "Seva Booking",
    "image": "https://i.imgur.com/3g7nmJC.png",
    "handler": function (response){
        window.location.href = "payment_success.php?payment_id=" + response.razorpay_payment_id;
    },
    "prefill": {
        "name": "<?php echo $data['full_name']; ?>",
        "email": "<?php echo $data['email']; ?>",
        "contact": "<?php echo $data['phone']; ?>"
    },
    "theme": {
        "color": "#4f46e5"
    }
};
var rzp1 = new Razorpay(options);
document.getElementById('payBtn').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
</script>
</body>
</html>
