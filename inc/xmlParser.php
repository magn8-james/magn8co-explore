<?php
header("Content-Type: text/plain");
$xml=file_get_contents("../files/learner.xml");
$learners = explode("</Learner>", explode("</learners>" ,explode("<learners>", $xml)[1])[0]);
print_r($learners);