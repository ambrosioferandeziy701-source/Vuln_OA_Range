<?php

session_start();
// 鉴权拦截
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

$error_msg = "";

// ==========================================
// 💀 V1 漏洞点：没有任何路径穿越过滤 (任意文件下载)
// ==========================================
if (isset($_GET['file'])) {
    $filename = $_GET['file'];

    // 程序员的“天真”逻辑：直接把前缀 'reports/' 和用户输入拼起来
    $filepath = "reports/" . $filename;

    // 如果文件存在，就执行下载逻辑
    if (file_exists($filepath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        // 这里也会把路径里的斜杠带到下载文件名里，暴露了漏洞本质
        header('Content-Disposition: attachment; filename="'.basename($filepath).'"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    } else {
        $error_msg = "❌ 请求的报告文件不存在，请联系管理员！";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>报告下载 - 绿源环保</title>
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

        .report-list { display: flex; flex-direction: column; gap: 15px; }
        .report-item { display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #f1fcf5; border: 1px solid #2ed573; border-radius: 8px; }
        .report-info { display: flex; align-items: center; gap: 15px; }
        .report-icon { font-size: 24px; }
        .report-name { font-weight: bold; color: #2f3542; font-size: 16px; }
        .report-date { color: #747d8c; font-size: 13px; margin-top: 5px; }
        .btn-download { background: #2ed573; color: white; border: none; padding: 8px 20px; border-radius: 5px; font-weight: bold; cursor: pointer; transition: 0.3s; text-decoration: none; font-size: 14px; }
        .btn-download:hover { background: #27ae60; }
        .error-msg { background: #ff7675; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; }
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
            <a href="change_password.php" <?php if(basename($_SERVER['PHP_SELF'])=='change_password.php') echo 'class="active"'; ?>>🔒 账户密码修改</a>
            <a href="api_proxy.php" <?php if(basename($_SERVER['PHP_SELF'])=='api_proxy.php') echo 'class="active"'; ?>>🔌 外部数据订阅</a>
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
                <h2>环境检测报告归档 (公开)</h2>
                <p>各网点负责人请自行下载核对往期检测数据。涉密文件请走内部审批流程。</p>

                <?php if ($error_msg): ?>
                    <div class="error-msg"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <div class="report-list">
                    <div class="report-item">
                        <div class="report-info">
                            <div class="report-icon">📄</div>
                            <div>
                                <div class="report-name">2026年第一季度水质检测达标报告</div>
                                <div class="report-date">发布时间：2026-04-15</div>
                            </div>
                        </div>
                        <a href="download.php?file=2026_Q1_water_report.txt" class="btn-download">下载附件</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>