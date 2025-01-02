
<?php include('../models/config.php');

?>
<div class="row">
            <div class="col-md-12">
           
          
           
               <form method="post" action="process/add_user.php" enctype="multipart/form-data">
               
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
              
                    <label for="std_name"><strong>Branch Name:</strong> </label>
	<input type="text" name="std_name" class="form-control" size="55" placeholder="Branch Name">
               </div>
               <div class="form-group col-md-6">
                    <label for="std_phone"><strong>User Name:</strong> </label>
			<input type="tel" name="userName" class="form-control" size="12"  value="<?php echo($objUser->userName);?>" placeholder="User Name">
            <?php
                    if(isset($errors['username'])){
                      echo $util->notification($errors['username'],"fail");
                    }
                    ?>
               </div>
               <div class="form-group col-md-6">
                    <label for="std_address"><strong>Email:</strong> </label>
	<input type="text" name="email" class="form-control" required size="55"  value="<?php echo($objUser->email);?>" placeholder="Email">
		<?php
                    if(isset($errors['email'])){
                      echo $util->notification($errors['email'],"fail");
                    }
                    ?>
               </div>
       			
                
               <div class="form-group col-md-6">
                    <label for="note"><strong>Mobile No.:</strong> </label>
	<input type="text" name="phone" class="form-control"  size="55" placeholder="Mobile No.">
               </div>
               
                              
               
               <div class="form-group col-md-6">
                    <label for="note"><strong>Location:</strong> </label>
	<input type="tel" name="location" class="form-control"  size="55" placeholder="Location">
               </div>
               
               <div class="form-group col-md-6">
                    <label for="contact_start"><strong>Contract Start:</strong> </label>
	<div class="input-group">
                    <input type="text" name="visit_date" id="datepicker" data-date-format="dd-mm-yyyy" class="form-control calendar"  size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
    
               </div>
               
               
               
               <div class="form-group col-md-6">
                    <label for="note"><strong>Contract End:</strong> </label>
	<div class="input-group">
                    <input type="text" name="contract_end" id="datepicker" data-date-format="dd-mm-yyyy" class="form-control calendar"  size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
    
               </div>
               
               
               
               
               <div class="form-group col-md-6">
                    <label for="info_source"><strong>Password:</strong> </label>
					<input type="password" name="password" class="form-control" required>
                <?php
                    if(isset($errors['password'])){
                      echo $util->notification($errors['password'],"fail");
                    }
                    ?>    
               </div>
               
               
               
               
					
                <span class="clear clearfix"></span>	
                 <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
				</form>
            
           	
           		</div>
           </div>