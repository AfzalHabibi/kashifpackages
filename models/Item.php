<?php
class Item extends DBConnection {
    
    private $itemID;
    private $quantity;
	private $price;
	private $unit;
    
    public function __construct($itemID, $quantity = 1,$price = 0,$unit = 10,$p_desc) {
        $this->setItemID($itemID);
        $this->setQuantity($quantity);
		$this->setprice($price);
		$this->setunit($unit);
        $this->setp_desc($p_desc);
    }
    
    public function __set($name, $value) {
        $restricted = array("itemID");
        if(in_array($name, $restricted)){
            throw  new Exception("Public Access of Property $name restricted");
        }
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
    
    private function setItemID($itemID){
        if(!is_numeric($itemID) || $itemID <= 0){
            throw new Exception("Invalid/Missing Item ID");
        }
        
        $this->itemID = $itemID;
    }
    private function getItemID(){
        return $this->itemID;
    }
    
    private function setQuantity($quantity){
        if(!is_numeric($quantity) || $quantity <= 0){
            throw new Exception("Invalid/Missing Quantity");
        }        
        $this->quantity = $quantity;        
    }
    
    private function getQuantity(){
        return $this->quantity;
    }
	
	private function setprice($price){
        if(!is_numeric($price) || $price <= 0){
            throw new Exception("Invalid/Missing Quantity");
        }        
        $this->price = $price;        
    }
    
    private function getprice(){
        return $this->price;
    }
	
	private function setunit($unit){
        if(!is_numeric($unit) || $unit <= 0){
            throw new Exception("Invalid/Missing Quantity");
        }        
        $this->unit = $unit;        
    }
    
    private function getunit(){
        return $this->unit;
    }
    
    private function setp_desc($p_desc){
              
        $this->p_desc = $p_desc;        
    }
    
    private function getp_desc(){
        return $this->p_desc;
    }
    
    private function getItemName(){
        $query = "select productName from products "
                . " where productID = '$this->itemID'";
        $objDB = $this->objDB();
        $result = $objDB->query($query);
        $data= $result->fetch_object();
        return $data->productName;
    }
    
    
    private function getUnitPrice(){
        $query = "select unitPrice from products "
                . " where productID = '$this->itemID'";
        $objDB = $this->objDB();
        $result = $objDB->query($query);
        $data= $result->fetch_object();
        return $data->unitPrice;
        
    }
    
    private function getTotal(){
        $total = $this->quantity * $this->price;
        return $total;
    }
    
}
