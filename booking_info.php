<?php
$conn = new mysqli("localhost","root","","School");
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM Payments WHERE id=$id");
$booking = $res->fetch_assoc();

$remaining = strtotime($booking['booking_time']) - time();
$hours = floor($remaining / 3600);
$minutes = floor(($remaining % 3600)/60);
?>
<!DOCTYPE html>
<html>
<head>
<title>Booking Info</title>
<style>
body{font-family:Arial;background:#f0f2f5;text-align:center;padding-top:60px;}
.box{background:#fff;padding:30px;margin:auto;width:400px;border-radius:10px;
box-shadow:0 6px 18px rgba(0,0,0,0.2);}
h2{color:#004d99;}
</style>
</head>
<body>
<div class="box">
<h2>Booking Confirmed</h2>
<p>Your payment booking is reserved for <strong>3 hours</strong>.</p>
<p>You have <strong><?= $hours ?> hour(s) <?= $minutes ?> minute(s)</strong> left to make payment.</p>
<p>If you fail to pay within the time limit, the booking will expire and you cannot pay using this booking.</p>
<a href="payment.php">Return to Payment</a>
</div>
</body>
</html>
