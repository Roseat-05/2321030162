<?php
// Trang tạo tài khoản khách hàng mới.
require_once "db.php";

if (logged_in()) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["ho_ten"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["so_dien_thoai"] ?? "");
    $password = $_POST["mat_khau"] ?? "";

    if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Vui lòng nhập tên, email hợp lệ và mật khẩu ít nhất 6 ký tự.";
    } else {
        $name_sql = mysqli_real_escape_string($conn, $name);
        $email_sql = mysqli_real_escape_string($conn, $email);
        $phone_sql = mysqli_real_escape_string($conn, $phone);

        // Mã hóa mật khẩu trước khi lưu vào database.
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO nguoi_dung (ho_ten, email, mat_khau, so_dien_thoai)
                VALUES ('$name_sql', '$email_sql', '$password_hash', '$phone_sql')";

        if (mysqli_query($conn, $sql)) {
            $new_id = mysqli_insert_id($conn);

            // Đăng nhập luôn sau khi đăng ký thành công.
            $_SESSION["user"] = [
                "ma_nguoi_dung" => $new_id,
                "ho_ten" => $name,
                "email" => $email,
                "vai_tro" => 0
            ];

            header("Location: index.php");
            exit;
        } else {
            $error = "Email này đã được đăng ký hoặc thông tin không hợp lệ.";
        }
    }
}

$pageTitle = "Đăng ký";
require "header.php";
?>

<div class="form-wrap panel">
    <h1>Tạo tài khoản ShopPay</h1>
    <p class="muted">Đăng ký miễn phí để mua sắm thuận tiện hơn.</p>

    <?php if ($error != "") { ?><div class="alert"><?php echo h($error); ?></div><?php } ?>

    <form method="post">
        <div class="field"><label>Họ và tên</label><input name="ho_ten" required></div>
        <div class="field"><label>Email</label><input type="email" name="email" required></div>
        <div class="field"><label>Số điện thoại</label><input name="so_dien_thoai"></div>
        <div class="field"><label>Mật khẩu (ít nhất 6 ký tự)</label><input type="password" name="mat_khau" minlength="6" required></div>
        <button class="btn" style="width:100%">Đăng ký</button>
    </form>

    <p class="muted">Đã có tài khoản? <a style="color:var(--orange)" href="dangnhap.php">Đăng nhập</a></p>
</div>

<?php require "footer.php"; ?>