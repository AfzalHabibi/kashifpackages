<?php


//require_once 'DBConnectionTrait.php';
class User extends DBConnection
{

    const BASE_URL = "http://localhost/";

    const BASE_FOLDER = "kashif_packages";

    //class User {
    //    use DBConnection;
    private $user_id;
    private $email;
    private $userName;
    private $role;
    private $branch_id;
    private $password;
    private $firstName;
    private $lastName;
    private $phone;
    public $loginStatus;
    private $active;


    public function __construct() {}

    public function __set($name, $value)
    {
        $method = "set$name";
        if (!method_exists($this, $method)) {
            throw new Exception("SET Property $name does not exist");
        }
        $this->$method($value);
    }

    public function __get($name)
    {
        $method = "get$name";
        if (!method_exists($this, $method)) {
            throw new Exception("GET Property $name does not exist");
        }
        return $this->$method();
    }

    private function setuser_id($user_id)
    {

        if (!is_numeric($user_id) || $user_id <= 0) {
            throw new Exception("Invalid/Missing User ID");
        }
        $this->user_id = $user_id;
    }

    private function getuser_id()
    {
        return $this->user_id;
    }

    private function setFirstName($firstName)
    {
        /*$firstName = trim($firstName);
        if (!empty($firstName)) {
            $reg = "/^[a-z]+$/i";

            if (!preg_match($reg, $firstName)) {
                throw new Exception("Invalid/Missing First Name");
            }
        }*/
        $this->firstName = ucfirst(strtolower($firstName));
    }

    private function getFirstName()
    {
        return $this->firstName;
    }




    private function setLastName($lastName)
    {

        $lastName = trim($lastName);
        /* if (!empty($lastName)) {
            $reg = "/^[a-z]+$/i";

            if (!preg_match($reg, $lastName)) {
                throw new Exception("Invalid/Missing Last Name");
            }
        }*/
        $this->lastName = ucfirst(strtolower($lastName));
    }

    private function getLastName()
    {
        return $this->lastName;
    }

    private function setEmail($email)
    {
        $reg = "/^([0-9a-zA-Z]([-.\w]*[0-9a-zA-Z])*@([0-9a-zA-Z][-\w]*[0-9a-zAZ]\.)+[a-zA-Z]{2,4})$/";
        if (!preg_match($reg, $email)) {
            throw new Exception("Invalid/Missing Email");
        }
        $this->email = $email;
    }

    private function getEmail()
    {
        return $this->email;
    }

    private function setUserName($userName)
    {
        $reg = "/^[A-Za-z0-9]{3,20}$/i";

        if (!preg_match($reg, $userName)) {
            throw new Exception("Invalid/Missing User Name");
        }
        $this->userName = $userName;
    }

    private function getUserName()
    {
        return $this->userName;
    }

    private function setrole($role)
    {


        if (!is_numeric($role)) {
            throw new Exception("Invalid/Missing User Role");
        }
        $this->role = $role;
    }

    private function getrole()
    {
        return $this->role;
    }
    public function addUser($actCode) {
        $reg = "/^[a-z0-9]{32}$/i";
        if (!preg_match($reg, $actCode)) {
            throw new Exception("Invalid/Missing Act Code");
        }

//        $singupDate = date("Y-m-d H:i:s");
        $queryInsert = "insert into users "
                . " (userID, email, userName, password, "
                . " resetCode) "
                . " values "
                . " (NULL, '$this->email', '$this->userName', "
                . " '$this->password', '$actCode') ";

        $objDB = $this->getObjDB();
        $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to insert new user - $objDB->error - $objDB->errno");
        }

        $this->userID = $objDB->insert_id;
    }
    private function setbranch_id($branch_id)
    {


        if (!is_numeric($branch_id)) {
            throw new Exception("Invalid/Missing branch");
        }
        if ($this->role == 1) {
            $this->branch_id = 0;
        } else {
            $this->branch_id = $branch_id;
        }
    }

    private function getbranch_id()
    {
        return $this->branch_id;
    }

    private function setPassword($password)
    {
        $reg = "/^.{8,20}$/";

        if (!preg_match($reg, $password)) {
            throw new Exception("Invalid/Missing Password");
        }
        $this->password = sha1($password);
    }

    private function getPassword()
    {
        return $this->password;
    }

    private function setphone($phone)
    {
        $phone = trim($phone);
        /* if (!empty($phone)) {
            $reg = "/^\d{1,4}\-\d{3}\-\d{7}$/";

            if (!preg_match($reg, $contactNumber)) {
                throw new Exception("Invalid/Missing Contact Number");
            }
        }*/
        $this->phone = $phone;
    }

    private function getphone()
    {
        return $this->phone;
    }

    private function setProfileImage($profileImage)
    {
        //        echo("<pre>");
        //        print_r($profileImage);
        //        echo("</pre>");
        //        if($profileImage['error'] == 4){
        //            throw new Exception("*File Missing");
        //        }

        extract($profileImage);
        if ($error == 4) {
            throw new Exception("*File Missing");
        }

        if ($size > 500000) {
            throw new Exception("*Max File Size allowed is 500 KB");
        }

        $imageData = getimagesize($tmp_name);
        //        var_dump($imageData);
        //        echo("<pre>");
        //        print_r($imageData);
        //        echo("</pre>");
        //        die;
        if (!$imageData) {
            throw new Exception("*Not a valid Image");
        }

        if ($type != "image/jpeg") {
            throw new Exception("*Only jpeg allowed");
        }
        if ($type == "image/jpeg" && $imageData['mime'] != $type) {
            throw new Exception("*Corrupt Image");
        }
        //        echo("File Uploaded");
        //        die;
        //        $fileName = $name;
        //        $fileName = "abc.123";
        //        $fileName = $this->userName . ".jpg";

        $pathInfo = pathinfo($name);
        //        echo("<pre>");
        //        print_r($pathInfo);
        //        echo("</pre>");
        //        $fileName = $this->userName . "." . $pathInfo['extension'];
        extract($pathInfo);
        $fileName = $this->userName . "." . $extension;


        $strPath = $_SERVER['DOCUMENT_ROOT'] . "/kashif_packages/upload/profile/$this->userName/$fileName";
        //        echo($strPath);
        //        die;
        //        echo($_SERVER['DOCUMENT_ROOT'] . "/php322/project/users/userimages/$this->userName");
        //        die;
        if (!is_dir($_SERVER['DOCUMENT_ROOT'] . "/kashif_packages/upload/profile/userimages/$this->userName")) {
            //            chmod($_SERVER['DOCUMENT_ROOT'] . "/project/php322/users/userimages/", 0777);

            if (!mkdir($_SERVER['DOCUMENT_ROOT'] . "/kashif_packages/upload/profile/$this->userName/")) {
                throw new Exception("Failed to create folder $this->userName");
            }
        }

        $result = move_uploaded_file($tmp_name, $strPath);
        if (!$result) {
            throw new Exception("*Faield to upload file");
        }
    }

    public function getProfileImage()
    {
        global $util;
        $strPath = $_SERVER['DOCUMENT_ROOT'] . "/kashif_packages/upload/profile/$this->userName/$this->userName.jpg";

        if (is_file($strPath)) {
            $filePath = $util->conf['site_url']  . "/upload/profile/$this->userName/$this->userName.jpg";
        } else {
            $filePath = $util->conf['site_url'] . "/upload/profile/no_img.gif";
        }

        return $filePath;
    }

    public static function checkPassword($password)
    {
        $reg = "/^.{8,20}$/";

        if (!preg_match($reg, $password)) {
            throw new Exception("Invalid/Missing Password");
        }
    }

    public static function comparePassowrds($password1, $password2)
    {
        if (empty($password2)) {
            throw new Exception("Missing password");
        }

        if ($password1 != $password2) {
            throw new Exception("Mismatched password");
        }
    }

    private function getLoggedIn()
    {
        return $this->loginStatus;
    }

    private function setactive($active)
    {



        $this->active = $active;
    }

    private function getactive()
    {
        return $this->active;
    }

    public function sendMail($subject, $msgEmail) {}

    public function signup($actCode)
    {
        $reg = "/^[a-z0-9]{32}$/i";
        if (!preg_match($reg, $actCode)) {
            throw new Exception("Invalid/Missing Act Code");
        }

        $objDB = $this->objDB();

        $signupDate = date("d-m-Y H:i:s");
        $queryInsert = "insert into users "
            . " (user_id, email, userName, password,active, resetCode, role,created) "
            . " values  "
            . " (NULL, '$this->email', '$this->userName', '$this->password',1, "
            . "  '$actCode', '$this->role','$signupDate')";

        $result = $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to Add User - $objDB->error - $objDB->errno");
        }

        $this->user_id = $objDB->insert_id;
    }



    public function signup_customer($actCode)
    {
        $reg = "/^[a-z0-9]{32}$/i";
        if (!preg_match($reg, $actCode)) {
            throw new Exception("Invalid/Missing Act Code");
        }

        $objDB = $this->objDB();

        $queryInsert = "insert into users "
            . " (user_id, email, userName, password,active, resetCode, role) "
            . " values  "
            . " (NULL, '$this->email', '$this->userName', '$this->password',1, "
            . "  '$actCode', '$this->role')";

        $result = $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to Add Customer - $objDB->error - $objDB->errno");
        }

        $this->user_id = $objDB->insert_id;
    }
    public function delete($user_id)
    {
        // Validate the user ID
        if (!is_numeric($user_id) || $user_id <= 0) {
            throw new Exception("Invalid User ID");
        }

        $objDB = $this->objDB();

        // Delete the user from the database
        $query = "DELETE FROM users WHERE user_id = '$user_id'";
        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Failed to delete user - $objDB->error");
        }

        if (!$objDB->affected_rows) {
            throw new Exception("User not found or already deleted");
        }

        // Optionally, delete associated user meta data
        $this->delete_user_meta($user_id);
    }

    /**
     * Delete all user meta data for a given user.
     *
     * @param int $user_id The ID of the user whose meta data should be deleted.
     * @throws Exception If the deletion fails.
     */
    private function delete_user_meta($user_id)
    {
        $objDB = $this->objDB();

        // Delete all meta data for the user
        $query = "DELETE FROM users_meta WHERE user_id = '$user_id'";
        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Failed to delete user meta data - $objDB->error");
        }
    }
    public function activate($actCode)
    {
        $reg = "/^[a-z0-9]{32}$/i";
        if (!preg_match($reg, $actCode)) {
            throw new Exception("Invalid/Missing Act Code");
        }

        $objDB = $this->objDB();

        $querySelect = "select user_id, resetCode, active, signupDate "
            . "from users "
            . " where user_id = '$this->user_id'";

        //mysql resource
        $result = $objDB->query($querySelect);

        if ($objDB->errno) {
            throw new Exception("Failed to Select User - $objDB->error - $objDB->errno");
        }

        if (!$result->num_rows) {
            throw new Exception("User Not Found");
        }

        $data = $result->fetch_object();

        if ($data->active) {
            throw new Exception("Your account is already active");
        }

        if ($data->resetCode != $actCode) {
            throw new Exception("Invalid Activation Link");
        }

        $now = time();
        $expiryTime = strtotime($data->signupDate) + (60 * 60 * 24 * 3);

        if ($now > $expiryTime) {
            $queryDelete = "delete from users "
                . " where user_id = '$this->user_id'";
            $result = $objDB->query($queryDelete);

            if ($objDB->errno) {
                throw new Exception("Failed to delete User query - $objDB->error - $objDB->errno");
            }

            if (!$objDB->affected_rows) {
                throw new Exception("activate - User data not deleted ");
            }
            throw new Exception("Your activation link has expired. Register again");
        }

        $queryUpdate = "update users set "
            . " active = 1, "
            . " resetCode = NULL "
            . " where user_id = '$this->user_id'";
        $result = $objDB->query($queryUpdate);

        if ($objDB->errno) {
            throw new Exception("Failed to udpated User query - $objDB->error - $objDB->errno");
        }

        if (!$objDB->affected_rows) {
            throw new Exception("activate - User data not updated");
        }

        $queryInsertProfile = "insert into userprofiles "
            . "(profileID, user_id) "
            . " values "
            . " (NULL, '$this->user_id')";
        $result = $objDB->query($queryInsertProfile);

        if ($objDB->errno) {
            throw new Exception("Failed to insert UserProfiles query - $objDB->error - $objDB->errno");
        }
    }

    public function login($remember = FALSE)
    {

        $objDB = $this->objDB();

        $querySelect = "select user_id,branch_id, active,role, userName "
            . "from users "
            . " where userName = '$this->userName' "
            . " and password = '$this->password'";

        $result = $objDB->query($querySelect);

        if ($objDB->errno) {
            throw new Exception("Failed to Select Login User - $objDB->error - $objDB->errno");
        }

        if (!$result->num_rows) {
            throw new Exception("Authentication Failed");
        }

        $data = $result->fetch_object();

        if (!$data->active) {
            throw new Exception("Your account is pending activation");
        }

        $this->user_id         = $data->user_id;
        $this->userName     = $data->userName;
        $this->branch_id     = $data->branch_id;
        $this->role             = $data->role;
        $this->password     = NULL;
        $this->loginStatus     = TRUE;
        $this->phone         = $this->get_user_meta($this->user_id, 'phone');
        $this->firstName     = $this->get_user_meta($this->user_id, 'firstName');
        $this->lastName     = $this->get_user_meta($this->user_id, 'lastName');
        $strUser             = serialize($this);
        //        $_SESSION['objUser'] = $this;
        $_SESSION['objUser'] = $strUser;

        if ($remember) {
            $expiry = time() + (60 * 60 * 24 * 15);
            setcookie("objUser", $strUser, $expiry, "/");
        }
    }

    public function logout()
    {
        if (isset($_SESSION['objUser'])) {
            unset($_SESSION['objUser']);
        }

        if (isset($_COOKIE['objUser'])) {
            setcookie("objUser", "aa", 1, "/");
        }
    }

    public function getProfile()
    {
        $objDB = $this->objDB();
        $query = "SELECT userName, email, active 
                  FROM users 
                  WHERE user_id = '$this->user_id'";
        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get profile - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("User Not Found");
        }

        $userData = $result->fetch_object();

        if (!$userData->active) {
            throw new Exception("Your Account is disabled - Contact Admin");
        }

        // Set properties
        $this->userName = $userData->userName; // Ensure this line is present
        $this->email = $userData->email;
        $this->active = $userData->active;
    }

    public function get_customer_Profile()
    {
        $objDB = $this->objDB();
        //        $query = "select userprofiles.*, users.userName, "
        //                . "users.email, users.active"
        //                . " from users "
        //                . " join userprofiles "
        //                . " on users.user_id = userprofiles.user_id "
        //                . " where user_id = '$this->user_id'";

        $query = "select users.userName, "
            . "users.email, users.active"
            . " from users "
            . " where user_id = '$this->user_id'";

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get profile - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("User Not Found");
        }

        $userData = $result->fetch_object();

        if (!$userData->active) {
            throw new Exception("Your Account is disabled - Conatct Admin");
        }
        $this->email         = $userData->email;
        $this->active         = $userData->active;
        $this->phone         = $this->get_user_meta($this->user_id, 'phone');
        $this->firstName     = $this->get_user_meta($this->user_id, 'full_name');
    }

    public function updateProfile()
    {

        $this->update_user_meta($this->user_id, 'phone', $this->phone);

        $this->update_user_meta($this->user_id, 'firstName', $this->firstName);

        $this->update_user_meta($this->user_id, 'lastName', $this->lastName);
    }

    public function updatePassword($oldPassword, $newPassword)
    {
        // Verify the old password
        $objDB = $this->objDB();
        $query = "SELECT user_id FROM users 
                  WHERE user_id = '$this->user_id' 
                  AND password = '" . sha1($oldPassword) . "'";
        $result = $objDB->query($query);

        if (!$result->num_rows) {
            throw new Exception("Old password is incorrect.");
        }

        // Validate the new password
        $reg = "/^.{8,20}$/";
        if (!preg_match($reg, $newPassword)) {
            throw new Exception("Invalid/Missing Password. Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.");
        }

        // Update the password
        $updateQuery = "UPDATE users 
                        SET password = '" . sha1($newPassword) . "' 
                        WHERE user_id = '$this->user_id'";
        $updateResult = $objDB->query($updateQuery);

        if ($objDB->errno) {
            throw new Exception("Failed to update password - $objDB->error");
        }

        if (!$objDB->affected_rows) {
            throw new Exception("Password update failed. No rows affected.");
        }

        $this->password = NULL; // Clear the password property
    }


    public static function get_users($type    = 'all')
    {
        $objDB = self::objDB();

        $query = "select users.branch_id, users.userName,users.user_id, users.email, users.active from users   ";
        if ($type != 'all') {
            if ($type == 0 || $type == "0") {

                $query .= "WHERE role = '0'";
            } else {
                $query .= "WHERE role = $type";
            }
        } else {
            $query .= "WHERE role != 3";
        }



        $result = $objDB->query($query);



        $users = array();

        while ($user = $result->fetch_object()) {
            $temp = new User();
            $temp->branch_id     = $user->branch_id;
            $temp->userName     = $user->userName;
            $temp->email         = $user->email;
            $temp->user_id         = $user->user_id;
            $users[]             = $temp;
        }
        return $users;
    }







    function get_user_meta($user_id,  $meta_key, $single = true,  $count = false)
    {
        if ($user_id !=    '') {
            if ($meta_key    !=    '') {
                $query    =    "SELECT meta_value 
								FROM 
									users_meta
								WHERE
									user_id	=	'$user_id'
								AND
									meta_key	=	'$meta_key'";

                $objDB = self::objDB();


                $result = $objDB->query($query);
                if ($objDB->errno) {
                    throw new Exception("Update user mata Query Error - $objDB->errno - $objDB->error");
                }
                //$qry	=	mysqli_query($db_connect,$sql);



                $obj    =     $result->fetch_object();

                $ret    =    $obj->meta_value;
            } //meta key condition

        } //propert_id condition

        return $ret;
    }

    function check_user_meta($user_id, $meta_key)
    {

        $objDB = $this->objDB();
        $query    =    "SELECT id 
								FROM 
									users_meta
								WHERE
									user_id	=	'$user_id'
								AND
									meta_key	=	'$meta_key'";
        //            echo($query);
        //            die;
        $result = $objDB->query($query);
        if ($result->num_rows == 0) {

            return false;
        } else {

            return true;
        }
    }
    function update_user_meta($user_id, $meta_key,  $meta_value = '')
    {
        //die(var_dump($this->check_user_meta($user_id, $meta_key)));
        if ($this->check_user_meta($user_id, $meta_key)) {
            $query    =    "UPDATE users_meta
									SET
										meta_value	=	'$meta_value'
									WHERE
										meta_key	=	'$meta_key'
									AND
										user_id	=	'$user_id'";
            $objDB = self::objDB();


            $result = $objDB->query($query);

            if ($objDB->errno) {
                throw new Exception("Update user meta Query Error - $objDB->errno - $objDB->error");
            }
            //$qry	=	mysqli_query($db_connect,$sql);

        } else {

            $this->add_user_meta($user_id,  $meta_key, $meta_value);
        }
    }




    function add_user_meta($user_id,  $meta_key, $meta_value = '')
    {
        $current_date = date("Y-m-d H:i:s");
        if ($meta_key    !=    '') {
            if (!$this->check_user_meta($user_id, $meta_key)) {

                $query    =    "INSERT INTO
										users_meta 
									values
										(NULL,$user_id,'$meta_key','$meta_value','$current_date','$current_date')";
                $objDB = self::objDB();


                $result = $objDB->query($query);

                if ($objDB->errno) {
                    throw new Exception("Insert user mata query error  - $objDB->errno - $objDB->error");
                }

                //$qry	=	mysqli_query($db_connect,$sql);

            } //if record is not found then it will be saved
            else {
                $ret = $this->update_user_meta($user_id, $meta_key, $meta_value);
            }
        } else {
            throw new Exception("Insert  ssss user mata query error  - $objDB->errno - $objDB->error");
        }
    }
}
