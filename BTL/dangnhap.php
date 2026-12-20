<?php
session_start();
include('connect.php');

$error = '';

if (isset($_POST['username'], $_POST['password'])) {
    $tenDangNhap = trim($_POST['username']);
    $matKhau = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        'SELECT id FROM nguoi_dung WHERE ten_dang_nhap = ? AND mat_khau = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'ss', $tenDangNhap, $matKhau);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        $_SESSION['dangNhapThanhCong'] = 'sucses';
        mysqli_stmt_close($stmt);
        header('Location: index.php');
        exit;
    }

    mysqli_stmt_close($stmt);
    $error = 'Tên đăng nhập hoặc mật khẩu không chính xác';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <style>
* { box-sizing: border-box; }
body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    font-family: Arial, sans-serif;
    background: #fff8f2;
    color: #333;
}
.login-box {
    width: 100%;
    max-width: 360px;
    padding: 35px 30px;
    background: #fff;
    border: 1px solid #f3e5da;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
}
h2 {
    margin: 0 0 8px;
    text-align: center;
    color: #f47721;
    font-size: 26px;
}
.subtitle {
    margin: 0 0 25px;
    text-align: center;
    color: #888;
    font-size: 13px;
}
label {
    display: block;
    margin: 15px 0 7px;
    font-size: 13px;
    font-weight: bold;
}
input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
}
input:focus { border-color: #f47721; }
button {
    width: 100%;
    margin-top: 23px;
    padding: 13px;
    border: none;
    border-radius: 7px;
    background: #f47721;
    color: white;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
}
button:hover { background: #e76512; }
.message {
    margin: 12px 0;
    text-align: center;
    font-size: 13px;
    color: #d44832;
}
.success { color: #278344; }
.footer {
    margin-top: 22px;
    text-align: center;
    color: #999;
    font-size: 12px;
}
</style>
</head>
<body>
   <div class="login-box">
    <h2>SHOP ONLINE</h2>
    <p class="subtitle">Đăng nhập vào tài khoản của bạn</p>

    <?php if (!empty($error)): ?>
        <div class="message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="username">Tên đăng nhập</label>
        <input type="text" id="username" name="username"
               placeholder="Nhập tên đăng nhập" required>

        <label for="password">Mật khẩu</label>
        <input type="password" id="password" name="password"
               placeholder="Nhập mật khẩu" required>

        <button type="submit">ĐĂNG NHẬP</button>
    </form>

    <div class="footer">© 2026 SHOP ONLINE</div>
</body>
</html>