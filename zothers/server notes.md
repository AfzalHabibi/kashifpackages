require php 8.3 and maria db

sudo apt-get install nginx -y
# Enable UFW
```
sudo ufw allow 'Nginx Full' &&  sudo ufw allow 'OpenSSH' && sudo ufw enable && sudo ufw status
```

/etc/nginx/nginx.cong
add value in http block
	types_hash_max_size 20048;
	client_max_body_size 800M;
	keepalive_timeout 900;
	send_timeout 900;
	proxy_connect_timeout   900;
	proxy_send_timeout      900;

	client_body_buffer_size     800M;
	client_header_buffer_size   800M;
	large_client_header_buffers 32 800M;
	proxy_read_timeout      900;

/etc/nginx/uwsgi_params 
add add end
uwsgi_read_timeout 900s;

nginx -t
nginx -s reload

# Install php
sudo add-apt-repository ppa:ondrej/php
sudo apt update

sudo apt install unzip
sudo apt install -y php8.3-fpm php8.3-cli php8.3-mysql php8.3-curl php8.3-xml php8.3-mbstring php8.3-zip php8.3-bcmath php8.3-zip php8.3-gd php8.3-bz2 php8.3-intl

`service php8.3-fpm restart`

the application is heavy for simple operations, and will return the 500 error on normal operations
the php/nginx settings on server need to increase



sudo nano /etc/php/8.3/fpm/php.ini
max_execution_time = 900
max_input_time = 900
memory_limit = 12000M
post_max_size = 800M
upload_max_filesize = 200M
default_socket_timeout = 600

sudo nano /etc/php/8.3/fpm/pool.d/www.conf
pm = dynamic
pm.max_children = 20
pm.start_servers = 5
pm.min_spare_servers = 2
pm.max_spare_servers = 7

then restart php8.3-fpm
sudo systemctl restart php8.3-fpm

further improvements will be required to increase speed



# Install composer
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php -r "if (hash_file('sha384', 'composer-setup.php') === 'dac665fdc30fdd8ec78b38b9800061b4150413ff2e3b6f88543c636f7cd84f6db9189d43a81e5503cda447da73c7e5b6') { echo 'Installer verified'; } else { echo 'Installer corrupt'; unlink('composer-setup.php'); } echo PHP_EOL;"
php composer-setup.php
php -r "unlink('composer-setup.php');"

sudo mv composer.phar /usr/local/bin/composer


# Install Mariadb
```
sudo apt install mariadb-server mariadb-client -y
sudo systemctl start mariadb
sudo systemctl enable mariadb
sudo mysql_secure_installation

```
ALTER USER 'root'@'localhost' IDENTIFIED BY 'brk@1234';
FLUSH PRIVILEGES;

create a database
```
mysql -u root -p
create database kashifpackages
```
upload db to var/www
mysql -u root -p kashifpackages <./kashifpackages.sql


# upload kashifpackages ngixn conf to etc/nginx/sites-available

sudo ln -s /etc/nginx/sites-available/kashifpackages /etc/nginx/sites-enabled/
sudo nginx -t
sudo nginx -s reload


upload project zip to /var/www
create kashifpackages dir in  /var/www
unzip kashifpackages.zip -d ./kashifpackages

sudo chmod -R 777 /var/www/kashifpackages

sudo chown -R www-data:www-data /var/www/kashifpackages/
sudo find /var/www/kashifpackages/ -type d -exec chmod 775 {} \;
sudo find /var/www/kashifpackages/ -type f -exec chmod 664 {} \;

composer install in admin folder


requires ghost script
sudo apt install ghostscript -y
gs --version
sudo apt install gsfonts -y


# DNS record
add dns record on server

# Install Certbot
```
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d kashifpackages.corelogix.dev
sudo certbot renew --dry-run
sudo certbot delete --cert-name kashifpackages.corelogix.dev // to delete the certificate
```

atlast
sudo systemctl restart nginx
sudo systemctl restart php8.3-fpm


vendor/bin/phinx migrate
vendor/bin/phinx seed:run

