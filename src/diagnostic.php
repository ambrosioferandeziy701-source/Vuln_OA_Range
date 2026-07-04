<?php
session_start();
// 鉴权拦截
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

$output = "";
$cmd_executed = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ip'])) {
    $target = $_POST['ip'];

    // 识别操作系统，决定使用哪个 ping 参数 (Windows 是 -n, Linux 是 -c)
    $is_windows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
    $ping_cmd = $is_windows ? "ping -n 3 " : "ping -c 3 ";

    // ==========================================
    // 💀 V1 漏洞点：没有任何 WAF 过滤，直接拼接到系统命令中
    // ==========================================
    $cmd_executed = $ping_cmd . $target;

    // 使用 shell_exec 执行系统命令，并捕获输出结果
    $result = @shell_exec($cmd_executed);

    if ($is_windows && $result) {
        // 智能兼容性处理：按顺序尝试可用的转码方案，防止报错崩溃
        if (function_exists('mb_convert_encoding')) {
            $output = mb_convert_encoding($result, 'UTF-8', 'GBK');
        } elseif (function_exists('iconv')) {
            $output = iconv('GBK', 'UTF-8//IGNORE', $result);
        } else {
            $output = $result; // 如果什么扩展都没开，就直接原样输出（可能带点乱码，但不影响黑客查数据）
        }
    } else {
        $output = $result;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>网络连通性诊断 - 绿源环保</title>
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

        .tool-card { background: white; border-radius: 10px; padding: 40px; width: 800px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-top: 20px; height: fit-content; }
        .tool-card h2 { color: #2f3542; margin-bottom: 10px; font-size: 22px; }
        .tool-card p { color: #747d8c; margin-bottom: 30px; font-size: 14px; }

        .input-group { display: flex; gap: 15px; margin-bottom: 25px; }
        .input-group input { flex: 1; padding: 15px; border: 2px solid #e1e8ed; border-radius: 8px; font-size: 15px; outline: none; transition: 0.3s; }
        .input-group input:focus { border-color: #2ed573; }
        .btn-submit { background: #2ed573; color: white; border: none; padding: 0 30px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #27ae60; }

        .terminal { background: #1e272e; color: #0be881; padding: 20px; border-radius: 8px; font-family: 'Consolas', 'Courier New', Courier, monospace; font-size: 14px; line-height: 1.5; overflow-x: auto; min-height: 200px; white-space: pre-wrap; margin-top: 20px; box-shadow: inset 0 0 10px rgba(0,0,0,0.5); }
        .cmd-line { color: #a4b0be; margin-bottom: 10px; border-bottom: 1px dashed #485460; padding-bottom: 10px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header"><h3><span>♻️</span> 绿源环境</h3></div>
        <div class="sidebar-menu">
            <a href="dashboard.php" <?php if(basename($_SERVER['PHP_SELF'])=='dashboard.php') echo 'class="active"'; ?>>📊 仪表盘总览</a>
            <a href="upload.php" <?php if(basename($_SERVER['PHP_SELF'])=='upload.php') echo 'class="active"'; ?>>📁 资质备案上传</a>
            <a href="diagnostic.php" <?php if(basename($_SERVER['PHP_SELF'])=='diagnostic.php') echo 'class="active"'; ?>>🛜 网络连通性诊断</a>
            <a href="download.php" <?php if(basename($_SERVER['PHP_SELF'])=='download.php') echo 'class="active"'; ?>>📥 历史报告下载</a>
            <a href="profile.php" <?php if(basename($_SERVER['PHP_SELF'])=='profile.php') echo 'class="active"'; ?>>👤 薪资与档案</a>
            <a href="logout.php" style="margin-top: 50px; color: #ff6b81;">🚪 安全退出</a>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="user-info">欢迎您，<b><?php echo htmlspecialchars($_SESSION['username']); ?></b></div>
            <div style="color: #747d8c;">当前系统时间：<?php echo date('Y-m-d'); ?></div>
        </div>

        <div class="content-area">
            <div class="tool-card">
                <h2>网点连通性诊断工具 (IT专用)</h2>
                <p>请输入各地分支机构服务器或监控设备的 IP 地址，系统将自动下发 ICMP 探测报文测试延迟。</p>

                <form method="POST" action="">
                    <div class="input-group">
                        <input type="text" name="ip" placeholder="例如: 127.0.0.1 或 www.baidu.com" required value="<?php echo isset($_POST['ip']) ? htmlspecialchars($_POST['ip']) : ''; ?>">
                        <button type="submit" class="btn-submit">执行 Ping 探测</button>
                    </div>
                </form>

                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                    <div class="terminal">
                        <div class="cmd-line">root@lvyuan-oa:~# <?php echo htmlspecialchars($cmd_executed); ?></div>
                        <?php echo htmlspecialchars($output ? $output : "命令执行无返回结果或执行超时。"); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>