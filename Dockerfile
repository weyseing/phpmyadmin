FROM phpmyadmin/phpmyadmin:latest

# db config
COPY config.user.inc.php /etc/phpmyadmin/config.user.inc.php
