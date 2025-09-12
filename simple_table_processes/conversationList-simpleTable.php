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

    if ($requestType == "updateTable")
    {
        if ($pageLength == 0)
        {
            $offset = 0;
        }
        else
        {
            $offset = $pageNum * $pageLength;
        }
        $records = $scdb->get_results("SELECT ID, 
                                    CASE 
                                        WHEN contact1 = '+447908661892' THEN contact2 
                                        ELSE contact1 
                                    END AS contact, 
                                    CASE 
                                        WHEN contact1 = '+447908661892' THEN status1 
                                        ELSE status2 
                                    END AS status, 
                                    lastMessage, 
                                    lastTime 
                                FROM sms_conversations 
                                WHERE (contact1 = '+447908661892' 
                                OR contact2 = '+447908661892') 
                                AND type = 'Standard'
                                AND lastMessage != ''
                                LIMIT 2000
                            ;");

        function processRecord ($record, $scdb)
                                    {
                                $contactName = $scdb->get_var("SELECT name FROM sms_contacts WHERE tel = '" . $record->contact . "';");

                                if (!$contactName || $contactName == "")
                                {
                                    $contactName = $record->contact;
                                }

                                $unread = $record->status == "Received" ? "unreadRow" : "";

                                $contact = "<a href='view-conversation.php?cid=" . $record->ID . "' class='" . $unread . "'>" . $contactName . "</a>";
                                $message = stripslashes(strlen($record->lastMessage) > 140 ? rtrim(substr($record->lastMessage, 0, 138)) . '...' : $record->lastMessage);
                                $datetimeFormat = $row->lastTime < strtotime("1/1/" . date("Y")) ? "jS M Y H:i" : "jS M H:i";
                                $datetime = Date($datetimeFormat, $record->lastTime);
                                return [
                                    [$contact, $message, $datetime],
                                    [$contactName, $message, $record->lastTime]
                                ];
                            };


        function searchRecords ($records, $searchValue) 
        {
            $matchingRecords = [];
            foreach ($records as $record)
            {
                $matched = false;
                foreach ($record as $field)
                {
                    $matched = strpos(strtoupper($field), strtoupper($searchValue)) !== false ? true : false;
                    if ($matched)
                    {
                        break;
                    }
                }
                if ($matched)
                {
                    $matchingRecords[] = $record;
                }
            }
            return $matchingRecords;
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

        $records = filterRecords($records, $filters, $scdb);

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
                    $record[0][$lastKey] = "<td class='simpleTableRowSelectCell'><input type='checkbox' class='simpleTableRowSelect' value='" . $record[0][$lastKey] . "' name='conversationListsimpleTableRowSelect[]'></td>";
                }
                else
                {
                    $lastKey = array_key_last($record);
                    $record[$lastKey] = "<td class='simpleTableRowSelectCell'><input type='checkbox' class='simpleTableRowSelect' value='" . $record[$lastKey] . "' name='conversationListsimpleTableRowSelect[]'></td>";
                }
            }
            unset($record);
        }

        echo json_encode($paginatedRecords);
    }
    else if ($requestType == "updatePagination")
    {
        $records = $scdb->get_results("SELECT ID, 
                                    CASE 
                                        WHEN contact1 = '+447908661892' THEN contact2 
                                        ELSE contact1 
                                    END AS contact, 
                                    CASE 
                                        WHEN contact1 = '+447908661892' THEN status1 
                                        ELSE status2 
                                    END AS status, 
                                    lastMessage, 
                                    lastTime 
                                FROM sms_conversations 
                                WHERE (contact1 = '+447908661892' 
                                OR contact2 = '+447908661892') 
                                AND type = 'Standard'
                                AND lastMessage != ''
                                LIMIT 2000
                            ;");

        function processRecord ($record, $scdb)
                                    {
                                $contactName = $scdb->get_var("SELECT name FROM sms_contacts WHERE tel = '" . $record->contact . "';");

                                if (!$contactName || $contactName == "")
                                {
                                    $contactName = $record->contact;
                                }

                                $unread = $record->status == "Received" ? "unreadRow" : "";

                                $contact = "<a href='view-conversation.php?cid=" . $record->ID . "' class='" . $unread . "'>" . $contactName . "</a>";
                                $message = stripslashes(strlen($record->lastMessage) > 140 ? rtrim(substr($record->lastMessage, 0, 138)) . '...' : $record->lastMessage);
                                $datetimeFormat = $row->lastTime < strtotime("1/1/" . date("Y")) ? "jS M Y H:i" : "jS M H:i";
                                $datetime = Date($datetimeFormat, $record->lastTime);
                                return [
                                    [$contact, $message, $datetime],
                                    [$contactName, $message, $record->lastTime]
                                ];
                            };


        function searchRecords ($records, $searchValue) 
        {
            $matchingRecords = [];
            foreach ($records as $record)
            {
                $matched = false;
                foreach ($record as $field)
                {
                    $matched = strpos(strtoupper($field), strtoupper($searchValue)) !== false ? true : false;
                    if ($matched)
                    {
                        break;
                    }
                }
                if ($matched)
                {
                    $matchingRecords[] = $record;
                }
            }
            return $matchingRecords;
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

        $records = filterRecords($records, $filters, $scdb);

        $processedRecords = [];
        $sortByRecords = [];
        foreach ($records as $record) 
        {
            $processedRecord = processRecord($record, $scdb);
            if (is_array($processedRecord[0]))
            {
                list($processedRecords[], $sortByRecords[]) = $processedRecord;
            }
            else
            {
                $processedRecords[] = $processedRecord;
            }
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

        if ($pageLength == 0)
        {
            echo 1;
        }
        else
        {
            echo ceil(count($processedRecords) / $pageLength);
        }
    }
?>