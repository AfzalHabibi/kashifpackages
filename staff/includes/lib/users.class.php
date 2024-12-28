<?php


	class	users{
		
		/*DB table name for users*/
		var $users_table				=	'admin_users';
		var $users_meta_table			=	'admin_users_meta';
		
		
		/*DB table name for users session*/
		var	$users_session_table		=	'users_sessions';
		/*root URL*/
		var $root_url;
		/*account varification URL*/
		var $varification_page_url;
		var $DMode						=	true;
		var $upload_dir                 =        "uploads/users_profile_pics/";
		
		
		function	__construct($root_url=null){
			$this->root_url				=	$root_url;
			$this->varification_page_url=	$this->root_url.'/verify.php';
		}
		
		function generate_password($len=8){
			$abc = "0123456789aAbBcCdDeEfFgGhHiIjJkKlLmMnNoOpPqQrRsStTuUvVwWxXyYzZ0123456789";
			for($i=1; $i<=$len; $i++){
				$passwd .= substr($abc, rand(0, strlen($abc)-1), 1);
			}
			return $passwd;
		}
		
		
		function	check_if_registered_by_email($email){
		global	$db_connect;
			$link	=	mysqli_query($db_connect,"select id from users where email='$email'");
			$num	=	mysqli_num_rows($link);
			if($num>0){
				$rec	=	mysqli_fetch_array($link);
				$user_id	=	$rec['id'];
				return $user_id;
			}else{
				return false;
			}
		}
		
		function	check_if_registered_by_phone($phone){
		global	$db_connect;
			$link	=	mysqli_query($db_connect,"select id from users where phone='$phone'");
			$num	=	mysqli_num_rows($link);
			if($num>0){
				$rec	=	mysqli_fetch_array($link);
				$user_id	=	$rec['id'];
				return $user_id;
			}else{
				return false;
			}
		}
		
		
		
		
		function	get_user_meta_info($uid){
			global	$db_connect;
			if($uid!='')
			{
			$link	=	mysqli_query($db_connect,"select * from $this->users_meta_table where uid=$uid");
			$num	=	mysqli_num_rows($link);
			if($num>0){
				while($rec	=	mysqli_fetch_assoc($link)){
					$res[$rec['meta_key']]	=	$rec['meta_value'];
				}
				return $res;
			}else{
				return false;
			}
			}
		}
		
		function	get_user_info($uid){
			global	$db_connect;
			$link	=	mysqli_query($db_connect,"select * from $this->users_table where id='$uid'")or die(mysqli_error($db_connect));
			$num	=	mysqli_num_rows($link);
			if($num>0){
				return mysqli_fetch_assoc($link);
			}else{
				return "no reults";
			}
		}
		
		
		
		function  add_user($post	=	array()){
					
					global $db_connect;
					extract($post);
				$query	=	mysqli_query($db_connect,"INSERT INTO `admin_users` VALUES(NULL, '$first_name', '$last_name', '$email', '$phone', '$password', '0', '$status', now(), NULL) ");
				
				if($query){
						
						$user_id	=	mysqli_insert_id($db_connect);
						return		$user_id;
					}else{
						$query_error	=	mysqli_error($db_connect);
						die($query_error);
						@session_start();
						
						$_SESSION['query_error']	=	$query_error;
						return false;
						}	
					
					
					
			}
		
		function	login_user($user,$pass){
			global	$db_connect;
			$pass		=	$this->encrypt_password($pass);
			//die($pass);
			$link		=	mysqli_query($db_connect,"select * from $this->users_table where email='$user' and password='$pass'")or die(mysqli_error($db_connect));
			$num		=	mysqli_num_rows($link);
			$rec		=	mysqli_fetch_array($link);
			$status		=	$rec['status'];
			if($status==2){
				$status		=	$rec['status'];
				return	$status;
				}else{
				if($num>0){
				@session_start();
				$_SESSION['user']			=	$rec;
				$_SESSION['user']['uid']	=	$rec['id'];
				$_SESSION['user']['role']	=	$rec['role'];
				$_SESSION['user']['auth']	=	'yes';
				return true;
			}else{
				return false;
			}
				}
		}
		
		
		
		
		
		
		
		
		
		
		function encrypt_password($plainPasswd){
			/*return crypt($plainPasswd, substr($plainPasswd, 0, 2));*/
			
			return crypt($plainPasswd, md5($plainPasswd));
		}
		
		function	get_user_status($email){
			global	$db_connect;
			$link	=	mysqli_query($db_connect,"select status from $this->users_table where email='$email'");
			$res	=	mysqli_fetch_array($link);
			return $res['status'];
			
			/*
			status 0 is for not verified useres
			status 1 is for varified users
			status 2 is for suspended users
			*/
		}
		
	
		
		function	is_user_logged_in(){
			@session_start();
			if($_SESSION['user']['auth']=='yes'){
				return true;
			}else{
				return false;
			}
		}
		
		


		
		function get_user_meta( $user_id,  $meta_key, $single=true,  $count=false){
		global	$db_connect;
		if($user_id !=	'')
		{
			if($meta_key	!=	'')
			{
				$sql	=	"SELECT meta_value 
								FROM 
									$this->users_meta_table
								WHERE
									uid	=	$user_id
								AND
									meta_key	=	'$meta_key'";
				
				$qry	=	mysqli_query($db_connect,$sql);
				
				
					if($count	==	false){
						if($single	==	true)
						{
							$row	=	mysqli_fetch_row($qry);
							$ret	=	$row[0];
						}
						else
						{
							$row	=	mysqli_fetch_row($qry);
							$ret	=	$row;
						}
					}//if function is called for count the meta key
					else
					{
						$ret	=	mysqli_num_rows($qry);
					}
				
				
			}//meta key condition
			
		}//propert_id condition
		
		return $ret;
	}
		
		function	update_profile($data){
			global $user_id;
			global	$db_connect;
			foreach($data	as $key=>$val){
				if(!empty($val) and !is_array($val) and $key!=="day" and $key!=="month" and $key!=="year"){
					if($key=="password"){
						$input[]	=	" `$key`='".$this->encrypt_password($val)."'";
					}else{
						$input[]	=	" `$key`='".$val."'";
					}
				}
			}
			
			if(count($input)>0){
				$day	=	$data['day'];
				$month	=	$data['month'];
				$year	=	$data['year'];
				$input[]=	"`dob`='$year-$month-$day'"	;
				$input	=	implode(" , ",$input);
				$query	=	"update $this->users_table set $input where id='$user_id' limit 1";
				if(mysqli_query($db_connect,$query)){
					return true;
				}else{
					return false;
				}
			}else{
				return false;
			}
		}
		
		
		
		function update_user_meta( $user_id, $meta_key,  $meta_value='')
		{
		global	$db_connect;
		$ret	=	true;
		if($user_id !=	'')
		{
			if($meta_key	!=	'')
			{
				if($this->get_user_meta($user_id,$meta_key,true,true)	== 0	)
				{
					$this->add_user_meta($user_id,$meta_key,$meta_value);
					
				}//record is already found in db then function wil add in db
				else
				{
					$sql	=	"UPDATE $this->users_meta_table
									SET
										meta_value	=	'$meta_value', updated=now()
									WHERE
										meta_key	=	'$meta_key'
									AND
										uid	=	'$user_id'";
					
					$qry	=	mysqli_query($db_connect,$sql);
						
									
				}//update if record is not found
				
			}//meta-id	condition
			
		}//property_id condition

		return $ret;
	}
	
	
	
	
	function add_user_meta($user_id,  $meta_key, $meta_value=''){
	global	$db_connect;
		$ret	=	true;
		if($user_id !=	'')
		{
			if($meta_key	!=	'')
			{
				if($this->get_user_meta($user_id,$meta_key,true,true)	== 0	)
				{
				
					$sql	=	"INSERT INTO
										$this->users_meta_table 
									values
										(NULL,$user_id,'$meta_key','$meta_value',now(),'')";
				
				
				$qry	=	mysqli_query($db_connect,$sql);
				
				}//if record is not found then it will be saved
				else
				{
					$ret = $this->update_user_meta($user_id,$meta_key,$meta_value);
				}
			
			}
			else
			{
				$ret	=	"Please fill Meta Key";
			}
		}
		else
		{
			$ret	=	"Please fill Property ID";
		}
		return $ret;
	}
		
		
		
		
		 function upload_user_featured_image($file,$path='')
               {
			   		
						global $user_id;
						
						
                       if(empty($path))
                       {
                               $path        =        $this->upload_dir;
                       }
                       if(is_array($file))
                       {
					   			$pathinfo		 =		  pathinfo($file['name']);
                               $file_name        =        $user_id.'.'.$pathinfo['extension'];
                               $file_tmp         =        $file['tmp_name'];
                               $file_size        =        $file['size'];
                               if(!empty($file_name))
                               {
                                       
                                       if(is_dir($path))
                                       {
                                               $upload        =        move_uploaded_file($file_tmp,$path.$file_name);
                                               if($upload)
                                               {
                                                       $ret['path']        =        $path.$file_name;
													   $this->update_user_meta($user_id,"photo",$ret['path']);
                                               }
                                               else
                                               {
                                                       $ret['error']        =        "Uploading failed";
                                               }        
                                       }
                                       else
                                       {
                                               $ret['error']        =        "System do not find path";                
                                       }
                               }
                               else
                               {
                                       $ret['error']        =        "Uploading failed";
                               }
                       }
                       else
                       {
                               $ret['error']        =        "File not found";
                       }
               
               }
		
		
		
	
		
		function	verify_email($code){
			global	$db_connect;
			$link	=	mysqli_query($db_connect,"select id,status from $this->users_table where verification_code='$code'");
			$num	=	mysqli_num_rows($link);
			if($num>0){
				$rec	=	mysqli_fetch_array($link);
				switch($rec['status']){
					case "0":
						
						mysqli_query($db_connect,"update $this->users_table set `status`='1' where verification_code='$code'");
						$res	=	array(
									"status"	=>	true,
									"error"		=>	"You are successfully verified your email address"
									);
					break;
					
					case "1":
						$res	=	array(
									"status"	=>	false,
									"error"		=>	"You have already verified your email address"
									);
					break;
					
					case "2":
						$res	=	array(
									"status"	=>	false,
									"error"		=>	"Your account is suspended, please contact support"
									);
					break;
				
				}
				
				return $res;
				
			}else{
				$res	=	array(
									"status"	=>	false,
									"error"		=>	"Incorrect verification code"
									);
				return $res;
			}
			
		}
		
		
		
		
		
		
 
	
	}
	
	

?>