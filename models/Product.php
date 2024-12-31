<?php

require_once 'Brand.php';

/**
 * @Details Hello
 */
class Product  extends DBConnection {


    //put your code here
    public $productID;
    public $productName;
    public $description;
    public $productFeatures;
    public $unitPrice;
	public $saleprice;
    public $quantity;
    public $viewCount;
    public $productImage;
    public $featured;
    public $brandID;

//    public $category;

    public function __construct() {
        $this->brand = new Brand();
    }

    public function getProduct() {
        $objDB = self::objDB();

        $query = "select products.*, brands.brandName, brands.brandImage "
                . " from products "
                . " left join brands "
                . " on products.brandID = brands.brandID "
                . " where products.productID = $this->productID";
        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get Products - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("Product Not Found");
        }

        $data = $result->fetch_object();

        $data->viewCount++;
        $queryUpdate = "update products set "
                . " viewCount = (viewCount + 1)"
                . " where productID = $this->productID";
        $rUpdate = $objDB->query($queryUpdate);

        $this->description = $data->description;
        $this->featured = $data->featured;
        $this->productFeatures = unserialize($data->productFeatures);
        $this->productID = $data->productID;
        $this->productImage = $data->productImage;
        $this->productName = $data->productName;
        $this->quantity = $data->quantity;
        $this->unitPrice = $data->unitPrice;
        $this->viewCount = $data->viewCount;
		$this->saleprice = $data->saleprice;
		$this->brand->brandID = $data->brandID;
        $this->brand->brandImage = $data->brandImage;
        $this->brand->brandName = $data->brandName;
    }

    public static function getProducts($start, $count, $config = array()) {
        $objDB = self::objDB();
        extract($config);
		//print_r($config);
        $query = "select products.*, brands.brandName, brands.brandImage "
                . " from products "
                . " left join brands "
                . " on products.brandID = brands.brandID ";

        if (isset($brandID) && $brandID > 0) {
            $query .= " where products.brandID = $brandID";
        }
		
		if (isset($search) && $search=='yes') {
            $query .= " where `productName` LIKE  '%$title%'";
        }
        $types = array("all", "top", "new");

        if (!isset($type) || !in_array($type, $types)) {
            $type = "all";
        }

        if ($type == "new") {
            $query .= " order by products.productID desc";
        } else if ($type == "top") {
            $query .= " order by products.viewCount desc";
        }

        if (is_numeric($start) && is_numeric($count) && $start >= 0 && $count > 0) {
            $query .= " limit $start, $count ";
        }

//        echo($query);
//        die;

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get Products - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("Product(s) Not Found");
        }

        $products = array();
        while ($data = $result->fetch_object()) {

//            
//            echo("<pre>");
//            print_r($data);
//            echo("</pre>");
            $temp = new Product();
            $temp->description = $data->description;
            $temp->featured = $data->featured;
            $temp->productFeatures = unserialize($data->productFeatures);
            $temp->productID = $data->productID;
            $temp->productImage = $data->productImage;
            $temp->productName = $data->productName;
            $temp->quantity = $data->quantity;
            $temp->unitPrice = $data->unitPrice;
            $temp->viewCount = $data->viewCount;
			$temp->saleprice = $data->saleprice;
            $products[] = $temp;
        }
//        
//        echo("<pre>");
//        print_r($products);
//        echo("</pre>");
//        die;
        return $products;
    }

    /**
     * @version 1.0
     * @since 1.0
     * @date 2016.12.02
     * @revisedon 2016.12.03
     * @company
     * @param type $itemPerPage Items to display on one page
     * @param type $brandID  filter on brand id
     * @return type array of page numbers and start indexes
     * @description '''
     */
    public static function pagination($itemPerPage = 6, $brandID = 0) {
        //alias
        $query = "select count(*) 'count' from products";
        if ($brandID > 0) {
            $query .= " where brandID = $brandID";
        }

//        if ($brandID > 0) {
//            $query = "select count(*) 'count' from products where brandID = $brandID";
//        } else {
//            $query = "select count(*) 'count' from products";
//        }

        $objDB = self::objDB();
        $result = $objDB->query($query);
        $data = $result->fetch_object();
        $totalProducts = $data->count;
        $toalPages = ceil($totalProducts / $itemPerPage);

        $pages = array();
        for ($i = 1, $j = 0; $i <= $toalPages; $i++, $j += $itemPerPage) {
            $pages[$i] = $j;
        }
//        echo("<pre>");
//        print_r($pages);
//        echo("</pre>");
//        die;
        return $pages;
    }

    public function getParts() {
        
    }
	
	 public function add_product() {
		 
		 
		 $objDB = self::objDB();
		
		//extract($objContact->);
       
        
       $query = "INSERT INTO `products` (				`productID`,
	   													`productName`,
														`description`,
														`unitPrice`,
														`saleprice`,
														`quantity`,
														`brandID`)
														VALUES (
														NULL, 
														'$this->productName',
														'$this->description',
														'$this->unitPrice',
														'$this->saleprice',
														'$this->quantity',
														'$this->brandID '
														)";



        $resultAddress = $objDB->query($query);
        
		if ($objDB->errno) {
            throw new Exception("Failed to Add Product - $objDB->error - $objDB->errno");
        }
		
		
		$product_id = $objDB->insert_id;
		
		return	$product_id;
        
    }
	
	
	
	
	
     function setproductImage($profileImage,$product_id) {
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
        $fileName = $product_id . "." . $extension;
        
        
        $strPath = $_SERVER['DOCUMENT_ROOT'] . "/shopping_site/upload/products/$product_id/$fileName";
        if(!is_dir($_SERVER['DOCUMENT_ROOT'] . "/shopping_site/upload/products/$product_id/$product_id")){
            
            if(!mkdir($_SERVER['DOCUMENT_ROOT'] . "/shopping_site/upload/products/$product_id/")){
                throw new Exception("Failed to create folder $product_id");
            }
        }
        
        $result = move_uploaded_file($tmp_name, $strPath);
        if(!$result){
            throw new Exception("*Faield to upload file");
        }
    }
	
	
	 public function update_product() {
		 
		 
		 $objDB = self::objDB();
		
		//extract($objContact->);
       
        
		$query = "UPDATE `products` SET `productName`='$this->productName',
										`description`='$this->description',
										`unitPrice`='$this->unitPrice',
										`saleprice`='$this->saleprice',
										`quantity`='$this->quantity',
										`brandID`='$this->brandID'
										where productID='$this->productID'
										";


		
        $resultAddress = $objDB->query($query);
        
		if ($objDB->errno) {
            throw new Exception("Failed to Update Product - $objDB->error - $objDB->errno");
        }
		
		
		
        
    }


}

?>