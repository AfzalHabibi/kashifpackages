
<?php include('../models/config.php');

?>  <form method="post" action="<?php echo $util->conf['site_url'];?>process/add_payment_category.php" enctype="multipart/form-data">
<div class="row">
            <div class="col-md-12">
           
          
           
             
               <?php echo (!empty($notification)?$notification:''); ?>
             
              
              
              
               
               
               
               <div class="form-group col-md-12">
                    <label for="std_address"><strong>name:</strong> </label>
					<input type="text" name="category_name" class="form-control" required size="55" >
                    <input type="hidden" name="category_type" class="form-control" required value="<?php echo $get['category_type']?>" size="55" >
                    <input type="hidden" name="user_id" class="form-control" value="<?php echo $objUser->user_id;?>" required size="55" >
               </div>
               
                
               
               
               
               </div>
               
                 <div class="col-md-6">
                    <div class="col-md-6">
                    <input type="submit" value="Save" class="btn btn-block btn-primary" >
                    </div>
                     
                    
                </div>
				
            
           	
           		</div></form>