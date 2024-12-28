<?php 
	include('../models/config.php');
		
		
		
		$page_title	=	'Order Details';
		
		
		
		
		
		$purchase 					= 		new payment();
		
		
		$orders						=	 	new Order();
	
		$order						=		$orders->get_order($get['orderID']);
		$purchase_payments			=	   	$purchase->get_order_payments($get['orderID']);
		
		$categories					=	  	$purchase->get_categories(0);
		

?><html xmlns:v="urn:schemas-microsoft-com:vml"
xmlns:o="urn:schemas-microsoft-com:office:office"
xmlns:x="urn:schemas-microsoft-com:office:excel"
xmlns="http://www.w3.org/TR/REC-html40">

<head>
<meta http-equiv=Content-Type content="text/html; charset=windows-1252">
<meta name=ProgId content=Excel.Sheet>
<meta name=Generator content="Microsoft Excel 14">
<link rel=File-List href="challan_files/filelist.xml">
<!--[if !mso]>
<style>
v\:* {behavior:url(#default#VML);}
o\:* {behavior:url(#default#VML);}
x\:* {behavior:url(#default#VML);}
.shape {behavior:url(#default#VML);}
</style>
<![endif]-->
<style id="challan_12861_Styles">
<!--table
	{mso-displayed-decimal-separator:"\.";
	mso-displayed-thousand-separator:"\,";}
.xl1512861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl6512861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl6612861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl6712861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:75pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl6812861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt solid windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl6912861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl7012861
	{padding:0px;
	mso-ignore:padding;
	color:white;
	font-size:11.0pt;
	font-weight:700;
	font-style:italic;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	background:black;
	mso-pattern:black none;
	 white-space:normal;}
.xl7112861
	{padding:0px;
	mso-ignore:padding;
	color:white;
	font-size:18.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Cambria, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border:1.5pt solid gray;
	background:black;
	mso-pattern:black none;
	 white-space:normal;}
.xl7212861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl7312861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl7412861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:bottom;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl7512861
	{padding:0px;
	padding-top:5px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:top;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl7612861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl7712861
	{padding:0px;
	padding-top:5px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:top;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl7812861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:bottom;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:.5pt solid black;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl7912861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	border-top:none;
	border-right:none;
	border-bottom:.5pt solid black;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl8012861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	border-top:none;
	border-right:none;
	border-bottom:.5pt solid black;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl8112861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:.5pt solid black;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl8212861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt solid black;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl8312861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	border-top:.5pt solid black;
	border-right:none;
	border-bottom:.5pt solid black;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl8412861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
.xl8512861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:right;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	 white-space:normal;}
-->
</style>
</head>

<body>
<!--[if !excel]>&nbsp;&nbsp;<![endif]-->
<!--The following information was generated by Microsoft Excel's Publish as Web
Page wizard.-->
<!--If the same item is republished from Excel, all information between the DIV
tags will be replaced.-->
<!----------------------------->
<!--START OF OUTPUT FROM EXCEL PUBLISH AS WEB PAGE WIZARD -->
<!----------------------------->

<div id="challan_12861" align=center x:publishsource="Excel">

<table border=0 cellpadding=0 cellspacing=0 width=704 style='border-collapse:
 collapse;table-layout:fixed;width:528pt'>
 <col width=64 span=11 style='width:48pt'>
 <tr height=20 style='height:15.0pt'>
  
  <td colspan=11 rowspan=4 class=xl6712861 width=576 style='border-bottom:.5pt solid black;
  width:432pt'>Kashif Packages</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
 </tr>
 <tr height=37 style='mso-height-source:userset;height:27.75pt'>
 </tr>
 <tr height=20 style='height:15.0pt'>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl6512861 style='height:15.0pt'></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl6912861 style='height:15.0pt'>Deal in: All
  Kinds Of Corrugated Box &amp; Rolls</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl6512861 style='height:15.0pt'></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl7012861 style='height:15.0pt'>22 Km Lahore Jaranwala Rad Dhamkay Opp Hanif Flour Mill Cell: +92-300-4496598 +92-333-4167041</td>
 </tr>
 <tr height=21 style='height:15.75pt'>
  <td height=21 class=xl1512861 style='height:15.75pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
 </tr>
 <tr height=22 style='height:16.5pt'>
  <td height=22 class=xl1512861 style='height:16.5pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td colspan=3 rowspan=2 class=xl7112861>Delivery Challan</td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
 </tr>
 <tr height=22 style='height:16.5pt'>
  <td height=22 class=xl1512861 style='height:16.5pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
 </tr>
 <tr height=21 style='height:15.75pt'>
  <td height=21 class=xl1512861 style='height:15.75pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl8412861 style='height:15.0pt'>Ref NO.</td>
  <td colspan=2 class=xl8012861><?php echo $order->orderID;?></td>
  <td class=xl1512861></td>
  <td class=xl8512861>P.O#:</td>
  <td colspan=2 class=xl8012861><?php echo $order->po;?></td>
  <td class=xl1512861></td>
  <td class=xl8512861>DATE:</td>
  <td colspan=2 class=xl8212861><?php  echo date('j-m-Y',strtotime($order->date_order));?></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1512861 style='height:15.0pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1512861 style='height:15.0pt'>M/S</td>
  <td colspan=10 class=xl8012861><?php echo $objUser->get_user_meta( $order->customer_id,  'full_name');?></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl8012861 style='height:15.0pt'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl8312861 style='height:15.0pt'><?php echo $objUser->get_user_meta( $order->customer_id,  'address');?></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1512861 style='height:15.0pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
 </tr>
 <tr height=20 style='height:15.0pt' align="center">
  <td height=20 class=xl7412861 style='height:15.0pt'>NO</td>
  <td colspan=6 class=xl7212861 style='border-left:none'>PARTICULARS</td>
  <td colspan=2 class=xl7312861 style='border-left:none'>Unit</td>
  <td colspan=2 class=xl7312861 style='border-left:none'>Quantity</td>
 </tr>
 
 <?php 
		$n	=	1	;
		 
		 foreach(array_reverse($orders->get_order_items($get['orderID']))	as $item){
						
						?>

 
 <tr height=20 style='height:15.0pt' align="center">
  <td height=20 class=xl7712861 style='height:15.0pt'><?php echo $n;?></td>
  <td colspan=6 class=xl7512861 style='border-right:.5pt solid black;
  border-left:none; text-align:left; padding:5px;'><?php $objP = new Product();
    $objP->productID = $item->productID; 
    $objP->getProduct(); echo $objP->productName; ?></td>
  <td colspan=2 class=xl7512861 style='border-right:.5pt solid black;
  border-left:none'><?php echo $item->unit;?></td>
  <td colspan=2 class=xl7512861 style='border-right:.5pt solid black;
  border-left:none'><?php echo $item->quantity;?></td>
 </tr>
 <?php $n++; }?>
 
 
 
 
 <?php for($ii=1;$ii<=22-$n;$ii++){
	?>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7712861 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7512861 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td colspan=2 class=xl7512861 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td colspan=2 class=xl7512861 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 
 <?php
}?>
 
 
 
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7812861 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7912861 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td colspan=2 class=xl7912861 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td colspan=2 class=xl7912861 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1512861 style='height:15.0pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1512861 style='height:15.0pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td colspan=2 class=xl6912861>Signature:</td>
  <td colspan=3 class=xl8212861>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1512861 style='height:15.0pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1512861 style='height:15.0pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td colspan=3 class=xl6612861>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1512861 style='height:15.0pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
 </tr>
 <![if supportMisalignedColumns]>
 <tr height=0 style='display:none'>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
 </tr>
 <![endif]>
</table>

</div>


<!----------------------------->
<!--END OF OUTPUT FROM EXCEL PUBLISH AS WEB PAGE WIZARD-->
<!----------------------------->
</body>

</html>
