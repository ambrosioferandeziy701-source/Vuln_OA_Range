# 基础镜像：使用稳定且泛用性广的 PHP 7.4 + Apache
FROM php:7.4-apache

# 安装 PHP 的 MySQL 扩展，用于后续业务代码连接数据库
RUN docker-php-ext-install mysqli pdo pdo_mysql

# 【关键配置】：解除官方镜像默认的日志终端映射，让日志写入到真实的物理文件中
# 这样我们才能把 access.log 映射出来，给防守方学生做溯源分析
RUN rm /var/log/apache2/access.log && \
    rm /var/log/apache2/error.log && \
    touch /var/log/apache2/access.log && \
    touch /var/log/apache2/error.log && \
    chown www-data:www-data /var/log/apache2/*.log && \
    chmod 644 /var/log/apache2/*.log

# 开启 Apache 的伪静态/重写模块（很多实战靶场需要）
RUN a2enmod rewrite


# 【新增：将 Flag 藏入系统的 /etc 目录下，并设置只读权限】
# 这样学生就算传了木马，也得在虚拟终端里用 cat /etc/secret_flag.txt 才能看到
RUN echo "flag{hufu_web_upload_success_2026}" > /etc/secret_flag.txt && \chmod 444 /etc/secret_flag.txt




