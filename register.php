<?php
require "db.php";
$msg="";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $pass     = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $school   = $_POST['school'];
    $schoolid = strtoupper(substr($school,0,2)).rand(10000,99999);
    $account  = str_pad(rand(0,9999999999999),13,"0",STR_PAD_LEFT);

    $stmt = $conn->prepare("INSERT INTO $school(fullname,email,password,schoolid,account_number) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss",$fullname,$email,$pass,$schoolid,$account);
    if($stmt->execute()){
        $msg="✅ Registration Successful for $school. 
        <a href='login.php?school=$school'>Go to Login</a>";
    } else { $msg="Error: ".$stmt->error; }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
> <style>
  body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-image: url('Sea.jpg'), url('showcase.jpg');
    background-blend-mode: overlay;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  form {
    background-color: rgba(255, 255, 255, 0.9);
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
    width: 300px;
  }

  h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #004d99;
  }

  label {
    display: block;
    margin-bottom: 5px;
    color: #333;
  }

  input[type="text"],
  input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
  }

  input[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: #004d99;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  input[type="submit"]:hover {
    background-color: #0066cc;
  }
</style>
</head>
<body>
<div class="container">
<h2>Student Registration</h2>
<form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <label>Select School</label>
    <select name="school" required><br><br>
        <option value="">-- Choose --</option>
        <option>Geeze</option>
        <option>South</option>
        <option>Mewada</option>
        <option>Sitra</option>
        <option>Tigat</option><br><br>
    </select>
    <button type="submit">Register</button>
</form>
<p style="color:green"><?= $msg ?></p>
</div>
</body>
</html>
