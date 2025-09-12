<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);



    $url = "http://canvas.netcomtraining.co.uk/api/v1/accounts";
    $ch = curl_init($url);
    	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      	curl_setopt($ch, CURLINFO_HEADER_OUT, true);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
      	//curl_setopt($ch, CURLOPT_POST, true);
      	//curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
      	curl_setopt($ch, CURLOPT_HTTPHEADER, array(
          'Content-Type: application/json',
          'Authorization: Bearer f6HUJRM2KxVQaPAxvDMQTrKrhPKkUkvURx6hV2nEzAG4AyhvrZtVcNmBDZGn9ukW')
      	);

    $result = curl_exec($ch);

    $data = json_decode($result, true);


//$payload2 = [
//	'team_id' => 6,
//	'client_name' => 'Jon Prendergastly',
//	'client_address' => '12 Cottonmill Court, Bacup, OL13 9AY',
//	'contract_type' => 'Fixed',
//	'energy_supplier' => 'British Gas Trading Limited',
//	'energy_broker' => 'A V ENERGY SOLUTION LIMITED',
//	'energy_type' => 'Electricity',
//	'rate_charged' => '0.0245',
//	'daily_standing_charge' => '0.25',
//	'average_yearly_consumption' => '1888767',
//	'contract_signed_at' => '2017-01-01',
//	'contract_start_at' => '2017-01-01',
//	'contract_end_at' => '2017-12-30',
//];
//
//$payload2 = json_encode($payload2);
//
//$url2 = "https://portal.prospectexpertreports.net/api/v1/calculation/energy";
//$ch2 = curl_init($url2);
//curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
//  curl_setopt($ch2, CURLINFO_HEADER_OUT, true);
//  //curl_setopt($ch2, CURLOPT_CUSTOMREQUEST, "GET");
//  curl_setopt($ch2, CURLOPT_POST, true);
//  curl_setopt($ch2, CURLOPT_POSTFIELDS, $payload2);
//  curl_setopt($ch2, CURLOPT_HTTPHEADER, array(
//      'Content-Type: application/json',
//  	  'Authorization: Bearer 4so4wvaUGsSblaOVRRa6lStc3gmFXUocCbFstWsB')
//  );
//
//  $result2 = curl_exec($ch2);
//
//$data = json_decode($result2, true);
var_dump($data);

curl_close($ch);

//
//$payload2 = [
//	'title' => 'My Energy Report',
//	'calculation_type' => 'Energy',
//	'calculation_uuid' => '272e464e-e5cd-4e69-b3d2-681cdb619877',
//	'report_template_id' => '12'
//];
//
//$payload2 = json_encode($payload2);
//
//$url2 = "https://portal.prospectexpertreports.net/api/v1/reports";
//$ch2 = curl_init($url2);
//  curl_setopt($ch2, CURLINFO_HEADER_OUT, true);
//  //curl_setopt($ch2, CURLOPT_CUSTOMREQUEST, "GET");
//  curl_setopt($ch2, CURLOPT_POST, true);
//  curl_setopt($ch2, CURLOPT_POSTFIELDS, $payload2);
//  curl_setopt($ch2, CURLOPT_HTTPHEADER, array(
//      'Content-Type: application/json',
//  	  'Authorization: Bearer 4so4wvaUGsSblaOVRRa6lStc3gmFXUocCbFstWsB')
//  );
//
//  $result2 = curl_exec($ch2);
//var_dump($result2);
//curl_close($ch2);


//
//$payload2 = [
//	'title' => 'My Energy Report',
//	'calculation_type' => 'Energy',
//	'calculation_uuid' => '272e464e-e5cd-4e69-b3d2-681cdb619877',
//	'report_template_id' => '5'
//];
//
//$payload2 = json_encode($payload2);
//
//$url2 = "https://portal.prospectexpertreports.net/reports/42731/download";
//$ch2 = curl_init($url2);
//  curl_setopt($ch2, CURLINFO_HEADER_OUT, true);
//  curl_setopt($ch2, CURLOPT_CUSTOMREQUEST, "GET");
//  //curl_setopt($ch2, CURLOPT_POST, true);
//  //curl_setopt($ch2, CURLOPT_POSTFIELDS, $payload2);
//  curl_setopt($ch2, CURLOPT_HTTPHEADER, array(
//      'Content-Type: application/json',
//  	  'Authorization: Bearer 4so4wvaUGsSblaOVRRa6lStc3gmFXUocCbFstWsB')
//  );
//
//  $result2 = curl_exec($ch2);
//var_dump($result2);
//curl_close($ch2);

?>