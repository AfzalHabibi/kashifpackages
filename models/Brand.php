<?php 


class Brand extends DBConnection {
    public $brandID;
    public $brandName;
    public $brandImage;

    public function add_category() {
        $objDB = self::objDB();
        $query = "INSERT INTO brands (brandName, brandImage) VALUES (?, ?)";
        $stmt = $objDB->prepare($query);

        if (!$stmt) {
            throw new Exception("Database error: " . $objDB->error);
        }

        $stmt->bind_param("ss", $this->brandName, $this->brandImage);
        if (!$stmt->execute()) {
            throw new Exception("Category creation failed: " . $stmt->error);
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
            $temp->brandImage = $brand->brandImage;
            $brands[] = $temp;
        }

        return $brands;
    }

    public function delete_brand($brandID) {
        $objDB = self::objDB();
        
        // First, fetch the current brand details to get the image filename
        $query = "SELECT brandImage FROM brands WHERE brandID = ?";
        $stmt = $objDB->prepare($query);
    
        if (!$stmt) {
            throw new Exception("Database error: " . $objDB->error);
        }
    
        $stmt->bind_param("i", $brandID);
        $stmt->execute();
        $stmt->bind_result($brandImage);
        $stmt->fetch();
        $stmt->close();
    
        // Check if the image exists in the folder and delete it
        if (!empty($brandImage) && file_exists('../upload/brand_imgs/' . $brandImage)) {
            unlink('../upload/brand_imgs/' . $brandImage);
        }
    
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
    

    public function edit_brand($brandID, $newName, $newImage) {
        $objDB = self::objDB();
    
        // First, get the current image
        $query = "SELECT brandImage FROM brands WHERE brandID = ?";
        $stmt = $objDB->prepare($query);
        $stmt->bind_param("i", $brandID);
        $stmt->execute();
        $stmt->bind_result($oldImage);
        $stmt->fetch();
        $stmt->close();
    
        // Check if new image is uploaded
        if ($newImage['error'] == 0) {
            // Upload new image
            $targetDir = '../upload/brand_imgs/';
            $newImageName = time() . '_' . basename($newImage['name']);
            $targetFile = $targetDir . $newImageName;
    
            if (move_uploaded_file($newImage['tmp_name'], $targetFile)) {
                // Delete old image if exists
                if (!empty($oldImage) && file_exists($targetDir . $oldImage)) {
                    unlink($targetDir . $oldImage);
                }
                $brandImage = $newImageName;
            } else {
                throw new Exception("Failed to upload new image.");
            }
        } else {
            // Keep old image if no new image uploaded
            $brandImage = $oldImage;
        }
    
        // Update brand details
        $query = "UPDATE brands SET brandName = ?, brandImage = ? WHERE brandID = ?";
        $stmt = $objDB->prepare($query);
        if (!$stmt) {
            throw new Exception("Database error: " . $objDB->error);
        }
    
        $stmt->bind_param("ssi", $newName, $brandImage, $brandID);
        if (!$stmt->execute()) {
            throw new Exception("Failed to update category: " . $stmt->error);
        }
    
        $stmt->close();
    }
    
}

?>