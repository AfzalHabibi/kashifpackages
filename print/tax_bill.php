<?php
include('../models/config.php');

$page_title = 'Order Details';

$purchase = new payment();
$orders = new Order();
$error_message = '';

try {
    // Attempt to fetch order details
    $order = $orders->get_order($get['orderID']);
    $purchase_payments = $purchase->get_order_payments($get['orderID']);
    $categories = $purchase->get_categories(0);

    // Attempt to fetch order items
    try {
        $order_items = $orders->get_order_items($get['orderID']);
    } catch (Exception $e) {
        // Handle the exception for get_order_items
		$error_message = 'Orders Item(s) Not Found';
        $order_items = []; // Set to an empty array to avoid further errors
    }

} catch (Exception $e) {
    // Handle any other exceptions that might occur
	$error_message = "Error: " . $e->getMessage();
}
?>
<html xmlns:v="urn:schemas-microsoft-com:vml"
xmlns:o="urn:schemas-microsoft-com:office:office"
xmlns:x="urn:schemas-microsoft-com:office:excel"
xmlns="http://www.w3.org/TR/REC-html40">

<head>
<meta http-equiv=Content-Type content="text/html; charset=windows-1252">
<meta name=ProgId content=Excel.Sheet>
<meta name=Generator content="Microsoft Excel 15">
<link rel=File-List href="ECS_files/filelist.xml">
<!--[if !mso]>
<style>
v\:* {behavior:url(#default#VML);}
o\:* {behavior:url(#default#VML);}
x\:* {behavior:url(#default#VML);}
.shape {behavior:url(#default#VML);}
</style>
<![endif]-->
<style id="ECS_12037_Styles">
<!--table
	{mso-displayed-decimal-separator:"\.";
	mso-displayed-thousand-separator:"\,";}
.font512037
	{color:windowtext;
	font-size:11.5pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:calibri;
	mso-font-charset:0;}
.font612037
	{color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial, sans-serif;
	mso-font-charset:0;}
.font712037
	{color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:calibri;
	mso-font-charset:0;}
.font812037
	{color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial, sans-serif;
	mso-font-charset:0;}
.font912037
	{color:#212121;
	font-size:8.5pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial, sans-serif;
	mso-font-charset:0;}
.font1012037
	{color:windowtext;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:calibri;
	mso-font-charset:0;}
.font1112037
	{color:#212121;
	font-size:11.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial, sans-serif;
	mso-font-charset:0;}
.xl1512037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl6312037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl6412037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:12.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial, sans-serif;
	mso-font-charset:0;
	mso-number-format:0;
	text-align:left;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;
	mso-text-control:shrinktofit;}
.xl6512037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl6612037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl6712037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl6812037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:left;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl6912037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt solid black;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl7012037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:top;
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl7112037
	{color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:.5pt solid black;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:18px;
	mso-char-indent-count:2;}
.xl7212037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl7312037
	{color:windowtext;
	font-size:8.5pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:27px;
	mso-char-indent-count:3;}
.xl7412037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:11.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl7512037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial, sans-serif;
	mso-font-charset:0;
	mso-number-format:0;
	text-align:center;
	vertical-align:middle;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;
	mso-text-control:shrinktofit;}
.xl7612037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:6.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial, sans-serif;
	mso-font-charset:0;
	mso-number-format:0;
	text-align:center;
	vertical-align:top;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;
	mso-text-control:shrinktofit;}
.xl7712037
	{color:windowtext;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:18px;
	mso-char-indent-count:2;}
.xl7812037
	{color:black;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial, sans-serif;
	mso-font-charset:0;
	mso-number-format:Fixed;
	text-align:left;
	vertical-align:middle;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;
	mso-text-control:shrinktofit;
	padding-left:27px;
	mso-char-indent-count:3;}
.xl7912037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea, sans-serif;
	mso-font-charset:0;
	mso-number-format:"\#\,\#\#0";
	text-align:right;
	vertical-align:middle;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;
	mso-text-control:shrinktofit;}
.xl8012037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl8112037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea, sans-serif;
	mso-font-charset:0;
	mso-number-format:0;
	text-align:center;
	vertical-align:middle;
	border:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;
	mso-text-control:shrinktofit;}
.xl8212037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:bottom;
	border-top:.5pt solid black;
	border-right:none;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl8312037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:.5pt solid black;
	border-right:none;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl8412037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea, sans-serif;
	mso-font-charset:0;
	mso-number-format:"\#\,\#\#0";
	text-align:right;
	vertical-align:bottom;
	border-top:.5pt solid black;
	border-right:none;
	border-bottom:none;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;
	mso-text-control:shrinktofit;}
.xl8512037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl8612037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea, sans-serif;
	mso-font-charset:0;
	mso-number-format:"\#\,\#\#0";
	text-align:right;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;
	mso-text-control:shrinktofit;}
.xl8712037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea, sans-serif;
	mso-font-charset:0;
	mso-number-format:0;
	text-align:right;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;
	mso-text-control:shrinktofit;}
.xl8812037
	{color:black;
	font-size:10.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea, sans-serif;
	mso-font-charset:0;
	mso-number-format:"dd\\\.mm\\\.yyyy\;\@";
	text-align:left;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;
	mso-text-control:shrinktofit;
	padding-left:18px;
	mso-char-indent-count:2;}
.xl8912037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:11.5pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:top;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl9012037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:none;
	border-right:none;
	border-bottom:.5pt solid black;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl9112037
	{color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:9px;
	mso-char-indent-count:1;}
.xl9212037
	{color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:.5pt solid black;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:9px;
	mso-char-indent-count:1;}
.xl9312037
	{color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:27px;
	mso-char-indent-count:3;}
.xl9412037
	{color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Arial;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:.5pt solid black;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:27px;
	mso-char-indent-count:3;}
.xl9512037
	{color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:36px;
	mso-char-indent-count:4;}
.xl9612037
	{color:windowtext;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:.5pt solid black;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:36px;
	mso-char-indent-count:4;}
.xl9712037
	{color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:9px;
	mso-char-indent-count:1;}
.xl9812037
	{color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:left;
	vertical-align:top;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:.5pt solid black;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;
	padding-left:9px;
	mso-char-indent-count:1;}
.xl9912037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:center;
	vertical-align:top;
	border-top:.5pt solid black;
	border-right:.5pt solid black;
	border-bottom:none;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl10012037
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:10.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:"Times New Roman";
	mso-generic-font-family:auto;
	mso-font-charset:204;
	mso-number-format:General;
	text-align:center;
	vertical-align:top;
	border-top:none;
	border-right:.5pt solid black;
	border-bottom:.5pt solid black;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl10112037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid black;
	border-right:none;
	border-bottom:.5pt solid black;
	border-left:.5pt solid black;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl10212037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
	mso-font-charset:0;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt solid black;
	border-right:none;
	border-bottom:.5pt solid black;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:normal;}
.xl10312037
	{padding:0px;
	mso-ignore:padding;
	color:windowtext;
	font-size:7.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Caladea;
	mso-generic-font-family:auto;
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
<!--[if !excel]>&nbsp;&nbsp;<![endif]-->
<!--The following information was generated by Microsoft Excel's Publish as Web
Page wizard.-->
<!--If the same item is republished from Excel, all information between the DIV
tags will be replaced.-->
<!----------------------------->
<!--START OF OUTPUT FROM EXCEL PUBLISH AS WEB PAGE WIZARD -->
<!----------------------------->

<div id="ECS_12037" align=center x:publishsource="Excel">

<table border=0 cellpadding=0 cellspacing=0 width=677 style='border-collapse:
 collapse;table-layout:fixed;width:508pt'>
 <col width=56 style='width:42pt'>
 <col width=49 style='mso-width-source:userset;mso-width-alt:2090;width:37pt'>
 <col width=89 style='mso-width-source:userset;mso-width-alt:3797;width:67pt'>
 <col width=141 style='mso-width-source:userset;mso-width-alt:6016;width:106pt'>
 <col width=52 style='mso-width-source:userset;mso-width-alt:2218;width:39pt'>
 <col width=68 style='mso-width-source:userset;mso-width-alt:2901;width:51pt'>
 <col width=67 style='mso-width-source:userset;mso-width-alt:2858;width:50pt'>
 <col width=64 style='mso-width-source:userset;mso-width-alt:2730;width:48pt'>
 <col width=91 style='mso-width-source:userset;mso-width-alt:3882;width:68pt'>
 <tr height=53 style='mso-height-source:userset;height:40.35pt'>
  <td height=53 class=xl1512037 width=56 style='height:40.35pt;width:42pt'></td>
  <td colspan=8 height=53 width=621 style='height:40.35pt;width:466pt'
  align=left valign=top><!--[if gte vml 1]><v:shapetype id="_x0000_t75"
   coordsize="21600,21600" o:spt="75" o:preferrelative="t" path="m@4@5l@4@11@9@11@9@5xe"
   filled="f" stroked="f">
   <v:stroke joinstyle="miter"/>
   <v:formulas>
    <v:f eqn="if lineDrawn pixelLineWidth 0"/>
    <v:f eqn="sum @0 1 0"/>
    <v:f eqn="sum 0 0 @1"/>
    <v:f eqn="prod @2 1 2"/>
    <v:f eqn="prod @3 21600 pixelWidth"/>
    <v:f eqn="prod @3 21600 pixelHeight"/>
    <v:f eqn="sum @0 0 1"/>
    <v:f eqn="prod @6 1 2"/>
    <v:f eqn="prod @7 21600 pixelWidth"/>
    <v:f eqn="sum @8 21600 0"/>
    <v:f eqn="prod @7 21600 pixelHeight"/>
    <v:f eqn="sum @10 21600 0"/>
   </v:formulas>
   <v:path o:extrusionok="f" gradientshapeok="t" o:connecttype="rect"/>
   <o:lock v:ext="edit" aspectratio="t"/>
  </v:shapetype><v:shape id="image1.jpeg" o:spid="_x0000_s1025" type="#_x0000_t75"
   style='position:absolute;margin-left:3pt;margin-top:0;width:129pt;height:65.25pt;
   z-index:1;visibility:visible' o:gfxdata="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
/9sAQwADAgIDAgIDAwMDBAMDBAUIBQUEBAUKBwcGCAwKDAwLCgsLDQ4SEA0OEQ4LCxAWEBETFBUV
FQwPFxgWFBgSFBUU/9sAQwEDBAQFBAUJBQUJFA0LDRQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQU
FBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQU/8AAEQgA3ADuAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEB
AAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQci
cRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpj
ZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfI
ycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgME
BQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkj
M1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2
d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ
2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A+6v2mv2l/DP7LHgaw8W+KrDVL/Tb3U49
Lii0iCKSXzWillDN5ssS7dsD/wAX93ivmf8A4fTfBH/oVviB/wCC6y/+TaP+C0//ACa34V/7HK1/
9Ir2vbP2QPgv4A0f4JfCDxbp3gXwzZeKm8K6dcNrkGiwRXzyy2Kea3nhPM3Pufc38W9vWgDxH/h9
N8Ef+hX8f/8Agusv/k2j/h9N8Ef+hX8f/wDgusv/AJNr9AKKAPz/AP8Ah9N8Ef8AoV/H/wD4LrL/
AOTaP+H03wR/6Ffx/wD+C6y/+Ta/QCigD8//APh9N8Ef+hX8f/8Agusv/k2j/h9N8Ef+hX8f/wDg
usv/AJNr9AKKAPz/AP8Ah9N8Ef8AoV/H/wD4LrL/AOTaP+H03wR/6Ffx/wD+C6y/+Ta/QCigD8//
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
anBlZ1BLBQYAAAAABgAGAIUBAABlPAAAAAA=
">
   <v:imagedata src="ECS_files/ECS_12037_image001.png" o:title=""/>
   <x:ClientData ObjectType="Pict">
    <x:SizeWithCells/>
    <x:CF>Bitmap</x:CF>
    <x:AutoPict/>
   </x:ClientData>
  </v:shape><![endif]--><![if !vml]><span style='mso-ignore:vglayout;
  position:absolute;z-index:1;margin-left:4px;margin-top:0px;width:172px;
  height:87px'><img width=172 height=87 src="logo.jpeg"
  v:shapes="image1.jpeg"></span><![endif]><span style='mso-ignore:vglayout2'>
  <table cellpadding=0 cellspacing=0>
   <tr>
    <td colspan=8 height=53 class=xl8912037 width=621 style='height:40.35pt;
    width:466pt'><font class="font512037">SALES TAX INVOICE</font></td>
   </tr>
  </table>
  </span></td>
 </tr>
 <tr height=54 style='mso-height-source:userset;height:40.5pt'>
  <td height=54 class=xl1512037 style='height:40.5pt'></td>
  <?php  
   if($order->invoiceNumber!=0){?>
  <td class=xl6312037 width=49 style='width:37pt'><font class="font612037">Serial
  No.</font></td>
  <td class=xl6412037><?php  
   echo $order->invoiceNumber;?></td>
   <?php }?>
  <td class=xl6512037 width=141 style='width:106pt'></td>
  <td class=xl6512037 width=52 style='width:39pt'></td>
  <td class=xl6512037 width=68 style='width:51pt'></td>
  <td colspan=2 class=xl6312037 width=131 style='width:98pt'><font
  class="font612037">Date: <?php   echo date('j-m-Y',strtotime($order->date_order));?></font></td>
  <td class=xl6512037 width=91 style='width:68pt'></td>
 </tr>
 <tr height=18 style='mso-height-source:userset;height:14.1pt'>
  <td height=18 class=xl1512037 style='height:14.1pt'></td>
  <td colspan=3 class=xl6612037 width=279 style='width:210pt'><font
  class="font612037">Supplier's Name: Kashif Packages</font></td>
  <td class=xl6712037 width=52 style='width:39pt'></td>
  <td class=xl6712037 width=68 style='width:51pt'></td>
  <td colspan=3 class=xl6612037 width=222 style='width:166pt'><font
  class="font612037">Buyer's Name: <?php  echo $objUser->get_user_meta( $order->customer_id,  'full_name');?></font></td>
 </tr>
 <tr height=18 style='mso-height-source:userset;height:14.1pt'>
  <td height=18 class=xl1512037 style='height:14.1pt'></td>
  <td colspan=3 class=xl6612037 width=279 style='width:210pt'><font
  class="font612037">Address: 26 KM Lahore to Jaranwala Road, Dhamkay </font></td>
  <td class=xl6712037 width=52 style='width:39pt'></td>
  <td class=xl6712037 width=68 style='width:51pt'></td>
  <td colspan=3 class=xl6612037 width=222 style='width:166pt'><font
  class="font612037"><?php echo $objUser->get_user_meta( $order->customer_id,  'address');?></font></td>
 </tr>
 <tr height=14 style='mso-height-source:userset;height:10.7pt'>
  <td height=14 class=xl1512037 style='height:10.7pt'></td>
  <td colspan=8 class=xl6612037 width=621 style='width:466pt'><font
  class="font612037">Opposite Hanif Floor Mills, Main Sharaq Road Sheikhupura</font></td>
 </tr>
 <tr height=15 style='mso-height-source:userset;height:11.45pt'>
  <td height=15 class=xl1512037 style='height:11.45pt'></td>
  <td colspan=3 class=xl6612037 width=279 style='width:210pt'><font
  class="font612037">Telephone No. +92-300-4496-598/ 056-2311-786</font></td>
  <td class=xl6812037 width=52 style='width:39pt'></td>
  <td class=xl6812037 width=68 style='width:51pt'></td>
  <td colspan=3 class=xl6612037 width=131 style='width:98pt'><font
  class="font612037">Telephone No.</font> <?php echo $objUser->get_user_meta( $order->customer_id,  'phone');?></td>
 </tr>
 <tr height=13 style='mso-height-source:userset;height:9.95pt'>
  <td height=13 class=xl1512037 style='height:9.95pt'></td>
  <td class=xl6812037 width=49 style='width:37pt'></td>
  <td class=xl6812037 width=89 style='width:67pt'></td>
  <td class=xl6812037 width=141 style='width:106pt'></td>
  <td class=xl6812037 width=52 style='width:39pt'></td>
  <td class=xl6812037 width=68 style='width:51pt'></td>
  <td class=xl6612037 width=67 style='width:50pt'><font class="font612037">H.S
  Code:</font></td>
  <td class=xl6812037 width=64 style='width:48pt'></td>
  <td class=xl6812037 width=91 style='width:68pt'></td>
 </tr>
 <?php
 if($order->invoiceNumber!=0){?>
 <tr height=16 style='mso-height-source:userset;height:12.0pt'>
  <td height=16 class=xl1512037 style='height:12.0pt'></td>
  <td class=xl6612037 width=49 style='width:37pt'><font class="font612037">G.S.T
  #</font></td>
  <td class=xl6612037 width=89 style='width:67pt'><font class="font612037">35401-16833689</font></td>
  <td class=xl6812037 width=141 style='width:106pt'></td>
  <td class=xl6812037 width=52 style='width:39pt'></td>
  <td class=xl6812037 width=68 style='width:51pt'></td>
  <td colspan=2 class=xl6612037 width=131 style='width:98pt'><font
  class="font612037">G.S.T #<span style='mso-spacerun:yes'> 
  </span><?php echo $objUser->get_user_meta( $order->customer_id,  'gst');?></font></td>
  <td class=xl6812037 width=91 style='width:68pt'></td>
 </tr>
 <tr height=20 style='mso-height-source:userset;height:15.0pt'>
  <td height=20 class=xl1512037 style='height:15.0pt'></td>
  <td colspan=2 class=xl6612037 width=138 style='width:104pt'><font
  class="font612037">N.T.N. 3354848-0 </font></td>
  <td class=xl6712037 width=141 style='width:106pt'></td>
  <td class=xl6712037 width=52 style='width:39pt'></td>
  <td class=xl6712037 width=68 style='width:51pt'></td>
  <td colspan=2 class=xl6612037 width=131 style='width:98pt'><font
  class="font612037">N.T.N. <?php echo $objUser->get_user_meta( $order->customer_id,  'ntn');?></font></td>
  <td class=xl6712037 width=91 style='width:68pt'></td>
 </tr>
 <?php }?>
 <tr height=26 style='mso-height-source:userset;height:19.7pt'>
  <td height=26 class=xl1512037 style='height:19.7pt'></td>
  <td colspan=2 class=xl9012037 width=138 style='width:104pt'><font
  class="font612037">Term of Sales: Credit <input type="text"  value="30" style="
    width: 26px;
    display: inline;
    font-weight: bold;
    background: #000;
    color: #fff;
"></font></td>
  <td class=xl6912037 width=141 style='width:106pt'>&nbsp;</td>
  <td class=xl6912037 width=52 style='width:39pt'>&nbsp;</td>
  <td class=xl6912037 width=68 style='width:51pt'>&nbsp;</td>
  <td colspan=2 class=xl6912037 width=131 style='width:98pt'>&nbsp;</td>
  <td class=xl6912037 width=91 style='width:68pt'>&nbsp;</td>
 </tr>
 <tr height=16 style='mso-height-source:userset;height:12.6pt'>
  <td height=16 class=xl1512037 style='height:12.6pt'></td>
  <td  class=xl9112037 width=49 style='border-bottom:.5pt solid black;
  border-top:none;width:37pt'><font class="font712037">Sr.No</font></td>
  <td  class=xl9312037 width=89 style='border-bottom:.5pt solid black;
  border-top:none;width:67pt'><font class="font812037">P.O #</font></td>
  <td  class=xl9512037 width=141 style='border-bottom:.5pt solid black;
  border-top:none;width:106pt'><font class="font712037">Description</font></td>
  <td  class=xl9112037 width=52 style='border-bottom:.5pt solid black;
  border-top:none;width:39pt'><font class="font712037">QTY</font></td>
  <td  class=xl9712037 width=68 style='border-bottom:.5pt solid black;
  border-top:none;width:51pt'><font class="font712037">Price Per<br>
    </font><font class="font712037">Carton</font></td>
  <td  class=xl9912037 width=67 style='border-bottom:.5pt solid black;
  border-top:none;width:50pt'><font class="font712037">Value<br>
    </font><font class="font712037">Exclusive</font></td>
  <td  class=xl9912037 width=64 style='border-bottom:.5pt solid black;
  border-top:none;width:48pt'><font class="font712037">Sales Tax @<br>
    </font><font class="font712037">18%</font></td>
  <td class=xl7012037 width=91 style='border-top:none;border-left:none;
  width:68pt;border-bottom:.5pt solid black;'><font class="font712037">Value including S.T &amp; FED</font></td>
 </tr>
   <?php 
		 $order_total		=	0;
		 $order_quantity	=	0;
		 $total_tax 		= 	0;
		 $n					=	1; 
		 if(!empty($order_items)){
		 foreach($orders->get_order_items($get['orderID'])	as $item){
						
						?>
 <tr height=43 style='mso-height-source:userset;height:32.25pt'>
  <td height=43 class=xl1512037 style='height:32.25pt'></td>
  <td class=xl7512037 style='border-top:none'><?php echo $n;?></td>
  <td class=xl7512037 style='border-top:none;border-left:none'><?php echo $order->po;?></td>
  <td class=xl7712037 width=141 style='border-top:none;border-left:none;
  width:106pt'><font class="font1112037"> <?php $objP = new Product();
    $objP->productID = $item->productID; 
    $objP->getProduct(); echo $objP->productName; ?></font></td>
  <td class=xl7512037 style='border-top:none;border-left:none'><?php echo $item->quantity;?></td>
  <td class=xl7512037 style='border-top:none;border-left:none'><?php echo $item->unitPrice;?></td>
  <td class=xl7512037 style='border-top:none;border-left:none'><?php echo number_format($item->quantity*$item->unitPrice);
					
					 $order_total	+=	$item->quantity*$item->unitPrice;
					 $order_quantity	+=	$item->quantity;
					 ?></td>
  <td class=xl7512037 style='border-top:none;border-left:none'><?php  $sub_tax 	=	round(($item->quantity*$item->unitPrice)*18/100);
  	echo $sub_tax;
  	$total_tax += $sub_tax;
  ?></td>;
  <td class=xl7512037 style='border-top:none;border-left:none'><?php echo $sub_tax+($item->quantity*$item->unitPrice);?></td>
 </tr>

 <?php  $n++;  }?>

 <tr height=43 style='mso-height-source:userset;height:32.25pt'>
  <td height=43 class=xl1512037 style='height:32.25pt'></td>
  <td class=xl8012037 width=49 style='border-top:none;width:37pt'>&nbsp;</td>
  <td class=xl8012037 width=89 style='border-top:none;border-left:none;
  width:67pt'>&nbsp;</td>
  <td class=xl8012037 width=141 style='border-top:none;border-left:none;
  width:106pt'>&nbsp;</td>
  <td class=xl8012037 width=52 style='border-top:none;border-left:none;
  width:39pt'>&nbsp;</td>
  <td class=xl8012037 width=68 style='border-top:none;border-left:none;
  width:51pt'>&nbsp;</td>
  <td class=xl7412037 width=67 style='border-top:none;border-left:none;
  width:50pt'><font class="font1012037">-</font></td>
  <td class=xl7412037 width=64 style='border-top:none;border-left:none;
  width:48pt'><font class="font1012037">-</font></td>
  <td class=xl7412037 width=91 style='border-top:none;border-left:none;
  width:68pt'><font class="font1012037">-</font></td>
 </tr>
 <tr height=34 style='mso-height-source:userset;height:25.7pt'>
  <td height=34 class=xl1512037 style='height:25.7pt'></td>
  <td class=xl7212037 width=49 style='border-top:none;width:37pt'>&nbsp;</td>
  <td class=xl7212037 width=89 style='border-top:none;border-left:none;
  width:67pt'>&nbsp;</td>
  <td class=xl7212037 width=141 style='border-top:none;border-left:none;
  width:106pt'>&nbsp;</td>
  <td class=xl7212037 width=52 style='border-top:none;border-left:none;
  width:39pt'>&nbsp;</td>
  <td class=xl7212037 width=68 style='border-top:none;border-left:none;
  width:51pt'>&nbsp;</td>
  <td class=xl7412037 width=67 style='border-top:none;border-left:none;
  width:50pt'><font class="font1012037">-</font></td>
  <td class=xl7412037 width=64 style='border-top:none;border-left:none;
  width:48pt'><font class="font1012037">-</font></td>
  <td class=xl7412037 width=91 style='border-top:none;border-left:none;
  width:68pt'><font class="font1012037">-</font></td>
 </tr>
 <tr height=34 style='mso-height-source:userset;height:25.7pt'>
  <td height=34 class=xl1512037 style='height:25.7pt'></td>
  <td class=xl7212037 width=49 style='border-top:none;width:37pt'>&nbsp;</td>
  <td class=xl7212037 width=89 style='border-top:none;border-left:none;
  width:67pt'>&nbsp;</td>
  <td class=xl7212037 width=141 style='border-top:none;border-left:none;
  width:106pt'>&nbsp;</td>
  <td class=xl7212037 width=52 style='border-top:none;border-left:none;
  width:39pt'>&nbsp;</td>
  <td class=xl7212037 width=68 style='border-top:none;border-left:none;
  width:51pt'>&nbsp;</td>
  <td class=xl7412037 width=67 style='border-top:none;border-left:none;
  width:50pt'><font class="font1012037">-</font></td>
  <td class=xl7412037 width=64 style='border-top:none;border-left:none;
  width:48pt'><font class="font1012037">-</font></td>
  <td class=xl7412037 width=91 style='border-top:none;border-left:none;
  width:68pt'><font class="font1012037">-</font></td>
 </tr>
 <tr height=34 style='mso-height-source:userset;height:25.7pt'>
  <td height=34 class=xl1512037 style='height:25.7pt'></td>
  <td class=xl7212037 width=49 style='border-top:none;width:37pt'>&nbsp;</td>
  <td class=xl7212037 width=89 style='border-top:none;border-left:none;
  width:67pt'>&nbsp;</td>
  <td class=xl7212037 width=141 style='border-top:none;border-left:none;
  width:106pt'>&nbsp;</td>
  <td class=xl7212037 width=52 style='border-top:none;border-left:none;
  width:39pt'>&nbsp;</td>
  <td class=xl7212037 width=68 style='border-top:none;border-left:none;
  width:51pt'>&nbsp;</td>
  <td class=xl7412037 width=67 style='border-top:none;border-left:none;
  width:50pt'><font class="font1012037">-</font></td>
  <td class=xl7412037 width=64 style='border-top:none;border-left:none;
  width:48pt'><font class="font1012037">-</font></td>
  <td class=xl7412037 width=91 style='border-top:none;border-left:none;
  width:68pt'><font class="font1012037">-</font></td>
 </tr>
 <tr height=40 style='mso-height-source:userset;height:30.0pt'>
  <td height=40 class=xl1512037 style='height:30.0pt'></td>
  <td colspan=3 class=xl10112037 width=279 style='border-right:.5pt solid black;
  width:210pt'><font class="font1012037">TOTAL</font></td>
  <td class=xl7412037 style='border-top:none;border-left:none'><?php echo $order_quantity;?></td>
  <td class=xl7412037 width=68 style='border-top:none;border-left:none;
  width:51pt'>&nbsp;</td>
  <td class=xl7412037 style='border-top:none;border-left:none'><?php echo $order_total;?></td>
  <td class=xl7412037 style='border-top:none;border-left:none'><?php echo $total_tax;?></td>
  <td class=xl7412037 style='border-top:none;border-left:none'><?php echo $order_total+$total_tax;?></td>
 </tr>
 <tr height=73 style='mso-height-source:userset;height:54.95pt'>
  <td height=73 class=xl1512037 style='height:54.95pt'></td>
  <td class=xl8212037 width=49 style='border-top:none;width:37pt'><font
  class="font1012037">Sales Tax</font></td>
  <td class=xl8312037 width=89 style='border-top:none;width:67pt'>&nbsp;</td>
  <td class=xl8412037 style='border-top:none'><?php echo $total_tax;?></td>
  <td class=xl8312037 width=52 style='border-top:none;width:39pt'>&nbsp;</td>
  <td class=xl8312037 width=68 style='border-top:none;width:51pt'>&nbsp;</td>
  <td class=xl8212037 width=67 style='border-top:none;width:50pt'><font
  class="font1012037">Signature</font></td>
  <td class=xl8312037 width=64 style='border-top:none;width:48pt'>&nbsp;</td>
  <td class=xl8312037 width=91 style='border-top:none;width:68pt'>&nbsp;</td>
 </tr>
 <tr height=45 style='mso-height-source:userset;height:33.95pt'>
  <td height=45 class=xl1512037 style='height:33.95pt'></td>
  <td colspan=2 class=xl8512037 width=138 style='width:104pt'><font
  class="font1012037">Net Tax Including Value</font></td>
  <td class=xl8612037><?php echo $order_total+$total_tax;?></td>
  <td class=xl6512037 width=52 style='width:39pt'></td>
  <td class=xl6512037 width=68 style='width:51pt'></td>
  <td colspan=2 class=xl8512037 width=131 style='width:98pt'><font
  class="font1012037">Name &amp; Designation</font></td>
  <td class=xl6512037 width=91 style='width:68pt'></td>
 </tr>
 <tr height=32 style='mso-height-source:userset;height:24.0pt'>
  <td height=32 class=xl1512037 style='height:24.0pt'></td>
  <td colspan=2 class=xl8512037 width=138 style='width:104pt'><font
  class="font1012037">Delivery Chalaan No</font></td>
  <td class=xl8712037><?php echo $order->description;?></td>
  <td class=xl6712037 width=52 style='width:39pt'></td>
  <td class=xl6712037 width=68 style='width:51pt'></td>
  <td class=xl8512037 width=67 style='width:50pt'><font class="font1012037">Supply
  Date</font></td>
  <td class=xl6712037 width=64 style='width:48pt'></td>
  <td class=xl8812037><?php $sst	=strtotime($order->delivery_date); echo date('j-m-Y',$sst);?></td>
 </tr>
 <?php }else{?>
	<div style="width: 100%; text-align:center; margin:1rem auto;" >
		<?php echo $error_message?>
	</div>
	<?php }?>
 <![if supportMisalignedColumns]>
 <tr height=0 style='display:none'>
  <td width=56 style='width:42pt'></td>
  <td width=49 style='width:37pt'></td>
  <td width=89 style='width:67pt'></td>
  <td width=141 style='width:106pt'></td>
  <td width=52 style='width:39pt'></td>
  <td width=68 style='width:51pt'></td>
  <td width=67 style='width:50pt'></td>
  <td width=64 style='width:48pt'></td>
  <td width=91 style='width:68pt'></td>
 </tr>
 <![endif]>

</table>


</div>


<!----------------------------->
<!--END OF OUTPUT FROM EXCEL PUBLISH AS WEB PAGE WIZARD-->
<!----------------------------->
</body>

</html>
