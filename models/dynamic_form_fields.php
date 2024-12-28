<?php


	
	class html_fields{
		
		
		function html_fields(){
		}
		
		
		function	generate_html($name, $type, $value=null, $options = array(), $id='', $classes	=	null){
			
			
			$classes	=	implode(" ",(array)$classes);
			switch($type){
				case	"text":
					 return $this->generate_text_field($name, $value, $classes, $id);
				break;
				
				case	"textarea":
					 return $this->generate_textarea($name, $value, $options, $classes, $id);
				break;
				
				case	"select":
					 return $this->generate_select_box($name, $value, $options, $classes, $id);
				break;
				
				case	"radio":
					return $this->generate_radio($name, $value, $options, $classes);
				break;
				
				case	"checkbox":
					return $this->generate_checkbox($name, $value, $classes);
				break;
			}
			
		}
		
		
		function	generate_checkbox($name, $value='',$options, $classes='checkbox'){
			
			$classes	=	empty($classes)?"checkboxs":$classes;
			if($value==1){
				$checked	=	' checked="checked" ';
			}
			$out	.=	'<label class="inline">'.str_replace("_"," ",$name).'</label>';
			$out	.=	'<input type="checkbox" name="conf['.$name.']" value="1" class="'.$classes.' form-control" '.$checked.'/>';
			return $out;
		}
		
		
		function	generate_radio($name, $value='', $options=array(), $classes='radio_btn'){
			$out	.=	'<label>'.str_replace("_"," ",$name).'</label>';
			foreach($options	as	$label=>$val){
					
				if($val==$value){
					$out	.=	'<b>'.$label.'</b><input type="radio" name="conf['.$name.']" value="'.$val.'" checked="checked" class="'.$classes.' form-control">';
				}else{
					$out	.=	'<b>'.$label.'</b><input type="radio" name="conf['.$name.']" value="'.$val.'" class="'.$classes.' form-control>';
				}
			}
			
			return $out;
		}
		
		function	generate_text_field($name, $value='', $classes='', $id=''){
			$res	=	'';
			$res	.=	'<label>'.str_replace("_"," ",$name).'</label>';
			$res	.=	'<input type="text" name="conf['.$name.']" value="'.$value.'" class="'.$classes.' form-control" id="'.$id.'" />';
			return $res;
		}
		
		function	generate_textarea($name, $value='', $classes='', $id=''){
			$res	.=	'<label>'.str_replace("_"," ",$name).'</label>';
			$res	.=	'<textarea cols="50" rows="4" name="conf['.$name.']" class="'.$classes.' form-control" id="'.$id.'">'."\n".$value."\n".'</textarea>';
			return	$res;
		}
		
		function	generate_select_box($name, $value='',$options	=	array(), $classes='', $id=''){
			$res	.=	'<label>'.str_replace("_"," ",$name).'</label>';
			$res	.=	'<select name="conf['.$name.']" id="'.$id.'" class="'.$classes.' form-control">';
			
			foreach($options as $key => $val){
				$res	.="\n";
				if($val==$value){
					$res	.=	'<option value="'.$val.'" selected="selected">'.$key.'</option>';
				}else{
					$res	.=	'<option value="'.$val.'" >'.$key.'</option>';
				}
				
			}
			$res	.="\n";
			$res	.=	'</select>';
			return	$res;
		}
		
	}
	
	
	$html	=	new	html_fields();
	//echo $html->generate_html("phone_number","select", "2", array("one"=>"1","two"=>"2"),'hh',array('orgasm','khota'));

?>