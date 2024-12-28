<?php
include('../models/config.php');

 try {
        $data_model->add_net_user($post);
        $_SESSION['msg'] = "Congratualtions! your account is created";
        $util->safe_redirect($util->conf['site_url'] . "net_users.php");
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
		$util->safe_redirect($util->conf['site_url'] . "add_net_user.php");
    }
?>
