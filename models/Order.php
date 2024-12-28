<?php


class Order extends DBConnection {
    
    public static function placeOrder($objUser, $post=array(), $objCart) {
        
        $objDB = self::objDB();
		
		extract($post);
        
        $user_id	=	 $objUser->user_id;

        if ($invoice!=0) {
        	$invoiceNumber 	=	$invoiceNumber;
        }else{
        	$invoiceNumber 	=	0;
        }
       
       
        //with addressID and objUser->userID
        $orderDate = date("Y-m-d H:i:s");
        $queryInsertOrder = "INSERT INTO `orders` (`orderID`,
													`userID`,
													`orderDdate`,
													`delivery_date`,
													`description`,
													`quantity`,
													`gate_pass`,
													`gross_amount`,
													`credit`,
													`balance`,
													`orderSstatus`,
													`customer_id`,
													`po`,
													`invoiceNumber`,
													`date_order`
													) VALUES (
													NULL,
													'$user_id',
													'$orderDate',
													'$delivery_date',
													'$description',
													'$total_quantity',
													'$gate_pass',
													'$gross_amount',
													'0',
													'$gross_amount',
													'new',
													'$customer_id',
													'$po',
													'$invoiceNumber',
													'$date_order'
													)";
        $resultOrder = $objDB->query($queryInsertOrder);
        $order_id = $objDB->insert_id;
        if ($objDB->errno) {
            throw  new Exception("Failed to Add order - $objDB->error - $objDB->errno");
        }
		
		
        foreach ($objCart->items as $item) {
			
		$query=		"update products set quantity = (quantity - '$item->quantity')  where productID ='$item->itemID'
       ";
			 $objDB->query($query);
			
            $queryInsertOrderItem = "INSERT INTO `orderitems` (`orderItemID`, `orderID`, `productID`, `unitPrice`, `quantity`, `unit`) VALUES (NULL, '$order_id', '$item->itemID', '$item->price', '$item->quantity', '$item->unit')";
            $resultItem = $objDB->query($queryInsertOrderItem);
        }
		
		 if ($objDB->errno) {
           throw new Exception("Failed to Add item - $objDB->error - $objDB->errno");
        }
		
		return $order_id;
		
		
    }
	
	
    public static function placequotation($objUser, $post=array(), $objCart) {
        
        $objDB = self::objDB();
		
		extract($post);
        
		$user_id	=	 $objUser->user_id;
       	
		$delivery_date 	=	0;
		$total_quantity 	=	0;
		$gate_pass  	=	0;
		$gross_amount 	=	0;
		
       
        //with addressID and objUser->userID
        $orderDate = date("Y-m-d H:i:s");
        $queryInsertOrder = "INSERT INTO `orders` (`orderID`,
													`userID`,
													`orderDdate`,
													`delivery_date`,
													`description`,
													`quantity`,
													`gate_pass`,
													`gross_amount`,
													`credit`,
													`balance`,
													`orderSstatus`,
													`customer_id`,
													`date_order`
													) VALUES (
													NULL,
													'$user_id',
													'$orderDate',
													'$delivery_date',
													'$description',
													'$total_quantity',
													'$gate_pass',
													'$gross_amount',
													'0',
													'$gross_amount',
													'quotation',
													'$customer_id',
													'$date_order'
													)";
        $resultOrder = $objDB->query($queryInsertOrder);
        $order_id = $objDB->insert_id;
        if ($objDB->errno) {
            throw  new Exception("Failed to Add order - $objDB->error - $objDB->errno");
        }
		
		
        foreach ($objCart->items as $item) {
			
		
			
            $queryInsertOrderItem = "INSERT INTO `orderitems` (`orderItemID`, `orderID`, `productID`, `unitPrice`, `quantity`, `unit`, `p_desc`) VALUES (NULL, '$order_id', '$item->itemID', '$item->price', '$item->quantity', '$item->unit', '$item->p_desc')";
            $resultItem = $objDB->query($queryInsertOrderItem);
        }
		
		 if ($objDB->errno) {
           throw new Exception("Failed to Add item - $objDB->error - $objDB->errno");
        }
		
		return $order_id;
		
		
    }
	
	
	
    public static function placequotation_order($objUser, $post=array(), $objCart) {
        
        $objDB = self::objDB();
		
		extract($post);
        
        $user_id	=	 $objUser->user_id;
       
       
        //with addressID and objUser->userID
        $orderDate = date("Y-m-d H:i:s");
        $queryInsertOrder = "UPDATE `orders` SET 	
													`delivery_date`='$delivery_date',
													`description`='$description',
													`quantity`='$total_quantity',
													`gate_pass`='$gate_pass',
													`gross_amount`='$gross_amount',
													`balance`='$gross_amount',
													`po`='$po',
													`date_order`='$date_order',
													`orderSstatus`='$orderSstatus'
													where orderID='$order_id'
													";
        $resultOrder = $objDB->query($queryInsertOrder);
        
        if ($objDB->errno) {
            throw  new Exception("Failed to Update Quotation order - $objDB->error - $objDB->errno");
        }
		
		
        foreach ($objCart->items as $item) {
			
			
		$query=		"update products set quantity = (quantity - '$item->quantity')  where productID ='$item->itemID'
       ";
		$objDB->query($query);	
            $queryInsertOrderItem = "UPDATE `orderitems` SET  
															
															
															`unitPrice`='$item->price',
															`quantity`='$item->quantity',
															`unit`='$item->unit'
															where productID='$item->itemID'
															and  orderID='$order_id'
															";
            $resultItem = $objDB->query($queryInsertOrderItem);
        }
		
		 if ($objDB->errno) {
           throw new Exception("Failed to Update Quotaion item - $objDB->error - $objDB->errno");
        }
		
		return $order_id;
		
		
    }
	
	
	
	
	
    public static function update_complete_order($objUser, $post=array(), $objCart) {
        
        $objDB = self::objDB();
		
		extract($post);
        
        $user_id	=	 $objUser->user_id;
       
       
        //with addressID and objUser->userID
        $orderDate = date("Y-m-d H:i:s");
        $queryInsertOrder = "UPDATE `orders` SET 	`customer_id`='$customer_id',
													`delivery_date`='$delivery_date',
													`description`='$description',
													`quantity`='$total_quantity',
													`gate_pass`='$gate_pass',
													`gross_amount`='$gross_amount',
													`balance`='$gross_amount',
													`po`='$po',
													`date_order`='$date_order'
													where orderID='$order_id'
													";
        $resultOrder = $objDB->query($queryInsertOrder);
        
        if ($objDB->errno) {
            throw  new Exception("Failed to Update order - $objDB->error - $objDB->errno");
        }
		
		
		$queryi	=	"SELECT * FROM `orderitems` WHERE `orderID`='$order_id'";


		
       
        

        $resulti = $objDB->query($queryi);

        if ($objDB->errno) {
            throw new Exception("Select Get orders Items - $objDB->errno - $objDB->error");
        }

        if (!$resulti->num_rows) {
            throw new Exception("Orders Item(s) Not Found");
        }

        $items = array();
        while ($item = $resulti->fetch_object()) {

//         
				
				  $querys	=		"update products set quantity = (quantity + '$item->quantity')  where productID ='$item->productID'
       ";
		$objDB->query($querys);
	 if ($objDB->errno) {
           throw new Exception("Failed to Update Quotaion item - $objDB->error - $objDB->errno");
        }
            
			
            
        }
		
		
		
        foreach ($objCart->items as $item) {
			
			
		$query=		"update products set quantity = (quantity - '$item->quantity')  where productID ='$item->itemID'
       ";
			$objDB->query($query);
            $queryInsertOrderItem = "UPDATE `orderitems` SET  
															
															
															`unitPrice`='$item->price',
															`quantity`='$item->quantity',
															`unit`='$item->unit'
															where productID='$item->itemID'
															and  orderID='$order_id'
															";
            $resultItem = $objDB->query($queryInsertOrderItem);
        }
		
		 if ($objDB->errno) {
           throw new Exception("Failed to Update Quotaion item - $objDB->error - $objDB->errno");
        }
		
		return $order_id;
		
		
    }
	
	
		function get_orders_by_seach($config	=	array()){
		extract($config);
		$query	=	"SELECT orders.*, orderitems.*
FROM orders
LEFT  JOIN orderitems
ON orders.orderID=orderitems.orderID
where  productID='$productID' and 
orders.delivery_date  between '$start' and '$end'
 ";
	if($customer_id>0){
		$query 	.=	" and  orders.customer_id='$customer_id' ";	
	}
	
		$query 	.=	" order by orders.orderID desc";
		
		
		
        $objDB = self::objDB();
        //extract($config);

        


        /*if (is_numeric($start) && is_numeric($count) && $start >= 0 && $count > 0) {
            $query .= " limit $start, $count ";
        }*/

//        echo($query);
//        die;

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get orders - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("Orders(s) Not Found");
        }

        $orders = array();
        while ($data = $result->fetch_object()) {

//            
//            echo("<pre>");
//            print_r($data);
//            echo("</pre>");
            $temp = new stdClass();
			
				$temp->orderID = $data->orderID;
				$temp->orderDdate = $data->orderDdate;
				$temp->userID = $data->userID;
				$temp->description = $data->description;
				$temp->quantity = $data->quantity;
				$temp->gate_pass = $data->gate_pass;
				$temp->gross_amount = $data->gross_amount;
				$temp->credit = $data->credit;
				$temp->balance = $data->balance;
				$temp->orderSstatus = $data->orderSstatus;
				$temp->customer_id = $data->customer_id;
				$temp->delivery_date = $data->delivery_date;
				$temp->po = $data->po;
				$temp->productID = $data->productID;
				$temp->unitPrice = $data->unitPrice;
				$temp->quantity = $data->quantity;
				$temp->date_order = $data->date_order;
				
				
            
			
            $orders[] = $temp;
        }
//        
//        echo("<pre>");
//        print_r($products);
//        echo("</pre>");
//        die;
        return $orders;
    
		
		}
		
		
	function get_orders($config	=	array()){
		extract($config);
		$query	=	"SELECT * FROM  orders ";
		if(isset($customer_id) and $customer_id > 0){
		$query 	.=	" where  customer_id='$customer_id' ";
		}
		
		if(isset($other_type) and isset($customer_id) and $customer_id > 0){
		$query 	.=	" and  orderSstatus='$other_type' ";
		}
		
		if(isset($other_type)){
		$query 	.=	" where  orderSstatus='$other_type' ";
		}
		
		if(isset($orders) and $orders=='orders'){
		$query 	.=	" where  orderSstatus!='quotation' ";
		}
		
		if(isset($invoice) and $invoice=='Yes'){
			$startdate 	=	date('Y-m-d',strtotime($start_date));
			$end_date 	=	date('Y-m-d',strtotime($end_date));
		$query 	.=	" where  invoiceNumber!=0 AND  orderSstatus!='quotation' AND date_order>='$startdate' AND   date_order<='$end_date' ";
		}
		
		$query 	.=	" order by orderID desc";

		
		
        $objDB = self::objDB();
        //extract($config);

        


        /*if (is_numeric($start) && is_numeric($count) && $start >= 0 && $count > 0) {
            $query .= " limit $start, $count ";
        }*/

//        echo($query);
//        die;

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get orders - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("Orders(s) Not Found");
        }

        $orders = array();
        while ($data = $result->fetch_object()) {

//            
//            echo("<pre>");
//            print_r($data);
//            echo("</pre>");
            $temp = new stdClass();
			
				$temp->orderID = $data->orderID;
				$temp->orderDdate = $data->orderDdate;
				$temp->userID = $data->userID;
				$temp->description = $data->description;
				$temp->quantity = $data->quantity;
				$temp->gate_pass = $data->gate_pass;
				$temp->gross_amount = $data->gross_amount;
				$temp->credit = $data->credit;
				$temp->balance = $data->balance;
				$temp->orderSstatus = $data->orderSstatus;
				$temp->customer_id = $data->customer_id;
				$temp->delivery_date = $data->delivery_date;
				$temp->po = $data->po;
				$temp->date_order = $data->date_order;
				$temp->invoiceNumber = $data->invoiceNumber;
				
				
            
			
            $orders[] = $temp;
        }
//        
//        echo("<pre>");
//        print_r($products);
//        echo("</pre>");
//        die;
        return $orders;
    
		
		}
		
		
	function get_order($order_id){
		
		$query	=	"SELECT * FROM orders
 where orderID='$order_id'";
		
		
		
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
            	$temp->orderID = $data->orderID;
				$temp->orderDdate = $data->orderDdate;
				$temp->userID = $data->userID;
				$temp->description = $data->description;
				$temp->quantity = $data->quantity;
				$temp->gate_pass = $data->gate_pass;
				$temp->gross_amount = $data->gross_amount;
				$temp->credit = $data->credit;
				$temp->balance = $data->balance;
				$temp->orderSstatus = $data->orderSstatus;
				$temp->customer_id = $data->customer_id;
				$temp->delivery_date = $data->delivery_date;
				$temp->po = $data->po;
				$temp->date_order = $data->date_order;
				$temp->invoiceNumber = $data->invoiceNumber;
		
				
				
            
			
            return $temp;
       
		}	
	function get_order_invoice_number(){
		
		$query	=	"SELECT * FROM `orders`  
ORDER BY `orders`.`invoiceNumber` DESC LIMIT 1;";
		
		
		
		$objDB = self::objDB();
        
		
        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get order single - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            return 1;
        }

        
        $data = $result->fetch_object();

//            
//            echo("<pre>");
//            print_r($data);
//            echo("</pre>");
           		 $temp = new stdClass();
            	$temp->orderID = $data->orderID;
				$temp->orderDdate = $data->orderDdate;
				$temp->userID = $data->userID;
				$temp->description = $data->description;
				$temp->quantity = $data->quantity;
				$temp->gate_pass = $data->gate_pass;
				$temp->gross_amount = $data->gross_amount;
				$temp->credit = $data->credit;
				$temp->balance = $data->balance;
				$temp->orderSstatus = $data->orderSstatus;
				$temp->customer_id = $data->customer_id;
				$temp->delivery_date = $data->delivery_date;
				$temp->po = $data->po;
				$temp->date_order = $data->date_order;
				$temp->invoiceNumber = $data->invoiceNumber;
		
				
				
            
			
            return $data->invoiceNumber+1;
       
		}
		
			
	function get_orderby_customer_id($customer_id){
		
		$query	=	"SELECT sum(credit) as total_credit, sum(gross_amount) as total_gross_amount, sum(balance) as total_balance  FROM orders  where `customer_id`='$customer_id'";
		
		
		
		$objDB = self::objDB();
        

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get order Total - $objDB->errno - $objDB->error");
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
            	$temp->total_credit 		= $data->total_credit;
				$temp->total_gross_amount 	= $data->total_gross_amount;
				$temp->total_balance 		= $data->total_balance;
				
            
			
            return $temp;
       
		}
		
		
		function get_order_items($order_id){
		
		$query	=	"SELECT * FROM `orderitems` WHERE `orderID`='$order_id' ORDER BY orderItemID DESC";


		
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
				$temp->unit = $data->unit;
				$temp->p_desc = $data->p_desc;
				
				
            
			
            $items[] = $temp;
        }
//        
//        echo("<pre>");
//        print_r($products);
//        echo("</pre>");
//        die;
        return $items;
    
		
		}
		
		 function updateorder($orderstatus,$order_id) {
        $objDB = self::objDB();
        

        $update = "UPDATE `orders` SET `orderSstatus`='$orderstatus' WHERE `orderID`='$order_id'";

//        echo($update);
//        die;
        $result2 = $objDB->query($update);

        if ($objDB->errno) {
            throw new Exception("Error in updating order status - $objDB->errno - $objDB->error");
        }
    }
	
	 function delete_quotation($orderID) {
        $objDB = self::objDB();
        
		

       
        $update = "delete from orders  where orderID = '$orderID'";

//        echo($update);
//        die;
        $result2 = $objDB->query($update);

        
        // var_dump($update);
        // var_dump($result2);


        // exit();

        if ($objDB->errno) {
            throw new Exception("Error in Deleting - $objDB->errno - $objDB->error");
        }
        if ($result2) {
        	return true;
        }else {
        	return false;
        }
		
		
    }
	
	
	function delete_order($orderID) {
        $objDB = self::objDB();
        
		
		$queryi	=	"SELECT * FROM `orderitems` WHERE `orderID`='$orderID'";


		
       
        

        $resulti = $objDB->query($queryi);

        if ($objDB->errno) {
            throw new Exception("Select Get orders Items - $objDB->errno - $objDB->error");
        }

        if (!$resulti->num_rows) {
            throw new Exception("Orders Item(s) Not Found");
        }

        $items = array();
        while ($item = $resulti->fetch_object()) {

//         
				
				  $querys	=		"update products set quantity = (quantity + '$item->quantity')  where productID ='$item->productID'
       ";
		$objDB->query($querys);
	 if ($objDB->errno) {
           throw new Exception("Failed to add Deleted item - $objDB->error - $objDB->errno");
        }
            
			
            
        }
        $update = "delete from orders  where orderID = '$orderID'";

//        echo($update);
//        die;
        $result2 = $objDB->query($update);

        if ($objDB->errno) {
            throw new Exception("Error in Deleting - $objDB->errno - $objDB->error");
        }
		
		
		$query = "SELECT * FROM `payment_meta` WHERE `meta_key`='order_id_payment' and  `meta_value`='$orderID'";
        	$result_meta = $objDB->query($query);
        
               
			$payment_meta = $result_meta->fetch_object();
			   
			   
			$payment_id	=	 $payment_meta->payment_id;
			
			 $update1 = "delete from payments  where payment_id='$payment_id'";
			 $result3 = $objDB->query($update1);
			 $update2 = "delete from  `payment_meta` WHERE `meta_key`='order_id_payment' and  `meta_value`='$orderID'";

//        echo($update);
//        die;
        $result4 = $objDB->query($update2);

        if ($objDB->errno) {
            throw new Exception("Error in Deleting - $objDB->errno - $objDB->error");
        }
    }
	
	
}
