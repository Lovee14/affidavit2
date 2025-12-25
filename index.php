<?php
session_start();
$correct_username = "admin";
$correct_password = "12345";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === $correct_username && $password === $correct_password) {
        $_SESSION['loggedin'] = true;
        header("Location: form.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{margin:0;padding:0;font-family:Poppins,sans-serif;background:#1a1a1a;height:100vh;display:flex;align-items:center;justify-content:center}
        .login-container{background:#222;padding:40px 30px;width:90%;max-width:380px;border-radius:12px;box-shadow:0 0 18px rgba(0,0,0,.5);color:#fff}
        h2{text-align:center;margin-bottom:25px;font-weight:500;font-size:24px}
        input{width:100%;padding:14px;margin:12px 0;border:1px solid #444;background:#111;border-radius:8px;color:#fff;font-size:15px;box-sizing:border-box;transition:.3s}
        input:focus{border-color:#888;outline:none}
        button{width:100%;padding:14px;margin-top:10px;background:#444;color:white;border:none;border-radius:8px;font-size:16px;cursor:pointer}
        button:hover{background:#555}
        .error{background:#3b0000;color:#ff8d8d;padding:10px;border-radius:6px;margin-bottom:10px;text-align:center;font-size:14px}
    </style>
</head>
<body>
<div class="login-container">
    <h2>LOGIN</h2>
    <?php if (!empty($error)) { echo "<div class='error'>$error</div>"; } ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
