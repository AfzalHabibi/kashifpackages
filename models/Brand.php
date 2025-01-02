<?php 


class Brand extends DBConnection {
    public $brandID;
    public $brandName;

    public function add_category() {
        $objDB = self::objDB();
        $query = "INSERT INTO brands (brandName) VALUES (?)";
        $stmt = $objDB->prepare($query);

        if (!$stmt) {
            throw new Exception("Database error: " . $objDB->error);
        }

        $stmt->bind_param("s", $this->brandName);
        if (!$stmt->execute()) {
            throw new Exception("Brand creation failed: " . $stmt->error);
        }

        $this->brandID = $stmt->insert_id;
        $stmt->close();

        return $this->brandID;
    }

    public static function getBrands($filters = []) {
        $objDB = self::objDB();
        $whereClause = "";
        
        if (isset($filters['title']) && !empty($filters['title'])) {
            $whereClause = " WHERE brandName LIKE ?";
            $filters['title'] = "%" . $filters['title'] . "%";
        }

        $query = "SELECT * FROM brands" . $whereClause;
        $stmt = $objDB->prepare($query);

        if (!$stmt) {
            throw new Exception("Failed to prepare query.");
        }

        if (isset($filters['title']) && !empty($filters['title'])) {
            $stmt->bind_param("s", $filters['title']);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if (!$result) {
            throw new Exception("Failed to fetch categories.");
        }

        $brands = [];
        while ($brand = $result->fetch_object()) {
            $temp = new Brand();
            $temp->brandID = $brand->brandID;
            $temp->brandName = $brand->brandName;
            $brands[] = $temp;
        }

        return $brands;
    }

    public function delete_brand($brandID) {
        $objDB = self::objDB();
    
        // Now, delete the category record from the database
        $query = "DELETE FROM brands WHERE brandID = ?";
        $stmt = $objDB->prepare($query);
    
        if (!$stmt) {
            throw new Exception("Database error: " . $objDB->error);
        }
    
        $stmt->bind_param("i", $brandID);
        if (!$stmt->execute()) {
            throw new Exception("Failed to delete category: " . $stmt->error);
        }
    
        $stmt->close();
    }
    

    public function edit_brand($brandID, $newName) {
        $objDB = self::objDB();
    
        // Update brand details
        $query = "UPDATE brands SET brandName = ? WHERE brandID = ?";
        $stmt = $objDB->prepare($query);
        if (!$stmt) {
            throw new Exception("Database error: " . $objDB->error);
        }
    
        $stmt->bind_param("si", $newName, $brandID);
        if (!$stmt->execute()) {
            throw new Exception("Failed to update category: " . $stmt->error);
        }
    
        $stmt->close();
    }
    
}

?>