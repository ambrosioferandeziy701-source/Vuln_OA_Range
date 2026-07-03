-- 设置字符集
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- 创建管理员用户表 (用于模拟登录后台的 SQL 注入和弱口令靶点)
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
                          `id` int(11) NOT NULL AUTO_INCREMENT,
                          `username` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                          `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                          `role` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT 'user',
                          PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- 插入预设数据 (弱口令管理员，供暴力破解或 SQL 注入成功后验证使用)
-- ----------------------------
INSERT INTO `users` VALUES (1, 'admin', 'admin123', 'administrator');
INSERT INTO `users` VALUES (2, 'test', '123456', 'user');

-- ----------------------------
-- 创建一个机密文件表 (可用于后续考察 SQL 注入脱库或越权访问)
-- ----------------------------
DROP TABLE IF EXISTS `secret_documents`;
CREATE TABLE `secret_documents`  (
                                     `doc_id` int(11) NOT NULL AUTO_INCREMENT,
                                     `title` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                                     `content` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                                     PRIMARY KEY (`doc_id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_general_ci;

INSERT INTO `secret_documents` VALUES (1, '2026年护网演练内部防御计划', '核心防御重点在于OA系统的文件上传接口监控...');
INSERT INTO `secret_documents` VALUES (2, 'FLAG信息', 'flag{welcome_to_hufu_security_training}');