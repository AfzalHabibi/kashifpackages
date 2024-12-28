<?php
require_once 'DBConnection.php';

 class DataModel extends DBConnection {

    //put your code here

    public static function getCountries($countryID = 0) {
        $objDB = self::objDB();
        $query = "select * from countries";
        $result = $objDB->query($query);

        $output = "";
        $output .= "<select id='countryID' name='countryID'>";
        $output .= "<option value=''>---Country---</option>";

        while ($data = $result->fetch_object()) {
            $output .= "<option value='$data->countryID' ";

            if ($data->countryID == $countryID) {
                $output .= " selected";
            }
            $output .= ">$data->countryName</option>";
        }

        $output .= "</select>";
        echo($output);
    }
	
	function get_order($order_id){
		
		$query	=	"SELECT users.*, orders.*,addresses.* FROM users
LEFT JOIN orders ON users.userID = orders.userID
LEFT JOIN addresses ON orders.addressID = addresses.addressID where orders.orderID='$order_id'";
		
		
		
		$objDB = self::objDB();
        

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get order single - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("Orders(s) Not Found");
        }

        
        $data = $result->fetch_object();

//            
//            echo("<pre>");
//            print_r($data);
//            echo("</pre>");
           		 $temp = new stdClass();
            	$temp->email = $data->email;
			
				$temp->userID = $data->userID;
				$temp->userName = $data->userName;
				$temp->email = $data->email;
				$temp->orderID = $data->orderID;
				$temp->orderDdate = $data->orderDdate;
				$temp->orderSstatus = $data->orderSstatus;
				$temp->addressID = $data->addressID;
				$temp->firstName = $data->firstName;
				$temp->middleName = $data->middleName
;				$temp->lastName = $data->lastName;
				$temp->streetAddress = $data->streetAddress;
				$temp->city = $data->city;
				$temp->state = $data->state;
				$temp->contactNumber  = $data->contactNumber ;
				
            
			
            return $temp;
       
		}
		
		function get_order_items($order_id){
		
		$query	=	"SELECT * FROM `orderitems` WHERE `orderID`='$order_id'";


		
        $objDB = self::objDB();
        

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get orders Items - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("Orders Item(s) Not Found");
        }

        $items = array();
        while ($data = $result->fetch_object()) {

//            
//            echo("<pre>");
//            print_r($data);
//            echo("</pre>");
            $temp = new stdClass();
            	$temp->orderItemID = $data->orderItemID;
			
				$temp->orderID = $data->orderID;
				$temp->productID = $data->productID;
				$temp->unitPrice = $data->unitPrice;
				$temp->quantity = $data->quantity;
				
				
            
			
            $items[] = $temp;
        }
//        
//        echo("<pre>");
//        print_r($products);
//        echo("</pre>");
//        die;
        return $items;
    
		
		}
		
		
		 public function add_slider($post	=	array()) {
		 
		 
		 $objDB = self::objDB();
		
		extract($post);
      
        
       $query = "INSERT INTO `sliders` (				`slider_id`,
													`title`,
													`link`
													)
													VALUES (
													NULL, 
													'$title',
													'$link'
														)";



        $resultAddress = $objDB->query($query);
        
		if ($objDB->errno) {
            throw new Exception("Failed to Add slider - $objDB->error - $objDB->errno");
        }
		
		
		$slider_id = $objDB->insert_id;
		
		return	$slider_id;
        
    }
	
	
	
	
	
     function setsliderImage($profileImage,$slider_id) {
//        echo("<pre>");
//        print_r($profileImage);
//        echo("</pre>");
//        if($profileImage['error'] == 4){
//            throw new Exception("*File Missing");
//        }

        extract($profileImage);
        

        if ($size > 5000000) {
            throw new Exception("*Max File Size allowed is 5 Mb");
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
        
        $pathInfo = pathinfo($name);
        extract($pathInfo);
        $fileName = $slider_id . "." . $extension;
        
        
        $strPath = $_SERVER['DOCUMENT_ROOT'] . "/shopping_site/upload/slider/$slider_id/$fileName";
        if(!is_dir($_SERVER['DOCUMENT_ROOT'] . "/shopping_site/upload/slider/$slider_id/$slider_id")){
            
            if(!mkdir($_SERVER['DOCUMENT_ROOT'] . "/shopping_site/upload/slider/$slider_id/")){
                throw new Exception("Failed to create folder $slider_id");
            }
        }
        
        $result = move_uploaded_file($tmp_name, $strPath);
        if(!$result){
            throw new Exception("*Faield to upload file");
        }
    }
	
	function get_sliders(){
		
		$query	=	"SELECT * FROM `sliders`";


		
        $objDB = self::objDB();
        

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get slider Items - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("Slider(s) Not Found");
        }

        $items = array();
        while ($data = $result->fetch_object()) {

//            
//            echo("<pre>");
//            print_r($data);
//            echo("</pre>");
            $temp = new stdClass();
            	$temp->title = $data->title;
			
				$temp->link = $data->link;
				$temp->slider_id = $data->slider_id;
				
				
            
			
            $items[] = $temp;
        }
//        
//        echo("<pre>");
//        print_r($products);
//        echo("</pre>");
//        die;
        return $items;
    
		
		}
		
		
	function update($table_name	=	'',$where	=	array(),$array=array()) {
		
		
        if (empty($table_name)) {
            throw new Exception("Table name is missing ");
        }
		
		if (empty($where)) {
            throw new Exception("Where Condintion is missing ");
        }
		
		if (empty($array)) {
            throw new Exception("Fields Array is missing");
        }
        /*Assuming array keys are = to database fileds*/
        if (count($array) > 0) {
            foreach ($array as $key => $value) {

                $updates[] = "$key = '$value'";
            }
        }
        $implodeArray = implode(', ', $updates);
		
		if (count($where) > 0) {
            foreach ($where as $key => $value) {

                $wheres[] = "$key = '$value'";
            }
        }
        $implodewheres = implode(' AND ', $wheres);
		
		$where_key	=	 key($where);
		$where_value	=	 $where[$where_key];
		
		
        $query = "UPDATE $table_name SET $implodeArray WHERE $implodewheres";
		
		 $objDB = self::objDB();
        

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get $table_name details - $objDB->errno - $objDB->error");
        }
       
}

}

?>