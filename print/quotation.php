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
<link rel=File-List href="Quotation_files/filelist.xml">
<!--[if !mso]>
<style>
v\:* {behavior:url(#default#VML);}
o\:* {behavior:url(#default#VML);}
x\:* {behavior:url(#default#VML);}
.shape {behavior:url(#default#VML);}
</style>
<![endif]-->
<style id="Quotation_28040_Styles"><!--table
	{mso-displayed-decimal-separator:"\.";
	mso-displayed-thousand-separator:"\,";}
.xl1528040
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
	white-space:normal;
	padding-right: 10px;
	}
.xl6528040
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
.xl6628040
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
.xl6728040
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
.xl6828040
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
.xl6928040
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
.xl7028040
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:bold;
	font-style:italic;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	background:white;
	mso-pattern:black none;
	white-space:normal;}
.xl7128040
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
.xl7228040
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
.xl7328040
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
.xl7428040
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
.xl7528040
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
	vertical-align:top;
	border-top:none;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl7628040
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
.xl7728040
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
	vertical-align:top;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl7828040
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
.xl7928040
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
.xl8028040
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
.xl8128040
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
.xl8228040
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
.xl8328040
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
.xl8428040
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
.xl8528040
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
.xl8628040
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
.xl8728040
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
	vertical-align:top;
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl8828040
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
	vertical-align:top;
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl8928040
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
.xl9028040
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
.xl9128040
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
.xl9228040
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
.xl9328040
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
.xl9428040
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
	text-align:left;
	vertical-align:middle;
	border-top:.5pt solid black;
	border-right:none;
	border-bottom:none;
	border-left:none;
	background:black;
	mso-pattern:black none;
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
.xl9528040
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
	text-align:left;
	vertical-align:middle;
	background:black;
	mso-pattern:black none;
	white-space:normal;}
.xl9628040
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
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
--></style>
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

<div id="Quotation_28040" align=center x:publishsource="Excel">

<table border=0 cellpadding=0 cellspacing=0 width=667 style='border-collapse:
 collapse;table-layout:fixed;width:500pt'>
 <col width=64 span=6 style='mso-width-source:userset;mso-width-alt:2340;
 width:48pt'>
 <col width=29 style='mso-width-source:userset;mso-width-alt:1060;width:22pt'>
 <col width=67 style='mso-width-source:userset;mso-width-alt:2450;width:50pt'>
 <col width=87 style='mso-width-source:userset;mso-width-alt:3181;width:65pt'>
 <col width=100 style='mso-width-source:userset;mso-width-alt:3657;width:75pt'>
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
  <td colspan=11 height=20 class=xl6528040 style='height:15.0pt'></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl6928040 style='height:15.0pt'>Deal in: All
  Kinds Of Corrugated Box &amp; Rolls</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl6528040 style='height:15.0pt'></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl7028040 style='height:15.0pt'>26 Km Lahore Jaranwala Rad Dhamkay Opp Hanif Flour Mill Cell: +92-300-4496598 +92-333-4167041   Email: Kashif.packages@yahoo.com</td>
 </tr>
 <tr height=21 style='height:15.75pt'>
  <td height=21 class=xl1528040 style='height:15.75pt'></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
 </tr>
 <tr height=22 style='height:16.5pt'>
  <td height=22 class=xl1528040 style='height:16.5pt'></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td colspan=3 rowspan=2 class=xl7128040>Quotation</td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
 </tr>
 <tr height=22 style='height:16.5pt'>
  <td height=22 class=xl1528040 style='height:16.5pt'></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
 </tr>
 <tr height=21 style='height:15.75pt'>
  <td height=21 class=xl1528040 style='height:15.75pt'></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl8528040 style='height:15.0pt'>Ref NO.</td>
  <td colspan=2 class=xl8028040><?php echo $order->orderID;?></td>
  <td class=xl1528040></td>
  <td class=xl8628040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl8628040>DATE:</td>
  <td colspan=2 class=xl8228040><?php  echo date('j-m-Y',strtotime($order->date_order));?></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1528040 style='height:15.0pt'></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1528040 style='height:15.0pt'>M/S</td>
  <td colspan=10 class=xl8028040><?php echo $objUser->get_user_meta( $order->customer_id,  'full_name');?></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl8028040 style='height:15.0pt'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=11 height=20 class=xl8428040 style='height:15.0pt'><?php echo $objUser->get_user_meta( $order->customer_id,  'address');?></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1528040 style='height:15.0pt'></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
 </tr>
 <tr height=20 style='height:15.0pt' align="center">
  <td height=20 class=xl7228040 style='height:15.0pt'>NO</td>
  <td colspan=6 class=xl7228040 style='border-left:none'>PARTICULARS</td>
  <td class=xl7328040 style='border-left:none'>Unit</td>
  <td class=xl7228040 style='border-left:none'>Quantity</td>
  <td colspan=2 class=xl7228040 style='border-left:none'>Rate</td>
 </tr>
 
 <?php 
		
		 $n	=	1;
		 foreach($orders->get_order_items($get['orderID'])	as $item){
						
						?>

 
 
 <tr height=20 style='height:15.0pt' align="center">
  <td height=20 class=xl7728040 style='height:15.0pt;padding:5px 15px;'><?php echo $n;?></td>
  <td colspan=6 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none; text-align:left;padding:5px 15px; '><?php $objP = new Product();
    $objP->productID = $item->productID; 
    $objP->getProduct(); echo $objP->productName; ?>
    <br>
    <?php  echo $objP->description;?>
    </td>
  <td class=xl8828040 style='border-top:none;border-left:none;padding:5px 15px;'><?php echo $item->unit;?></td>
  <td class=xl8728040 style='border-top:none;padding:5px 15px;'><?php echo $item->quantity;?></td>
  <td colspan=2 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none;padding:5px 15px;'><?php echo $item->unitPrice;?></td>
 </tr>
 
 
 <?php 
 	$n++;
 }?>
 
 
   
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7728040 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7728040 style='border-left:none'>&nbsp;</td>
  <td class=xl7428040>&nbsp;</td>
  <td colspan=2 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7728040 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7728040 style='border-left:none'>&nbsp;</td>
  <td class=xl7428040>&nbsp;</td>
  <td colspan=2 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7728040 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7728040 style='border-left:none'>&nbsp;</td>
  <td class=xl7428040>&nbsp;</td>
  <td colspan=2 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7728040 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7728040 style='border-left:none'>&nbsp;</td>
  <td class=xl7428040>&nbsp;</td>
  <td colspan=2 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7728040 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7728040 style='border-left:none'>&nbsp;</td>
  <td class=xl7428040>&nbsp;</td>
  <td colspan=2 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7728040 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7728040 style='border-left:none'>&nbsp;</td>
  <td class=xl7428040>&nbsp;</td>
  <td colspan=2 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7728040 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7728040 style='border-left:none'>&nbsp;</td>
  <td class=xl7428040>&nbsp;</td>
  <td colspan=2 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7728040 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7728040 style='border-left:none'>&nbsp;</td>
  <td class=xl7428040>&nbsp;</td>
  <td colspan=2 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7728040 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7728040 style='border-left:none'>&nbsp;</td>
  <td class=xl7428040>&nbsp;</td>
  <td colspan=2 class=xl7528040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl7828040 style='height:15.0pt'>&nbsp;</td>
  <td colspan=6 class=xl7928040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
  <td class=xl7828040 style='border-left:none'>&nbsp;</td>
  <td class=xl8328040>&nbsp;</td>
  <td colspan=2 class=xl7928040 style='border-right:.5pt solid black;
  border-left:none'>&nbsp;</td>
 </tr>
 
 <tr height=21 style='mso-height-source:userset;height:15.75pt'>
  <td height=21 class=xl1528040 style='height:15.75pt'></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl9128040>&nbsp;</td>
  <td class=xl8928040></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td colspan=2 rowspan=2 height=40 class=xl9228040 style='height:30.0pt'>Term:</td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1528040 style='height:15.0pt'></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td class=xl1528040></td>
  <td colspan=3 class=xl6628040></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1528040 align=right style='height:15.0pt'>1</td>
  <td colspan=9 class=xl8528040>All  prices are exclusive of sale tax.</td>
  <td class=xl1528040></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1528040 align=right style='height:15.0pt'>2</td>
  <td colspan=9 class=xl8528040>Payment tems of <input type="text"  value="30" style="
    width: 26px;
    display: inline;
    font-weight: bold;
    background: #000;
    color: #fff;
"> days , after delivery </td>
  <td class=xl1528040></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1528040 align=right style='height:15.0pt'>3</td>
  <td colspan=9 class=xl8528040>Validity of this quotation is Two weeks </td>
  <td class=xl1528040></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1528040 align=right style='height:15.0pt'>4</td>
  <td colspan=9 class=xl8528040>Production as per sample approved</td>
  <td class=xl1528040></td>
 </tr>
 <tr height=20 style='height:15.0pt'>
  <td height=20 class=xl1528040 align=right style='height:15.0pt'>5</td>
  <td colspan=9 class=xl8528040>Delivery will be made with one week an confirmation of order.</td>
  <td class=xl1528040></td>
 </tr>
 

  
 <![if supportMisalignedColumns]>
 <tr height=0 style='display:none'>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=29 style='width:22pt'></td>
  <td width=67 style='width:50pt'></td>
  <td width=87 style='width:65pt'></td>
  <td width=100 style='width:75pt'></td>
  <td width=0></td>
 </tr>
 <![endif]>
</table>

</div>


<!----------------------------->
<!--END OF OUTPUT FROM EXCEL PUBLISH AS WEB PAGE WIZARD-->
<!----------------------------->
</body>

</html>

