# project Structure
/project-root
│
├── /app
│   ├── /controllers
│   │   ├── HomeController.php
│   │   ├── UserController.php
│   │   └── ...
│   ├── /models
│   │   ├── UserModel.php
│   │   └── ...
│   ├── /views
│   │   ├── /home
│   │   │   ├── index.php
│   │   │   └── ...
│   │   ├── /user
│   │   │   ├── profile.php
│   │   │   └── ...
│   │   └── ...
│   └── /core
│       ├── App.php
│       ├── Database.php
│       ├── Model.php
│       ├── Controller.php
│       └── ...
│
├── /public
│   ├── /assets
│   │   ├── /css
│   │   ├── /js
│   │   └── /images  
│
├── /config
│   ├── config.php
├── /routes
│   ├── web.php
└──.htaccess
│
└──.index.php

*For running the Project ensure composer must installed otherwise download and install composer globally
(1)Than run this command
composer install
(2)and 
php vendor/bin/phinx migrate
(3) and than 
php vendor/bin/phinx seed:run
