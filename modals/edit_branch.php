<?php include('../models/config.php');
	$single_user = new User();
?>
<div class="row">
            <div class="col-md-12">
           
          
           
               <form method="post" action="process/update_customer.php" enctype="multipart/form-data">
               
               <?php
			   
			 
if(isset($_SESSION['msg'])){
    $msg = $_SESSION['msg'];
    echo $util->notification($msg);
    unset($_SESSION['msg']);
}
if(isset($_SESSION['msgErr'])){
    $msgErr = $_SESSION['msgErr'];
   echo $util->notification($msgErr,"fail");
    unset($_SESSION['msgErr']);
}
if(isset($_SESSION['errors'])){
    $errors = $_SESSION['errors'];
	
//    echo("<div>$errors</div>");
//    unset($_SESSION['errors']);
}
?>
               <?php echo (!empty($notification)?$notification:''); ?>
               
               
               <div class="form-group col-md-6">
                    <label for="note"><strong>Name:</strong> </label>
	<input type="text" name="full_name" class="form-control"  size="55" value="<?php echo $single_user->get_user_meta( $get['customer_id'],  'full_name');?>">
               </div>
               
                <div class="form-group col-md-6">
                    <label for="note"><strong>Mobile No.:</strong> </label>
	<input type="text" name="phone" class="form-control"  size="55"  value="<?php echo $single_user->get_user_meta( $get['customer_id'],  'phone');?>">
    <input type="hidden" name="role" class="form-control" value="<?php echo $get['type'];?>">
    <input type="hidden" name="customer_id" class="form-control" value="<?php echo $get['customer_id'];?>">
    
    
               </div>
               
               
                <div class="form-group col-md-6">
                    <label for="note"><strong>Address:</strong> </label>
	<textarea name="address" class="form-control"  >  <?php echo $single_user->get_user_meta( $get['customer_id'],  'address');?></textarea>
               </div>
               
                              
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
					
                <span class="clear clearfix"></span>	
                 <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
				</form>
            
           	
           		</div>
           </div>