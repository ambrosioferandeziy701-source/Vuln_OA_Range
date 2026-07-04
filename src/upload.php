<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

$msg = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    $upload_dir = 'uploads/';
    $file_name = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];
    $file_type = $_FILES['file']['type'];

    if ($file_type == 'image/jpeg' || $file_type == 'image/png') {
        $target_path = $upload_dir . basename($file_name);

        if (move_uploaded_file($file_tmp, $target_path)) {
            $msg = "✅ 资质文件存档成功！服务器入库路径: " . $target_path;
            $msg_type = "success";
        } else {
            $msg = "❌ 文件写入失败，请联系管理员检查目录权限。";
            $msg_type = "error";
        }
    } else {
        $msg = "⚠️ WAF安全拦截：系统仅接收 JPEG/PNG 图像文件！<br>当前识别到非法 MIME 类型: <b>" . htmlspecialchars($file_type) . "</b>";
        $msg_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>资质上传 - 绿源环保</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f4f8; display: flex; height: 100vh; overflow: hidden; }

        /* 侧边栏 (与 Dashboard 保持一致) */
        .sidebar { width: 260px; background: #1e272e; color: #d2dae2; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid #485460; }
        .sidebar-header h3 { color: #0be881; font-size: 20px; }
        .sidebar-menu { margin-top: 20px; flex: 1; }
        .sidebar-menu a { display: flex; align-items: center; gap: 12px; color: #a4b0be; padding: 16px 25px; text-decoration: none; font-size: 15px; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #2f3640; color: #0be881; border-left: 4px solid #0be881; }

        /* 右侧主区域 */
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .topbar { background: white; padding: 20px 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); z-index: 10; display: flex; justify-content: flex-end;}
        .content-area { padding: 40px; overflow-y: auto; flex: 1; display: flex; justify-content: center; align-items: flex-start; }

        /* 现代化上传面板 */
        .upload-container { background: white; width: 100%; max-width: 600px; padding: 40px; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.05); margin-top: 20px; }
        .upload-container h2 { color: #2f3542; margin-bottom: 10px; font-size: 22px; }
        .upload-container p.desc { color: #747d8c; margin-bottom: 30px; font-size: 14px; }

        /* 虚线上传框美化 */
        .file-drop-area { border: 2px dashed #7bed9f; background: #f1fdf5; border-radius: 8px; padding: 40px 20px; text-align: center; transition: all 0.3s; cursor: pointer; position: relative; margin-bottom: 25px; }
        .file-drop-area:hover { background: #e0f8e9; border-color: #2ed573; }
        .file-drop-area input[type="file"] { position: absolute; left: 0; top: 0; height: 100%; width: 100%; opacity: 0; cursor: pointer; }
        .file-drop-icon { font-size: 40px; margin-bottom: 15px; display: block; }
        .file-msg { font-size: 16px; color: #2ed573; font-weight: 500; }

        .btn-upload { background: #1e272e; color: white; border: none; width: 100%; padding: 15px; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 10px rgba(30,39,46,0.2); }
        .btn-upload:hover { background: #2f3640; transform: translateY(-2px); }

        /* 提示信息样式 */
        .alert { margin-top: 25px; padding: 15px 20px; border-radius: 6px; font-size: 14px; line-height: 1.5; word-break: break-all; }
        .alert-success { background: #e0f8e9; color: #218c53; border-left: 4px solid #2ed573; }
        .alert-error { background: #ffeaa7; color: #d35400; border-left: 4px solid #e17055; }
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
        <span style="color: #747d8c;">操作员: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </div>

    <div class="content-area">
        <div class="upload-container">
            <h2>合作方合规备案入口</h2>
            <p class="desc">依据环境保护相关条例，请上传清晰加盖公章的扫描件。</p>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="file-drop-area">
                    <span class="file-drop-icon">📄</span>
                    <span class="file-msg">点击此处或拖拽文件进行选择</span>
                    <input type="file" name="file" required id="fileInput">
                </div>
                <button type="submit" class="btn-upload">提交审核数据</button>
            </form>

            <?php if($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>