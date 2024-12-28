<?php
class Brand extends DBConnection{
    public $brandID;
    public $brandName;
    public $brandImage;
    
    public static function getBrands(){
        $objDB = self::objDB();
        
        $query = "select * from brands";
        
        $result = $objDB->query($query);
        
                $brands = array();

        while($brand = $result->fetch_object()){
            $temp = new Brand();
            $temp->brandID = $brand->brandID;
            $temp->brandImage = $brand->brandImage;
            $temp->brandName = $brand->brandName;
            $brands[] = $temp;
        }
        
        return $brands;
    }
}










?>