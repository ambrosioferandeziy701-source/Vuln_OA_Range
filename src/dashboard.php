<?php
session_start();
// 鉴权拦截
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

// 引入数据库配置，用于留言板读取和写入
require_once 'config.php';

// 处理留言提交逻辑
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_msg'])) {
    // 使用转义函数防止带有引号的 XSS 代码把 SQL 语句弄坏
    $msg = $conn->real_escape_string($_POST['msg']);
    $user = $_SESSION['username'];

    // 写入数据库
    $conn->query("INSERT INTO messages (username, content) VALUES ('$user', '$msg')");

    // 刷新页面防止表单重复提交
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>工作台 - 绿源环保</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f4f8; display: flex; height: 100vh; overflow: hidden; }

        /* 侧边栏样式 */
        .sidebar { width: 260px; background: #1e272e; color: #d2dae2; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid #485460; }
        .sidebar-header h3 { color: #0be881; font-size: 20px; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .sidebar-menu { margin-top: 20px; flex: 1; }
        .sidebar-menu a { display: flex; align-items: center; gap: 12px; color: #a4b0be; padding: 16px 25px; text-decoration: none; font-size: 15px; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #2f3640; color: #0be881; border-left: 4px solid #0be881; }

        /* 右侧主内容区 */
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .topbar { background: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.02); z-index: 10; }
        .user-info { font-size: 16px; color: #2c3e50; }
        .role-badge { background: #ff4757; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; margin-left: 8px; box-shadow: 0 2px 5px rgba(255, 71, 87, 0.3); }

        /* 内部滚动区 */
        .content-area { padding: 40px; overflow-y: auto; flex: 1; }
        .page-title { margin-bottom: 30px; color: #2f3542; font-size: 24px; }

        /* 数据卡片与公告排版 */
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border-top: 4px solid #2ed573; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h4 { color: #747d8c; font-size: 14px; text-transform: uppercase; margin-bottom: 10px; }
        .stat-card .number { font-size: 32px; font-weight: bold; color: #2f3542; }

        .notice-panel { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 30px;}
        .notice-panel h3 { margin-bottom: 20px; color: #2f3542; border-bottom: 2px solid #f1f2f6; padding-bottom: 10px; }
        .notice-item { margin-bottom: 15px; line-height: 1.6; color: #57606f; display: flex; align-items: flex-start; gap: 10px; }
        .notice-item::before { content: "📢"; font-size: 14px; margin-top: 2px; }

        /* ======== 新增：留言板美化 CSS ======== */
        .message-board { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .message-board h3 { margin-bottom: 20px; color: #2f3542; border-bottom: 2px solid #f1f2f6; padding-bottom: 10px; display: flex; align-items: center; gap: 10px;}
        .msg-form { display: flex; flex-direction: column; gap: 15px; margin-bottom: 25px; }
        .msg-input { width: 100%; height: 80px; padding: 15px; border: 2px solid #e1e8ed; border-radius: 8px; font-family: inherit; font-size: 14px; resize: vertical; transition: border-color 0.3s; }
        .msg-input:focus { border-color: #2ed573; outline: none; }
        .btn-submit { align-self: flex-end; background: #2ed573; color: white; border: none; padding: 10px 25px; border-radius: 6px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #27ae60; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(46, 213, 115, 0.2); }

        .msg-list { display: flex; flex-direction: column; gap: 15px; }
        .msg-item { background: #f8f9fa; border-radius: 8px; padding: 15px 20px; border-left: 4px solid #1e90ff; }
        .msg-item.admin-msg { border-left-color: #ff4757; }
        .msg-header { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 12px; color: #747d8c; }
        .msg-author { font-weight: bold; color: #2f3542; font-size: 14px; }
        .msg-content { color: #57606f; line-height: 1.5; word-break: break-all; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-header">
        <h3><span>♻️</span> 绿源环境</h3>
    </div>
    <div class="sidebar-menu">
        <a href="dashboard.php" <?php if(basename($_SERVER['PHP_SELF'])=='dashboard.php') echo 'class="active"'; ?>>📊 仪表盘总览</a>
        <a href="upload.php" <?php if(basename($_SERVER['PHP_SELF'])=='upload.php') echo 'class="active"'; ?>>📁 资质备案上传</a>
        <a href="diagnostic.php" <?php if(basename($_SERVER['PHP_SELF'])=='diagnostic.php') echo 'class="active"'; ?>>🛜 网络连通性诊断</a>
        <a href="download.php" <?php if(basename($_SERVER['PHP_SELF'])=='download.php') echo 'class="active"'; ?>>📥 历史报告下载</a>
        <a href="profile.php" <?php if(basename($_SERVER['PHP_SELF'])=='profile.php') echo 'class="active"'; ?>>👤 薪资与档案</a>
        <a href="change_password.php" <?php if(basename($_SERVER['PHP_SELF'])=='change_password.php') echo 'class="active"'; ?>>🔒 账户密码修改</a>
        <a href="api_proxy.php" <?php if(basename($_SERVER['PHP_SELF'])=='api_proxy.php') echo 'class="active"'; ?>>🔌 外部数据订阅</a>
        <a href="logout.php" style="margin-top: 50px; color: #ff6b81;">🚪 安全退出</a>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="user-info">
            欢迎您，<b><?php echo htmlspecialchars($_SESSION['username']); ?></b>
            <span class="role-badge"><?php echo htmlspecialchars($_SESSION['role']); ?></span>
        </div>
        <div style="color: #747d8c;">当前系统时间：<?php echo date('Y-m-d'); ?></div>
    </div>

    <div class="content-area">
        <h2 class="page-title">系统概览</h2>

        <div class="dashboard-grid">
            <div class="stat-card">
                <h4>本月累计处理量 (吨)</h4>
                <div class="number">12,450</div>
            </div>
            <div class="stat-card" style="border-top-color: #1e90ff;">
                <h4>待审核资质文件</h4>
                <div class="number" style="color: #1e90ff;">8 份</div>
            </div>
            <div class="stat-card" style="border-top-color: #ffa502;">
                <h4>系统安全评级</h4>
                <div class="number" style="color: #ffa502;">良好</div>
            </div>
        </div>

        <div class="notice-panel">
            <h3>内部通告</h3>
            <div class="notice-item">合规部：请各网点负责人本周内务必通过左侧“资质备案上传”入口，提交最新的扫描件。</div>
            <div class="notice-item">IT安全部：近期护网行动即将开始，系统日志已全面开启监控。</div>
        </div>

        <div class="message-board">
            <h3><span>💬</span> 内部交流与建议反馈</h3>

            <form class="msg-form" method="POST" action="">
                <textarea name="msg" class="msg-input" placeholder="有什么想对系统管理员说的？" required></textarea>
                <button type="submit" name="submit_msg" class="btn-submit">发布留言</button>
            </form>

            <div class="msg-list">
                <?php
                // 【漏洞点：存储型 XSS】
                // 从数据库读取留言后，没有任何过滤和转义 (如 htmlspecialchars)，直接渲染输出
                $result = $conn->query("SELECT * FROM messages ORDER BY id DESC");

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // 动态判断是否为管理员留言，改变左侧边框颜色
                        $adminClass = ($row['username'] == 'admin') ? 'admin-msg' : '';

                        echo '<div class="msg-item ' . $adminClass . '">';
                        echo '  <div class="msg-header">';
                        echo '      <span class="msg-author">👤 ' . htmlspecialchars($row['username']) . '</span>';
                        echo '  </div>';
                        // 致命漏洞：直接把用户输入的内容拼接到了 HTML 中！
                        echo '  <div class="msg-content">' . $row['content'] . '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p style="color: #a4b0be; text-align: center; padding: 20px;">暂无留言，快来抢沙发吧！</p>';
                }
                ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>