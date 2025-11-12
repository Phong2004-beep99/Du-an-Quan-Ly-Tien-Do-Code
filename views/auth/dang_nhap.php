<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập hệ thống</title>
  <style>
    /* Reset cơ bản */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #f5f7fa;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background-color: #fff;
      width: 340px;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
    }

    .login-container h2 {
      font-size: 20px;
      color: #003087; /* xanh PayPal */
      margin-bottom: 25px;
    }

    .login-container input {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .login-container input:focus {
      border-color: #0070ba;
      outline: none;
      box-shadow: 0 0 4px rgba(0,112,186,0.2);
    }

    .btn-login {
      width: 100%;
      background-color: #0070ba;
      border: none;
      padding: 10px 12px;
      border-radius: 6px;
      color: #fff;
      font-size: 15px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn-login:hover {
      background-color: #005ea6;
    }

    .links {
      margin-top: 20px;
      font-size: 13px;
    }

    .links a {
      color: #0070ba;
      text-decoration: none;
    }

    .links a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Đăng nhập</h2>
    <?php if (isset($_GET['error'])): ?>
  <?php
  $error = $_GET['error'];
  $msg = '';
  if ($error === 'wrong_pass') $msg = 'Sai mật khẩu, vui lòng thử lại!';
  elseif ($error === 'not_found') $msg = 'Không tìm thấy tài khoản!';
  elseif ($error === 'empty') $msg = 'Vui lòng nhập đầy đủ thông tin!';
  else $msg = 'Đăng nhập không thành công!';
  ?>
  <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

    <form method="post" action="#">
      <input type="text" name="ten_dang_nhap" placeholder="Email hoặc tên đăng nhập" required>
      <input type="password" name="mat_khau" placeholder="Mật khẩu" required>
      <button type="submit" class="btn-login">Đăng nhập</button>
    </form>
    <div class="links">
      <a href="#">Quên mật khẩu?</a><br>
      <a href="#">Tạo tài khoản mới</a>
    </div>
  </div>
</body>
</html>
