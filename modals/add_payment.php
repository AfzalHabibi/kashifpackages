
<?php include('../models/config.php');

?>
<div class="row">
            <div class="col-md-12">
           
          
           
               <form method="post" action="" enctype="multipart/form-data">
               <?php echo (!empty($notification)?$notification:''); ?>
             
              
              <div class="form-group col-md-12">
                    <label for="info_source"><strong>Date:</strong> </label>
					<div class="input-group">
                    <input type="text" name="visit_date" id="datepicker" data-date-format="dd-mm-yyyy" class="form-control calendar" required size="55"/>
                     
                     <span class="input-group-addon">
           <span class="glyphicon glyphicon-calendar"></span>
                        </span></div>
                    
               </div>
              
               
               <div class="form-group col-md-12">
              
                    <label for="std_name"><strong>Descriptions:</strong> </label>
	<textarea name="std_name" class="form-control" required size="55" placeholder="Write Here"></textarea>
               </div>
               
               <div class="form-group col-md-12">
                    <label for="std_address"><strong>Amount:</strong> </label>
					<input type="text" name="std_address" class="form-control" required size="55" placeholder="Email">
               </div>
               
                
               <div class="form-group col-md-12">
          <label for="note"style="margin-bottom:10px"><strong>Category:</strong> </label><br>
	
    				<div class="npack" style="margin-bottom:10px">
    				<label class="radio-inline">
                      <input type="radio" name="status" value="Category-1">Category 1
                    </label>
                    <label class="radio-inline">
                      <input type="radio" name="status" value="Category-2">Category 2
                    </label>
                    <label class="radio-inline">
                    <input type="radio" name="status" value="Category-3">Category 3
    				</label>
                   
    				</div>
               </div>
               
               <div class="form-group col-md-6">
          <label for="note"style="margin-bottom:10px"><strong>Upload Receipt:</strong> </label><br>
	
    				<input type="file">
                   
    				</div>
               </div>
               
                 <div class="col-md-6">
                    <div class="col-md-6">
                    <input type="submit" value="Save" class="btn btn-block btn-primary" name="addStudent">
                    </div>
                     
                    
                </div>
				</form>
            
           	
           		</div>