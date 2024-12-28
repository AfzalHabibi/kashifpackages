<?php
include('../models/config.php');

sleep(1);        
try {
    $p = new Product();

    $p->productID = isset($post['productID']) ? $post['productID'] : 0;
    $p->getProduct();
    
    //$products = Product::getProducts($start, $count, $config);
    
        echo("
<tr id='tr_$p->productID'> 
                    	<td>$p->productID <input type='hidden' name='productID[]' value='$p->productID' /></td>
						
                        <td>
    <div class='product-title'>$p->productName</div>
    <textarea     name='p_desc[]' class='p_desc'></textarea>
    </td>
                        <td>
    <div class='view-count'>$p->quantity </div></td>
	<td><input type='number'   onchange='update_sale($p->productID)' name='quantity[]' class='quantity' value='0'  /></td>
	<td><input type='number'   name='unit[]' class='unit' value='10'  /></td>
                        <td>
    <div class='product-price'> <input type='number' min='$p->saleprice' value='$p->unitPrice' name='price[]'  onchange='update_sale($p->productID)' class='price' step='any'  /> </div></td>
	<td>
    <div class='product-price_subtotal'> <input type='number' readonly  step='any'  value='0'   class='subtotal'  /> </div></td>
	
	
                        <td>");?> 
                        
												<a  onclick="removeRow(this)" class=" alert-danger" style="padding:5px;" href="javascript:;" title="Delete"><i class="fa fa-fw fa-trash"></i>
                                                   Delete</a>
												<?php   echo "</td></tr>";
    
} catch (Exception $ex) {
    echo($ex->getMessage());
}
?>