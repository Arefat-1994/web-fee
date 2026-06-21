<?php
// debug helpers (show errors while developing)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// make sure db.php exists and defines $conn (mysqli)
require_once __DIR__ . '/db.php';

$msg = '';

// Allowed school names (whitelist) — adjust to match your DB table names exactly
$allowedSchools = ['Geeze','South','Mewada','Sitra','Tigat'];

// If db.php defines a mapping, prefer that
if (isset($SCHOOL_TABLES) && is_array($SCHOOL_TABLES)) {
    $allowedSchools = array_keys($SCHOOL_TABLES);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // sanitize input
    $school = trim($_POST['school'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $pass   = $_POST['password'] ?? '';

    // basic validation
    if ($school === '' || $email === '' || $pass === '') {
        $msg = "Please provide school, email and password.";
    } elseif (!in_array($school, $allowedSchools, true)) {
        $msg = "Invalid school selected.";
    } else {
        // Determine student table name: in this setup the students table name == school name.
        // If you use a mapping table in db.php, you could map $school => $tableName.
        $studentTable = $school;

        // Build query safely — table name is whitelisted so direct interpolation is OK
        $sql = "SELECT * FROM `{$studentTable}` WHERE email = ? LIMIT 1";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res && ($row = $res->fetch_assoc())) {
                $storedHash = $row['password'] ?? '';

                // Prefer password_verify (password_hash), fallback to md5 legacy
                $verified = false;
                if ($storedHash !== '' && (password_verify($pass, $storedHash))) {
                    $verified = true;
                } elseif ($storedHash !== '' && md5($pass) === $storedHash) {
                    // legacy md5 match (not recommended) — allow and optionally rehash
                    $verified = true;
                    // OPTIONAL: rehash to password_hash and store back
                    $newHash = password_hash($pass, PASSWORD_DEFAULT);
                    $upd = $conn->prepare("UPDATE `{$studentTable}` SET password = ? WHERE id = ?");
                    if ($upd) { $upd->bind_param("si", $newHash, $row['id']); $upd->execute(); $upd->close(); }
                }

                if ($verified) {
                    // Build session payload using columns your registration created.
                    // Adjust keys if your student table column names differ.
                    $_SESSION['student'] = [
                        'id'             => $row['id'],
                        'fullname'       => $row['fullname'] ?? $row['email'],
                        'email'          => $row['email'],
                        'schoolname'     => $school,
                        'schoolid'       => $row['schoolid'] ?? '',
                        'account_number' => $row['account_number'] ?? ''
                    ];
                    $_SESSION['school'] = $school;

                    // redirect to payment page
                    header("Location: payment.php");
                    exit;
                } else {
                    $msg = "Invalid credentials (wrong password).";
                }
            } else {
                $msg = "No account found for that email in {$school}.";
            }
            $stmt->close();
        } else {
            // prepare failed — show DB error for debugging
            $msg = "Database error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Student Login</title>
<link rel="stylesheet" href="css/style.css">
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
  <h2>Student Login</h2>

  <?php if($msg): ?>
    <div class="info" style="color:#a00; background:#fff1f1; border-color:#ffd6d6;"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <form method="POST" autocomplete="off">
    <label>School</label>
    <select name="school" required>
      <option value="">-- Select school --</option>
      <?php foreach($allowedSchools as $s): ?>
        <option value="<?= htmlspecialchars($s) ?>"
          <?= (isset($_POST['school']) && $_POST['school'] === $s) ? 'selected' : '' ?>>
          <?= htmlspecialchars($s) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Email</label>
    <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
    <div class="small">No account? <a href="register.php">Register</a></div>
  </form>
</div>
</body>
</html>
