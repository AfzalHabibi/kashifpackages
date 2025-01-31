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