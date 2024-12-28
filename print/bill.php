<?php 
	include('../models/config.php');
		
		
		
		$page_title	=	'Order Details';
		
		
		
		
		
		$purchase 					= 		new payment();
		
		
		$orders						=	 	new Order();
	
		$order						=		$orders->get_order($get['orderID']);
		$purchase_payments			=	   	$purchase->get_order_payments($get['orderID']);
		
		$categories					=	  	$purchase->get_categories(0);
		

?>
<html xmlns:v="urn:schemas-microsoft-com:vml"
xmlns:o="urn:schemas-microsoft-com:office:office"
xmlns:x="urn:schemas-microsoft-com:office:excel"
xmlns="http://www.w3.org/TR/REC-html40">

<head>
<meta http-equiv=Content-Type content="text/html; charset=windows-1252">
<meta name=ProgId content=Excel.Sheet>
<meta name=Generator content="Microsoft Excel 14">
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
	font-size: 48pt;
    font-weight: bold;
    font-style: italic;
    text-decoration: none;
    font-family: arial;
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
	color:#000;
	font-size:13.0pt;
	font-weight:700;
	font-style:italic;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	background:#fff;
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
	vertical-align:middle;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl7312861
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
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl7412861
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
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl7612861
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
.xl7712861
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
.xl7812861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:20pt;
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
	border-left:none;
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
	vertical-align:middle;
	border-top:none;
	border-right:none;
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
	text-align:general;
	vertical-align:bottom;
	border-top:none;
	border-right:.5pt solid black;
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
.xl8612861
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
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl8712861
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
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl8812861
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
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl8912861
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
	border-top:.5pt solid black;
	border-right:none;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl9012861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:18.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Cambria, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:.5pt solid black;
	border-right:none;
	border-bottom:none;
	border-left:none;
	background:white;
	mso-pattern:black none;
	white-space:normal;}
.xl9112861
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:18.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Cambria, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	white-space:normal;}
.xl9212861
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
	border-top:.5pt solid black;
	border-right:none;
	border-bottom:none;
	border-left:none;
	background:black;
	mso-pattern:black none;
	white-space:normal;}
.xl9312861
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
	background:black;
	mso-pattern:black none;
	white-space:normal;}
.xl9412861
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
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:.5pt solid black;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
-->
</style>
</head>

<body>
 
<div id="challan_12861" align=center x:publishsource="Excel">

<table border=0 cellpadding=0 cellspacing=0 width=663 style='border-collapse:
 collapse;table-layout:fixed;width:497pt'>
 <col width=64 span=6 style='mso-width-source:userset;mso-width-alt:2340;
 width:48pt'>
 <col width=29 style='mso-width-source:userset;mso-width-alt:1060;width:22pt'>
 <col width=67 style='mso-width-source:userset;mso-width-alt:2450;width:50pt'>
 <col width=56 style='mso-width-source:userset;mso-width-alt:2048;width:42pt'>
 <col width=127 style='mso-width-source:userset;mso-width-alt:4644;width:95pt'>
 <col width=0 style='display:none;mso-width-source:userset;mso-width-alt:2340'>
 <tr height=20 style='height:15.0pt'>
  
  <td colspan=11 rowspan=4 class=xl6712861 style=' 
  width:401pt'><img width=172 height=87 src="logo.jpeg"
  v:shapes="image1.jpeg"> Kashif Packages
  <span style="
    font-size: 17px;
">Cell: &#128222; +92-300-4496598  &#9742; 056-2311786 &#x1F4E7; kashif.packages@yahoo.com</span>
	</td>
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
  <td colspan=11 height=20 class=xl6912861 style='height:15.0pt; font-size: 24px;'>Deal in: All
  Kinds Of Corrugated Box &amp; Packing Tapes</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl6512861 style='height:15.0pt'></td>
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
  <td colspan=3 rowspan=2 class=xl7112861>Bill</td>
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
  <td colspan=2 class=xl7912861><?php echo $order->orderID;?></td>
  <td class=xl1512861></td>
  <td class=xl8512861>P.O#:</td>
  <td colspan=3 class=xl8012861><?php echo $order->po;?></td>
   
  <td class=xl8512861>DATE:</td>
  <td colspan=2 class=xl8112861><?php  echo date('j-m-Y',strtotime($order->date_order));?></td>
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
  <td colspan=10 class=xl7912861><strong><?php echo $objUser->get_user_meta( $order->customer_id,  'full_name');?></strong></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl7912861 style='height:15.0pt'>&nbsp; </td>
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
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7212861 style='height:15.0pt'>NO</td>
  <td colspan=6 class=xl7212861 style='border-left:none'>PARTICULARS</td>
  <td class=xl7212861 style='border-left:none'>Quantity</td>
  <td class=xl9412861>Rate</td>
  <td colspan=2 class=xl7212861 style='border-left:none'>Amount</td>
 </tr>
  <?php 
		 $order_total	=	0;
		 $order_quantity	=	0;
		 $n	=	1;
		 foreach(array_reverse($orders->get_order_items($get['orderID']))	as $item){
						
						?>
<tr height=20 style='height:15.0pt' align="center">
  <td height=20 class=xl7612861 style='height:15.0pt'><?php echo $n;?></td>
  <td colspan=6 class=xl7412861 style='border-right:.5pt solid black;
  border-left:none; text-align:left; padding:5px; padding-top:3px;'> <?php $objP = new Product();
    $objP->productID = $item->productID; 
    $objP->getProduct(); echo $objP->productName; ?></td>
  <td class=xl8712861 style='border-top:none;border-left:none'><?php echo $item->quantity;?></td>
  <td class=xl8612861 style='border-top:none'><?php echo $item->unitPrice;?></td>
  <td colspan=2 class=xl7412861 style='border-right:.5pt solid black;
  border-left:none'><?php echo number_format($item->quantity*$item->unitPrice);
					
					 $order_total	+=	$item->quantity*$item->unitPrice;
					 $order_quantity	+=	$item->quantity;
					 ?></td>
 </tr> 
 <?php $n++; }?>
 
 
 
 
 <?php for($ii=1;$ii<=24-$n;$ii++){
	?>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7612861 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7412861 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7612861 style='border-left:none'>&nbsp;</td>
  <td class=xl7312861>&nbsp;</td>
  <td colspan=2 class=xl7412861 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 
 <?php
}?>
 
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7712861 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7812861 style='border-right:.5pt solid black;
  border-left:none'></td>
  <td class=xl7712861 style='border-left:none'>&nbsp;</td>
  <td class=xl8212861>&nbsp;</td>
  <td colspan=2 class=xl7812861 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=21 style='mso-height-source:userset;height:15.75pt'>
  <td height=21 class=xl1512861 style='height:15.75pt'></td>
  <td class=xl1512861 colspan="5"> <strong>Delivery Date:</strong><?php $sst	=strtotime($order->delivery_date); echo date('j-m-Y',$sst);?></td> 
  <td class=xl9012861 style='border-top:none'>&nbsp;</td>
  <td colspan=2 rowspan=2 class=xl9212861>Total</td>
  <td rowspan=2 colspan=2 class=xl7212861 style='border-top:none'><?php 
					
					echo  number_format($order_total);?></td>
  <td width="1" class=xl1512861></td>
 </tr>
 <tr height=21 style='mso-height-source:userset;height:15.75pt'>
  <td height=21 class=xl1512861 style='height:15.75pt'></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl1512861></td>
  <td class=xl9112861>&nbsp;</td>
  <td class=xl8812861></td>
 </tr>

 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl7012861 style='height:15.0pt'>26 Km Lahore Jaranwala Road Dhamkay Opp Hanif Flour Mill Cell: +92-300-4496598 056-2311786</td>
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
  <td colspan=3 class=xl6612861></td>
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
  <td width=121 style='width:48pt'></td>
  <td width=7 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=29 style='width:22pt'></td>
  <td width=67 style='width:50pt'></td>
  <td width=56 style='width:42pt'></td>
  <td width=127 style='width:95pt'></td>
  <td width=4></td>
 </tr>
 <![endif]>
</table>

</div>


<!----------------------------->
<!--END OF OUTPUT FROM EXCEL PUBLISH AS WEB PAGE WIZARD-->
<!----------------------------->
</body>

</html>
