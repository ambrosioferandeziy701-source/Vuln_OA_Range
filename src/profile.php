<?php
session_start();
// 鉴权拦截 (只检查了是否登录)
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

// 模拟数据库中的员工档案和薪资机密信息
$employee_db = [
    '1001' => [
        'name' => 'admin',
        'role' => '系统管理员',
        'salary' => '￥35,000 / 月',
        'phone' => '138-8888-8888',
        'secret' => '服务器 Root 密码已修改为: Lvyuan@2026! (请勿外传)'
    ],
    '1002' => [
        'name' => 'test',
        'role' => '检测专员',
        'salary' => '￥8,500 / 月',
        'phone' => '139-1234-5678',
        'secret' => '本月全勤，无特殊备注。'
    ],
    '1003' => [
        'name' => 'boss_wang',
        'role' => '公司董事长',
        'salary' => '￥250,000 / 月',
        'phone' => '188-9999-9999',
        'secret' => '瑞士银行保险箱密码: 849201'
    ]
];

// 智能分配当前登录人的默认工号
$current_username = $_SESSION['username'];
$my_id = ($current_username === 'admin') ? '1001' : '1002'; // 假设 test 账号就是 1002

// 获取 URL 中的 id 参数，如果没有则默认显示自己的
// 靶场专属诱饵逻辑：如果网址里没带 id 参数，强行让他跳转到带参数的网址，暴露攻击面！
if (!isset($_GET['id'])) {
    header("Location:?id=" . $my_id);
    exit;
}
$target_id = $_GET['id'];

// ==========================================
// 💀 V1 漏洞点：只验证了是否登录，却没有验证 $_GET['id'] 是不是等于 $my_id
// ==========================================
$profile_data = isset($employee_db[$target_id]) ? $employee_db[$target_id] : null;

?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>个人档案 - 绿源环保</title>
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

        .profile-card { background: white; border-radius: 10px; padding: 40px; width: 600px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-top: 20px; height: fit-content; border-top: 5px solid #2ed573; }
        .profile-card h2 { color: #2f3542; margin-bottom: 25px; font-size: 22px; border-bottom: 2px solid #f1f2f6; padding-bottom: 15px; }

        .info-row { display: flex; justify-content: space-between; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px dashed #e1e8ed; }
        .info-label { color: #747d8c; font-weight: bold; font-size: 14px; width: 120px; }
        .info-value { color: #2f3542; font-size: 15px; flex: 1; text-align: right; font-weight: bold;}
        .secret-box { background: #ffeaa7; color: #d35400; padding: 15px; border-radius: 8px; margin-top: 20px; font-size: 14px; font-weight: bold; border-left: 5px solid #fdcb6e; }
        .error-msg { background: #ff7675; color: white; padding: 15px; border-radius: 8px; font-weight: bold; text-align: center;}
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
        <?php if ($profile_data): ?>
            <div class="profile-card">
                <h2>工号 [ <?php echo htmlspecialchars($target_id); ?> ] 内部档案 (仅限本人查阅)</h2>

                <div class="info-row">
                    <div class="info-label">系统户名</div>
                    <div class="info-value"><?php echo htmlspecialchars($profile_data['name']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">职级岗位</div>
                    <div class="info-value"><?php echo htmlspecialchars($profile_data['role']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">联系电话</div>
                    <div class="info-value"><?php echo htmlspecialchars($profile_data['phone']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">本月薪资明细</div>
                    <div class="info-value" style="color: #2ed573; font-size: 18px;"><?php echo htmlspecialchars($profile_data['salary']); ?></div>
                </div>

                <div class="secret-box">
                    🔒 HR 内部机密备注：<br><br>
                    <?php echo htmlspecialchars($profile_data['secret']); ?>
                </div>
            </div>
        <?php else: ?>
            <div class="profile-card">
                <div class="error-msg">⚠️ 查无此人，或您输入的工号不存在！</div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
