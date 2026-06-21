<?php
require "db.php";
$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM payments WHERE id=$id");
$data = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Receipt</title></head>
<body>
<h2>Payment Receipt</h2>
<p><b>Student:</b> <?= htmlspecialchars($data['student_name']) ?></p>
<p><b>School:</b> <?= htmlspecialchars($data['school_name']) ?></p>
<p><b>Amount:</b> <?= htmlspecialchars($data['amount']) ?> Birr</p>
<p><b>Fee Type:</b> <?= htmlspecialchars($data['fee_type']) ?></p>
<p><b>Account:</b> <?= htmlspecialchars($data['account_number']) ?></p>
<p><b>Date:</b> <?= htmlspecialchars($data['pay_date']) ?></p>
</body>
</html>
