<?php if(!$objUser->loggedIn){

    $_SESSION['msgRights'] = "You must login to view this page";

	$util->safe_redirect($util->conf['site_url'] . "login.php");

    //@header("Location:" . $util->conf['site_url'] . "login.php");

}?><header class="main-header">

    <!-- Logo -->

    <a href="index.php" class="logo">

      <!-- mini logo for sidebar mini 50x50 pixels -->

      <span class="logo-mini"><b><?php echo $util->conf['system_name'];?></b></span>

      <!-- logo for regular state and mobile devices -->

      <span class="logo-lg"><b><?php echo $util->conf['system_name'];?></b></span>

    </a>

    <!-- Header Navbar: style can be found in header.less -->

    <nav class="navbar navbar-static-top">

      <!-- Sidebar toggle button-->

      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">

        <span class="sr-only">Toggle navigation</span>

      </a>



      <div class="navbar-custom-menu">

        <ul class="nav navbar-nav">

        

          

          <!-- User Account: style can be found in dropdown.less -->

          <li class="dropdown user user-menu">

            <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown">

              <img src="<?php echo $objUser->getProfileImage();?>" class="user-image" alt="User Image">

              <span class="hidden-xs"> <?php echo $objUser->firstName;?>    <?php echo $objUser->lastName;?> </span>

            </a>

            <ul class="dropdown-menu">

              <!-- User image -->

              <li class="user-header">

                <img src="<?php echo $objUser->getProfileImage();?>" class="img-circle" alt="User Image">



                <p>

                  <?php echo $objUser->firstName;?>    <?php echo $objUser->lastName;?>

                  <small> <?php if($objUser->role==0){echo 'User';}elseif($objUser->role==1){ echo 'Admin';} ?> </small>

                </p>

              </li>

              <!-- Menu Body -->

              

              <!-- Menu Footer-->

              <li class="user-footer">

                <div class="pull-left">

                  <a href="profile.php" class="btn btn-default btn-flat">Profile</a>

                </div>

                <div class="pull-right">

                  <a href="../logout.php" class="btn btn-default btn-flat">Sign out</a>

                </div>

              </li>

            </ul>

          </li>

          <!-- Control Sidebar Toggle Button -->

          

        </ul>

      </div>

    </nav>

  </header>