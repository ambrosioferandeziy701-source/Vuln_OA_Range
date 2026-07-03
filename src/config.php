<?php

// 安全地开启 Session：如果还没有开启，才执行开启操作
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 数据库配置
// 【开发阶段】：如果用本地小皮面板测试，请将 host 临时改为 '127.0.0.1'，并输入本地数据库密码
// 【实战阶段】：打包到 Docker 上线时，host 必须是 'db' (对应 docker-compose.yml 中的服务名)
$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = '#iamroot888#'; // 对应 docker-compose 里设置的密码
$db_name = 'vuln_oa';

// 建立连接
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// 检查连接
if ($conn->connect_error) {
    die("数据库连接失败，请检查配置: " . $conn->connect_error);
}

// 设置字符集
$conn->set_charset("utf8mb4");
