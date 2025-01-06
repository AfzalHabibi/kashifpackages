<?php include('../models/config.php');

	$orders		=	 new Order();
	
	$order	=	$orders->get_order($get['orderID'])	

?>
<div class="row">
            <div class="col-md-12">
           
          
          
           
                <div class="box-header">
                 <h2 class="box-title">Oder Id <?php echo $order->orderID;?></h2>
                  <h3 class="box-title">
                      <small>
                        	
                           
                             <?php 
								 	$status	=	$order->orderSstatus;
									
								 if($status=='completed'){?>
                      <span class="label label-success">Completed </span>
                      <?php }elseif($status=='new'){?>
					   <span class="label label-warning">New</span>
					  <?php }if($status=='cancel'){?>
					   <span class="label label-danger">Cancel</span>
					  <?php }elseif($status=='pending'){?>
					   <span class="label label-danger">Pending</span>
					  <?php }?>
                      </small>
                  </h3>
                  
                  <div class="col-md-8" style="float:right;">
                  <form method="post" action="<?php echo $util->conf['site_url'];?>process/update_order.php" enctype="multipart/form-data">
             
              
              
              <div class="form-group col-md-8">
                    <label for="contact_start"><strong>Order Status:</strong> </label>
	<input type="hidden" name="order_id" value="<?php echo $order->orderID;?>" />
    
    
    <select name="orderstatus"  class="form-control" required >
                     <option value="">Please Select</option>
                      <option value="pending">Pending</option>
                      
                       <option value="cancel">Cancel</option>
                       
                        <option value="complete">Complete</option>
                    
                    </select>
               </div>
               
               
               
               
               
                
               
               
               
             
               
                 <div class="col-md-4">
                   <label for="contact_start"><strong>&nbsp;</strong> </label>
                    <input type="submit" value="Update" class="btn btn-block btn-primary" name="addStudent">
                   
                     
                    
                </div>
				</form>
                  </div>
                  
                </div><!-- /.box-header -->
                <!-- /.box-body -->
                
                  <div class="box box-primary box-solid" style="margin-bottom: 0;">
                    <div class="box-header with-border">
                    
                    
                      <div class="col-md-12">
                          <h3 class="box-title"><i class="fa fa-fw fa-user"></i>  <?php echo $order->firstName;?> <?php echo $order->middleName;?>| Customer</h3>
                      </div>
                      
                      
                      
                      <!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body" style="display: block;">
                      <div class="box-body table-responsive no-padding">
                          

                          <div class="box-body ">
                            <div class="col-md-12">
            <div class="col-md-6"><strong>Name:</strong></div> 				
            <div class="col-md-6"> <?php echo $order->firstName;?> <?php echo $order->middleName;?></div>
            
            <div class="col-md-6"><strong>E-mail:</strong></div>  			
            <div class="col-md-6"> <?php echo $order->email;?>  </div> 
            
            <div class="col-md-6"><strong>Phone:</strong></div>  			
            <div class="col-md-6"><?php  echo $order->contactNumber;?>?> </div>
             
            <div class="col-md-6"><strong>Address:</strong></div>  	
            <div class="col-md-6"><?php echo $order->streetAddress;?>  <?php echo $order->city;?> <?php echo $order->state;?> Pakistan  </div>
             
            <div class="col-md-6"><strong>Order Date:</strong></div>	
            <div class="col-md-6"><?php $sst	=strtotime($order->orderDdate); echo date('Y-m-d',$sst);?></div>
            
             	
            
                                
                            
                            	
                                
                            </div>
                            <span class="clearfix"></span>
                            
                          </div><!-- /.box-body -->
                        </div>
                    </div><!-- /.box-body -->
                  </div>
                  
                  <br>

                  
                  
                  <div class="box box-primary box-solid" style="margin-bottom: 0;">
                    <div class="box-header with-border">
                      <div class="col-md-12">
                          <h3 class="box-title"><i class="fa fa-fw fa-user"></i> Order Products</h3>
                      </div>
                      
                      
                      
                      <!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body" style="display: block;">
                      <div class="box-body table-responsive no-padding">
                          

                          <div >
                            
            
            
             <table class="table">
                	
		<thead>
			<tr bgcolor="#CCCCCC">
                    <th class="item sortable" colspan="2" data-sort="string-ins">Item</th>
                    <th class="item_cost sortable" data-sort="float">Cost</th>
                    <th class="quantity sortable" data-sort="int">Qty</th>
                    <th class="line_cost sortable" data-sort="float">Total</th>
			</tr>
		</thead>
		
		
		
		<tbody id="order_refunds">
        
         <?php 
		 $order_total	=	0;
		 $order_quantity	=	0;
		 foreach($orders->get_order_items($get['orderID'])	as $item){
						
						?>
                        
                    <tr> <td class="item sortable" colspan="2" data-sort="string-ins"><?php echo $item->productID;?></td>
                    <td class="item_cost sortable" data-sort="float"><?php echo $item->unitPrice;?></td>
                    <td class="quantity sortable" data-sort="int"><?php echo $item->quantity;?></td>
                    <td class="line_cost sortable" data-sort="float"><?php echo $item->quantity*$item->unitPrice;
					
					 $order_total	+=	$item->quantity*$item->unitPrice;
					 $order_quantity	+=	$item->quantity;
					 ?></td>
</tr>
                    
                  <?php }?>
                  
                  <tr> <td class="item sortable" colspan="2" data-sort="string-ins"><strong>Order Total:</strong></td>
                    <td class="item_cost sortable" data-sort="float">&nbsp;</td>
                    <td class="quantity sortable" data-sort="int"><strong><?php echo $order_quantity;?></strong></td>
                    <td class="line_cost sortable" data-sort="float"><strong><?php 
					
					echo  $order_total;?></strong></td>
</tr>
				</tbody>
	</table>	
            
                                
                            
                            	
                                
                            
                            <span class="clearfix"></span>
                            
                          </div><!-- /.box-body -->
                        </div>
                    </div><!-- /.box-body -->
                  </div>
                  
                  
                
                    
                  
                  <span class="clearfix"></span>
                  
               
            
           	
           		</div>
           </div>