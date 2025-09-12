<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM learner_courses WHERE (startILPDoc IS NOT NULL) OR (middleILPDoc IS NOT NULL) OR (endILPDoc IS NOT NULL);");
foreach($leads as $lead){
	if ($lead->startILPDoc != NULL && $lead->startILPDoc != '')
	{
		$inserted = $scdb->insert('learner_docs', 
		[
			'leadID' => $lead->ID,
			'docName' => $lead->startILPDoc,
			'displayName' => 'Learner Start ILP',
			'fileType' => 17
		]);
	}
	if ($lead->middleILPDoc != NULL && $lead->middleILPDoc != '')
	{
		$inserted = $scdb->insert('learner_docs', 
		[
			'leadID' => $lead->ID,
			'docName' => $lead->middleILPDoc,
			'displayName' => 'Learner Middle ILP',
			'fileType' => 19
		]);
	}
	if ($lead->endILPDoc != NULL && $lead->endILPDoc != '')
	{
		$inserted = $scdb->insert('learner_docs', 
		[
			'leadID' => $lead->ID,
			'docName' => $lead->endILPDoc,
			'displayName' => 'Learner End ILP',
			'fileType' => 20
		]);
	}
}
?>