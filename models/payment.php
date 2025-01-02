<?php


class payment extends DBConnection {
    
    public $payment_id;
    public $payment_date;
    public $payment_amount;
    public $payment_description;
    public $payment_user_id;
    public $payment_category_id;
    public $payment_type;
    public $payment_status;
    public $customer_id;
    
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
    
    
    
    public function get_pay($types=0){
        $objDB = self::objDB();
        
        $query = "select * from payments where payment_type='$types' ORDER BY payment_id  DESC";
        
        echo $query;
        die;
        exit;
        $result = $objDB->query($query);
        
                $payments = array();

        while($payment = $result->fetch_object()){
            $temp = new payment();
            $temp->payment_id = $payment->payment_id;
            $temp->payment_user_id = $payment->payment_user_id;
            $temp->customer_id = $payment->customer_id;
            $temp->payment_category_id = $payment->payment_category_id;
            $temp->payment_type = $payment->payment_type;
            $temp->payment_date = $payment->payment_date;
            $temp->payment_amount = $payment->payment_amount;
			$temp->payment_description = $payment->payment_description;
			$temp->payment_status = $payment->payment_status;
			
            $payments[] = $temp;
        }
        
        return $payments;
    }

    private function set_payment_id($payment_id) {

        if (!is_numeric($payment_id) || $payment_id <= 0) {
            throw new Exception("Invalid/Missing Payment ID");
        }
        $this->payment_id = $payment_id;
    }

    private function get_payment_id() {
        return $this->payment_id;
    }
	
	private function setcustomer_id($customer_id) {
       

         if (!is_numeric($customer_id)) {
            throw new Exception("Invalid/Missing Customer");
        }
		
				 $this->customer_id = $customer_id;
				
       
    }

    private function getcustomer_id() {
        return $this->customer_id;
    }
	
	private function setpayment_status($payment_status) {
       

         if (!is_numeric($payment_status)) {
            throw new Exception("Invalid/Missing status");
        }
		
				 $this->payment_status = $payment_status;
				
       
    }

    private function getpayment_status() {
        return $this->payment_status;
    }
	private function set_payment_date($payment_date) {

        if (is_null($payment_date)) {
            throw new Exception("Invalid/Missing date");
        }
        $this->payment_date = $payment_date;
    }

    private function get_payment_date() {
        return $this->payment_date;
    }
	
	
	
	private function set_payment_type($payment_type) {

        if (is_null($payment_type) ) {
            throw new Exception("Invalid/Missing type");
        }
        $this->payment_type = $payment_type;
    }

    private function get_payment_type() {
        return $this->payment_type;
    }
	
	private function set_payment_category_id($payment_category_id) {

       if (!is_numeric($payment_category_id)) {
            throw new Exception("Invalid/Missing category");
        }
        $this->payment_category_id = $payment_category_id;
    }

    private function get_payment_category_id() {
        return $this->payment_category_id;
    }
	
	public function getpayment_category() {

        $objDB = $this->objDB();
        $query = "select category_name from payment_category "
                . " where payment_category_id = '$this->payment_category_id'";

        $result = $objDB->query($query);
        if (!$result->num_rows) {
            return "";
        }
        $data = $result->fetch_object();
        return $data->category_name;
    }
	
	public function getpayment_user() {

        $objDB = $this->objDB();
        $query = "select userName from users "
                . " where user_id = '$this->payment_user_id'";

        $result = $objDB->query($query);
        if (!$result->num_rows) {
            return "";
        }
        $data = $result->fetch_object();
        return $data->userName;
    }

	
	private function set_payment_amount($payment_amount) {

         if (is_null($payment_amount) ) {
            throw new Exception("Invalid/Missing amount");
        }
        $this->payment_amount = $payment_amount;
    }

    private function get_payment_amount() {
        return $this->payment_amount;
    }
	
	
	
	private function set_payment_description($payment_description) {

        
        $this->payment_description = $payment_description;
    }

    private function get_payment_description() {
        return $this->payment_description;
    }
	
	
	
	private function set_payment_user_id($payment_user_id) {
	
         if (is_null($payment_user_id) ) {
            throw new Exception("Invalid/Missing user");
        }
        $this->payment_user_id = $payment_user_id;
    }

    private function get_payment_user_id() {
        return $this->payment_user_id;
    }
	
	
	
    
    public function get_payments($types=0){
        $objDB = self::objDB();
        
        $query = "select * from payments where payment_type='$types' ORDER BY payment_id  DESC";
        
		echo $query;
		die;
		exit;
        $result = $objDB->query($query);
        
                $payments = array();

        while($payment = $result->fetch_object()){
            $temp = new payment();
            $temp->payment_id = $payment->payment_id;
            $temp->payment_user_id = $payment->payment_user_id;
			$temp->customer_id = $payment->customer_id;
            $temp->payment_category_id = $payment->payment_category_id;
            $temp->payment_type = $payment->payment_type;
            $temp->payment_date = $payment->payment_date;
			$temp->payment_amount = $payment->payment_amount;
			$temp->payment_description = $payment->payment_description;
			$temp->payment_status = $payment->payment_status;
			
            $payments[] = $temp;
        }
        
        return $payments;
    }
    
    
    
    
	
	public static function get_payments_customer_id($customer_id,$config	=	array()){
		
		
		
		if(!isset($customer_id) and $customer_id==0) {
            throw new Exception("Customer is Missing ");
        } 
		
		
        $objDB = self::objDB();
        
        $query = "select * from payments where customer_id='$customer_id'";
        extract($config);
		if(isset($range) and $range=='yes'){
			$query	.=	"and payment_date between '$start_date' and '$end_date'";
			}
		
        $result = $objDB->query($query);
        
                $payments = array();

        while($payment = $result->fetch_object()){
            $temp = new payment();
            $temp->payment_id = $payment->payment_id;
            $temp->payment_user_id = $payment->payment_user_id;
			$temp->customer_id = $payment->customer_id;
            $temp->payment_category_id = $payment->payment_category_id;
            $temp->payment_type = $payment->payment_type;
            $temp->payment_date = $payment->payment_date;
			$temp->payment_amount = $payment->payment_amount;
			$temp->payment_description = $payment->payment_description;
			$temp->payment_status = $payment->payment_status;
			
			
            $payments[] = $temp;
        }
        
        return $payments;
    }
	
	function get_payment_meta($payment_id){
		 $objDB = self::objDB();
		$query = "SELECT * FROM `payment_meta` WHERE `payment_id`='$payment_id'";
        	$result_meta = $objDB->query($query);
        
               
			$temp	=	array();
			while($payment_meta = $result_meta->fetch_object()){
			   
			   
				$temp[$payment_meta->meta_key] = $payment_meta->meta_value;
				
			}
			return $temp;
		}
	
	
	function get_payment_meta_purchase_id($purchase_id){
		 $objDB = self::objDB();
		$query = "SELECT * FROM `payment_meta` WHERE `meta_key`='purchase_id_payment' and  `meta_value`='$purchase_id'";
        	$result_meta = $objDB->query($query);
        
               
			$payment_meta = $result_meta->fetch_object();
			   
			   
				return $payment_meta->payment_id;
			
		}
		
		function get_payment_meta_order_id($order_id){
		 $objDB = self::objDB();
		$query = "SELECT * FROM `payment_meta` WHERE `meta_key`='order_id_payment' and  `meta_value`='$order_id'";
        	$result_meta = $objDB->query($query);
        
               
			$payment_meta = $result_meta->fetch_object();
			   
			   
				return $payment_meta->payment_id;
			
		}
	
	
    public static function get_balance_sheet_payments($config	=	array()){
		
		
		
		extract($config);
		
		$where	=	array();
		
		if($action=='search'){
			
			
			
			if($payment_status!=''){
				
				$where[]	=	" payment_status='".$payment_status."' ";
			}
			
			if(!empty($payment_user_id)){
				$where[]	=	" payment_user_id='".$payment_user_id."' ";
			}
			
			if(!empty($branch_id)){
				$where[]	=	" branch_id='".$branch_id."' ";
			}
			
			if(!empty($payment_category_id)){
				$where[]	=	" payment_category_id='".$payment_category_id."' ";
			}
			if(!empty($payment_category_id_i)){
				$where[]	=	" payment_category_id='".$payment_category_id_i."' ";
			}
			
			if($payment_type!=''){
				$where[]	=	" payment_type='".$payment_type."' ";
			}
			
			
			
			
			
			
			if(count($where)>0){
				$where	=	"where ".implode(" and ",$where);
			}
			
			
		}
        
		
		$objDB = self::objDB();
        $query = "select * from payments $where";
        
        $result = $objDB->query($query);
        
                $payments = array();

        while($payment = $result->fetch_object()){
            $temp = new payment();
            $temp->payment_id = $payment->payment_id;
            $temp->payment_user_id = $payment->payment_user_id;
			$temp->customer_id = $payment->customer_id;
            $temp->payment_category_id = $payment->payment_category_id;
            $temp->payment_type = $payment->payment_type;
            $temp->payment_date = $payment->payment_date;
			$temp->payment_amount = $payment->payment_amount;
			$temp->payment_description = $payment->payment_description;
			$temp->payment_status = $payment->payment_status;
			
            $payments[] = $temp;
        }
        
        return $payments;
    }
	
	public function get_payment_by_month($month, $year,$type=0){
			$query		=	"SELECT sum(payment_amount) as total_amount FROM `payments` where `payment_type`='$type' and year(payment_date)='$year'  and  month(payment_date)='$month'";
			
			
			$objDB = self::objDB();
        
       
        
		
        $result = $objDB->query($query);
        
          if ($objDB->errno) {
            throw new Exception("Failed to Add Payment - $objDB->error - $objDB->errno");
        } 
		
		$payment = $result->fetch_object() ; 
		if($payment->total_amount>0) {  
            return $payment->total_amount;}else{return 0;}
        
		}
	
	 public  function get_payment(){
        $objDB = self::objDB();
       
        $query = "select * from payments where payment_id='$this->payment_id'";
        
		
        $result = $objDB->query($query);
        
                

       		$payment = $result->fetch_object();
            
            $this->payment_id = $payment->payment_id;
            $this->payment_user_id = $payment->payment_user_id;
			$this->customer_id = $payment->customer_id;
            $this->payment_category_id = $payment->payment_category_id;
            $this->payment_type = $payment->payment_type;
            $this->payment_date = $payment->payment_date;
			$this->payment_amount = $payment->payment_amount;
			$this->payment_description = $payment->payment_description;
			$this->payment_status = $payment->payment_status;
			
        
        
    }
	
	
	
	
	public function add_payment() {
       

        $objDB = $this->objDB();

        $signupDate = date("Y-m-d H:i:s");
        $queryInsert = "insert into payments "
                . " (payment_id, payment_user_id,customer_id, payment_category_id, payment_type, payment_date, payment_amount,payment_description,payment_created) "
                . " values  "
                . " (NULL,'$this->payment_user_id', ' $this->customer_id', '$this->payment_category_id', '$this->payment_type', "
                . "  '$this->payment_date','$this->payment_amount','$this->payment_description','$signupDate')";

        $result = $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to Add Payment - $objDB->error - $objDB->errno");
        }

        $this->payment_id = $objDB->insert_id;
    }
	
	
	
	public function update_payment() {
       

        $objDB = $this->objDB();

       
        $queryInsert = "update payments set 
					`payment_user_id`='$this->payment_user_id', 
					`customer_id`='$this->customer_id',
					`payment_category_id`='$this->payment_category_id',
					
					`payment_date`='$this->payment_date',
					`payment_amount`='$this->payment_amount',
					`payment_description`='$this->payment_description'
				   where	`payment_id`='$this->payment_id'
				   ";

        $result = $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to Update Payment - $objDB->error - $objDB->errno");
        }

        
    }
	
	
	public function add_purchase_payment_meta($net_user_id,$payment_id,$purchase_id) {
		
		
       

        $objDB = $this->objDB();

        $signupDate = date("Y-m-d H:i:s");
        $queryInsert = "INSERT INTO `payment_meta` (`id`, `user_id`, `payment_id`, `meta_key`, `meta_value`, `created`, `updated`) VALUES (NULL, '$net_user_id', '$payment_id', 'purchase_id_payment', '$purchase_id', '$signupDate', NULL);";

        $result = $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to Add net users payments - $objDB->error - $objDB->errno");
        }

       
    }
	
	
	public function add_order_payment_meta($net_user_id,$payment_id,$purchase_id) {
		
		
       

        $objDB = $this->objDB();

        $signupDate = date("Y-m-d H:i:s");
        $queryInsert = "INSERT INTO `payment_meta` (`id`, `user_id`, `payment_id`, `meta_key`, `meta_value`, `created`, `updated`) VALUES (NULL, '$net_user_id', '$payment_id', 'order_id_payment', '$purchase_id', '$signupDate', NULL);";

        $result = $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to Add Order payments - $objDB->error - $objDB->errno");
        }

       
    }
	
	
	 public static function get_categories($types=0){
        $objDB = self::objDB();
        
        $query = "select * from payment_category where category_type='$types'";
        
		
        $result = $objDB->query($query);
        
                $categories = array();

        while($category = $result->fetch_object()){
            $temp = new stdClass;
            $temp->payment_category_id = $category->payment_category_id;
            $temp->payment_user_id = $category->user_id;
            $temp->category_name = $category->category_name;
            $temp->category_type = $category->category_type;
            $categories[] = $temp;
        }
        
        return $categories;
    }
	
	
	public function add_category($post=	array()) {
		
		extract($post);
       

        $objDB = $this->objDB();

        $signupDate = date("Y-m-d H:i:s");
        $queryInsert = "insert into payment_category "
                . " (payment_category_id, user_id, category_name, category_type,created) "
                . " values  "
                . " (NULL, '$user_id', '$category_name', '$category_type','$signupDate')";

        $result = $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to Add category - $objDB->error - $objDB->errno");
        }

       
    }
	
	
	public function add_purchase($post	=	array()) {
       

        $objDB = $this->objDB();
		extract($post);
        $signupDate = date("Y-m-d H:i:s");
        $queryInsert = "insert into purchase  (
												purchase_id,
												user_id,
												customer_id,
												purchaseDdate,
												purchase_title,
												description,
												quantity,
												price,
												gate_pass,
												gross_amount,
												credit,
												balance,
												purchasestatus,
												size,
												created
												)values(
												NULL,
												'$user_id',
												'$customer_id',
												'$purchaseDdate',
												'$purchase_title',
												'$description',
												'$quantity',
												'$rate',
												'$gate_pass',
												'$gross_amount',
												'$credit',
												'$balance',
												'new',
												'$size',
												'$signupDate'
												)";

        $result = $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to Add Purchase - $objDB->error - $objDB->errno");
        }

        return $objDB->insert_id;
    }
	
	public function update_purchase($post	=	array(),$purchase_id) {
       

        $objDB = $this->objDB();
		extract($post);
        $signupDate = date("Y-m-d H:i:s");
        $queryInsert = "update purchase set
												`customer_id`='$customer_id',
												`purchaseDdate`='$purchaseDdate',
												`purchase_title`='$purchase_title',
												`description`='$description',
												`quantity`='$quantity',
												`price`='$rate',
												`gate_pass`='$gate_pass',
												`gross_amount`='$gross_amount',
												`credit`='$credit',
												`balance`='$balance',
												`size`='$size'
												where `purchase_id`='$purchase_id'
												";

        $result = $objDB->query($queryInsert);

        if ($objDB->errno) {
            throw new Exception("Failed to update Purchase - $objDB->error - $objDB->errno");
        }

        return $objDB->insert_id;
    }
	
	
	function get_purchases($customer_id	=	0){
		
		if($customer_id>0){
			$where	=	" where	customer_id='$customer_id'	";
			}else{
			$where	=	"";	
				}
		
		$query	=	"SELECT * FROM  purchase $where order by purchase_id desc";


		
        $objDB = self::objDB();
       

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get purchase - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("Purchase(s) Not Found");
        }

        $orders = array();
        while ($data = $result->fetch_object()) {

//            
//            echo("<pre>");
//            print_r($data);
//            echo("</pre>");
            	$temp = new stdClass();
			
				$temp->purchase_id = $data->purchase_id;
				$temp->purchaseDdate = $data->purchaseDdate;
				$temp->purchase_title = $data->purchase_title;
				$temp->user_id = $data->user_id;
				$temp->description = $data->description;
				$temp->quantity = $data->quantity;
				$temp->price = $data->price;
				$temp->gate_pass = $data->gate_pass;
				$temp->gross_amount = $data->gross_amount;
				$temp->credit = $data->credit;
				$temp->balance = $data->balance;
				$temp->size = $data->size;
				$temp->purchasestatus = $data->purchasestatus;
				$temp->customer_id = $data->customer_id;
				
				
            
			
            $orders[] = $temp;
        }
//        
//        echo("<pre>");
//        print_r($products);
//        echo("</pre>");
//        die;
        return $orders;
    
		
		}
		
		
		
	function get_purchase_detail($purchase_id){
		
		$query	=	"SELECT * FROM  purchase where purchase_id='$purchase_id'";


		
        $objDB = self::objDB();
       

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get purchase - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("Purchase(s) Not Found");
        }

       
			$data = $result->fetch_object();
//            
//            echo("<pre>");
//            print_r($data);
//            echo("</pre>");
            	$temp = new stdClass();
			
				$temp->purchase_id = $data->purchase_id;
				$temp->purchaseDdate = $data->purchaseDdate;
				$temp->purchase_title = $data->purchase_title;
				$temp->user_id = $data->user_id;
				$temp->description = $data->description;
				$temp->quantity = $data->quantity;
				$temp->price = $data->price;
				$temp->gate_pass = $data->gate_pass;
				$temp->gross_amount = $data->gross_amount;
				$temp->credit = $data->credit;
				$temp->balance = $data->balance;
				$temp->size = $data->size;
				$temp->purchasestatus = $data->purchasestatus;
				$temp->customer_id = $data->customer_id;
				
				
            
			
          
       
        return $temp;
    
		
		}
		
		
		function get_purchase_payments($purchase_id){
			
			$query	=	"SELECT payments.*, purchase.*,payment_meta.* FROM payments
LEFT JOIN payment_meta ON payments.payment_id = payment_meta.payment_id
LEFT JOIN purchase ON purchase.purchase_id = payment_meta.meta_value where payment_meta.meta_key='purchase_id_payment' and  payment_meta.meta_value='$purchase_id' and  purchase.purchase_id='$purchase_id' order by payments.payment_id desc";

 		$objDB = self::objDB();
        $result = $objDB->query($query);
        
               
		if ($objDB->errno) {
					throw new Exception("Failed to  get payment Purchase - $objDB->error - $objDB->errno");
				}
      		

 	$payments = array();

        while($net_u = $result->fetch_object()){
			
            $temp = new stdClass;
			
            
			$temp->payment_id 			= 		$net_u->payment_id;
			$temp->payment_user_id 		= 		$net_u->payment_user_id;
			$temp->payment_status 		= 		$net_u->payment_status;
			$temp->payment_date 		= 		$net_u->payment_date;
			$temp->payment_amount 		= 		$net_u->payment_amount;
			$temp->payment_description 	= 		$net_u->payment_description;
			$temp->payment_created 		= 		$net_u->payment_created;
            $payments[] 				= 		$temp;
       
		}
        return $payments;
    }
		function get_orderby_customer_id($customer_id){
		
		$query	=	"SELECT sum(credit) as total_credit, sum(gross_amount) as total_gross_amount, sum(balance) as total_balance  FROM purchase  where `customer_id`='$customer_id'";
		
		
		
		$objDB = self::objDB();
        

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get Purchase Total - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("Purchase(s) Not Found");
        }

        
        $data = $result->fetch_object();

//            
//            echo("<pre>");
//            print_r($data);
//            echo("</pre>");
           		$temp = new stdClass();
            	$temp->total_credit 		= $data->total_credit;
				$temp->total_gross_amount 	= $data->total_gross_amount;
				$temp->total_balance 		= $data->total_balance;
				
            
			
            return $temp;
       
		}
		
		
		function get_order_payments($order_id){
			
			$query	=	"SELECT payments.*, payment_meta.* FROM payments
LEFT JOIN payment_meta ON payments.payment_id = payment_meta.payment_id
where payment_meta.meta_key='order_id_payment' and  payment_meta.meta_value='$order_id'  order by payments.payment_id desc";

 		$objDB = self::objDB();
        $result = $objDB->query($query);
        
               
		if ($objDB->errno) {
					throw new Exception("Failed to  get payment for Orders - $objDB->error - $objDB->errno");
				}
      		

 	$payments = array();

        while($net_u = $result->fetch_object()){
			
            $temp = new stdClass;
			
            
			$temp->payment_id 			= 		$net_u->payment_id;
			$temp->payment_user_id 		= 		$net_u->payment_user_id;
			$temp->payment_status 		= 		$net_u->payment_status;
			$temp->payment_date 		= 		$net_u->payment_date;
			$temp->payment_amount 		= 		$net_u->payment_amount;
			$temp->payment_description 	= 		$net_u->payment_description;
			$temp->payment_created 		= 		$net_u->payment_created;
            $payments[] 				= 		$temp;
       
		}
        return $payments;
    }
	
	
	function get_payment_by_customer_id($customer_id){
		
		$query	=	"SELECT sum(payment_amount) as payment_amount FROM payments  where `customer_id`='$customer_id'";
		
		
		
		$objDB = self::objDB();
        

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get payments  - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("payments(s) Not Found");
        }

        
        $data = $result->fetch_object();


				
            
			if($data->payment_amount>0){
            return $data->payment_amount;}else{
				return 0;
				}
       
		}
		
		function delete_payment($payment_id) {
        $objDB = self::objDB();
        
		

       
        $update = "delete from payments  where payment_id='$payment_id'";

//        echo($update);
//        die;
        $result2 = $objDB->query($update);

        if ($objDB->errno) {
            throw new Exception("Error in Deleting - $objDB->errno - $objDB->error");
        }
		
		
    }
	
	
	function delete_purchase($purchase_id) {
        $objDB = self::objDB();
        
		
		 $queryi	=	"delete from `purchase` WHERE `purchase_id`='$purchase_id'";


		
       
        

        $resulti = $objDB->query($queryi);

        if ($objDB->errno) {
            throw new Exception("Select Get orders Items - $objDB->errno - $objDB->error");
        }

       

        
//        echo($update);
//        die;
        
		
		$query = "SELECT * FROM `payment_meta` WHERE `meta_key`='purchase_id_payment' and  `meta_value`='$purchase_id'";
        	$result_meta = $objDB->query($query);
        
               
			$payment_meta = $result_meta->fetch_object();
			   
			   
			$payment_id	=	 $payment_meta->payment_id;
			
			 $update1 = "delete from payments  where payment_id='$payment_id'";
			 $result3 = $objDB->query($update1);
			 $update2 = "delete from  `payment_meta` WHERE `meta_key`='purchase_id_payment' and  `meta_value`='$purchase_id'";

//        echo($update);
//        die;
        $result4 = $objDB->query($update2);

        if ($objDB->errno) {
            throw new Exception("Error in Deleting - $objDB->errno - $objDB->error");
        }
    }
    // works in local only
    public function get_total_sales() {
        $objDB = self::objDB();
        $query = "SELECT SUM(gross_amount) as total_sales FROM orders";
        $result = $objDB->query($query);
        $data = $result->fetch_object();
        return $data->total_sales;
    }
    
    public function get_total_purchases() {
        $objDB = self::objDB();
        $query = "SELECT SUM(gross_amount) as total_purchases FROM purchase";
        $result = $objDB->query($query);
        $data = $result->fetch_object();
        return $data->total_purchases;
    }
    
    public function get_total_sales_credits() {
        $objDB = self::objDB();
        $query = "SELECT SUM(credit) as total_credits FROM orders";
        $result = $objDB->query($query);
        $data = $result->fetch_object();
        return $data->total_credits;
    }
    
    public function get_total_sales_balance() {
        $objDB = self::objDB();
        $query = "SELECT SUM(balance) as total_balance FROM orders";
        $result = $objDB->query($query);
        $data = $result->fetch_object();
        return $data->total_balance;
    }
    
    public function get_total_purchases_credits() {
        $objDB = self::objDB();
        $query = "SELECT SUM(credit) as total_credits FROM purchase";
        $result = $objDB->query($query);
        $data = $result->fetch_object();
        return $data->total_credits;
    }
    
    public function get_total_purchases_balance() {
        $objDB = self::objDB();
        $query = "SELECT SUM(balance) as total_balance FROM purchase";
        $result = $objDB->query($query);
        $data = $result->fetch_object();
        return $data->total_balance;
    }
}
?>