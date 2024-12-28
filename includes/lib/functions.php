<?php		


		// vehicles 
		
		
			function add_vehicle($post	=	array() ,$user_id){
						global $db_connect;
						extract($post);
						
						$make_name		=	get_term_info($make);
						$model_name		=	get_term_info($model);
						$year_name		=	get_term_info($year);
						$slug		=	$make_name['name'].'-'.$model_name['name'].'-'.$year_name['name'];
						$slug		=	set_vehicle_slug($slug);
						
						$query	=	mysqli_query($db_connect,"INSERT INTO `vehicles` VALUES(NULL, '$user_id', '$slug', '$status', '$view_count', '$title', '$price', '$car_type', '$make', '$model', '$year', '$mileage', '$power', '$color', '$registration_city', '$city', '$gearbox', '$number_of_seats', '$description', '$phone', now(), NULL) ");
						
						if($query){
								$vehicle_id	=	mysqli_insert_id($db_connect);
						return		$vehicle_id;			
							}else{
								
								//die(mysqli_error($db_connect));
								return false;
								}
				
				}
		
		
		 function upload_Image($profileImage,$vehicle_id) {
			 global $db_connect;
			 global $util;
//        echo("<pre>");
//        print_r($profileImage);
//        echo("</pre>");
//        if($profileImage['error'] == 4){
//            throw new Exception("*File Missing");
//        }

        extract($profileImage);
        if ($error == 4) {
            throw new Exception("*File Missing");
        }

        if ($size > 500000) {
            throw new Exception("*Max File Size allowed is 500 KB");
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
//        echo("File Uploaded");
//        die;
//        $fileName = $name;
//        $fileName = "abc.123";
//        $fileName = $this->userName . ".jpg";
        
        $pathInfo = pathinfo($name);
//        echo("<pre>");
//       print_r($pathInfo);
//        echo("</pre>");
//        $fileName = $this->userName . "." . $pathInfo['extension'];
        extract($pathInfo);
		$filename_plain	=	str_replace(" ","-",trim($filename));
        $filename_plain = $vehicle_id.'-'.$filename_plain.'-'.rand(5,15). "." . $extension;
        
        
        $strPath = $_SERVER['DOCUMENT_ROOT']."/alibaba_new/media/images/$filename_plain";
//       echo($strPath);
//        die;
//        echo($_SERVER['DOCUMENT_ROOT'] . "/php322/project/users/userimages/$this->userName");
//        die;
        
        
        $result = move_uploaded_file($tmp_name, $strPath);
        if($result){
			
			$query	=	mysqli_query($db_connect,"INSERT INTO `images` VALUES (NULL,'$vehicle_id', '$filename', '$filename_plain', now(), NULL) ")or die(mysqli_error($db_connect));
			if($query){
				$image_id	=mysqli_insert_id($db_connect);
				return	$image_id;
				}else{
            return	"*Faield to upload file";
			}
        }else{
            return	"*Faield to upload file";
			}
    }
	
			function check_vehicle_slug($slug){
					global $db_connect;
						$link 	=	mysqli_query($db_connect,"SELECT * FROM vehicles where slug='$slug'")or die(mysqli_error($db_connect));
						
						$num	=	mysqli_num_rows($link);
						if($num>0){
							return false;
							}else{
							return		true;
								}
					
			}
			
			function set_vehicle_slug($slug){
					
					$slug	=	strtolower($slug);
					
					$slug	=		str_replace(" ","-",trim($slug));
					
					if(check_vehicle_slug($slug)){
						return $slug;
						}else{
							$slug	=	$slug.'-'.rand(10,1000);
							
							if(check_vehicle_slug($slug)){
								return $slug;
								}else{
									set_vehicle_slug($slug);
									}
							
							
							}
					
			}
	
			
		
		
		
		
		
		//categories terms
		
		function	get_term_info($term_id){
			global	$db_connect;
			$link	=	mysqli_query($db_connect,"SELECT * FROM vehicles_terms where term_id='$term_id' ")or die(mysqli_error($db_connect));
			$num	=	mysqli_num_rows($link);
			if($num>0){
				return mysqli_fetch_assoc($link);
			}else{
				return "no reults";
			}
		}
		
		function get_term_dropdown($term_type,$select_id=0,$parent=0){
					global $db_connect;
						$link 	=	mysqli_query($db_connect,"SELECT * FROM vehicles_terms where term_type='$term_type' and parent='$parent'")or die(mysqli_error($db_connect));
						
						
						
						$cat	=	'';
						while($rec_cat_option	=	mysqli_fetch_array($link)){
							
							if($select_id==$rec_cat_option['term_id']){
								$selected	=	'selected';
								}else{
									$selected	=	'';
									}
							
							$cat	.= "<option value='".$rec_cat_option['term_id']."' $selected >".$rec_cat_option['name']."</option>";
							
							}
							
							
					return $cat;
					
			}
			
			
			function check_category_slug($slug){
					global $db_connect;
						$link 	=	mysqli_query($db_connect,"SELECT * FROM vehicles_terms where slug='$slug'")or die(mysqli_error($db_connect));
						
						$num	=	mysqli_num_rows($link);
						if($num>0){
							return false;
							}else{
							return		true;
								}
					
			}
			
			function set_category_slug($slug){
					
					$slug	=	strtolower($slug);
					
					$slug	=		str_replace(" ","-",trim($slug));
					
					if(check_category_slug($slug)){
						return $slug;
						}else{
							$slug	=	$slug.'-'.rand(10,1000);
							
							if(check_category_slug($slug)){
								return $slug;
								}else{
									set_category_slug($slug);
									}
							
							
							}
					
			}