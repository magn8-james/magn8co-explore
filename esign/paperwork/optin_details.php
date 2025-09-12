<?php
$opt = $scdb->get_results("SELECT * FROM onboarding_declaration WHERE leadID = '".$lid."' ORDER BY ID DESC", ARRAY_A)[0];
$media = $scdb->get_results("SELECT * FROM onboarding_media_consent WHERE leadID = '".$lid."' ORDER BY ID DESC", ARRAY_A)[0];

if($opt['post'] == 1){ $cp_post = 'On'; } else { $cp_post = ''; }
if($opt['phone'] == 1){ $cp_tel = 'On'; } else { $cp_tel = ''; }
if($opt['email'] == 1){ $cp_email = 'On'; } else { $cp_email = ''; }
if($opt['text'] == 1){ $cp_sms = 'On'; } else { $cp_sms = ''; }

if($opt['preferredMethod'] == 1){ $preferredMethod = 'Post'; }
elseif($opt['preferredMethod'] == 2){ $preferredMethod = 'SMS'; }
elseif($opt['preferredMethod'] == 3){ $preferredMethod = 'Phone'; }
elseif($opt['preferredMethod'] == 4){ $preferredMethod = 'Email'; }
else { $preferredMethod = ''; }

if($media['consent_1'] == 1){ $media_1 = 'On'; } else { $media_1 = ''; }
if($media['consent_2'] == 1){ $media_2 = 'On'; } else { $media_2 = ''; }
if($media['consent_3'] == 1){ $media_3 = 'On'; } else { $media_3 = ''; }
if($media['consent_4'] == 1){ $media_4 = 'On'; } else { $media_4 = ''; }
if($media['consent_5'] == 1){ $media_5 = 'On'; } else { $media_5 = ''; }
if($media['consent_6'] == 1){ $media_6 = 'On'; } else { $media_6 = ''; }
if($media['consent_7'] == 1){ $media_7 = 'On'; } else { $media_7 = ''; }
if($media['consent_8'] == 1){ $media_8 = 'On'; } else { $media_8 = ''; }
if($media['consent_9'] == 1){ $media_9 = 'On'; } else { $media_9 = ''; }

$optin_data = [
    'cp_email' => $cp_email,
    'cp_sms' => $cp_sms,
    'cp_tel' => $cp_tel,
    'cp_post' => $cp_post,
	'preferredMethod' => $preferredMethod,
	'media_1' => $media_1,
	'media_2' => $media_2,
	'media_3' => $media_3,
	'media_4' => $media_4,
	'media_5' => $media_5,
	'media_6' => $media_6,
	'media_7' => $media_7,
	'media_8' => $media_8,
	'media_9' => $media_9
];




?>