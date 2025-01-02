<?php
 class DBConnection {
     static function objDB() {
        $host = "localhost";

        $user = "root";
        $password = "";
		$database = "kashifpackages";

      
	  
        $objDB = new mysqli();
        $objDB->connect($host, $user, $password,$database);

        if ($objDB->connect_errno) {
            throw new Exception("New db  User Connect Error - $objDB->connect_error - $objDB->connect_errno");
        }

        //$objDB->select_db($database);

        if ($objDB->errno) {
            throw new Exception("New User db select Error - $objDB->error - $objDB->errno");
        }
        return $objDB;
    }
}

?>