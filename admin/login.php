<?php
include '../db.php';
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$username = $_POST['username'];
$password = $_POST['password'];
// ใช้ prepared statement เพื่อป้องกัน SQL Injection
$stmt = mysqli_prepare($db, "SELECT id, password FROM admin WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (mysqli_num_rows($result) == 1) {
$user = mysqli_fetch_assoc($result);
// ตรวจสอบรหัสผ่านที่ hash ไว้
if (password_verify($password, $user['password'])) {
// รหัสผ่านถูกต้อง
$_SESSION['admin_id'] = $user['id'];
$_SESSION['admin_username'] = $username;
header("location: index.php");
exit;
} else {
$error = "Invalid username or password.";
}
} else {
$error = "Invalid username or password.";
}
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="login-form">
<h2>Admin Login</h2>
<?php if ($error) { ?>
<p class="error"><?php echo $error; ?></p>
<?php
}
?>
<form action="login.php" method="post">
<div class="form-group">
<label>Username</label>
<input type="text" name="username" required>
</div>
<div class="form-group">
<label>Password</label>
<input type="password" name="password" required>
</div>
<div class="form-group">
<button type="submit" class="btn btn-primary">Login</button>
</div>
</form>
</div>
</body>
</html>