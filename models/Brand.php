<?php 
class Brand extends DBConnection {
    public $brandID;
    public $brandName;
    public $brandImage;

    public static function getBrands() {
        $objDB = self::objDB();
        $query = "SELECT * FROM brands";

        $result = $objDB->query($query);

        // Check for query errors
        if (!$result) {
            die("Query failed: " . $objDB->error);
        }

        $brands = array();

        while ($brand = $result->fetch_object()) {
            $temp = new Brand();
            $temp->brandID = $brand->brandID;
            $temp->brandImage = $brand->brandImage;
            $temp->brandName = $brand->brandName;
            $brands[] = $temp;
        }

        // Debugging: Check if any brands were fetched
        if (empty($brands)) {
            echo "No brands found!";
        }

        return $brands;
    }
}
?>