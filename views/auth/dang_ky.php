<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng ký tài khoản</title>
  <style>
    body {
      background-color: #f5f7fa;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .register-container {
      background-color: #fff;
      width: 360px;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
    }

    h2 {
      color: #003087;
      margin-bottom: 25px;
    }

    input {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    input:focus {
      border-color: #0070ba;
      outline: none;
      box-shadow: 0 0 4px rgba(0,112,186,0.2);
    }

    button {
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

    button:hover {
      background-color: #005ea6;
    }

    .links {
      margin-top: 15px;
      font-size: 13px;
    }

    .links a {
      color: #0070ba;
      text-decoration: none;
    }

    .links a:hover {
      text-decoration: underline;
    }

    .alert {
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 6px;
    }

    .alert-success { background: #e6f4ea; color: #2f8a3b; }
    .alert-danger { background: #fcebea; color: #d93025; }
  </style>
</head>
<body>
  <div class="register-container">
    <h2>Đăng ký</h2>

    <?php if (isset($_GET['success'])): ?>
      <div class="alert alert-success">Tạo tài khoản thành công! Bạn có thể <a href="dang_nhap.php">đăng nhập ngay</a>.</div>
    <?php elseif (isset($_GET['error'])): ?>
      <div class="alert alert-danger">Có lỗi xảy ra. Vui lòng thử lại!</div>
    <?php endif; ?>

    <form method="post" action="/quan_ly_tien_do_du_an/app/controllers/AuthController.php?action=dang_ky">
      <input type="text" name="ten_dang_nhap" placeholder="Tên đăng nhập" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="ho_ten" placeholder="Họ và tên" required>
      <input type="password" name="mat_khau" placeholder="Mật khẩu" required>
      <button type="submit">Đăng ký</button>
    </form>

    <div class="links">
      <a href="/quan_ly_tien_do_du_an/views/auth/dang_nhap.php">Đăng nhập</a>
    </div>
  </div>
</body>
</html>
