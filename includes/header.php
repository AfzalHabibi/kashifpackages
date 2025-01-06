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
          <a href="#"><i class="fa fa-circle text-success"></i> <?php if($objUser->role==0){echo 'Staff';}elseif($objUser->role==1){ echo 'Admin';} ?></a>
        </div>
      </div>
      <!-- search form -->
         
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">
        <li class="header">MAIN NAVIGATION</li>
        <?php if($_SESSION["userrole"]==0){ ?>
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
        <?php }else if($_SESSION["userrole"]==1){ ?>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-dashboard"></i> <span>Items</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
           <li><a href="add_products.php"><i class="fa fa-circle-o"></i> Add Item</a></li> 
           <li><a href="products.php"><i class="fa fa-circle-o"></i> Items</a></li> 
           
          </ul>
        </li>
         <li class="treeview">
          <a href="#">
            <i class="fa fa-dashboard"></i> <span>Quotations</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
           <li><a href="add_quotation_new.php"><i class="fa fa-circle-o"></i> Add Quotation</a></li> 
           <li><a href="quotations.php"><i class="fa fa-circle-o"></i> Quotations</a></li> 
          </ul>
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
            <li><a href="new_customer.php?type=3"><i class="fa fa-circle-o"></i> Add Customer</a></li> 
           <li><a href="customers.php?type=3"><i class="fa fa-circle-o"></i> Customers</a></li> 
           <li><a href="customers_ladger.php?type=3"><i class="fa fa-circle-o"></i> Sale Ledger</a></li> 
          </ul>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa fa-dashboard"></i> <span>Purchase</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
           <li><a href="add_purchase.php"><i class="fa fa-circle-o"></i> Add Purchase</a></li> 
           
            <li><a href="purchases.php"><i class="fa fa-circle-o"></i> Purchase </a></li>
            <li><a href="new_customer.php?type=4"><i class="fa fa-circle-o"></i> Add Vendor</a></li> 
           <li><a href="customers.php?type=4"><i class="fa fa-circle-o"></i> Vendors</a></li> 
           <li><a href="customers_ladger_purchase.php?type=4"><i class="fa fa-circle-o"></i> Purchase Ledger</a></li>  
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-dashboard"></i> <span>Payments</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
           <li><a href="new_payment.php?payment_type=0"><i class="fa fa-circle-o"></i> Add Payment</a></li> 
           <li><a href="payments.php"><i class="fa fa-circle-o"></i> Payments</a></li> 
           
           
          </ul>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa fa-dashboard"></i> <span>Expenses</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
           
           <li><a href="new_payment.php?payment_type=1"><i class="fa fa-circle-o"></i> Add Expense</a></li> 
           <li><a href="expenses.php"><i class="fa fa-circle-o"></i> Expenses</a></li> 
          </ul>
        </li> 
        <li class="treeview">
          <a href="#">
            <i class="fa fa-dashboard"></i> <span>Brand</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
           <li><a href="add_brand.php"><i class="fa fa-circle-o"></i> Add Brand</a></li> 
           <li><a href="brands.php"><i class="fa fa-circle-o"></i> Brands</a></li> 
           
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-dashboard"></i> <span>Staff</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="new_customer.php?type=0"><i class="fa fa-circle-o"></i> Add Staff</a></li> 
           <li><a href="customers.php?type=0"><i class="fa fa-circle-o"></i> Staff</a></li> 
          </ul>
        </li>
        <li class="treeview">
              <a href="javascritp:;">
                <i class="fa fa-fw fa-cog"></i>
                <span>Settings</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              
               <ul class="treeview-menu">
                <li><a href="settings.php?type=general"><i class="fa fa-circle-o"></i>General Settings</a></li>
               </ul>
            </li>
            <?php }?>
               
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>