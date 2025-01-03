<?php

require_once 'Brand.php';

/**
 * @Details Hello
 */
class Product  extends DBConnection
{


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
    public $brand;

    //    public $category;

    public function __construct()
    {
        $this->brand = new Brand();
    }

    public function getProduct()
    {
        $objDB = self::objDB();

        $query = "select products.*, brands.brandName "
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
        $this->brand->brandName = $data->brandName;
    }

    public static function getProducts($start, $count, $config = array())
    {
        $objDB = self::objDB();
        extract($config);
        //print_r($config);
        $query = "select products.*, brands.brandName "
            . " from products "
            . " left join brands "
            . " on products.brandID = brands.brandID ";

        if (isset($brandID) && $brandID > 0) {
            $query .= " where products.brandID = $brandID";
        }

        if (isset($search) && $search == 'yes') {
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
    public static function pagination($itemPerPage = 6, $brandID = 0)
    {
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

    public function getParts() {}

    public function add_product()
    {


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
														$this->brandID
														)";



        //die($query);
        $resultAddress = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Failed to Add Product - $objDB->error - $objDB->errno");
        }


        $product_id = $objDB->insert_id;

        return    $product_id;
    }



    public function update_product()
    {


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
    public function delete_product($productID)
    {
        $objDB = self::objDB();

        // Delete the product
        $query = "DELETE FROM products WHERE productID = $productID";

        $result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Error deleting product: " . $objDB->error);
        }

        return true;
    }
}
