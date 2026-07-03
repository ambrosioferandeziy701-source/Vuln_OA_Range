<?php
require_once 'config.php';
$error_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error_msg = "用户名或密码错误，请重试！";
    }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>绿源环境资产管理系统 - 登录</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* 动态绿色渐变背景 */
            background: linear-gradient(-45deg, #a8e063, #56ab2f, #2ecc71, #27ae60);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            display: flex; justify-content: center; align-items: center; height: 100vh;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .login-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 50px 40px;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%; max-width: 400px;
            transform: translateY(20px);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes slideUp {
            to { transform: translateY(0); opacity: 1; }
            from { transform: translateY(20px); opacity: 0; }
        }
        .logo-area { text-align: center; margin-bottom: 30px; }
        .logo-area span { font-size: 40px; display: block; margin-bottom: 10px; }
        h2 { text-align: center; color: #2c3e50; font-size: 24px; font-weight: 600; }
        .form-group { margin-bottom: 25px; position: relative; }
        .form-group label { display: block; margin-bottom: 8px; color: #7f8c8d; font-size: 14px; font-weight: 500;}
        .form-group input {
            width: 100%; padding: 12px 15px; border: 2px solid #e0e6ed;
            border-radius: 6px; font-size: 15px; color: #2c3e50; transition: all 0.3s ease;
        }
        .form-group input:focus { border-color: #2ecc71; outline: none; box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.2); }
        .btn {
            width: 100%; padding: 14px; background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            color: white; border: none; border-radius: 6px; font-weight: bold; font-size: 16px;
            cursor: pointer; transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 15px rgba(46, 204, 113, 0.3); }
        .error { background: #fee2e2; color: #e63946; padding: 12px; border-radius: 6px; text-align: center; margin-bottom: 20px; font-size: 14px; border-left: 4px solid #e63946; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="logo-area">
        <span>♻️</span>
        <h2>绿源环境综合OA系统</h2>
    </div>

    <?php if($error_msg): ?>
        <div class="error"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="username">系统账号</label>
            <input type="text" id="username" name="username" placeholder="请输入员工工号" required autocomplete="off">
        </div>
        <div class="form-group">
            <label for="password">安全密码</label>
            <input type="password" id="password" name="password" placeholder="请输入密码" required>
        </div>
        <button type="submit" class="btn">授权登录</button>
    </form>
</div>
</body>
</html>