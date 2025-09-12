<?php 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$cid = getCID();
$cus = getCustomer();
$pid = isset($_GET['pid']) ? $_GET['pid'] : 0;
$getPolicy = $scdb->get_results("SELECT * FROM policy_details WHERE ID = '".$pid."'", ARRAY_A)[0];
$getProvider = $scdb->get_results("SELECT * FROM providers WHERE ID = '".$getPolicy['provider']."'", ARRAY_A)[0];
$getProduct = $scdb->get_results("SELECT * FROM products WHERE ID = '".$getPolicy['product']."'", ARRAY_A)[0];
$provider = $getProvider['provider'];
$product = $getProduct['product'];
$premium = "&pound;".$getPolicy['monthly_payment'];
$amount = "&pound;".$getPolicy['sum_assured'];
$customerName = $cus['firstName']." ".$cus['lastName'];
$customerEmail = $cus['emailAddress'];
$getAgent = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$auid."'", ARRAY_A)[0];
$agentName = $getAgent['firstName']." ".$getAgent['lastName'];
//$uid = isset($_GET['uid']) && $_GET['uid'] != '' ? $_GET['uid'] : NULL;
//$uid2 = isset($_GET['uid2']) && $_GET['uid2'] != '' ? $_GET['uid2'] : NULL;
$today = date('d/m/Y');
//$cus = getCustomer($uid);
$fullname = $cus['title']." ".$cus['firstName']." ".$cus['lastName'];
$add1 = $cus['address1']; if ($add1 != ''){ $address1 = "<br>".$add1; } else { $address1 = ''; }
$add2 = $cus['address2']; if ($add2 != ''){ $address2 = "<br>".$add2; } else { $address2 = ''; }
$add3 = $cus['address3']; if ($add3 != ''){ $address3 = "<br>".$add2; } else { $address3 = ''; }
$pc = $cus['postcode']; if ($pc != ''){ $postcode = "<br>".$pc; } else { $postcode = ''; }
$start_date = date('d/m/Y',strtotime($getPolicy['first_payment_date']));
// reference the Dompdf namespace
use Dompdf\Dompdf;

// instantiate and use the dompdf class
$header = '
<html>
<head>
  <style>
	@font-face {
		font-family: "Lato_Bold";
		src: url("https://damsonsestateadministration.co.uk/fonts/Lato-Bold.ttf") format("truetype");
		font-weight: bold;
		font-style: normal;
	}
	@font-face {
		font-family: Lato-Black;
		src: url("https://damsonsestateadministration.co.uk/fonts/Lato-Black.ttf") format("truetype");
	}
	@font-face {
		font-family: "Lato_Reg";
		src: url("https://damsonsestateadministration.co.uk/fonts/Lato-Regular.ttf") format("truetype");
		font-weight: normal;
		font-style: normal;
	}
    @page { margin: 100px 70px; }	
    header { position: fixed; top: -60px; left: 0px; right: 0px; height: 80px; }
    footer { position: fixed; bottom: -60px; left: 0px; right: 0px; height: 30px; }
	main {margin:150px 0px;}
	.title { font-family:"Lato-Black", sans serif; font-size:24px;}
	header { font-family:"Lato_Reg", sans serif; font-size:15px;font-weight:400;line-height:1; }
	footer { font-family:"Lato_Reg", sans serif; font-size:11px;font-weight:400;text-align:center; }
	b { font-family:"Lato_Bold", sans serif;}
	p { font-family:"Lato_Reg", sans serif; font-size:15px;font-weight:400; }
    a { page-break-after: never; }
  </style>
</head>
<body>
  <header><div style="width:50%;float:left;text-align:left;">&nbsp;</div><div style="width:50%;float:left;text-align:right;"><img src="/simply/assets/images/email_logo_top.png"></div></header>
  <footer>SimplyCover Ltd is Authorised and regulated by the Financial Conduct Authority. Simply Cover is entered on the Financial Services register under 824140.</footer>
  <main>
  <div style="width:50%;float:left;text-align:left;">Date: '.$today.'</div><div style="width:50%;float:right;text-align:right;">Case ID: '.$pid.'</div>  
  	<p>'.$fullname.$address1.$address2.$address3.$postcode.'</p>
	
	<p>Dear '.$fullname.',</p>
	
	<p>Thank you for choosing Simply Cover to help you find your new life insurance policy.</p>
	
	<p>Your policy is now set up and will commence on '.$start_date.'.</p>
	
	<p>Please find enclosed important information relating to your policy. Please keep these documents safe as they tell you about your new policy. You will also receive full documentation from your new insurance provider.</p>
	
	<p>In this pack you will find:</p>
	<ul>
		<li type="number"><b>Statement of Demands & Needs</b> – This gives you an overview of the policy details.</li>
		<li type="number"><b>Initial Disclosure Document</b> – This document tells you exactly who we are, what we do and who we are regulated by.</li>
		<li type="number"><b>Customer Privacy Policy - This policy explains how we use, manage and process your personal information.</li>
	</ul>
	
	<p>Please complete the last two pages of the Initial Disclosure Document and the Customer Privacy Policy. You can return them in the pre-paid envelope.</p>	
	<p>We are here to help, so if you have any questions please feel free to contact us for support.</p>
	<p>We hope everything is to your satisfaction, however should you have an queries please contact us on 0800 048 9248, where we will be happy to assist your further.</p>
	
	<p>Yours sincerely,</p>
	
	<p><br>'.$agentName.' <br>Life Consultant</p>

  </main>
</body>
</html>
';


$html = $header;

// (Optional) Setup the paper size and orientation


$dompdf = new DOMPDF();
$dompdf->setPaper('A4', 'portrait');
$dompdf->load_html($html);
$dompdf->render();
$output = $dompdf->output();
$file = 'welcome_letters/WL_'.$pid.'.pdf';
$fpc = file_put_contents($file, $output);
//die(json_encode(['success' => is_numeric($fpc), 'path' => $file]));
header('Location: view-customer.php');