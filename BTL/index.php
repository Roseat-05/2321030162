<?php
session_start();

if (!isset($_SESSION['dangNhapThanhCong']) || $_SESSION['dangNhapThanhCong'] !== 'sucses') {
    header('Location: dangnhap.php');
    exit;
}

if (isset($_GET['trang']) && $_GET['trang'] === 'dangxuat') {
    session_unset();
    session_destroy();
    header('Location: dangnhap.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <style>
        body{
            margin: 0px;
        }
        ul{
            margin: 0px;
        }
        nav{
            background-color: pink;
        }
        ul{
            display: flex;
            gap: 20px;
        }
        li{
            list-style: none;
            padding: 10px;
            a{
                text-decoration: none;
                color: black;
                font-weight: bold;
            }
            a:hover{
                background-color: grey;
            }
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php?trang=taikhoan">Tài khoản</a></li>
           <li><a href="index.php?trang=dangxuat">Đăng xuất</a></li>
        </ul>
    </nav>
    <?php
        if(isset($_GET['trang'])){
            switch($_GET['trang']){
                case "taikhoan":
                    include("connect.php");
                    include("taikhoan.php");
                    break;
            }
        }
    ?>
</body>
</html>