<?php


class branch extends DBConnection {
	
    public $branch_id;
    public $branch_name;
    public $branch_owner;
    public $branch_address;
    public $branch_phone;
	
	public function __construct() {
        
    }
	
	
	
    public function __set($name, $value) {
        $method = "set$name";
        if (!method_exists($this, $method)) {
            throw new Exception("SET Property $name does not exist");
        }
        $this->$method($value);
    }

    public function __get($name) {
        $method = "get$name";
        if (!method_exists($this, $method)) {
            throw new Exception("GET Property $name does not exist");
        }
        return $this->$method();
    }

    private function set_branch_id($branch_id) {

        if (!is_numeric($branch_id) || $branch_id <= 0) {
            throw new Exception("Invalid/Missing Branch ID");
        }
        $this->branch_id = $branch_id;
    }

    private function get_branch_id() {
        return $this->branch_id;
    }
	
	
	private function set_branch_name($branch_name) {

       
        $this->branch_name = $branch_name;
    }

    private function get_branch_name() {
        return $this->branch_name;
    }
	
	
	
	
	private function set_branch_owner($branch_owner) {

        
        $this->branch_owner = $branch_owner;
    }

    private function get_branch_owner() {
        return $this->branch_owner;
    }
	
	
	
	private function set_branch_address($branch_address) {

        
        $this->branch_address = $branch_address;
    }

    private function get_branch_address() {
        return $this->branch_address;
    }
	
	
	
	private function set_branch_phone($branch_phone) {

         
        $this->branch_phone = $branch_phone;
    }

    private function get_branch_phone() {
        return $this->branch_phone;
    }
	
	
	
    
    public static function get_branches(){
        $objDB = self::objDB();
        
        $query = "select * from branches";
        
		
        $result = $objDB->query($query);
        
                $branches = array();

        while($branch = $result->fetch_object()){
            $temp = new branch();
            $temp->branch_id = $branch->branch_id;
            $temp->branch_name = $branch->branch_name;
            $temp->branch_owner = $branch->branch_owner;
            $temp->branch_address = $branch->branch_address;
            $temp->branch_phone = $branch->branch_phone;
            $branches[] = $temp;
        }
        
        return $branches;
    }
	
	 public  function set_branch_data(){
        $objDB = self::objDB();
       
        $query = "select * from branches where branch_id='$this->branch_id'";
        
		
        $result = $objDB->query($query);
        
                $branches = array();

       $branch = $result->fetch_object();
            
            $this->branch_name = $branch->branch_name;
            $this->branch_owner = $branch->branch_owner;
            $this->branch_address = $branch->branch_address;
            $this->branch_phone = $branch->branch_phone;
        
        
    }
	
	
	public function add_branch() {
       

        $objDB = $this->objDB();

        $signupDate = date("Y-m-d H:i:s");
        $queryInsert = "insert into branches "
                . " (branch_id, branch_name, branch_owner, branch_address, branch_phone, branch_created) "
                . " values  "
                . " (NULL, '$this->branch_name', '$this->branch_owner', '$this->branch_address', "
                . "  '$this->branch_phone','$signupDate')";

        $result = $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to Add User - $objDB->error - $objDB->errno");
        }

        $this->branch_id = $objDB->insert_id;
    }
}










?>