<?php
include('models/config.php');

// Set the page title based on the type
if ($get["type"] == 3) {
    $page_title = 'Customers';
} else if ($get["type"] == 4) {
    $page_title = 'Vendors';
} else if ($get["type"] == 0) {
    $page_title = 'Staffs';
}

// Fetch users based on the type
$users = $objUser->get_users($get['type']);

// Check if user_id and action are provided in the GET request
if (isset($_GET['user_id']) && isset($_GET['action']) && $_GET['action'] === 'delete') {
    $user_id = intval($_GET['user_id']);

    try {
        // Create a User object
        $user = new User();

        // Delete the user
        $user->delete($user_id);

        // Success message
        $_SESSION['msg'] = "User deleted successfully.";
    } catch (Exception $ex) {
        // Error message
        $_SESSION['msgErr'] = $ex->getMessage();
    }

    // Redirect to the users page
    header("Location: customers.php?type={$get['type']}");
    exit(); // Ensure the script stops execution after redirection
}

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $page_title; ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <?php $util->gits_head(); ?>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script type="text/javascript">
        function confirm_delete(id, type) {
            if (confirm("Are you sure to delete this Account?")) {
                location.href = "customers.php?action=delete&user_id=" + id + "&type=" + type;
            } else {
                return false;
            }
        }
    </script>
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

        <?php include('includes/messages.php') ?>
        <!-- Left side column. contains the logo and sidebar -->

        <?php include('includes/header.php') ?>
        <!-- Content Wrapper. Contains page content -->

        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    <?php echo $page_title; ?>
                    <small>List</small>
                </h1>
            </section>

            <!-- Main content -->
            <section class="content">

                <!-- Default box -->
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $page_title; ?></h3>

                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                                <i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="box-body">

                        <?php
                        if (isset($_SESSION['msg'])) {
                            $msg = $_SESSION['msg'];
                            echo $util->notification($msg);
                            unset($_SESSION['msg']);
                        }

                        if (isset($_SESSION['msgErr'])) {
                            $msgErr = $_SESSION['msgErr'];
                            echo $util->notification($msgErr, "fail");
                            unset($_SESSION['msgErr']);
                        }

                        if (isset($_SESSION['errors'])) {
                            $errors = $_SESSION['errors'];
                            //    echo("<div>$errors</div>");
                            //    unset($_SESSION['errors']);
                        }
                        ?>
                        <?php echo (!empty($notification) ? $notification : ''); ?>
                        <span class="clear clearfix"></span>

                        <div class="col-12">
                            <table class="table">
                                <tr bgcolor="#CCCCCC">
                                    <th>User Id</th>
                                    <th>Email</th>
                                    <?php if ($page_title == "Staffs") { ?>
                                        <th>User Name</th>
                                    <?php } ?>
                                    <?php if ($page_title == "Customers" || $page_title == "Vendors") { ?>
                                        <th>Full Name</th>
                                        <th>Mobile Number</th>
                                        <th>Address</th>
                                    <?php } ?>
                                    <th>Action</th>
                                </tr>

                                <?php foreach ($users as $single_users) { ?>
                                    <tr>
                                        <td><?php echo $single_users->user_id; ?></td>
                                        <td><?php echo $single_users->email; ?></td>
                                        <?php if ($page_title == "Staffs") { ?>
                                            <td><?php echo $single_users->userName; ?></td>
                                        <?php } ?>
                                        <?php if ($page_title == "Customers" || $page_title == "Vendors") { ?>
                                            <td><?php echo $single_users->get_user_meta($single_users->user_id, 'full_name'); ?></td>
                                            <td><?php echo $single_users->get_user_meta($single_users->user_id, 'phone'); ?></td>
                                            <td><?php echo $single_users->get_user_meta($single_users->user_id, 'address'); ?></td>
                                        <?php } ?>
                                        <td>
                                            <a href="#" onclick="showAjaxModal('<?php $util->conf['site_url']; ?>modals/edit_customers.php?customer_id=<?php echo $single_users->user_id; ?>&type=<?php echo $get['type']; ?>');">
                                                <i class="entypo-user"></i>
                                                Edit
                                            </a>|

                                            <a href='javascript:;' onclick="confirm_delete(<?php echo $single_users->user_id; ?>, <?php echo $get['type']; ?>);">Delete <i class='fa fa-fw fa-trash'></i></a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </table>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <!-- Footer content -->
                    </div>
                    <!-- /.box-footer-->
                </div>
                <!-- /.box -->

            </section>
            <!-- /.content -->
        </div>

        <!-- /.content-wrapper -->
        <?php include('includes/footer.php'); ?>

        <?php include('includes/modal.php'); ?>
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- ./wrapper -->

</body>

</html>