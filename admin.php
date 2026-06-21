<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }
$conn=new mysqli("localhost","root","","School");

$where="1=1";
if(!empty($_GET['year'])){
    $year=intval($_GET['year']);
    $where.=" AND YEAR(pay_date)=$year";
}
if(!empty($_GET['school'])){
    $school=$conn->real_escape_string($_GET['school']);
    $where.=" AND schoolname='$school'";
}

$sql="SELECT DATE_FORMAT(pay_date,'%Y-%m') AS month, SUM(amount) AS total FROM Payments WHERE $where GROUP BY month ORDER BY month ASC";
$res=$conn->query($sql);
$labels=[];$totals=[];
while($row=$res->fetch_assoc()){ $labels[]=$row['month']; $totals[]=$row['total']; }

$sql="SELECT * FROM Payments WHERE $where ORDER BY pay_date DESC";
$payments=$conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<h2>Welcome, <?= $_SESSION['admin']['username']?> (<?= $_SESSION['admin']['role']?>)</h2>
<a href="logout.php.html">Logout</a>

<h3>📊 Filter</h3>
<form method="GET">
Year: 
<select name="year">
<option value="">All</option>
<?php
$yrs=$conn->query("SELECT DISTINCT YEAR(pay_date) y FROM Payments ORDER BY y DESC");
while($y=$yrs->fetch_assoc()){
    $sel=(($_GET['year']??'')==$y['y'])?"selected":"";
    echo "<option $sel value='{$y['y']}'>{$y['y']}</option>";
}
?>
</select>

School: 
<select name="school">
<option value="">All</option>
<?php
$scs=$conn->query("SELECT DISTINCT schoolname FROM Payments ORDER BY schoolname ASC");
while($s=$scs->fetch_assoc()){
    $sel=(($_GET['school']??'')==$s['schoolname'])?"selected":"";
    echo "<option $sel value='{$s['schoolname']}'>{$s['schoolname']}</option>";
}
?>
</select>
<button type="submit">Apply</button>
</form>

<h3>📈 Chart</h3>
<canvas id="chart" width="600" height="300"></canvas>

<h3>📄 Payments Table</h3>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Student</th><th>School</th><th>Amount</th><th>Date</th></tr>
<?php while($p=$payments->fetch_assoc()): ?>
<tr>
<td><?= $p['id']?></td>
<td><?= $p['student_name']?></td>
<td><?= $p['schoolname']?></td>
<td><?= $p['amount']?></td>
<td><?= $p['pay_date']?></td>
</tr>
<?php endwhile; ?>
</table>

<script>
const ctx=document.getElementById('chart').getContext('2d');
new Chart(ctx,{
    type:'bar',
    data:{
        labels:<?= json_encode($labels)?>,
        datasets:[{label:"Total Payments (Birr)",data:<?= json_encode($totals)?>,backgroundColor:'rgba(54,162,235,0.6)'}]
    }
});
</script>
</body>
</html>