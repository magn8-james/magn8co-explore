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

    function processRecord ($record, $demodb)
                                {
                                $requestedAt = date("jS M Y", $record->requestedAt);
                                $lastUpdate = date("jS M Y", $record->lastUpdate);
                                $deadline = $record->deadline != 0 ? date("jS M Y", $record->deadline) : "No ETA";

                                $name = "<a href='view-support-ticket.php?id=" . $record->ID . "'><strong>" . $record->title . "</strong></a>";
                                $idBlock = "<span class='textBlock'>#" . $record->ID . "</span>";
                                return [
                                    [
                                        $idBlock, 
                                        $name, 
                                        $requestedAt, 
                                        $lastUpdate, 
                                        $record->status,
                                        $record->priority,
                                        $deadline
                                    ],
                                    [
                                        $record->ID, 
                                        $record->title, 
                                        $record->requestedAt, 
                                        $record->lastUpdate, 
                                        $record->status,
                                        $record->priority,
                                        $record->deadline
                                    ]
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

    function filterRecords ($records, $filters, $demodb)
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

                    $filterResults = $demodb->get_var($optionString);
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

    if (0 == 1) $cache = $demodb->get_row("SELECT processedData, sortData, expiry FROM simple_table_cache WHERE query = '" . standardiseEncoding("SELECT t.ID, t.title, t.requestedAt, t.lastUpdate, ts.name AS status, tp.name AS priority, tt.name AS type, c.name AS clientName, t.requestedBy, t.deadline, t.clientID, t.requestedClient, t.parentID
                                FROM magn8_tickets t 
                                LEFT JOIN magn8_clients c ON t.clientID = c.ID
                                LEFT JOIN magn8_ticket_types tt ON t.typeID = tt.ID
                                LEFT JOIN magn8_ticket_priorities tp ON t.priorityID = tp.ID
                                LEFT JOIN magn8_ticket_statuses ts ON t.statusID = ts.ID
                                LEFT JOIN magn8_accounts st ON t.staffID = st.ID
                                WHERE t.clientID = '18'
                                AND public = 1
                            ;" . $filterString) . "' ORDER BY expiry DESC LIMIT 1;");
    if (is_object($cache) && $cache->expiry >= time())
    {
        $processedRecords = json_decode($cache->processedData);
        $sortByRecords = json_decode($cache->sortData);
    }
    else
    {
        $records = $demodb->get_results("SELECT t.ID, t.title, t.requestedAt, t.lastUpdate, ts.name AS status, tp.name AS priority, tt.name AS type, c.name AS clientName, t.requestedBy, t.deadline, t.clientID, t.requestedClient, t.parentID
                                FROM magn8_tickets t 
                                LEFT JOIN magn8_clients c ON t.clientID = c.ID
                                LEFT JOIN magn8_ticket_types tt ON t.typeID = tt.ID
                                LEFT JOIN magn8_ticket_priorities tp ON t.priorityID = tp.ID
                                LEFT JOIN magn8_ticket_statuses ts ON t.statusID = ts.ID
                                LEFT JOIN magn8_accounts st ON t.staffID = st.ID
                                WHERE t.clientID = '18'
                                AND public = 1
                            ;");

        if (count($filters) != 0)
        {
            $records = filterRecords($records, $filters, $demodb);
        }

        $processedRecords = [];
        $sortByRecords = [];
        foreach ($records as $record) 
        {
            $processedRecord = processRecord($record, $demodb);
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

        if (0 == 1) $updateCache = $demodb->insert("simple_table_cache",
        [
            "query" => standardiseEncoding("SELECT t.ID, t.title, t.requestedAt, t.lastUpdate, ts.name AS status, tp.name AS priority, tt.name AS type, c.name AS clientName, t.requestedBy, t.deadline, t.clientID, t.requestedClient, t.parentID
                                FROM magn8_tickets t 
                                LEFT JOIN magn8_clients c ON t.clientID = c.ID
                                LEFT JOIN magn8_ticket_types tt ON t.typeID = tt.ID
                                LEFT JOIN magn8_ticket_priorities tp ON t.priorityID = tp.ID
                                LEFT JOIN magn8_ticket_statuses ts ON t.statusID = ts.ID
                                LEFT JOIN magn8_accounts st ON t.staffID = st.ID
                                WHERE t.clientID = '18'
                                AND public = 1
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
                $record[0][$lastKey] = "<td class='simpleTableRowSelectCell'><input type='checkbox' class='simpleTableRowSelect' value='" . $record[0][$lastKey] . "' name='magn8TicketssimpleTableRowSelect[]'></td>";
            }
            else
            {
                $lastKey = array_key_last($record);
                $record[$lastKey] = "<td class='simpleTableRowSelectCell'><input type='checkbox' class='simpleTableRowSelect' value='" . $record[$lastKey] . "' name='magn8TicketssimpleTableRowSelect[]'></td>";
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