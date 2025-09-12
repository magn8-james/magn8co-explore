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
                                        $learnerName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS learnerName FROM leads WHERE ID = '" . $record->learnerID . "';");

                                        $totalSessions = $scdb->get_var("SELECT COUNT(*) FROM cohort_registers WHERE cohortID = '" . $record->cohortID . "' AND learnerID = '" . $record->learnerID . "';");
                                        $presentSessions = $scdb->get_var("SELECT COUNT(*) FROM cohort_registers WHERE cohortID = '" . $record->cohortID . "' AND learnerID = '" . $record->learnerID . "' AND mark = 'Present';");
                                        $glh = $scdb->get_var("SELECT SUM(s.length) FROM cohort_registers r LEFT JOIN cohort_sessions s ON r.sessionID = s.ID WHERE r.cohortID = '" . $record->cohortID . "' AND r.learnerID = '" . $record->learnerID . "' AND mark = 'Present';");
                                        $attendance = round(($presentSessions / $totalSessions) * 100, 2);
                                        $percent = $attendance > 0 ? $attendance . "%" : "0%";

                                        $missPlural = $totalSessions - $presentSessions != 1 ? "s" : "";
                                        $presentPlural = $presentSessions != 1 ? "s" : "";

                                        $attendanceBar = "
                                            <div class='taskBar' title='" . ($totalSessions - $presentSessions) . " Session" . $missPlural . " Missed (" . (100 - $attendance) . "%).'>
                                                <div class='taskPercent' style='width: " . $percent . ";' title='" .  $presentSessions . " Session" . $presentPlural . " Attended (" . $percent . ").'></div>
                                            </div>
                                        ";

                                        $title = "<a href='get-learner.php?id=" . $record->learnerID . "'><strong>" . $learnerName . "</strong></a>";

                                        $lastTimesheet = $scdb->get_row("SELECT * FROM timesheets WHERE learnerCourseID = '" . $record->ID . "' ORDER BY ID DESC;");
                                        $lastRequest = $lastTimesheet ? $lastTimesheet->createdAt : 0;
                                        $lastComplete = $lastTimesheet ? $lastTimesheet->completedAt : 0;
                                        $lastRequestDate = $lastRequest ? date("jS M Y", $lastRequest) : "Not Requested";
                                        $lastCompleteDate = $lastComplete ? date("jS M Y", $lastComplete) : "Not Completed";

                                        switch ($lastTimesheet->status) 
                                        {
                                            case 1:
                                                $status = "Requested";
                                                $statusClass = "statusUploaded";
                                                break;
                                            case 2:
                                                $status = "Signed";
                                                $statusClass = "statusAccepted";
                                                break;
                                            default:
                                                $status = "Not Requested";
                                                $statusClass = "";
                                                break;
                                        }
                                        $statusHTML = "<strong class='docStatus " . $statusClass . "'>" . $status . "</strong>";
                                        $view = "<a href='#' title='View Latest' style='margin-right: 15px;' class='viewFile' data-path='" . '/test' . "'><i class='fas fa-search fa-lg'></i></a>";

                                        return [
                                            [$title, $attendanceBar, ($glh / 4) . " Hours", $lastRequestDate, $lastCompleteDate, $statusHTML, $view],
                                            [$learnerName, $presentSessions, $glh, $lastRequest, $lastComplete, $status, 1]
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

    if (0 == 1) $cache = $scdb->get_row("SELECT processedData, sortData, expiry FROM simple_table_cache WHERE query = '" . standardiseEncoding("SELECT * FROM learner_courses WHERE cohortID = '15';" . $filterString) . "' ORDER BY expiry DESC LIMIT 1;");
    if (is_object($cache) && $cache->expiry >= time())
    {
        $processedRecords = json_decode($cache->processedData);
        $sortByRecords = json_decode($cache->sortData);
    }
    else
    {
        $records = $scdb->get_results("SELECT * FROM learner_courses WHERE cohortID = '15';");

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
                if (1 == 1)
                {
                    $processedRecord[0][] = $record->ID;
                    $processedRecord[1][] = $record->ID;
                }
                list($processedRecords[], $sortByRecords[]) = $processedRecord;
            }
            else
            {
                if (1 == 1)
                {
                    $processedRecord[] = $record->ID;
                }
                $processedRecords[] = $processedRecord;
            }
        }

        if (0 == 1) $updateCache = $scdb->insert("simple_table_cache",
        [
            "query" => standardiseEncoding("SELECT * FROM learner_courses WHERE cohortID = '15';" . $filterString),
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
        
    if (1 == 1)
    {
        foreach ($paginatedRecords as &$record)
        {
            if (is_array($record[0]))
            {
                $lastKey = array_key_last($record[0]);
                $record[0][$lastKey] = "<td class='simpleTableRowSelectCell'><input type='checkbox' class='simpleTableRowSelect' value='" . $record[0][$lastKey] . "' name='cohortTimesheetssimpleTableRowSelect[]'></td>";
            }
            else
            {
                $lastKey = array_key_last($record);
                $record[$lastKey] = "<td class='simpleTableRowSelectCell'><input type='checkbox' class='simpleTableRowSelect' value='" . $record[$lastKey] . "' name='cohortTimesheetssimpleTableRowSelect[]'></td>";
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