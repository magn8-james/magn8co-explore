<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT ID, leadType FROM flg_data WHERE leadType != 'default' AND areaCode = ''");
foreach($leads as $lead){
	
	if (strpos($lead->leadType, 'PAC ') === 0) {
   	
		$newType = str_replace('PAC ', '', $lead->leadType);
		$areaCode = 'PAC';
	}
	elseif (strpos($lead->leadType, 'LDN ') === 0) {
   	
		$newType = str_replace('LDN ', '', $lead->leadType);
		$areaCode = 'LDN';
	}
	elseif (strpos($lead->leadType, 'NAT ') === 0) {
   	
		$newType = str_replace('NAT ', '', $lead->leadType);
		$areaCode = 'NAT';
	}
	elseif (strpos($lead->leadType, 'LDN ') === 0) {
   	
		$newType = str_replace('LDN ', '', $lead->leadType);
		$areaCode = 'LDN';
	}
	elseif (strpos($lead->leadType, 'MCR ') === 0) {
   	
		$newType = str_replace('MCR ', '', $lead->leadType);
		$areaCode = 'MCR';
	}
	elseif (strpos($lead->leadType, 'SYK ') === 0) {
   	
		$newType = str_replace('SYK ', '', $lead->leadType);
		$areaCode = 'SYK';
	}
	elseif (strpos($lead->leadType, 'WYK ') === 0) {
   	
		$newType = str_replace('WYK ', '', $lead->leadType);
		$areaCode = 'WYK';
	} 
	else {
		$newType = '';
		$areaCode = '';
	}
	
	$updated = $scdb->query("UPDATE flg_data SET 
    leadTypeNew = '".$newType."',
    areaCode = '".$areaCode."'
    WHERE ID = '".$lead->ID."'");
		
}

echo "DONE";
end;
?>