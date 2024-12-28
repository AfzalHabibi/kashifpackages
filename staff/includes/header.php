<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="<?php echo $objUser->getProfileImage();?>" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p> <?php echo $objUser->firstName;?>    <?php echo $objUser->lastName;?>
                  </p>
          <a href="#"><i class="fa fa-circle text-success"></i> <?php if($objUser->role==0){echo 'User';}elseif($objUser->role==1){ echo 'Admin';} ?></a>
        </div>
      </div>
      <!-- search form -->
      <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search...">
              <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
        </div>
      </form>
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">
        <li class="header">MAIN NAVIGATION</li>
        <li class="active treeview">
          <a href="index.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          
        </li>
        
        
        
       
        
         
        <li class="treeview">
          <a href="#">
            <i class="fa fa-dashboard"></i> <span>Sales</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
           <li><a href="add_order.php"><i class="fa fa-circle-o"></i> Add Sale</a></li> 
           <li><a href="orders.php"><i class="fa fa-circle-o"></i> Sales</a></li> 
           
          </ul>
        </li>
        
        
		
        
        
		 
        
         
        
        
               
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>