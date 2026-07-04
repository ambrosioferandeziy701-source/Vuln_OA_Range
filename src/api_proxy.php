<?php
session_start();
// 鉴权拦截
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

$response_content = "";
$target_url = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['url'])) {
    $target_url = $_POST['url'];

    // ==========================================
    // 💀 V1 漏洞点：没有任何 URL 过滤与阻断 (SSRF)
    // 允许任意协议 (file://, gopher://) 以及内网 IP (127.0.0.1)
    // ==========================================

    // 使用隐藏错误抑制符 @，防止页面直接崩溃
    $ctx = stream_context_create(array('http' => array('timeout' => 5))); // 设置5秒超时
    $result = @file_get_contents($target_url, false, $ctx);

    if ($result !== false) {
        $response_content = $result;
    } else {
        $response_content = "⚠️ 无法连接到远程 API 节点，或目标接口返回空数据。";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>数据订阅 - 绿源环保</title>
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
        .input-group input { flex: 1; padding: 12px; border: 2px solid #e1e8ed; border-radius: 8px; font-size: 15px; outline: none; }
        .input-group input:focus { border-color: #2ed573; }
        .btn-submit { background: #1e90ff; color: white; border: none; padding: 0 25px; border-radius: 8px; font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #3742fa; }

        .preview-box { background: #2f3542; color: #f1f2f6; padding: 20px; border-radius: 8px; font-family: monospace; font-size: 14px; line-height: 1.5; white-space: pre-wrap; word-break: break-all; margin-top: 20px; max-height: 300px; overflow-y: auto; }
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
        <a href="change_password.php">🔒 账户密码修改</a>
        <a href="api_proxy.php" class="active">🔌 外部数据订阅</a>
        <a href="logout.php" style="margin-top: 50px; color: #ff6b81;">🚪 安全退出</a>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="user-info">欢迎您，<b><?php echo htmlspecialchars($_SESSION['username']); ?></b></div>
    </div>

    <div class="content-area">
        <div class="tool-card">
            <h2>第三方环境物联网数据同步接口</h2>
            <p>请输入经过合规报备的第三方监测站数据 API 地址（格式如: http://api.service.com/v1/data）。</p>

            <form method="POST" action="">
                <div class="input-group">
                    <input type="text" name="url" placeholder="http://" required value="<?php echo htmlspecialchars($target_url); ?>">
                    <button type="submit" class="btn-submit">测试接口连通性</button>
                </div>
            </form>

            <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                <div style="font-weight: bold; color: #57606f; margin-top: 20px;">📡 接口响应流数据预览：</div>
                <div class="preview-box"><?php echo htmlspecialchars($response_content); ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
