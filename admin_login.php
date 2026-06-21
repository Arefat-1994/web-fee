<?php
session_start();
$conn=new mysqli("localhost","root","","School");
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=$_POST['username'];
    $password=md5($_POST['password']);
    $stmt=$conn->prepare("SELECT * FROM admins WHERE username=? AND password=?");
    $stmt->bind_param("ss",$username,$password);
    $stmt->execute();
    $res=$stmt->get_result();
    if($res->num_rows===1){
        $admin=$res->fetch_assoc();
        $_SESSION['admin']=$admin;
        header("Location: admin.php");
        exit;
    }else{
        $error="Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Login</title></head>
<body>
<h2>Admin Login</h2>
<p style="color:red;"><?= $error ?></p>
<form method="POST">
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>
</body>
</html>