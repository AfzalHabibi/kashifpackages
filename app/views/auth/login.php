
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kshifpackages | Login</title>
    
    <!-- Favicon -->
    
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/backende209.css?v=1.0.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/fontawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/line-awesome/dist/line-awesome/css/line-awesome.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/vendor/remixicon/fonts/remixicon.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/global-custom.css">
</head>
<body>
    <!-- Loader Start -->
    <div id="loading" className="loading-container flex justify-center items-center h-64">
          <div className="spinner border-t-4 border-blue-500 rounded-full w-12 h-12 animate-spin" id="loading-center"> </div>
    </div>
    <!-- Loader END -->
    
    <div class="wrapper">
        <section class="login-content">
            <div class="container mt-5">
                <div class="row align-items-center justify-content-center mt-5">
                    <div class="col-lg-8">
                        <div class="card auth-card">
                            <div class="card-body p-0">
                                <div class="d-flex align-items-center auth-content">
                                    <div class="col-lg-7 align-self-center">
                                        <div class="p-3">
                                            <h2 class="mb-2">Sign In</h2>
                                            <p>Login to stay connected.</p>

                                            <?php if (isset($_SESSION['error'])): ?>
                                                <div class="alert alert-danger">
                                                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                                                </div>
                                            <?php endif; ?>

                                            <form action="<?= BASE_URL?>/authenticate" method="POST">
                                                <div class="row">
                                                    <div class="col-lg-12 mb-2">
                                                        <div class="floating-label form-group">
                                                            <input class="floating-input form-control-sm form-control" name="user_name" type="text" placeholder=" " required>
                                                            <label>User Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="floating-label form-group">
                                                            <input class="floating-input form-control-sm form-control" name="password" type="password" placeholder=" " required>
                                                            <label>Password</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-primary btn-sm">Sign In</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 content-right">
                                        <img src="<?= BASE_URL ?>/public/assets/images/login/01.png" class="img-fluid image-right" alt="Login Illustration">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- JavaScript -->
    <script src="<?= BASE_URL ?>/public/assets/js/backend-bundle.min.js"></script>
    <script src="<?= BASE_URL ?>/public/assets/js/table-treeview.js"></script>
    <script src="<?= BASE_URL ?>/public/assets/js/customizer.js"></script>
    <script async src="<?= BASE_URL ?>/public/assets/js/chart-custom.js"></script>
    <script src="<?= BASE_URL ?>/public/assets/js/app.js"></script>
</body>
</html>
