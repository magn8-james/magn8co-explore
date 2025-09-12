<?php

class SimpleTable 
{
    private $headers = array();
    private $columnWidths = array();
    private $mainQuery = "";
    private $mappingFunction;
    private $processFile = "";
    private $pageLength = 25;
    private $sortColumn = 0;
    private $sortOrder = "ASC";
    private $partialSort = true;
    private $fullSort = false;
    private $searchable = false;
    private $pageControl = false;
    private $lengthControl = false;
    private $lengthOptions = [10, 25, 50, 100];
    private $lengthControlText = "Record";
    private $exportable = false;
    private $exportColumns = [];
    private $rowHover = false;
    private $rowSelect = false;
    private $rowSelectButtons = [];

    private $cookies = false;
    private $cookieExpiry = 0;

    private $caching = false;
    private $cacheFrequency = 0;

    private $filters = [];
    private $contextMenu = [];
    private $emptyText = "No records were found that meet this criteria";
    private $loadingText = "Loading...";

    private $database = "scdb";
    private $identifier = "default";
    private $scrollX = false;
    private $scrollY = false;

    private $folderModifier = "";

    private $customFunctions = [];

    public function __construct($identifier, $folder = "") 
    {
        $this->mappingFunction = function () {};
        $this->processFile = $identifier . "-simpleTable";
        $this->identifier = $identifier;
        $this->folderModifier = $folder;
    }

    public function setHeaders ($headers = [], $widths = [])
    {
        $this->headers = $headers;
        $this->columnWidths = $widths;
    }

    public function setQuery ($query)
    {
        $this->mainQuery = $query;
    }

    public function setLength ($length = 25)
    {
        $this->pageLength = $length;
    }

    public function setProcessFile ($fileName = "")
    {
        $this->processFile = $fileName;
    }

    public function setPartialSort ($status = true)
    {
        $this->partialSort = $status;
    }
    
    public function setFullSort ($status = true)
    {
        $this->fullSort = $status;
    }
    
    public function setSearchable ($status = true)
    {
        $this->searchable = $status;
    }
    
    public function setPageControl ($status = true)
    {
        $this->pageControl = $status;
    }
    
    public function setLengthControl ($status = true)
    {
        $this->lengthControl = $status;
    }

    public function setLengthOptions ($options = [10, 25, 50, 100])
    {
        $this->lengthOptions = $options;
    }

    public function setLengthControlText ($text = "")
    {
        $this->lengthControlText = $text;
    }

    public function setEmptyText ($text = "")
    {
        $this->emptyText = $text;
    }

    public function setLoadingText ($text = "")
    {
        $this->loadingText = $text;
    }

    public function setDatabase ($database = "mainDB")
    {
        $this->database = $database;
    }

    public function setContextMenu ($menu)
    {
        $this->contextMenu = $menu;
    }

    public function setExportable ($columns = [])
    {
        $this->exportable = true;
        $this->exportColumns = $columns;
    }

    public function setCookies ($expiry = 0)
    {
        $this->cookies = true;
        $this->cookieExpiry = $expiry != 0 ? time() + ($expiry * 86400) : 0; //convert days to expiry unix
    }

    public function setCaching ($frequency = 300)
    {
        $this->caching = true;
        $this->cacheFrequency = $frequency;
    }

    public function setScroll ($statusX = false, $statusY = false)
    {
        $this->scrollX = $statusX;
        $this->scrollY = $statusY;
    }

    public function setRowHover ($status = true)
    {
        $this->rowHover = $status;
    }

    public function setRowSelect ($status = true)
    {
        $this->rowSelect = $status;
    }

    public function setRowSelectButtons ($array = [])
    {
        $this->rowSelectButtons = $array;
    }

    public function setSort ($column = 0, $order = "ASC")
    {
        $columnCount = 0;
        if (is_array($this->headers[0]))
        {
            foreach ($this->headers as $headerRow)
            {
                if ($columnCount > count($headerRow))
                {
                    $columnCount = count($headerRow);
                }
            }
        }
        else
        {
            $columnCount = count($this->headers);
        }

        if ($column < $columnCount)
        {
            $this->sortColumn = $column;
        }
        else
        {
            $this->sortColumn = 0;
        }

        if ($order == "ASC" || $order == "DESC")
        {
            $this->sortOrder = $order;
        }
        else 
        {
            $this->sortOrder = "ASC";
        }
    }

    public function setMappings (callable $mappingFunction = null)
    {
        $this->mappingFunction = $mappingFunction ?? function () {};
    }

    public function addFunction ($functionName, callable $customFunction = null)
    {
        if ($customFunction != null) $this->customFunctions[$functionName] = $customFunction;
    }

    public function addFilter ($filterName, $options, $query, $acceptZero = 0)
    {
        $values = is_array($options[0]) ? $options[1] : $options[0];

        $newFilter = (object)
        [
            "name" => $filterName,
            "options" => $options[0],
            "values" => $values,
            "query" => $query,
            "acceptZero" => $acceptZero
        ];

        array_push($this->filters, $newFilter);
    }

    public function buildTable()
    {
        // $this->buildFilters();
        $this->buildFilterModal();
        $this->buildToolbar();
        $this->buildHeader();
        $this->buildBody();
        $this->buildFooter();
        $this->buildController();
        $this->generateAjax();
        $this->generateProcessor();

        if ($this->contextMenu != [])
        {
            $this->buildContextMenu();
        }
    }

    private function getHeaderCount ()
    {
        $headerCount = is_array($this->headers[0]) ? count(end($this->headers)) : count($this->headers);
        $headerCount += $this->rowSelect ? 1 : 0;
        
        return $headerCount;
    }

    private function buildHeader()
    {
        if ($this->scrollX)
        {
            echo "<div class='simpleTableHorizontalScroll mx-2 mt-2'>";
        }
        else
        {
            echo "<div class='simpleTableHorizontalHide mx-2 my-2'>";
        }

        echo "
                <table id='" . $this->identifier . "simpleTable' class='table display table-bordered table-striped simpleTable'>
                    <thead>";
                    
        $direction = $this->sortOrder == "ASC" ? "down" : "up";

        if (is_array($this->headers[0]))
        {
            foreach ($this->headers as $headerRow)
            {
                echo "<tr>";
                foreach ($headerRow as $headerCol)
                {
                    echo "<th>" . $headerCol . "</th>";
                }
                if ($this->rowSelect)
                {
                    echo "<th>Select<input class=\"simpleTableRowSelectAll\" id=\"" . $this->identifier . "simpleTableRowSelectAll\"></th>";
                }
                echo "</tr>";
            }
        }
        else
        {
            echo "<tr>";
            foreach ($this->headers as $key => $header)
            {
                $columnWidth = count($this->columnWidths) == count($this->headers) ? $this->getWidthString($this->columnWidths[$key]) : "";

                $sortableClass = $this->partialSort == true ? "sortableHeader" : "";
                $headerIcon = "";
                if ($key == $this->sortColumn && $this->partialSort)
                {
                    $headerIcon = "<i class='fas fa-lg fa-caret-" . $direction . "'></i>";
                }
                echo "<th class='" . $sortableClass . "' " . $columnWidth . "><div class='d-flex justify-content-between align-items-center pr-2'>" . $header . $headerIcon . "</div></th>";
            }
            if ($this->rowSelect)
            {
                echo "<th class=\"simpleTableRowSelectCell\"><input type=\"checkbox\" class=\"simpleTableRowSelectAll\" id=\"" . $this->identifier . "simpleTableRowSelectAll\"></th>";
            }
            echo "</tr>";
        }

        echo "
                    </thead>";
    }

    //builds initial table with initial data (Deprecated. keeping for possible future use)
    private function buildBody()
    {
        $loadingMessage = '<tr><td colspan="' . $this->getHeaderCount() . '" class="text-center">' . $this->loadingText . '</td></tr>';

        echo "<tbody>" . $loadingMessage . "</tbody>";
    }

    // called from buildBody() (Deprecated. keeping for possible future use)
    private function buildRow()
    {
        echo "<tr></tr>";
    }

    private function buildFooter()
    {
        echo "</table></div>";
    }

    private function buildContextMenu()
    {
        echo "
            <script>
                $(document).on('contextmenu', '#" . $this->identifier . "simpleTable tbody tr', function (e)
                {
                    e.preventDefault();
                    e.stopPropagation();

                    let title = $(this).children().eq(" . $this->contextMenu->titleColumn . ").text();
                    let type = `" . $this->contextMenu->type . "`;

                    $('#contextMenu').children().slice(4).remove();
                    $('#contextMenu').append(`
                        <div class='menuItem menuCategory menuNewSection'>With \${title}</div>
                        <div class='menuItem' id='contextBookmark\${type}'>Bookmark \${type}</div>
                        <div class='menuItem' id='contextDuplicate\${type}'>Duplicate \${type}</div>
                        <div class='menuItem' id='contextCreateAction\${type}'>Create Action...</div>
                    `);
                    $('#contextMenu').css('top', e.pageY + 'px');
                    $('#contextMenu').css('left', e.pageX + 'px');
                    $('#contextMenu').css('display', 'd-flex');
                    return false;
                });
            </script>
        ";
    }

    private function buildFilters()
    {
        if (count($this->filters) >= 1)
        {
            echo "
                <div class='d-flex gap-2 align-items-center col-12 mx-2 mb-2 pl-0' id='" . $this->identifier . "simpleTableFilterControls'>
                    <div class='h-100'><button type='button' class='btn btn-success simpleTableShowFilters'>Filters</button></div>
                </div>
            ";
        }
    }

    public function buildFilterModal()
    {
        if (count($this->filters) >= 1)
        {
            echo "
                <div id='" . $this->identifier . "simpleTableFilterModal' class='simpleTableFilterModal hidden'>
                    <div class='d-flex flex-column simpleTableFilterList hidden'>
            ";

            foreach ($this->filters as $key => $filter) 
            {
                if ($key >= 1)
                {
                    echo "<hr class='my-0'>";
                }

                echo "
                    <div class='p-2 pr-3 d-flex justify-content-between align-items-center simpleTableFilterTitle'>
                        <strong>" . $filter->name . "</strong>
                        <i class='fas fa-lg fa-caret-right'></i>
                    </div>
                ";
            }

            echo "
                    </div>
                    <div class='d-flex flex-column simpleTableFilterOptions hidden'>
            ";
            
            foreach ($this->filters as $key => $filter) 
            {
                if ($key >= 1)
                {
                    echo "<hr class='my-0'>";
                }

                echo "
                    <div class='simpleTableFilterQuery hidden' name='option_" . $filter->name . "' hidden>" . $filter->query . "</div>
                    <div class='simpleTableFilterZero hidden' name='option_" . $filter->name . "' hidden>" . $filter->acceptZero . "</div>
                    <div class='p-2 pr-3 d-flex align-items-center simpleTableFilterOverrule' name='option_" . $filter->name . "'>
                        <strong>" . $filter->name . " Filters</strong>
                    </div>
                ";

                foreach ($filter->options as $optionKey => $option) 
                {
                    echo "
                        <hr class='my-0'>
                        <div class='pl-2 py-1 row align-items-center simpleTableFilterOption' name='option_" . $filter->name . "'>
                            <div class='col-2 d-flex align-items-center'><input type='checkbox' class='optionCheckbox' value='" . $filter->values[$optionKey] . "'></div>
                            <div class='col-9'><strong>" . $option . "</strong></div>
                        </div>
                    ";
                }
            }

            echo "
                    </div>
                </div>
            ";
        }
    }

    private function buildToolbar()
    {
        if (count($this->filters) >= 1 || count($this->rowSelectButtons) >= 1)
        {
            echo "
                <div class='d-flex justify-content-between align-items-center col-12 mx-2 mb-2 pl-0'>
                    <div class='d-flex align-items-center col-6 gap-1' id='" . $this->identifier . "simpleTableFilterControls'>
            ";

            if (count($this->filters) >= 1)
            {
                echo "
                    <div class='h-100'><button type='button' class='btn btn-success simpleTableShowFilters'>Filters</button></div>
                ";
            }

            echo "
                    </div>
            ";

            if (count($this->rowSelectButtons) >= 1)
            {
                echo "
                    <div class='d-flex gap-2 justify-content-end align-items-center col-6' id='" . $this->identifier . "simpleTableSelectButtons'>
                        <strong class'mr-2'>With Selected:</strong>
                ";

                foreach ($this->rowSelectButtons as $key => $button)
                {
                    echo "<div class='h-100 ml-3'><button type='button' class='btn btn-" . $button->style . "' id='" . $this->identifier . "simpleTableSelectButton_" . $key . "'>" . $button->title . "</button></div>";
                }

                echo "
                    </div>
                ";
            }
            
            echo "
                </div>
            ";
        }

        if ($this->searchable || $this->fullSort || $this->pageControl || $this->lengthControl || $this->exportable)
        {
            echo "
                <div class='d-flex justify-content-between mx-2 " . $this->identifier . "simpleTableToolbar'>
                    <div class='d-flex align-items-center col-8 pl-0'>
            ";

            if ($this->searchable)
            {
                echo "
                <div class='h-100 mr-2'>
                    <input type='text' class='form-control simpleTableSearch' placeholder='Search...'>
                    <input type='hidden' class='simpleTableLastSearch hidden' value=''>
                </div>";
            }

            if ($this->fullSort)
            {
                $defaultOrder = isset($_COOKIE[$this->identifier . "SortOrder" . "Cookie"]) ? $_COOKIE[$this->identifier . "SortOrder" . "Cookie"] : $this->sortOrder;
                $defaultColumn = isset($_COOKIE[$this->identifier . "SortColumn" . "Cookie"]) ? $_COOKIE[$this->identifier . "SortColumn" . "Cookie"] : $this->sortColumn;
                if ($defaultOrder == "DESC")
                {
                    $ascending = "";
                    $descending = "selected";
                }
                else
                {
                    $ascending = "selected";
                    $descending = "";
                }

                echo "
                    <div class='h-100 mr-2'>
                        <select class='form-control simpleTableSortColumn w-auto h-100 pr-3'>
                            <optgroup label='Sort By'>
                ";
                
                if (is_array($this->headers[0]))
                {
                    foreach (end($this->headers) as $key => $headerCol)
                    {
                        $selected = $defaultColumn == $key ? "Selected" : "";
                        echo "<option value='" . $key . "' " . $selected . ">" . $headerCol . "</option>";
                    }
                }
                else
                {
                    foreach ($this->headers as $key => $headerCol)
                    {
                        $selected = $defaultColumn == $key ? "Selected" : "";
                        echo "<option value='" . $key . "' " . $selected . ">" . $headerCol . "</option>";
                    }
                }

                echo "
                            </optgroup>
                        </select>
                        <input type='hidden' class='simpleTableLastSortColumn hidden' value=''>
                    </div>
                    <div class='h-100 mr-2'>
                        <select class='form-control simpleTableSortOrder w-auto h-100 pr-3'>
                            <optgroup label='Sort Order'>
                                <option value='ASC' " . $ascending . ">Ascending</option>
                                <option value='DESC' " . $descending . ">Descending</option>
                            </optgroup>
                        </select>
                        <input type='hidden' class='simpleTableLastSortOrder hidden' value=''>
                    </div>
                ";
            }

            if ($this->searchable || $this->fullSort)
            {
                echo "<div class='h-100 mr-2'><button type='button' class='btn btn-success simpleTableUpdate'>Update</button></div>";
            }

            if ($this->exportable)
            {
                echo "<div class='h-100'><button type='button' class='btn btn-success simpleTableExport'>Export</button></div>";
            }

            echo "
                    </div>
                    <div class='d-flex justify-content-end align-items-center col-3 pr-0'>
            ";

            if ($this->lengthControl)
            {
                $defaultLength = isset($_COOKIE[$this->identifier . "PageLength" . "Cookie"]) ? $_COOKIE[$this->identifier . "PageLength" . "Cookie"] : $this->pageLength;
                $selected = [];
                $selected[$defaultLength] = "selected";
                $margin = $this->pageControl ? "mr-2" : "";
                $maxLength = max($this->lengthOptions);

                echo "<select class='form-control simpleTablePageLength h-100 " . $margin . "'>";

                for ($key = 0; $key <= $maxLength; $key++) 
                { 
                    if (in_array($key, $this->lengthOptions) || $key == $defaultLength)
                    {
                        $plural = $key != 1 ? "s" : "";
                        $amount = $key != 0 ? $key : "All";
                        echo "<option value='" . $key . "' " . $selected[$key] . ">" . $amount . " " . $this->lengthControlText . $plural . "</option>";
                    }
                }
                echo "</select>";
            }

            if ($this->pageControl)
            {
                echo "
                    <div class='d-flex simpleTablePageControls h-100'>
                        <div class='simpleTablePrevPage noMore d-flex align-items-center justify-content-center'><i class='fas fa-lg fa-caret-left'></i></div>
                        <div class='simpleTableThisPage d-flex align-items-center justify-content-center'>1</div>
                        <div class='simpleTableNextPage noMore d-flex align-items-center justify-content-center'><i class='fas fa-lg fa-caret-right'></i></div>
                    </div>
                ";
            }

            echo "
                    </div>
                </div>
            ";
        }
    }

    private function buildController()
    {
        $identifier = $this->identifier;
        echo "
            <script>
        ";
        
        if (count($this->filters) >= 1)
        {
            echo "
                function stringifyFilters (array) 
                {
                    let filterString = '';
                    let filterTypes = Object.keys(array);
                    let filterData = Object.values(array);
                    for (let i = 0; i < filterTypes.length; i++) 
                    {
                        let filterType = filterTypes[i];
                        let filterContent = filterData[i];
                        console.log('Processing sub-array:', filterType);

                        if (i > 0) 
                        {
                            filterString += '££';
                        }

                        filterString += filterType + '$$';

                        for (let j = 0; j < filterContent.length; j++) 
                        {
                            const element = filterContent[j];
                            console.log('Processing element:', element);

                            if (j > 0) 
                            {
                                filterString += '$$';
                            }

                            filterString += element;
                        }
                    }

                    return filterString;
                }

                function " . $identifier . "getFilters ()
                {
                    let filters = [];
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOption').each(function ()
                    {
                        if ($(this).find('.optionCheckbox:checked').length >= 1)
                        {
                            let filterName = $(this).attr('name').split('_')[1];
                            let optionValue = $(this).find('.optionCheckbox:checked').val();

                            if (!filters[filterName])
                            {
                                let query = $(this).parent().find('.simpleTableFilterQuery[name=option_' + filterName + ']').text();
                                let acceptZero = $(this).parent().find('.simpleTableFilterZero[name=option_' + filterName + ']').text();
                                filters[filterName] = [query, acceptZero];
                            }

                            filters[filterName].push(optionValue);
                        }
                    });

                    filters = stringifyFilters(filters);
                    return filters;
                }

                $(document).on('click', function (event)
                {
                    let filterModal = $('#{$identifier}simpleTableFilterModal');
                    let excludeElements = 
                    [
                        '#{$identifier}simpleTableFilterControls .simpleTableShowFilters', 
                        '#{$identifier}simpleTableFilterControls .simpleTableFilterTag'
                    ];

                    if (\$(filterModal).is(':visible')) 
                    {
                        let clickedOnExcluded = \$(filterModal).is(event.target);

                        excludeElements.forEach(selector => 
                        {
                            if (\$(selector).is(event.target) || \$(selector).has(event.target).length > 0) 
                            {
                                clickedOnExcluded = true;
                            }
                        });

                        if (!clickedOnExcluded && !\$(filterModal).has(event.target).length) 
                        {
                            \$(filterModal).addClass('hidden');
                            $('#{$identifier}simpleTableFilterModal .simpleTableFilterList').removeClass('hidden');
                            $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions').addClass('hidden');
                        }
                    }
                });

                $(document).on('click', '#{$identifier}simpleTableFilterControls .simpleTableShowFilters', function ()
                {
                    $('#{$identifier}simpleTableFilterModal').css(
                    {
                        top: 0,
                        left: $(this).offset().left + $(this).outerWidth() - 10
                    });
                    $('#{$identifier}simpleTableFilterModal').toggleClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterList').removeClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions').addClass('hidden');
                });

                $(document).on('click', '#{$identifier}simpleTableFilterModal .simpleTableFilterTitle', function ()
                {
                    let filterName = 'option_' + $(this).find('strong').text();
                    $(this).parent().addClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOption').addClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOption').next().addClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOverrule').addClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOverrule').next().addClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOption[name=' + filterName + ']').removeClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOption[name=' + filterName + ']').next().removeClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOverrule[name=' + filterName + ']').removeClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOverrule[name=' + filterName + ']').next().removeClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions').removeClass('hidden');
                });

                $(document).on('click', '#{$identifier}simpleTableFilterModal .simpleTableFilterOption input', function (e)
                {
                    e.stopPropagation();
                });

                $(document).on('click', '#{$identifier}simpleTableFilterModal .simpleTableFilterOption', function ()
                {
                    let toggle = !$(this).find('.optionCheckbox').prop('checked');
                    let optionName = $(this).find('strong').text();
                    let filter = $(this).attr('name').split('_')[1];
                    $(this).find('.optionCheckbox').prop('checked', toggle);

                    if (toggle)
                    {
                        let existingFilter = $('#{$identifier}simpleTableFilterControls .simpleTableFilterTag[name=' + filter + ']');
                        if (existingFilter.length >= 1)
                        {
                            let content = $(existingFilter).find('.simpleTableTagTitleOption').text();
                            if (content.split(' ')[1] == 'Items')
                            {
                                let amount = parseInt(content.split(' ')[0]);
                                amount += 1;
                                $(existingFilter).find('.simpleTableTagTitleOption').text(amount + ' Items');
                            }
                            else
                            {
                                $(existingFilter).find('.simpleTableTagTitleOption').text('2 Items');
                            }
                        }
                        else
                        {
                            $('#{$identifier}simpleTableFilterControls').append(\"<div class='d-flex simpleTableFilterTag' name='\" + filter + \"'><div class='simpleTableFilterTagTitle p-2'><strong class='pr-1'>\" + filter + \":</strong><span class='simpleTableTagTitleOption'> \" + optionName + \"</span></div><div class='simpleTableTagRemove p-2'><i class='fas fa-times'></i></div></div>\");
                        }
                    }
                    else
                    {
                        let existingFilter = $('#{$identifier}simpleTableFilterControls .simpleTableFilterTag[name=' + filter + ']');
                        if (existingFilter.length >= 1)
                        {
                            let content = $(existingFilter).find('.simpleTableTagTitleOption').text();
                            if (content.split(' ')[1] == 'Items')
                            {
                                let amount = parseInt(content.split(' ')[0]);
                                if (amount >= 3)
                                {
                                    amount -= 1;
                                    $(existingFilter).find('.simpleTableTagTitleOption').text(amount + ' Items');
                                }
                                else
                                {
                                    let remainingOption = $('#{$identifier}simpleTableFilterModal .simpleTableFilterOption[name=option_' + filter + '] .optionCheckbox:checked');
                                    let optionName = $(remainingOption).parent().next().find('strong').text();
                                    $(existingFilter).find('.simpleTableTagTitleOption').text(optionName);
                                }
                            }
                            else
                            {
                                existingFilter.remove();
                            }
                        }
                    }
                });

                $(document).on('click', '#{$identifier}simpleTableFilterControls .simpleTableTagRemove', function (e)
                {
                    e.stopPropagation();
                    let filterName = $(this).parent().attr('name');
                    $(this).parent().remove();
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOption[name=option_' + filterName + '] .optionCheckbox:checked').prop('checked', false);

                    let sortColumn = +$('.{$identifier}simpleTableToolbar').find('.simpleTableSortColumn').val();
                    let sortOrder = $('.{$identifier}simpleTableToolbar').find('.simpleTableSortOrder').val();
                    let searchValue = $('.{$identifier}simpleTableToolbar').find('.simpleTableSearch').val();
                    let pageLength = +$('.{$identifier}simpleTableToolbar').find('.simpleTablePageLength').val();

                    updateTable" . $this->identifier . "(0, pageLength, sortColumn, sortOrder, searchValue);
                });

                $(document).on('click', '#{$identifier}simpleTableFilterControls .simpleTableFilterTag', function ()
                {
                    $('#{$identifier}simpleTableFilterModal').css(
                    {
                        top: 0,
                        left: $(this).offset().left + $(this).outerWidth() - 10
                    });
                    let filterName = $(this).attr('name');
                    
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOption').addClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOption').next().addClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOverrule').addClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOverrule').next().addClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOption[name=option_' + filterName + ']').removeClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOption[name=option_' + filterName + ']').next().removeClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOverrule[name=option_' + filterName + ']').removeClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions .simpleTableFilterOverrule[name=option_' + filterName + ']').next().removeClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterOptions').removeClass('hidden');
                    $('#{$identifier}simpleTableFilterModal .simpleTableFilterList').addClass('hidden');
                    $('#{$identifier}simpleTableFilterModal').removeClass('hidden');
                });
            ";
        }

        if ($this->searchable)
        {
            echo "
                $('.{$identifier}simpleTableToolbar .simpleTableSearch').keypress((e) => 
                { 
                    console.log('key');
                    if (e.which === 13) 
                    { 
                        console.log('enter');
                        let sortColumn = +$('.{$identifier}simpleTableToolbar').find('.simpleTableSortColumn').val();
                        let sortOrder = $('.{$identifier}simpleTableToolbar').find('.simpleTableSortOrder').val();
                        let searchValue = $('.{$identifier}simpleTableToolbar').find('.simpleTableSearch').val();
                        let pageLength = +$('.{$identifier}simpleTableToolbar').find('.simpleTablePageLength').val();

                        if (!sortColumn || !sortOrder)
                        {
                            sortColumn = " . $this->sortColumn . ";
                            sortOrder = '" . $this->sortOrder . "';
                        }

                        if (!pageLength && pageLength !== 0)
                        {
                            pageLength = " . $this->pageLength . ";
                        }

                        updateTable" . $this->identifier . "(0, pageLength, sortColumn, sortOrder, searchValue);
                    } 
                }) 
            ";
        }

        if ($this->partialSort)
        {
            echo "
                    $(document).on('click', '#" . $this->identifier . "simpleTable .sortableHeader', function ()
                    {
                        let index = $(this).index();
                        let iconElement = $(this).find('i');

                        if (iconElement.length === 0) 
                        {
                            $(this).siblings().find('i').remove();
                            $(this).find('div').append('<i class=\"fa fa-caret-down\"></i>');
                            partialSortByColumn" . $this->identifier . "($(this).parent().parent().parent(), index, 'ASC');
                        } 
                        else if (iconElement.hasClass('fa-caret-down')) 
                        {
                            $(this).find('i').removeClass('fa-caret-down').addClass('fa-caret-up');
                            partialSortByColumn" . $this->identifier . "($(this).parent().parent().parent(), index, 'DESC');
                        } 
                        else if (iconElement.hasClass('fa-caret-up')) 
                        {
                            $(this).find('i').removeClass('fa-caret-up').addClass('fa-caret-down');
                            partialSortByColumn" . $this->identifier . "($(this).parent().parent().parent(), index, 'ASC');
                        }
                    });

                    function partialSortByColumn" . $this->identifier . "(table, columnIndex, order)
                    {
                        var tbody = $(table).find('tbody');
                        var rows = tbody.find('tr').get();

                        rows.sort(function(a, b) 
                        {
                            var cellA = $(a).children('td').eq(columnIndex).text().toUpperCase();
                            var cellB = $(b).children('td').eq(columnIndex).text().toUpperCase();

                            if ($.isNumeric(cellA) && $.isNumeric(cellB)) 
                            {
                                cellA = parseFloat(cellA);
                                cellB = parseFloat(cellB);
                            }

                            if (order === 'ASC') 
                            {
                                return (cellA > cellB) ? 1 : (cellA < cellB) ? -1 : 0;
                            }
                            else if (order === 'DESC') 
                            {
                                return (cellA < cellB) ? 1 : (cellA > cellB) ? -1 : 0;
                            }
                        });

                        $.each(rows, function(index, row) 
                        {
                            tbody.append(row);
                        });
                    }
            ";
        }

        if ($this->pageControl)
        {
            echo "
                $(document).on('click', '." . $this->identifier . "simpleTableToolbar .simpleTableNextPage', function ()
                {
                    let currentPage = +$(this).parent().find('.simpleTableThisPage').text();
                    let lastPage = +$(this).parent().find('.simpleTableLastPage').text();
                    let sortColumn = +$(this).parent().parent().prev().find('.simpleTableLastSortColumn').val();
                    let sortOrder = $(this).parent().parent().prev().find('.simpleTableLastSortOrder').val();
                    let searchValue = $(this).parent().parent().prev().find('.simpleTableLastSearch').val();
                    let pageLength = +$(this).parent().parent().find('.simpleTablePageLength').val();
                    console.log('page order: ' + sortOrder);

                    if (!sortColumn || !sortOrder)
                    {
                        sortColumn = " . $this->sortColumn . ";
                        sortOrder = '" . $this->sortOrder . "';
                    }

                    if (!pageLength && pageLength !== 0)
                    {
                        pageLength = " . $this->pageLength . ";
                    }

                    if (currentPage + 1 == lastPage) 
                    {
                        $(this).addClass('noMore');
                        $(this).parent().find('.simpleTablePrevPage').removeClass('noMore');
                        $(this).parent().find('.simpleTableLastPage').addClass('noMore');
                        $(this).parent().find('.simpleTableThisPage').text(lastPage);
                        updateTable" . $this->identifier . "(currentPage, pageLength, sortColumn, sortOrder, searchValue);
                    } 
                    else if (currentPage < lastPage) 
                    {
                        $(this).parent().find('.simpleTablePrevPage').removeClass('noMore');
                        $(this).parent().find('.simpleTableThisPage').text(currentPage + 1);
                        updateTable" . $this->identifier . "(currentPage, pageLength, sortColumn, sortOrder, searchValue);
                    }
                });

                $(document).on('click', '." . $this->identifier . "simpleTableToolbar .simpleTablePrevPage', function ()
                {
                    let currentPage = +$(this).parent().find('.simpleTableThisPage').text();
                    let sortColumn = +$(this).parent().parent().prev().find('.simpleTableLastSortColumn').val();
                    let sortOrder = $(this).parent().parent().prev().find('.simpleTableLastSortOrder').val();
                    let searchValue = $(this).parent().parent().prev().find('.simpleTableLastSearch').val();
                    let pageLength = +$(this).parent().parent().find('.simpleTablePageLength').val();

                    if (!sortColumn || !sortOrder)
                    {
                        sortColumn = " . $this->sortColumn . ";
                        sortOrder = '" . $this->sortOrder . "';
                    }

                    if (!pageLength && pageLength !== 0)
                    {
                        pageLength = " . $this->pageLength . ";
                    }

                    if (currentPage == 2) 
                    {
                        $(this).addClass('noMore');
                        $(this).parent().find('.simpleTableNextPage').removeClass('noMore');
                        $(this).parent().find('.simpleTableLastPage').removeClass('noMore');
                        $(this).parent().find('.simpleTableThisPage').text(1);
                        updateTable" . $this->identifier . "(currentPage - 2, pageLength, sortColumn, sortOrder, searchValue);
                    } 
                    else if (currentPage > 1) 
                    {
                        $(this).parent().find('.simpleTableNextPage').removeClass('noMore');
                        $(this).parent().find('.simpleTableLastPage').removeClass('noMore');
                        $(this).parent().find('.simpleTableThisPage').text(currentPage - 1);
                        updateTable" . $this->identifier . "(currentPage - 2, pageLength, sortColumn, sortOrder, searchValue);
                    }
                });

                $(document).on('click', '." . $this->identifier . "simpleTableToolbar .simpleTableLastPage', function ()
                {
                    let currentPage = +$(this).parent().find('.simpleTableThisPage').text();
                    let lastPage = +$(this).text();
                    let sortColumn = +$(this).parent().parent().prev().find('.simpleTableLastSortColumn').val();
                    let sortOrder = $(this).parent().parent().prev().find('.simpleTableLastSortOrder').val();
                    let searchValue = $(this).parent().parent().prev().find('.simpleTableLastSearch').val();
                    let pageLength = +$(this).parent().parent().find('.simpleTablePageLength').val();

                    if (!sortColumn || !sortOrder)
                    {
                        sortColumn = " . $this->sortColumn . ";
                        sortOrder = '" . $this->sortOrder . "';
                    }

                    if (!pageLength && pageLength !== 0)
                    {
                        pageLength = " . $this->pageLength . ";
                    }

                    if (currentPage != lastPage)
                    {
                        $(this).parent().find('.simpleTableNextPage').addClass('noMore');
                        $(this).addClass('noMore');
                        $(this).parent().find('.simpleTablePrevPage').removeClass('noMore');
                        $(this).parent().find('.simpleTableThisPage').text(lastPage);
                        updateTable" . $this->identifier . "(lastPage - 1, pageLength, sortColumn, sortOrder, searchValue);
                    }
                });

                $(document).on('change', '." . $this->identifier . "simpleTableToolbar .simpleTablePageLength', function ()
                {
                    let pageLength = +$(this).val();
                    let sortColumn = +$(this).parent().prev().find('.simpleTableSortColumn').val();
                    let sortOrder = $(this).parent().prev().find('.simpleTableSortOrder').val();
                    let searchValue = $(this).parent().prev().find('.simpleTableSearch').val();

                    if (!sortColumn || !sortOrder)
                    {
                        sortColumn = " . $this->sortColumn . ";
                        sortOrder = '" . $this->sortOrder . "';
                    }

                    if (!pageLength && pageLength !== 0)
                    {
                        pageLength = " . $this->pageLength . ";
                    }

                    $(this).parent().find('.simpleTableThisPage').text(1);
                    updateTable" . $this->identifier . "(0, pageLength, sortColumn, sortOrder, searchValue);
                });
            ";
        }

        if ($this->searchable || $this->fullSort)
        {
            echo "
                $(document).on('click', '." . $this->identifier . "simpleTableToolbar .simpleTableUpdate', function ()
                {
                    let sortColumn = +$(this).parent().parent().find('.simpleTableSortColumn').val();
                    let sortOrder = $(this).parent().parent().find('.simpleTableSortOrder').val();
                    let searchValue = $(this).parent().parent().find('.simpleTableSearch').val();
                    let pageLength = +$(this).parent().parent().parent().find('.simpleTablePageLength').val();

                    if (!sortColumn || !sortOrder)
                    {
                        sortColumn = " . $this->sortColumn . ";
                        sortOrder = '" . $this->sortOrder . "';
                    }

                    if (!pageLength && pageLength !== 0)
                    {
                        pageLength = " . $this->pageLength . ";
                    }

                    updateTable" . $this->identifier . "(0, pageLength, sortColumn, sortOrder, searchValue);
                });
            ";
        }

        if ($this->exportable)
        {
            $jsCols = "[";
            foreach ($this->exportColumns as $key => $column)
            {
                error_log($column);
                if ($key > 0)
                {
                    $jsCols .= ", ";
                }
                $jsCols .= $column;
            }
            $jsCols .= "]";
            echo "
                $(document).on('click', '." . $this->identifier . "simpleTableToolbar .simpleTableExport', function () 
                {
                    let selectColumns = " . $jsCols . ";
                    let columnCount = $('#" . $this->identifier . "simpleTable tr:last').children().length;
                    var tableData = [];
                    $('#" . $this->identifier . "simpleTable tr').each(function () 
                    {
                        var row = [];
                        $(this).find('th, td').each(function (index) 
                        {
                            let column = index % columnCount;
                            console.log(index);
                            console.log(column);
                            console.log(jQuery.inArray(index, selectColumns) || selectColumns == []);
                            if (jQuery.inArray(index, selectColumns) || selectColumns == [])
                            {
                                row.push($(this).text());
                            }
                        });
                        tableData.push(row);
                    });

                    $.ajax(
                    {
                        url: '/simple_table_processes/simple-table-export.php',
                        type: 'POST',
                        data: 
                        { 
                            tableData: JSON.stringify(tableData) 
                        },
                        success: function (response) 
                        {
                            var a = document.createElement('a');
                            a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(response);
                            a.download = '" . $this->identifier . ".csv';
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                        }
                    });
                });
            ";
        }

        if ($this->rowSelect)
        {
            echo "
                $(document).on('click', '#" . $this->identifier . "simpleTableRowSelectAll', function (e) 
                {
                    e.stopPropagation();
                    let checked = $(this).is(\":checked\");
                    $('#" . $this->identifier . "simpleTable .simpleTableRowSelect').each(function() 
                    {
                        $(this).prop('checked', checked);
                    });
                });
            ";
        }

        if (count($this->rowSelectButtons) >= 1)
        {
            foreach ($this->rowSelectButtons as $key => $button)
            {
                $code = file_get_contents($this->folderModifier . $button->filePath);
                $code = str_replace("'", "\\'", $code);
                echo "
                    $(document).on('click', '#" . $this->identifier . "simpleTableSelectButton_" . $key . "', function (e) 
                    {
                        $('#" . $this->identifier . "simpleTable .simpleTableRowSelect:checked').each(function() 
                        {
                ";
                            echo $code;
                echo "
                        });
                    });
                ";
            }
        }

        echo "
            </script>
        ";
    }

    private function generateAjax()
    {
        $defaultLength = isset($_COOKIE[$this->identifier . "PageLength" . "Cookie"]) ? $_COOKIE[$this->identifier . "PageLength" . "Cookie"] : $this->pageLength;
        $defaultOrder = isset($_COOKIE[$this->identifier . "SortOrder" . "Cookie"]) ? $_COOKIE[$this->identifier . "SortOrder" . "Cookie"] : $this->sortOrder;
        $defaultColumn = isset($_COOKIE[$this->identifier . "SortColumn" . "Cookie"]) ? $_COOKIE[$this->identifier . "SortColumn" . "Cookie"] : $this->sortColumn;

        $noRecordsMessage = '<tr><td colspan="' . $this->getHeaderCount() . '" class="text-center">' . $this->emptyText . '</td></tr>';
        $classes = $this->rowHover ? "simpleTableRowHover" : "";

        $filterVar = count($this->filters) >= 1 ? "let filters = " . $this->identifier . "getFilters();" : "let filters = '';";

        echo "
            <script>
                function updateTable" . $this->identifier . "(pageNum, pageLength, sortColumn, sortOrder, searchValue = null) 
                {
                    let tableBody = $('#" . $this->identifier . "simpleTable tbody');
                    tableBody.empty();
                    tableBody.append(\"<tr><td colspan='" . $this->getHeaderCount() . "' class='text-center'>" . $this->loadingText . "</td></tr>\");
                    " . $filterVar . "
                    $.ajax(
                    {
                        url: '/simple_table_processes/" . $this->processFile . ".php',
                        type:'post',
                        dataType: 'json',
                        data:
                        {
                            requestType: 'updateTable',
                            pageNum: pageNum,
                            pageLength: pageLength,
                            sortColumn: sortColumn,
                            sortOrder: sortOrder,
                            searchValue: searchValue,
                            filters: filters
                        },
                        success: function(response)
                        {
                            tableBody.empty();

                            if (response.records.length > 0)
                            {
                                let rows = response.records.map(record => 
                                {
                                    let newRow = $('<tr class=\"" . $classes . "\"></tr>');
                                    record.forEach(field => 
                                    {
                                        if ($.trim(field).startsWith('<td')) 
                                        {
                                            newRow.append($(field));
                                        } 
                                        else 
                                        {
                                            newRow.append($('<td></td>').html(field));
                                        }
                                    });
                                    return newRow[0];
                                });

                                tableBody.append(rows);
                            }
                            else
                            {
                                tableBody.append('" . $noRecordsMessage . "');
                            }

                            let pageController = $('#" . $this->identifier . "simpleTable').parent().prev();
                            $(pageController).find('.simpleTableThisPage').text(+pageNum + 1);
                            $(pageController).find('.simpleTableLastPage').remove();
                            $(pageController).find('.simpleTableOfText').remove();

                            if (response.totalPages > 1)
                            {
                                $(pageController).find('.simpleTableNextPage').before(\"<div class='simpleTableOfText d-flex align-items-center justify-content-center'>of</div>\");
                                $(pageController).find('.simpleTableNextPage').before(\"<div class='simpleTableLastPage d-flex align-items-center justify-content-center'>\" + response.totalPages + \"</div>\");
                            }

                            if (pageNum == 0)
                            {
                                $(pageController).find('.simpleTablePrevPage').addClass('noMore');
                            }
                            else 
                            {
                                $(pageController).find('.simpleTablePrevPage').removeClass('noMore');
                            }

                            if (pageNum + 1 == response.totalPages || response.totalPages == 0)
                            {
                                $(pageController).find('.simpleTableNextPage').addClass('noMore');
                                $(pageController).find('.simpleTableLastPage').addClass('noMore');
                            }
                            else 
                            {
                                $(pageController).find('.simpleTableNextPage').removeClass('noMore');
                                $(pageController).find('.simpleTableLastPage').removeClass('noMore');
                            }

                            $('." . $this->identifier . "simpleTableToolbar').find('.simpleTableLastSortColumn').val(sortColumn);
                            $('." . $this->identifier . "simpleTableToolbar').find('.simpleTableLastSortOrder').val(sortOrder);
                            $('." . $this->identifier . "simpleTableToolbar').find('.simpleTableLastSearch').val(searchValue);
        ";
                            if ($this->cookies)
                            {
                                echo "setCookies" . $this->identifier . "(pageNum, pageLength, sortColumn, sortOrder);";
                            }

                            if ($this->scrollX)
                            {
                                echo "updateHorizontalScroll" . $this->identifier . "();";
                            }
        echo "
                        }
                    });
                }

                updateTable" . $this->identifier . "(0, " . $defaultLength . ", " . $defaultColumn . ", '" . $defaultOrder . "', null);
        ";

        if ($this->scrollX)
        {
            echo "
                function updateHorizontalScroll" . $this->identifier . "()
                {
                    $('#" . $this->identifier . "simpleTable tr td').each(function() 
                    {
                        const clone = $(this).clone();
                        $(clone).css(
                        {
                            position: 'absolute',
                            visibility: 'hidden',
                            whiteSpace: 'nowrap',
                        }).appendTo('body');

                        const naturalWidth = $(clone).outerWidth();
                        $(clone).remove();

                        $(this).css('min-width', naturalWidth * 0.6);
                    });
                }
            ";
        }

        if ($this->cookies)
        {
            echo "
                function setCookies" . $this->identifier . "(pageNum, pageLength, sortColumn, sortOrder) 
                {
                    let filters = " . $this->identifier . "getFilters();
                    $.ajax(
                    {
                        url: '/simple_table_processes/set-cookies.php',
                        type: 'post',
                        dataType: 'json',
                        data:
                        {
                            identifier: '" . $this->identifier . "',
                            expiry: " . $this->cookieExpiry . ",
                            pageNum: pageNum,
                            pageLength: pageLength,
                            sortColumn: sortColumn,
                            sortOrder: sortOrder
                        },
                        success: function(response)
                        {
                            console.log('success');
                        }
                    });
                }
            ";
        }

        echo "
            </script>
        ";
    }

    private function generateProcessor()
    {
        $reflection = new \ReflectionFunction($this->mappingFunction);
        $fileContent = file($reflection->getFileName());
        $functionCode = implode("", array_slice($fileContent, $reflection->getStartLine(), $reflection->getEndLine() - $reflection->getStartLine()));
        
        if (substr(str_replace(" ", "", $functionCode), 0, 1) != "{") $functionCode = "{ " . $functionCode;
        
        $closingBracket = strrpos($functionCode, ')');
        if ($closingBracket !== false) 
        {
            $functionCode = substr_replace($functionCode, '', $closingBracket, 1);
        }

        $rowSelect = $this->rowSelect ? "1" : "0";

        $customFunctions = <<<PHP
        PHP;

        foreach ($this->customFunctions as $functionName => $customFunction) 
        {
            $reflection = new \ReflectionFunction($customFunction);
            $fileContent = file($reflection->getFileName());
            $customFunctionCode = implode("", array_slice($fileContent, $reflection->getStartLine() - 1, $reflection->getEndLine() - $reflection->getStartLine() + 1));
            if (substr(str_replace(" ", "", $customFunctionCode), 0, 1) != "{") $customFunctionCode = "{ " . $customFunctionCode;

            $closingBracket = strrpos($customFunctionCode, ')');
            if ($closingBracket !== false) 
            {
                $customFunctionCode = substr_replace($customFunctionCode, '', $closingBracket, 1);
            }

            $loc = strpos($customFunctionCode, "function") + 9;
            $customFunctionCode = substr($customFunctionCode, $loc);

            $customFunctions .= <<<PHP
                function {$functionName} {$customFunctionCode}

            PHP;
        }

        $caching = $this->caching ? "1" : "0";

        $processorContent = <<<PHP
        <?php
            include_once '../load_api.php';
            \$requestType = \$_POST['requestType'] ?? 'updateTable';
            \$pageNum = (int)\$_POST['pageNum'] ?? 0;
            \$pageLength = (int)\$_POST['pageLength'] ?? 25;
            \$sortColumn = is_numeric(\$_POST['sortColumn']) ? \$_POST['sortColumn'] : 0;
            \$sortOrder = \$_POST['sortOrder'] == 'DESC' ? 'DESC' : 'ASC';
            \$searchValue = \$_POST['searchValue'] ?? null;
            \$filterString = \$_POST['filters'] ?? '';

            {$customFunctions}
            \$filters = [];
            if (\$filterString != '')
            {
                \$filterArrays = explode("££", \$filterString);

                foreach (\$filterArrays as \$filterArray) 
                {
                    \$filters[] = explode("$$", \$filterArray);
                }
            }

            if (\$pageLength == 0)
            {
                \$offset = 0;
            }
            else
            {
                \$offset = \$pageNum * \$pageLength;
            }

            function standardiseEncoding (\$message)
            {
                \$message = str_replace(['\\r', '\\n', '\\t', ' '], '', json_encode(\$message));
                \$message = str_replace("'", '', \$message);
                \$message = preg_replace('/\s+/', '', \$message);

                return json_decode(\$message);
            }

            function processRecord (\$record, \${$this->database})
            $functionCode

            function searchRecords (\$records, \$searchValue) 
            {
                \$searchValue = strtoupper(\$searchValue);

                return array_filter(\$records, function (\$record) use (\$searchValue) 
                {
                    foreach (\$record as \$field) 
                    {
                        if (strpos(strtoupper(\$field), \$searchValue) !== false) 
                        {
                            return true;
                        }
                    }
                    return false;
                });
            }

            function filterRecords (\$records, \$filters, \${$this->database})
            {
                //for each filter type selected, run the appropriate query for each option.
                //if it returns no records AND acceptZero is false then remove the record from the table
                //if it returns some records AND acceptZero is true then remove the record from the table
                foreach (\$records as \$recordKey => \$record) 
                {
                    foreach (\$filters as \$filter) 
                    {
                        \$filterType = \$filter[0];
                        \$queryString = \$filter[1];
                        \$acceptZero = \$filter[2];
                        \$filterTotalRecords = 0;
                        foreach (\$filter as \$key => \$option) 
                        {
                            if (\$key <= 2)
                            {
                                continue;
                            }
                            
                            \$optionString = str_replace("#option#", \$option, \$queryString);
                            
                            \$attributes = get_object_vars(\$record);
                            foreach (\$attributes as \$attributeKey => \$attribute)
                            {
                                \$optionString = str_replace("#record->" . \$attributeKey . "#", \$attribute, \$optionString);
                            }

                            \$filterResults = \${$this->database}->get_var(\$optionString);
                            \$filterTotalRecords += \$filterResults;
                        }

                        if ((\$acceptZero && \$filterTotalRecords >= 1) || (!\$acceptZero && \$filterTotalRecords == 0))
                        {
                            unset(\$records[\$recordKey]);
                        }
                    }
                }
                return \$records;
            }

            if ({$caching} == 1) \$cache = \${$this->database}->get_row("SELECT processedData, sortData, expiry FROM simple_table_cache WHERE query = '" . standardiseEncoding("{$this->mainQuery}" . \$filterString) . "' ORDER BY expiry DESC LIMIT 1;");
            if (is_object(\$cache) && \$cache->expiry >= time())
            {
                \$processedRecords = json_decode(\$cache->processedData);
                \$sortByRecords = json_decode(\$cache->sortData);
            }
            else
            {
                \$records = \${$this->database}->get_results("{$this->mainQuery}");

                if (count(\$filters) != 0)
                {
                    \$records = filterRecords(\$records, \$filters, \${$this->database});
                }

                \$processedRecords = [];
                \$sortByRecords = [];
                foreach (\$records as \$record) 
                {
                    \$processedRecord = processRecord(\$record, \${$this->database});
                    if (is_array(\$processedRecord[0]))
                    {
                        if ({$rowSelect} == 1)
                        {
                            \$processedRecord[0][] = \$record->ID;
                            \$processedRecord[1][] = \$record->ID;
                        }
                        list(\$processedRecords[], \$sortByRecords[]) = \$processedRecord;
                    }
                    else
                    {
                        if ({$rowSelect} == 1)
                        {
                            \$processedRecord[] = \$record->ID;
                        }
                        \$processedRecords[] = \$processedRecord;
                    }
                }

                if ({$caching} == 1) \$updateCache = \${$this->database}->insert("simple_table_cache",
                [
                    "query" => standardiseEncoding("{$this->mainQuery}" . \$filterString),
                    "processedData" => json_encode(\$processedRecords),
                    "sortData" => json_encode(\$sortByRecords),
                    "lastUpdate" => time(),
                    "expiry" => time() + {$this->cacheFrequency}
                ]);
            }

            if (\$searchValue)
            {
                \$processedRecords = searchRecords(\$processedRecords, \$searchValue);
            }

            function sortBysortArray(\$a, \$b, \$sortByRecords, \$sortColumn, \$sortOrder) 
            {
                global \$processedRecords;
                \$indexA = array_search(\$a, \$processedRecords);
                \$indexB = array_search(\$b, \$processedRecords);
                if (\$sortOrder === 'ASC')
                {
                    return \$sortByRecords[\$indexA][\$sortColumn] <=> \$sortByRecords[\$indexB][\$sortColumn];
                }
                else
                {
                    return \$sortByRecords[\$indexB][\$sortColumn] <=> \$sortByRecords[\$indexA][\$sortColumn];
                }
            }

            function sortArraysByIndex(&\$processedRecords, \$sortByRecords, \$sortColumn, \$sortOrder) 
            {
                usort(\$processedRecords, function(\$a, \$b) use (\$sortByRecords, \$sortColumn, \$sortOrder) 
                {
                    return sortBysortArray(\$a, \$b, \$sortByRecords, \$sortColumn, \$sortOrder);
                });
            }

            if (count(\$sortByRecords) > 0)
            {
                sortArraysByIndex(\$processedRecords, \$sortByRecords, \$sortColumn, \$sortOrder);
            }
            else
            {
                usort(\$processedRecords, function(\$a, \$b) use (\$sortColumn, \$sortOrder) 
                {
                    if (\$sortOrder === 'ASC') 
                    {
                        return (\$a[\$sortColumn] <=> \$b[\$sortColumn]);
                    } 
                    else 
                    {
                        return (\$b[\$sortColumn] <=> \$a[\$sortColumn]);
                    }
                });
            }

            if (\$pageLength != 0)
            {
                \$paginatedRecords = array_slice(\$processedRecords, max(\$offset, 0), \$pageLength);
            }
            else
            {
                \$paginatedRecords = \$processedRecords;
            }
                
            if ({$rowSelect} == 1)
            {
                foreach (\$paginatedRecords as &\$record)
                {
                    if (is_array(\$record[0]))
                    {
                        \$lastKey = array_key_last(\$record[0]);
                        \$record[0][\$lastKey] = "<td class='simpleTableRowSelectCell'><input type='checkbox' class='simpleTableRowSelect' value='" . \$record[0][\$lastKey] . "' name='{$this->identifier}simpleTableRowSelect[]'></td>";
                    }
                    else
                    {
                        \$lastKey = array_key_last(\$record);
                        \$record[\$lastKey] = "<td class='simpleTableRowSelectCell'><input type='checkbox' class='simpleTableRowSelect' value='" . \$record[\$lastKey] . "' name='{$this->identifier}simpleTableRowSelect[]'></td>";
                    }
                }
                unset(\$record);
            }

            \$totalPages = \$pageLength == 0 ? 1 : ceil(count(\$processedRecords) / \$pageLength);

            \$response = (object)
            [
                'records' => \$paginatedRecords,
                'totalPages' => \$totalPages
            ];

            echo json_encode(\$response);
        ?>
        PHP;

        $processor = fopen($this->folderModifier . "simple_table_processes/" . $this->processFile . ".php", "w");
        fwrite($processor, $processorContent);
        fclose($processor);
    }

    private function getFunctionName(callable $func) 
    {
        if (is_string($func)) 
        {
            return $func;
        } 
        else if (is_array($func)) 
        {
            return $func[1];
        } 
        else if ($func instanceof Closure)
        {
            $reflection = new ReflectionFunction($func);
            return $reflection->getName();
        }

        return null;
    }

    private function getWidthString ($width)
    {
        switch (substr($width, 0, 1)) 
        {
            case '<':
                $width = substr($width, 1);
                $prefix = "min-";
                break;
            case '>':
                $width = substr($width, 1);
                $prefix = "max-";
                break;
            default:
                $prefix = "";
                break;
        }

        return "style='" . $prefix . "width: " . $width . ";'";
    }
}