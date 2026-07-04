<?php
session_start();
require_once 'config.php';

// 鉴权拦截
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

$msg = "";
$msg_color = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['new_password'])) {
    $new_pass = $_POST['new_password'];
    $current_user = $_SESSION['username'];

    // ==========================================
    // 💀 V1 漏洞点：缺乏 CSRF Token 校验
    // 只要有登录态的浏览器发送此 POST 请求，服务器就会无条件执行
    // ==========================================

    // 为了防止学生把 admin 密码改了导致后面不好测试，这里可以真实修改数据库
    $sql = "UPDATE users SET password = '$new_pass' WHERE username = '$current_user'";
    if ($conn->query($sql)) {
        $msg = "✅ 密码修改成功！新密码已同步至数据库。";
        $msg_color = "#27ae60";
    } else {
        $msg = "❌ 数据库更新失败。";
        $msg_color = "#d63031";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>安全设置 - 绿源环保</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f4f8; display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 260px; background: #1e272e; color: #d2dae2; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid #485460; }
        .sidebar-header h3 { color: #0be881; font-size: 20px; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .sidebar-menu { margin-top: 20px; flex: 1; }
        .sidebar-menu a { display: flex; align-items: center; gap: 12px; color: #a4b0be; padding: 16px 25px; text-decoration: none; font-size: 15px; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #2f3640; color: #0be881; border-left: 4px solid #0be881; }
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .topbar { background: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.02); z-index: 10; }
        .content-area { padding: 40px; display: flex; justify-content: center; flex: 1; overflow-y: auto;}

        .form-card { background: white; border-radius: 10px; padding: 40px; width: 500px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-top: 20px; height: fit-content; }
        .form-card h2 { color: #2f3542; margin-bottom: 25px; font-size: 22px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; color: #747d8c; font-weight: bold; font-size: 14px; }
        .input-group input { width: 100%; padding: 12px; border: 2px solid #e1e8ed; border-radius: 8px; font-size: 15px; outline: none; }
        .input-group input:focus { border-color: #2ed573; }
        .btn-submit { background: #ff4757; color: white; border: none; width: 100%; padding: 12px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #ff6b81; }
        .msg-box { margin-top: 20px; padding: 12px; border-radius: 6px; text-align: center; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-header"><h3><span>♻️</span> 绿源环境</h3></div>
    <div class="sidebar-menu">
        <a href="dashboard.php">📊 仪表盘总览</a>
        <a href="upload.php">📁 资质备案上传</a>
        <a href="diagnostic.php">🛜 网络连通性诊断</a>
        <a href="download.php">📥 历史报告下载</a>
        <a href="profile.php">👤 薪资与档案</a>
        <a href="change_password.php" class="active">🔒 账户密码修改</a>
        <a href="api_proxy.php">🔌 外部数据订阅</a>
        <a href="logout.php" style="margin-top: 50px; color: #ff6b81;">🚪 安全退出</a>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="user-info">欢迎您登录安全中心，<b><?php echo htmlspecialchars($_SESSION['username']); ?></b></div>
    </div>

    <div class="content-area">
        <div class="form-card">
            <h2>修改登录密码</h2>
            <form method="POST" action="">
                <div class="input-group">
                    <label>新登录密码</label>
                    <input type="password" name="new_password" placeholder="请输入新密码" required>
                </div>
                <button type="submit" class="btn-submit">确认修改密码</button>
            </form>

            <?php if ($msg): ?>
                <div class="msg-box" style="color: white; background: <?php echo $msg_color; ?>;">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
