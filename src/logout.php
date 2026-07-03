<?php

session_start();
session_destroy(); // 销毁所有登录凭证
header("Location: index.php"); // 踢回登录页
exit;
