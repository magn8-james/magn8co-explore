<?php
    include_once '../load_api.php';
    $requestType = $_POST['requestType'] ?? 'updateTable';
    $pageNum = (int)$_POST['pageNum'] ?? 0;
    $pageLength = (int)$_POST['pageLength'] ?? 25;
    $sortColumn = is_numeric($_POST['sortColumn']) ? $_POST['sortColumn'] : 0;
    $sortOrder = $_POST['sortOrder'] == 'DESC' ? 'DESC' : 'ASC';
    $searchValue = $_POST['searchValue'] ?? null;
    $filterString = $_POST['filters'] ?? '';

    
    $filters = [];
    if ($filterString != '')
    {
        $filterArrays = explode("££", $filterString);

        foreach ($filterArrays as $filterArray) 
        {
            $filters[] = explode("$$", $filterArray);
        }
    }

    if ($pageLength == 0)
    {
        $offset = 0;
    }
    else
    {
        $offset = $pageNum * $pageLength;
    }

    function standardiseEncoding ($message)
    {
        $message = str_replace(['\r', '\n', '\t', ' '], '', json_encode($message));
        $message = str_replace("'", '', $message);
        $message = preg_replace('/\s+/', '', $message);

        return json_decode($message);
    }

    function processRecord ($record, $scdb)
                                    {
                                    $sof = $scdb->get_var("SELECT sofName FROM funders WHERE ID = '" . $record->sof . "';");
                                    $learnerCount = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE cohortID = '" . $record->ID . "'");
                                    $tutors = [];
                                    $tutorList = "";
                                    $postcodeList = "";
                                    $plh = 0;
                                    $startList = "";
                                    $endList = "";

                                    $cohortAims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $record->ID . "';");

                                    foreach ($cohortAims as $key => $cohortAim)
                                    {
                                        $plh += $cohortAim->plh;
                                        $tutors[] = $cohortAim->tutorID;
                                        $tutors[] = $cohortAim->supportTutorID;
                                        $tutors[] = $cohortAim->tutorID3;
                                        $tutors[] = $cohortAim->tutorID4;

                                        if ($key != 0)
                                        {
                                            $postcodeList .= "<br>";
                                            $startList .= "<br>";
                                            $endList .= "<br>";
                                        }
                                        
                                        $startList .= date('jS M Y', strtotime($cohortAim->start_date));
                                        $endList .= date('jS M Y', strtotime($cohortAim->end_date));

                                        if ($cohortAim->deliveryPostcode <= 97 && $cohortAim->deliveryPostcode != 0) 
                                        {
                                            $postcodeList .= $scdb->get_var("SELECT postcode FROM venues WHERE ID = '" . $cohortAim->deliveryPostcode . "';");
                                        } 
                                        else if ($cohortAim->deliveryPostcode == 0)
                                        {
                                            $postcodeList .= "ZZ99 9ZZ";
                                        } 
                                        else 
                                        {
                                            $postcodeList .= $ca->postcodeOther;
                                        }
                                    }

                                    foreach ($tutors as $key => $tutor) 
                                    {
                                        if ($tutor != 0 && $tutor != "")
                                        {
                                            if ($tutorList != "")
                                            {
                                                $tutorList .= "<br>";
                                            }
                                            $tutorName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS tutorName FROM admin_users WHERE userID = '" . $tutor . "';");
                                            $tutorList .= $tutorName;
                                        }
                                    }

                                    $tutorList = $tutorList != "" ? $tutorList : "No Tutors";

                                    $percent = ceil(($learnerCount / $record->capacity) * 100);
                                    $capacity = "
                                        <div class='taskBar' title='" . ($record->capacity - $learnerCount) . " spaces remaining.'>
                                            <div class='taskPercent' style='width: " . $percent . "%;' title='" .  $learnerCount . " spaces filled.'></div>
                                        </div>
                                    ";

                                    $sofName = $sof ? $sof : "No Funder";

                                    $tools = "
                                        <a href='duplicate-cohort.php?cid=" . $record->ID . "'><i class='fas fa-copy fa-lg'></i></a> | 
                                        <a href='edit-cohort.php?chid=" . $record->ID . "'><i class='fas fa-pencil-alt fa-lg'></i></a> | 
                                        <a href='del-cohort.php?id=" . $record->ID . "&tcid=" . $record->courseID . "'><i class='fas fa-trash-alt fa-lg' style='color:red;'></i></a>
                                    ";

                                    $title = "<a href='view-cohort.php?cid=" . $record->ID . "'><strong>" . $record->cohortNumber . "</strong></a>";

                                    return [
                                        [$title, $sofName, $plh . " Hours", $tutorList, $startList, $endList, $capacity, $tools],
                                        [$record->cohortNumber, $sofName, $plh, $tutorList, $startList, $endList, $percent, 1]
                                    ];
                                };


    function searchRecords ($records, $searchValue) 
    {
        $searchValue = strtoupper($searchValue);

        return array_filter($records, function ($record) use ($searchValue) 
        {
            foreach ($record as $field) 
            {
                if (strpos(strtoupper($field), $searchValue) !== false) 
                {
                    return true;
                }
            }
            return false;
        });
    }

    function filterRecords ($records, $filters, $scdb)
    {
        //for each filter type selected, run the appropriate query for each option.
        //if it returns no records AND acceptZero is false then remove the record from the table
        //if it returns some records AND acceptZero is true then remove the record from the table
        foreach ($records as $recordKey => $record) 
        {
            foreach ($filters as $filter) 
            {
                $filterType = $filter[0];
                $queryString = $filter[1];
                $acceptZero = $filter[2];
                $filterTotalRecords = 0;
                foreach ($filter as $key => $option) 
                {
                    if ($key <= 2)
                    {
                        continue;
                    }
                    
                    $optionString = str_replace("#option#", $option, $queryString);
                    
                    $attributes = get_object_vars($record);
                    foreach ($attributes as $attributeKey => $attribute)
                    {
                        $optionString = str_replace("#record->" . $attributeKey . "#", $attribute, $optionString);
                    }

                    $filterResults = $scdb->get_var($optionString);
                    $filterTotalRecords += $filterResults;
                }

                if (($acceptZero && $filterTotalRecords >= 1) || (!$acceptZero && $filterTotalRecords == 0))
                {
                    unset($records[$recordKey]);
                }
            }
        }
        return $records;
    }

    if (0 == 1) $cache = $scdb->get_row("SELECT processedData, sortData, expiry FROM simple_table_cache WHERE query = '" . standardiseEncoding("SELECT cc.*, MIN(ca.start_date) AS startDate, max(ca.end_date) AS endDate 
                                    FROM course_cohorts cc 
                                    LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID 
                                    WHERE cc.active = 0 
                                    AND cc.courseID = '27' 
                                    GROUP BY cc.ID
                                ;" . $filterString) . "' ORDER BY expiry DESC LIMIT 1;");
    if (is_object($cache) && $cache->expiry >= time())
    {
        $processedRecords = json_decode($cache->processedData);
        $sortByRecords = json_decode($cache->sortData);
    }
    else
    {
        $records = $scdb->get_results("SELECT cc.*, MIN(ca.start_date) AS startDate, max(ca.end_date) AS endDate 
                                    FROM course_cohorts cc 
                                    LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID 
                                    WHERE cc.active = 0 
                                    AND cc.courseID = '27' 
                                    GROUP BY cc.ID
                                ;");

        if (count($filters) != 0)
        {
            $records = filterRecords($records, $filters, $scdb);
        }

        $processedRecords = [];
        $sortByRecords = [];
        foreach ($records as $record) 
        {
            $processedRecord = processRecord($record, $scdb);
            if (is_array($processedRecord[0]))
            {
                if (0 == 1)
                {
                    $processedRecord[0][] = $record->ID;
                    $processedRecord[1][] = $record->ID;
                }
                list($processedRecords[], $sortByRecords[]) = $processedRecord;
            }
            else
            {
                if (0 == 1)
                {
                    $processedRecord[] = $record->ID;
                }
                $processedRecords[] = $processedRecord;
            }
        }

        if (0 == 1) $updateCache = $scdb->insert("simple_table_cache",
        [
            "query" => standardiseEncoding("SELECT cc.*, MIN(ca.start_date) AS startDate, max(ca.end_date) AS endDate 
                                    FROM course_cohorts cc 
                                    LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID 
                                    WHERE cc.active = 0 
                                    AND cc.courseID = '27' 
                                    GROUP BY cc.ID
                                ;" . $filterString),
            "processedData" => json_encode($processedRecords),
            "sortData" => json_encode($sortByRecords),
            "lastUpdate" => time(),
            "expiry" => time() + 0
        ]);
    }

    if ($searchValue)
    {
        $processedRecords = searchRecords($processedRecords, $searchValue);
    }

    function sortBysortArray($a, $b, $sortByRecords, $sortColumn, $sortOrder) 
    {
        global $processedRecords;
        $indexA = array_search($a, $processedRecords);
        $indexB = array_search($b, $processedRecords);
        if ($sortOrder === 'ASC')
        {
            return $sortByRecords[$indexA][$sortColumn] <=> $sortByRecords[$indexB][$sortColumn];
        }
        else
        {
            return $sortByRecords[$indexB][$sortColumn] <=> $sortByRecords[$indexA][$sortColumn];
        }
    }

    function sortArraysByIndex(&$processedRecords, $sortByRecords, $sortColumn, $sortOrder) 
    {
        usort($processedRecords, function($a, $b) use ($sortByRecords, $sortColumn, $sortOrder) 
        {
            return sortBysortArray($a, $b, $sortByRecords, $sortColumn, $sortOrder);
        });
    }

    if (count($sortByRecords) > 0)
    {
        sortArraysByIndex($processedRecords, $sortByRecords, $sortColumn, $sortOrder);
    }
    else
    {
        usort($processedRecords, function($a, $b) use ($sortColumn, $sortOrder) 
        {
            if ($sortOrder === 'ASC') 
            {
                return ($a[$sortColumn] <=> $b[$sortColumn]);
            } 
            else 
            {
                return ($b[$sortColumn] <=> $a[$sortColumn]);
            }
        });
    }

    if ($pageLength != 0)
    {
        $paginatedRecords = array_slice($processedRecords, max($offset, 0), $pageLength);
    }
    else
    {
        $paginatedRecords = $processedRecords;
    }
        
    if (0 == 1)
    {
        foreach ($paginatedRecords as &$record)
        {
            if (is_array($record[0]))
            {
                $lastKey = array_key_last($record[0]);
                $record[0][$lastKey] = "<td class='simpleTableRowSelectCell'><input type='checkbox' class='simpleTableRowSelect' value='" . $record[0][$lastKey] . "' name='courseArchivedCohortssimpleTableRowSelect[]'></td>";
            }
            else
            {
                $lastKey = array_key_last($record);
                $record[$lastKey] = "<td class='simpleTableRowSelectCell'><input type='checkbox' class='simpleTableRowSelect' value='" . $record[$lastKey] . "' name='courseArchivedCohortssimpleTableRowSelect[]'></td>";
            }
        }
        unset($record);
    }

    $totalPages = $pageLength == 0 ? 1 : ceil(count($processedRecords) / $pageLength);

    $response = (object)
    [
        'records' => $paginatedRecords,
        'totalPages' => $totalPages
    ];

    echo json_encode($response);
?>