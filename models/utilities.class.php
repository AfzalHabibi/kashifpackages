<?php

	class	utilities  extends DBConnection {
		
		var	$conf;
		var $js_files	=	array();
		var $css_files	=	array();
		
		function	__construct(){
			
			$this->conf	=	$this->load_settings();
		}
			
		function sanitize($input) {
			
			$objdb	=	self::objDB();
			
			$output	=	'';
			if (is_array($input)) {
				foreach($input as $var=>$val) {
					$output[$var] = $this->sanitize($val);
				}
			}else {
				if (get_magic_quotes_gpc()) {
					$input = stripslashes($input);
				}
				$input  = $this->clean_input($input);
				$output	=	$objdb->real_escape_string($input);
				//$output = mysqli_real_escape_string($db_connect,$input);
			}
			return $output;
		}
		
		
		function clean_input($input) {

		  $search = array(
			'@<script[^>]*?>.*?</script>@si',   // Strip out javascript
			'@<[\/\!]*?[^<>]*?>@si',            // Strip out HTML tags
			'@<style[^>]*?>.*?</style>@siU',    // Strip style tags properly
			'@<![\s\S]*?--[ \t\n\r]*>@'         // Strip multi-line comments
		  );
		
			$output = preg_replace($search, '', $input);
			return $output;
		  }
		
		
		
		
		function get_file_extension($file){
			$file_parts = pathinfo($file);
			$fileExt = strtolower($file_parts['extension']);
			
			return $fileExt;
		}
		
		
		function is_allowed_image_type($img, $allowedTypes){
			$imgInfo = getimagesize($img);
			$imgType = $imgInfo["mime"];
			$allowed = false;
			
			if(strpos($allowedTypes, $imgType) === false)
			{
				$allowed = false;
			} else {
				$allowed = true;
			}
			
			return $allowed;
		}
			
		function is_valid_email($email){
			if (eregi("^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$", $email)){ 
				return true;
			}else{
				return false;
			}
		}
			
		function	load_settings(){
			 $objDB = self::objDB();
			$query		=	"select * from settings";
			
			$result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get settings - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("settings(s) Not Found");
        }
			$object	=	array();
			while($rec	=	$result->fetch_object()){
				 $object[$rec->var_name]	=	$rec->var_value;
			}
			return $object;
		}
		
		function	reload_settings(){
			unset($this->conf);
			$this->conf	=	$this->load_settings();
		}
		
		
			
	function	get_settings($group='general'){
                $objDB  = self::objDB();
		$query		=	"select * from `settings` where `group`='$group' order by `id` asc";
		
                
			$result = $objDB->query($query);

        if ($objDB->errno) {
            throw new Exception("Select Get settings - $objDB->errno - $objDB->error");
        }

        if (!$result->num_rows) {
            throw new Exception("settings (s) Not Found");
        }
			$object	=	array();
			while($rec	=	$result->fetch_object()){
				 $object[]	=	$rec;
			}
			return $object;
                
                
	}		
		function 	check_empty($array){
			foreach($array as $key=>$val){
				if(empty($val)){
					$key	=	str_replace("_"," ",$key);
					$error	.=	'<li>Please fill out the <strong>'.$key.'</strong> field</li>';
				}
			}
			
			if(!empty($error)){
				$res['error']	=	$error;
				$res['status']	=	"error";
			}else{
				$res['status']	=	"noerror";
			}
			return $res;
		}

		
		function	safe_redirect($url="index.php", $type="both"){
			
			switch($type){
				case "both":				
				@header("Location:$url");
				echo '<script type="text/javascript">window.location="'.$url.'"</script>';
				break;
				
				case "javascript":
				echo '<script type="text/javascript">window.location="'.$url.'"</script>';
				break;
				
				case "header":
				@header("Location:$url");
				break;
			}
		}
		
		function	load_js(){
				foreach($this->js_files as $url){
					echo '<script src="'.$url.'" type="text/javascript" charset="utf-8"></script>'."\n";
				}
		}
		
		function	add_js($url,$js_dir='assets/js',$remote_url=false){
			if($remote_url==true){
				$this->js_files[]	=	$url;
			}else{
				$this->js_files[]	=	$js_dir.'/'.$url;
			}
		}
		
		function	notification($message,$type='success')
		{
			//return	'<div class="'.$type.' notification">'.$message.'</div>';
			if($type=='fail'){
			return		'<div class="alert alert-danger alert-dismissable callout callout-danger" ><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="icon fa fa-ban"></i> Alert!</h4>'.$message.'</div>';
			
			}else{
				return		'<div class="alert alert-success alert-dismissable callout callout-success" ><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4>	<i class="icon fa fa-check"></i> Alert!</h4>'.$message.'</div>';

				}
		}
		
		function load_css()
		{
			if(!empty($this->css_files))
			{
				foreach($this->css_files as $css){
						echo $css."\n";
				}
			}
		}
		
		
		function	gits_head(){
			$this->load_css();
			$this->load_js();	
		}
		
		
		function add_css($url, $css_dir="assets/css",$media="all",$id=''){
			$path	=	$css_dir.'/'.$url;
			if($id==''){
				$id	=	str_replace(".","_",$url);
				}
			
			$this->css_files[]	=	"<link type=\"text/css\" href=\"$path\" id=\"$id\" rel=\"stylesheet\" media=\"$media\" />";
		}
		
		
		
		
		function	paginate($total,$current_page,$url,$arrows=false, $adjacants=5){
		
			$pages	=	ceil($total/$this->conf->records_per_page);
			
			if($arrows){
				$prev	=	($current_page>1)?'<li><a class="prev_page" href="'.$url.'?page='.($current_page-1).'">&laquo;</a></li>':'<li><span class="prev_page_inactive">&laquo;</span></li>';
				$next	=	($current_page<$pages)?'<li><a class="next_page" href="'.$url.'?page='.($current_page+1).'">&raquo;</a></li>':'<li><span class="next_page_inactive">&raquo;</span></li>';
			}
			
			if($current_page>=$adjacants+1 and $current_page<=$pages){
				$loop_start	=	$current_page-$adjacants;
			}else{
				$loop_start	=	1;
			}
			
			if($pages	<=	($current_page+$adjacants)){
				$loop_end	=	$pages;
			}else{
				$loop_end	=	$current_page+$adjacants;
			}
			
			
			for($i=$loop_start; $i<=$loop_end; $i++){
				if($current_page==$i){
					$res .=	'<li><span class="current_page">'.$i.'</span></li>';						
				}else{
					$res .=	'<li><a href="'.$url.'?page='.$i.'">'. $i.'</a></li>';
				}
			}
			
			
			echo ($pages>1)?'<ul class="pagination pagination-sm no-margin pull-right">'.$prev.$res.$next.'</ul>':'';
		}
		
		function	paginate_query($total,$current_page,$url,$arrows=false, $adjacants=5){
		
			$pages	=	ceil($total/$this->conf->records_per_page);
			
			if($arrows){
				$prev	=	($current_page>1)?'<li><a class="prev_page" href="'.$url.'&page='.($current_page-1).'">&laquo;</a></li>':'<li><span class="prev_page_inactive">&laquo;</span></li>';
				$next	=	($current_page<$pages)?'<li><a class="next_page" href="'.$url.'&page='.($current_page+1).'">&raquo;</a></li>':'<li><span class="next_page_inactive">&raquo;</span></li>';
			}
			
			if($current_page>=$adjacants+1 and $current_page<=$pages){
				$loop_start	=	$current_page-$adjacants;
			}else{
				$loop_start	=	1;
			}
			
			if($pages	<=	($current_page+$adjacants)){
				$loop_end	=	$pages;
			}else{
				$loop_end	=	$current_page+$adjacants;
			}
			
			$res	=	'';
			for($i=$loop_start; $i<=$loop_end; $i++){
				if($current_page==$i){
					$res .=	'<li><span class="current_page">'.$i.'</span></li>';						
				}else{
					$res .=	'<li><a href="'.$url.'&page='.$i.'">'. $i.'</a></li>';
				}
			}
			
			
			echo ($pages>1)?'<ul class="pagination pagination-sm no-margin pull-right">'.$prev.$res.$next.'</ul>':'';
		}
		
		
		
		
		function get_current_file_name(){
			$file_name	=	$_SERVER['PHP_SELF'];
			$parts		=	explode('/',$file_name);
			return	$parts[count($parts)-1];
		}
		
		
		
		
		
		
		
		
		
		
		
	}
	
	
?>