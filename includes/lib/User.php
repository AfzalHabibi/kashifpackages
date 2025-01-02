<?php

require_once 'DBConnection.php';

class User extends DBConnection {

    //put your code here
    //data members, always private
    private $userID;
    private $profileID;
    private $email;
    private $userName;
    private $password;
    private $loginStatus;
    private $firstName;
    private $middleName;
    private $lastName;
    private $contactNumber;
    private $gender;
    private $dateOfBirth;
    private $streetAddress;
    private $city;
    private $state;
    private $countryID;
    private $profileImage;

    public function __construct() {

//        parent::__construct();
        $this->userName = "Guest";
    }

    public function __set($name, $value) {
        $method = "set$name";
        if (!method_exists($this, $method)) {
            throw new Exception("SET Property $name does not exist");
        }
        $this->$method($value);
    }

    public function __get($name) {
//        echo("Name - $name");
        $method = "get$name";
        if (!method_exists($this, $method)) {
            throw new Exception("GET Property $name does not exist");
        }
        return $this->$method();
    }

    protected function setUserID($userID) {
        if (!is_numeric($userID) || $userID <= 0) {
            throw new Exception("Invalid/Missing User ID");
        }
        $this->userID = $userID;
    }

    protected function getUserID() {
        return $this->userID;
    }

    protected function getProfileID() {
        $query = "select profileID from userprofiles "
                . " where userID = '$this->userID' ";

        $objDB = $this->getObjDB();
        $result = $objDB->query($query);

        $data = $result->fetch_object();
        return $data->profileID;
    }

    protected function setFirstName($firstName) {
        $firstName = trim($firstName);
        if (!empty($firstName)) {
            $reg = "/^[a-z]+$/i";

            if (!preg_match($reg, $firstName)) {
                throw new Exception("Invalid/Missing First Name");
            }
        }
        $this->firstName = ucfirst(strtolower($firstName));
    }

    protected function getFirstName() {
        return $this->firstName;
    }

    protected function setMiddleName($middleName) {

        $middleName = trim($middleName);
        if (!empty($middleName)) {
            $reg = "/^[a-z]+$/i";

            if (!preg_match($reg, $middleName)) {
                throw new Exception("Invalid Middle Name");
            }
        }
        $this->middleName = ucfirst(strtolower($middleName));
    }

    protected function getMiddleName() {
        return $this->middleName;
    }

    protected function setLastName($lastName) {

        $lastName = trim($lastName);
        if (!empty($lastName)) {
            $reg = "/^[a-z]+$/i";

            if (!preg_match($reg, $lastName)) {
                throw new Exception("Invalid/Missing Last Name");
            }
        }
        $this->lastName = ucfirst(strtolower($lastName));
    }

    protected function getLastName() {
        return $this->lastName;
    }

    protected function getFullName() {

        $fullName = "Guest";
        if (!is_null($this->firstName) && !is_null($this->lastName)) {
            $fullName = "$this->firstName $this->middleName $this->lastName";
        }
        return $fullName;
    }

    protected function setEmail($email) {
        $reg = "/^([0-9a-zA-Z]([-.\w]*[0-9a-zA-Z])*@([0-9a-zA-Z][-\w]*[0-9a-zAZ]\.)+[a-zA-Z]{2,4})$/";

        if (!preg_match($reg, $email)) {
            throw new Exception("Invalid/Missing Email");
        }
        $this->email = $email;
    }

    protected function getEmail() {
        return $this->email;
    }

    protected function setUserName($userName) {
        $reg = "/^[A-Za-z0-9]{3,20}$/";
        $reg = "/^[A-Za-z0-9]{3,20}$/i";

        if (!preg_match($reg, $userName)) {
            throw new Exception("Invalid/Missing User Name");
        }
        $this->userName = $userName;
    }

    protected function getUserName() {
        return $this->userName;
    }

    protected function setPassword($password) {
        $reg = "/^[a-z][a-z0-9]{5,15}$/i";

        if (!preg_match($reg, $password)) {
            throw new Exception("Invalid/Missing Password");
        }
        $this->password = sha1($password);
    }

    protected function getPassword() {
        return $this->password;
    }

//    1-111-1111111
//    11-111-1111111
//    111-111-1111111
//    1111-111-1111111
    protected function setContactNumber($contactNumber) {
        $contactNumber = trim($contactNumber);
        if (!empty($contactNumber)) {
            $reg = "/^\d{1,4}\-\d{3}\-\d{7}$/";

            if (!preg_match($reg, $contactNumber)) {
                throw new Exception("Invalid/Missing Contact Number");
            }
        }
        $this->contactNumber = $contactNumber;
    }

    protected function getContactNumber() {
        return $this->contactNumber;
    }

    protected function setGender($gender) {

        if (!is_null($gender) && !empty($gender)) {
            $genders = array("Male", "Female");

            if (!in_array($gender, $genders)) {
                throw new Exception("Missing Gender");
            }
        }
        $this->gender = $gender;
    }

    protected function getGender() {
        return $this->gender;
    }

    protected function setDateOfBirth($dateOfBirth) {

        if (!empty($dateOfBirth)) {

            $reg = "/^\d{2}\-\d{2}\-\d{4}$/";

            if (!preg_match($reg, $dateOfBirth)) {
                throw new Exception("Invalid Date Of Birth Format");
            }

            $parts = explode("-", $dateOfBirth);

//        if(!checkdate($parts[1], $parts[0], $parts[2])){
//            throw new Exception("Invalid Date of Birth");
//        }
//        

            list($day, $month, $year) = $parts;
            if (!checkdate($month, $day, $year)) {
                throw new Exception("Invalid Date of Birth");
            }

            $this->dateOfBirth = mktime(0, 0, 0, $month, $day, $year);
        } else {
            $this->dateOfBirth = NULL;
        }
    }

    protected function getDateOfBirth() {

        if (is_null($this->dateOfBirth) || $this->dateOfBirth == 0) {
            return "";
        }

        $date = date("d-m-Y", $this->dateOfBirth);
        return $date;
    }

    protected function getMonth() {

        if (is_null($this->dateOfBirth)) {
            return "";
        }
        if (!is_int($this->dateOfBirth)) {
            return "";
        }

        $date = date("m", $this->dateOfBirth);
        return $date;
    }

    protected function getDay() {

        if (is_null($this->dateOfBirth)) {
            return "";
        }
        if (!is_int($this->dateOfBirth)) {
            return "";
        }

        $date = date("d", $this->dateOfBirth);
        return $date;
    }

    protected function getYear() {

        if (is_null($this->dateOfBirth)) {
            return "";
        }
        if (!is_int($this->dateOfBirth)) {
            return "";
        }

        $date = date("Y", $this->dateOfBirth);
        return $date;
    }

    protected function setStreetAddress($streetAddress) {
        $streetAddress = trim($streetAddress);
        if (!empty($streetAddress)) {
            if (strlen($streetAddress) < 10) {
                throw new Exception("Missing/Too Short Street Address");
            }
        }
        $this->streetAddress = $streetAddress;
    }

    protected function getStreetAddress() {
        return $this->streetAddress;
    }

    protected function setCity($city) {
        $city = trim($city);
        $this->city = $city;
    }

    protected function getCity() {
        return $this->city;
    }

    protected function setState($state) {
        $state = trim($state);
        $this->state = $state;
    }

    protected function getState() {
        return $this->state;
    }

    protected function setCountry($countryID) {

        if (is_numeric($countryID) && $countryID > 0) {
            $objDB = $this->getObjDB();
            $query = "select countryName from countries "
                    . " where countryID = '$countryID' ";
            $result = $objDB->query($query);
            if (!$result->num_rows) {
                throw new Exception("Invalid/Missing Country");
            }
        } else if (!is_numeric($countryID)) {
            $countryID = NULL;
        }

        $this->countryID = $countryID;
    }

    protected function getCountryID() {
        return $this->countryID;
    }

    protected function getCountry() {
        $query = "select countryName from countries "
                . " where countryID = '$this->countryID' ";
        $objDB = $this->getObjDB();

        $result = $objDB->query($query);
        if (!$result->num_rows) {
            return "";
        }
        $country = $result->fetch_object();
        return $country->countryName;
    }

    protected function setProfileImage($profileImage) {
//        $_FILES['profileImage'] - $profileImage
//        echo("<pre>");
//        print_r($profileImage);
//        echo("</pre>");
//        die;
        if ($profileImage['error'] == 4) {
            throw new Exception("File Missing");
        }

        if ($profileImage['size'] > 500000) {
            throw new Exception("MAX FILE SIZE IS 500k");
        }
        $imgData = getimagesize($profileImage['tmp_name']);

//        var_dump($imgData);
//        echo("<pre>");
//        print_r($imgData);
//        echo("</pre>");
//        die;
        if (!$imgData) {
            throw new Exception("Not a valid Image");
        }

        if ($profileImage['type'] != "image/jpeg") {
            throw new Exception("Only jpeg allowed");
        }

        if ($profileImage['type'] != $imgData['mime']) {
            throw new Exception("Corrupt Image");
        }

        $fileName = $this->userName . ".jpg";

        $strPath = $_SERVER['DOCUMENT_ROOT'] . "/php310/project/users/userimages/$this->userName/$fileName";

        if (!is_dir($_SERVER['DOCUMENT_ROOT'] . "/php310/project/users/userimages")) {
            if (!mkdir($_SERVER['DOCUMENT_ROOT'] . "/php310/project/users/userimages")) {
                throw new Exception("Faield to creat folder userimages");
            }
        }
        if (!is_dir($_SERVER['DOCUMENT_ROOT'] . "/php310/project/users/userimages/$this->userName")) {
            if (!mkdir($_SERVER['DOCUMENT_ROOT'] . "/php310/project/users/userimages/$this->userName")) {
                throw new Exception("Faield to creat folder userimages/$this->userName");
            }
        }

        $result = move_uploaded_file($profileImage['tmp_name'], $strPath);
        if (!$result) {
            throw new Exception("Failed to move file");
        }
        $query = "update userprofiles set "
                . " profileImage = '$fileName' "
                . " where userID = '$this->userID'";
        $objDB = $this->getObjDB();
        $result = $objDB->query($query);
    }

    protected function getProfileImage() {
        $query = "select profileImage from userprofiles "
                . " where userID = '$this->userID'";
        $objDB = $this->getObjDB();
        $result = $objDB->query($query);
        $data = $result->fetch_object();
        $uri = "users/no-image.png";
        if (!is_null($data->profileImage)) {
            $uri = "users/userimages/$this->userName/$data->profileImage";
        }

        return $uri;
    }

    public static function comparePassowrds($password1, $password2) {
        if (empty($password2)) {
            throw new Exception("Missing password");
        }

        if ($password1 != $password2) {
            throw new Exception("Mismatched password");
        }
    }

    protected function getMemberSince() {
        $query = "select signupDate from users "
                . " where userID = '$this->userID' ";

        $objDB = $this->getObjDB();
        $result = $objDB->query($query);

        $data = $result->fetch_object();

        $memberSince = date("l, dS F, Y", strtotime($data->signupDate));
        return $memberSince;
    }

    protected function getLogin() {
        return $this->loginStatus;
    }

    protected function getIsActive() {
        $query = "select isActive from users "
                . " where userID = '$this->userID' ";
        $objDB = $this->getObjDB();
        $result = $objDB->query($query);

        $data = $result->fetch_object();

        return $data->isActive;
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

    public function activate($actCode) {
        $reg = "/^[a-z0-9]{32}$/i";
        if (!preg_match($reg, $actCode)) {
            throw new Exception("Invalid/Missing Act Code");
        }


        $querySelect = "select userID, resetCode, isActive, signupDate "
                . " from users "
                . " where userID = '$this->userID' "
                . " and resetCode = '$actCode' ";

        ///mysql resource
        $objDB = $this->getObjDB();
        $result = $objDB->query($querySelect);

        if ($objDB->errno) {
            throw new Exception("Failed to select activate user - $objDB->error - $objDB->errno");
        }

        if ($result->num_rows == 0) {
            throw new Exception("Invalid Activation Data");
        }

        $userData = $result->fetch_object();
        if ($userData->isActive) {
            throw new Exception("Account Already activated");
        }

        $now = time();
        $expire = strtotime($userData->signupDate) + (60 * 60 * 24 * 3);

        if ($now > $expire) {
            $queryDelete = "delete from users "
                    . " where userID = '$this->userID' ";
            $resultDelete = $objDB->query($queryDelete);
            if ($objDB->errno) {
                throw new Exception("Failed to delete activate user - $objDB->error - $objDB->errno");
            }

            if ($objDB->affected_rows == 0) {
                throw new Exception("Nothing deleted in delete activate user");
            }
            throw new Exception("Activation Link Expired. Regitser again");
        }

        $queryUpdate = "update users set "
                . " isActive = 1 "
                . " where userID = '$this->userID' ";
        $resultUpdate = $objDB->query($queryUpdate);
        if ($objDB->errno) {
            throw new Exception("Failed to update activate user - $objDB->error - $objDB->errno");
        }

        if ($objDB->affected_rows == 0) {
            throw new Exception("Nothing updated in activate user");
        }
        $queryProfile = "insert into userprofiles "
                . " (profileID, userID) "
                . " values (NULL, $this->userID)";
        $result2 = $objDB->query($queryProfile);
    }

    public function login($remember = FALSE) {

        $querySelect = "select userID, userName, isActive "
                . " from users "
                . " where userName = '$this->userName' "
                . " and password = '$this->password' ";

        ///mysql resource
        $objDB = $this->getObjDB();
        $result = $objDB->query($querySelect);

        if ($objDB->errno) {
            throw new Exception("Failed to select login user - $objDB->error - $objDB->errno");
        }

        if ($result->num_rows == 0) {
            throw new Exception("Login Failed");
        }

        $userData = $result->fetch_object();
        if (!$userData->isActive) {
            throw new Exception("Account pending activation");
        }

        $this->userID = $userData->userID;
        $this->userName = $userData->userName;
        $this->loginStatus = TRUE;

        $strUser = serialize($this);
        $_SESSION['objUser'] = $strUser;

        if ($remember) {
            $expire = time() + (60 * 60 * 24 * 15);
            setcookie("objUser", $strUser, $expire, "/");
        }
    }

    public function logout() {
        if (isset($_SESSION['objUser'])) {
            unset($_SESSION['objUser']);
        }
        if (isset($_COOKIE['objUser'])) {
            setcookie("objUser", "a", 1, "/");
        }
    }

    public function getProfile() {
//        $query = "select up.*, u.email, u.userName, "
//                . " u.signupDate, u.isActive "
//                . " from users as 'u' "
//                . " join userprofiles as 'up' "
//                . " on u.userID = up.userID "
//                . " where u.userID = '$this->userID' ";
        $query = "select up.*, "
                . " u.isActive, u.email "
                . " from users as u "
                . " left join userprofiles as up "
                . " on u.userID = up.userID "
                . " where u.userID = '$this->userID' ";
//        echo($query);
//        die;
//        var_dump($objDB);
        $objDB = $this->getObjDB();
        $result = $objDB->query($query);

        $data = $result->fetch_object();

        $this->firstName = $data->firstName;
        $this->middleName = $data->middleName;
        $this->lastName = $data->lastName;
        $this->email = $data->email;
        $this->contactNumber = $data->contactNumber;
        $this->gender = $data->gender;
        $this->dateOfBirth = $data->dateOfBirth;
        $this->streetAddress = $data->streetAddress;
        $this->city = $data->city;
        $this->state = $data->state;
        $this->countryID = $data->countryID;
    }

    public function updateProfile() {

        $queryUpdate = "update userprofiles set "
                . " firstName = '$this->firstName', "
                . " middleName = '$this->middleName', "
                . " lastName = '$this->lastName', "
                . " contactNumber = '$this->contactNumber', "
                . " gender = '$this->gender', "
                . " dateOfBirth = '$this->dateOfBirth', "
                . " streetAddress = '$this->streetAddress', "
                . " city = '$this->city', "
                . " state = '$this->state', "
                . " countryID = '$this->countryID' "
                . " where userID = '$this->userID' ";
        $objDB = $this->getObjDB();
        $result = $objDB->query($queryUpdate);
    }

    public function updatePassword($newPassword) {
        $objDB = $this->getObjDB();
        $query = "select userID, isActive from users "
                . " where password = '$this->password' ";
        $result = $objDB->query($query);
        if (!$result->num_rows) {
            throw new Exception("Password Authentication Failed");
        }

        $queryUpdate = "update users set "
                . " password = '" . sha1($newPassword) . "' "
                . " where userID = '$this->userID' ";

        $result = $objDB->query($queryUpdate);
    }

    public static function checkPassword($password) {
        $reg = "/^[a-z][a-z0-9]{5,15}$/i";

        if (!preg_match($reg, $password)) {
            throw new Exception("Invalid/Missing Password");
        }
    }
	protected	function generate_password($len=8){
			$abc = "0123456789aAbBcCdDeEfFgGhHiIjJkKlLmMnNoOpPqQrRsStTuUvVwWxXyYzZ0123456789";
			for($i=1; $i<=$len; $i++){
				$passwd .= substr($abc, rand(0, strlen($abc)-1), 1);
			}
			return $passwd;
		}
    public static function isAuthorizedLogIn() {
        if (!isset($_SESSION['objUser'])) {
            throw new Exception("Un-authorized Access");
        }
        $objUser = unserialize($_SESSION['objUser']);

        if (!$objUser->login) {
            throw new Exception("Un-authorized Access");
        }

        if (!$objUser->isActive) {
            throw new Exception("Un-authorized Access");
        }
    }

    public function sendEmail($subject, $msgEmail) {
        require_once 'class.phpmailer.php';

        $mail = new PHPMailer(true);

        try {
            $mail->AddReplyTo('noreply@domain.com', 'Admin Demos');
            $mail->AddAddress($this->email, $this->fullName);
            $mail->SetFrom('noreply@domain.com', 'Admin Demos');
            $mail->Subject = $subject;
            
            $mail->AltBody = 'To view the message, please use an HTML compatible email viewer!'; // optional - MsgHTML will create an alternate automatically
            $mail->MsgHTML($msgEmail);
            $mail->Send();
        } catch (phpmailerException $e) {
//            echo $e->errorMessage(); //Pretty error messages from PHPMailer
            throw $e;
        } catch (Exception $e) {
//            echo $e->getMessage(); //Boring error messages from anything else!
                        throw $e;

        }
    }

}

?>