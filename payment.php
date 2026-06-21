<?php
require "db.php";
session_start();
if(!isset($_SESSION['student'])){ header("Location: register.php"); exit; }
$student = $_SESSION['student'];
$school  = $_SESSION['school'];

$stmt = $conn->prepare("SELECT account_number FROM $school WHERE id=?");
$stmt->bind_param("i",$student['id']);
$stmt->execute();
$acc = $stmt->get_result()->fetch_assoc()['account_number'] ?? 'N/A';

if($_SERVER['REQUEST_METHOD']=="POST"){
    $fee   = $_POST['fee_type'];
    $amt   = floatval($_POST['amount']);
    $pstmt = $conn->prepare("INSERT INTO payments (school_name,student_id,student_name,amount,fee_type,account_number,pay_date)
                             VALUES (?,?,?,?,?,?,NOW())");
    $pstmt->bind_param("sisdss",$school,$student['id'],$student['fullname'],$amt,$fee,$acc);
    $pstmt->execute();
    header("Location: receipt.php?id=".$conn->insert_id);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Payment</title></head>
<body>
<h2>Make Payment - <?= htmlspecialchars($school) ?></h2>
<p>Welcome, <?= htmlspecialchars($student['fullname']) ?></p>
<p>Your Account: <b><?= $acc ?></b></p>
<form method="POST">
    <label>Fee Type</label>
    <select name="fee_type" required>
        <option>Registration</option>
        <option>Monthly</option>
        <option>Yearly</option>
        <option>Other</option>
    </select>
    <label>Amount</label>
    <input type="number" name="amount" min="1" step="0.01" required>
    <button type="submit">Pay</button>
</form>
</body>
</html>
