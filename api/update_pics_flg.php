<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM PICSFull20241008 WHERE leadID = '0'");
foreach($leads as $lead){
	if($lead->Email != ''){
		$leadID = $scdb->get_var("SELECT ID FROM leads WHERE firstName LIKE '%".$lead->FirstName."%' AND lastName LIKE '%".$lead->Surname."%' AND flgID = '0'");
		//$leadID = $scdb->get_var("SELECT ID FROM leads WHERE flgID = '".$lead->FLGLEADREF."'");
		//$leadID = $scdb->get_var("SELECT ID FROM leads WHERE emailAddress = '".$lead->Email."'");
		$updated = $scdb->query("UPDATE PICSFull20241008 SET leadID = '".$leadID."' WHERE ID = '".$lead->ID."'");	
	}
}



echo "DONE";
end;
?>