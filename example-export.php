<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$now = date('Y-m-d h:i:s');


	//go get all the records. This might get a bit beefy but it works
	$getSales = $scdb->get_results("SELECT * FROM master_tracker WHERE ((start_date != '0000-00-00') AND (start_date >= '".date('Y-m-d')."')) $and_source $and_closer AND status >= '6'");
	

	if ($getSales) {
	
		//set up the defaults
		$prodcount = 0;
		$dupecount = 0;
		$custnum = 0;
		$lastcust = '';

		

		//set up the title row

			
		$result[$prodcount]['custname'] = 'Customer Name';	
		$result[$prodcount]['contactTel'] = 'Contact Tel';				
		$result[$prodcount]['provider'] = 'Provider';	
		$result[$prodcount]['product'] = 'Product';
		$result[$prodcount]['premium'] = 'Premium';
		$result[$prodcount]['comms'] = 'Comms';
		$result[$prodcount]['policy'] = 'Policy Number';
		$result[$prodcount]['ume'] = 'UME Reference';
		$result[$prodcount]['status'] = 'Status';
		$result[$prodcount]['sale_date'] = 'Sale Date';
		$result[$prodcount]['start_date'] = 'Start Date';
		$result[$prodcount]['dob'] = 'Date of Birth';
		$result[$prodcount]['address1'] = 'Address Line 1';
		$result[$prodcount]['postcode'] = 'Postcode';
		$result[$prodcount]['tel'] = 'Telephone';
		$result[$prodcount]['email'] = 'Email Address';
		$result[$prodcount]['closer'] = 'Closer';
			

		
		$prodcount++;
		
	
		foreach($getSales as $sale){
			$getName = $scdb->get_results("SELECT * FROM customer WHERE ID = '".$sale->custID."'", ARRAY_A)[0];
            $custName = $getName['firstName']." ".$getName['lastName'];
			$emailAddress = $getName['emailAddress'];
            $getProvider = $scdb->get_results("SELECT * FROM providers WHERE ID = '".$sale->providerID."'", ARRAY_A)[0];
            $getProduct = $scdb->get_results("SELECT * FROM products WHERE ID = '".$sale->productID."'", ARRAY_A)[0];
            $getCloser = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$sale->agentID."'", ARRAY_A)[0];
            $closer = $getCloser['firstName']." ".$getCloser['lastName'];
            if($sale->lead_sourceID == 2 || $sale->lead_sourceID == 3){ $ls = 'Complete Review'; } else { $ls = 'SC Internal'; }
            $getStatus = $scdb->get_results("SELECT * FROM application_status WHERE ID = '".$sale->status."'", ARRAY_A)[0];
            $status_title = $getStatus['status'];
            if($custName == ' '){ $custName = $sale->custName; }


				
		
			
              $result[$prodcount]['custname'] = $custName;	
              $result[$prodcount]['contactTel'] = $getName['mobile'];				
              $result[$prodcount]['provider'] = $getProvider['provider'];	
              $result[$prodcount]['product'] = $getProduct['product'];
              $result[$prodcount]['premium'] = $sale->premium;
			  $result[$prodcount]['comms'] = $sale->revenue;
              $result[$prodcount]['policy'] = $sale->policy_number;
              $result[$prodcount]['ume'] = $sale->ume_ref;
              $result[$prodcount]['status'] = $status_title;
              $result[$prodcount]['sale_date'] = $sale->sale_date;
			  $result[$prodcount]['start_date'] = $sale->start_date;
			  $result[$prodcount]['dob'] = $sale->dob;
			  $result[$prodcount]['address1'] = $sale->address1;
			  $result[$prodcount]['postcode'] = $sale->postcode;
			  $result[$prodcount]['tel'] = $sale->telephone;
			  $result[$prodcount]['email'] = $emailAddress;
			  $result[$prodcount]['closer'] = $closer;


              $prodcount++;
				
			
			
		} //big foreach


   function outputCSV($data) {
        $outputBuffer = fopen("php://output", 'w');
        foreach($data as $val) {
            fputcsv($outputBuffer, $val);
        }
        fclose($outputBuffer);
    }



   $filename = "Simply_Cover_Future_Start_Dates_".$now;

    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename={$filename}.csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    outputCSV($result);
//	echo outputCSV($result);
}
		
?>