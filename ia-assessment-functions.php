<?php

// Helper functions

function getQuestion ($question)
{
    if ($question->typeID ==  0) $questionHTML = getQuestionTemplate($question);
    if ($question->typeID ==  1) $questionHTML = getMultipleChoiceQuestion($question);
    if ($question->typeID ==  2) $questionHTML = getFillBlanksQuestion($question);
    if ($question->typeID ==  3) $questionHTML = getMatchPairsQuestion($question);
    if ($question->typeID ==  4) $questionHTML = getOrderEventsQuestion($question);
    if ($question->typeID ==  5) $questionHTML = getSelectWordsQuestion($question);
    if ($question->typeID ==  6) $questionHTML = getEditTextQuestion($question);
    if ($question->typeID ==  7) $questionHTML = getReorderTextQuestion($question);

    return $questionHTML;
}

// Editor Question Templates

function getMultipleChoiceQuestion ($question)
{
    global $scdb;

    $options = $scdb->get_results("SELECT * FROM ia_question_options WHERE questionID = '" . $question->ID . "' AND active = 1 ORDER BY ordering ASC;");

    $setOrder    = $question->optionOrder == 1 ? "activeOption" : "";
    $randomOrder = $question->optionOrder == 2 ? "activeOption" : "";

    $combinedScore   = $question->scoring == 1 ? "activeOption" : "";
    $individualScore = $question->scoring == 2 ? "activeOption" : "";

    $optionHTML = <<<HTML
        <div class="d-flex flex-column questionOptionList mb-2">
    HTML;

    foreach ($options as $key => $option) 
    {
        $correct = $option->correct == 1 ? "selected" : "";
        $incorrect = $option->correct == 2 ? "selected" : "";

        $optionHTML .= <<<HTML
            <div class="d-flex gap-2 p-1 sectionCardOptionRow" data-id="{$option->ID}">
                <i class="d-flex align-items-center justify-content-center fas fa-lg fa-grip-lines pr-2" style="line-height: normal;"></i>
                <input class="sectionCardInput" data-field="optionName" placeholder="Enter Option" value="{$option->title}">
                <select class="sectionCardSelect optionCorrectSelector" data-field='optionCorrect'>
                    <option value="1" {$correct}>Correct</option>
                    <option value="2" {$incorrect}>Incorrect</option>
                </select>
                <div class="buttonFakeBackground">
                    <div class="sectionCardToolbarButton delQuestionOption" data-id="{$option->ID}" title="Question Image"><i class="far fa-lg fa-trash-alt"></i></div>
                </div>
            </div>
        HTML;
    }

    $optionHTML .= <<<HTML
        </div>
    HTML;

    $optionHTML .= <<<HTML
        <div class="d-flex">
            <div class="buttonFakeBackground mr-2">
                <div class="sectionCardToolbarButton addQuestionOption" title="Add Option"><i class="fas fa-lg fa-plus"></i></div>
            </div>
            <div class="sectionCardLabel d-flex align-items-center">Add Option</div>
        </div>
    HTML;

    $content = <<<HTML
        <div class="sectionCardLabel mb-2">Question Title</div>
        <div class="d-flex gap-2">
            <input class="sectionCardInput" data-field="title" placeholder="Question Title..." value="{$question->title}">
            <div class="buttonFakeBackground">
                <div class="sectionCardToolbarButton openQuestionImage" title="Question Image"><i class="fas fa-lg fa-paperclip"></i></div>
            </div>
        </div>
        <div class="sectionCardLabel mb-2 mt-3">Option Settings</div>
        <div class="d-flex gap-2">
            <div class="sectionCardOptionGroup" data-field="optionOrder">
                <div class="sectionCardOption {$setOrder}" data-value="1">Set Order</div>
                <div class="sectionCardOption {$randomOrder}" data-value="2">Random Order</div>
            </div>
            <div class="sectionCardOptionGroup" data-field="scoring">
                <div class="sectionCardOption {$combinedScore}" data-value="1">Combined Score</div>
                <div class="sectionCardOption {$individualScore}" data-value="2">Individual Score</div>
            </div>
            <div class="sectionCardLabel d-flex align-items-center mx-2">Options:</div>
            <input type="number" min="1" step="1" class="sectionCardInput" data-field="optionCount" placeholder="Show Options..." value="{$question->optionCount}">
            <div class="sectionCardLabel d-flex align-items-center mx-2">Points:</div>
            <input type="number" min="0" step="1" class="sectionCardInput" data-field="points" placeholder="Points..." value="{$question->points}">
        </div>
        <div class="sectionCardLabel mb-2 mt-3">Options</div>
        {$optionHTML}
    HTML;

    return getQuestionTemplate($question, $content);
}

function getMatchPairsQuestion ($question)
{
    global $scdb;

    $options = $scdb->get_results("SELECT * FROM ia_question_options WHERE questionID = '" . $question->ID . "' AND active = 1 ORDER BY ordering ASC;");

    $setOrder    = $question->optionOrder == 1 ? "activeOption" : "";
    $randomOrder = $question->optionOrder == 2 ? "activeOption" : "";

    $combinedScore   = $question->scoring == 1 ? "activeOption" : "";
    $individualScore = $question->scoring == 2 ? "activeOption" : "";

    $optionHTML = <<<HTML
        <div class="d-flex flex-column questionOptionList mb-2">
    HTML;

    foreach ($options as $key => $option) 
    {
        $correct = $option->correct == 1 ? "selected" : "";
        $incorrect = $option->correct == 2 ? "selected" : "";

        $optionHTML .= <<<HTML
            <div class="d-flex gap-2 p-1 sectionCardOptionRow" data-id="{$option->ID}">
                <i class="d-flex align-items-center justify-content-center fas fa-lg fa-grip-lines pr-2" style="line-height: normal;"></i>
                <input class="sectionCardInput" data-field="optionName" placeholder="Enter Option" value="{$option->title}">
                <input class="sectionCardInput" data-field="optionPairName" placeholder="Enter Pair" value="{$option->pairTitle}">
                <div class="buttonFakeBackground">
                    <div class="sectionCardToolbarButton delQuestionOption" data-id="{$option->ID}" title="Question Image"><i class="far fa-lg fa-trash-alt"></i></div>
                </div>
            </div>
        HTML;
    }

    $optionHTML .= <<<HTML
        </div>
    HTML;

    $optionHTML .= <<<HTML
        <div class="d-flex">
            <div class="buttonFakeBackground mr-2">
                <div class="sectionCardToolbarButton addQuestionOption" title="Add Option"><i class="fas fa-lg fa-plus"></i></div>
            </div>
            <div class="sectionCardLabel d-flex align-items-center">Add Option</div>
        </div>
    HTML;

    $content = <<<HTML
        <div class="sectionCardLabel mb-2">Question Title</div>
        <div class="d-flex gap-2">
            <input class="sectionCardInput" data-field="title" placeholder="Question Title..." value="{$question->title}">
            <div class="buttonFakeBackground">
                <div class="sectionCardToolbarButton openQuestionImage" title="Question Image"><i class="fas fa-lg fa-paperclip"></i></div>
            </div>
        </div>
        <div class="sectionCardLabel mb-2 mt-3">Option Settings</div>
        <div class="d-flex gap-2">
            <div class="sectionCardOptionGroup" data-field="optionOrder">
                <div class="sectionCardOption {$setOrder}" data-value="1">Set Order</div>
                <div class="sectionCardOption {$randomOrder}" data-value="2">Random Order</div>
            </div>
            <div class="sectionCardOptionGroup" data-field="scoring">
                <div class="sectionCardOption {$combinedScore}" data-value="1">Combined Score</div>
                <div class="sectionCardOption {$individualScore}" data-value="2">Individual Score</div>
            </div>
            <div class="sectionCardLabel d-flex align-items-center mx-2">Options:</div>
            <input type="number" min="1" step="1" class="sectionCardInput" data-field="optionCount" placeholder="Show Options..." value="{$question->optionCount}">
            <div class="sectionCardLabel d-flex align-items-center mx-2">Points:</div>
            <input type="number" min="0" step="1" class="sectionCardInput" data-field="points" placeholder="Points..." value="{$question->points}">
        </div>
        <div class="sectionCardLabel mb-2 mt-3">Options</div>
        {$optionHTML}
    HTML;

    return getQuestionTemplate($question, $content);
}

function getOrderEventsQuestion ($question)
{
    global $scdb;

    $options = $scdb->get_results("SELECT * FROM ia_question_options WHERE questionID = '" . $question->ID . "' AND active = 1 ORDER BY ordering ASC;");

    $setOrder    = $question->optionOrder == 1 ? "activeOption" : "";
    $randomOrder = $question->optionOrder == 2 ? "activeOption" : "";

    $combinedScore   = $question->scoring == 1 ? "activeOption" : "";
    $individualScore = $question->scoring == 2 ? "activeOption" : "";

    $optionHTML = <<<HTML
        <div class="d-flex flex-column questionOptionList mb-2">
    HTML;

    foreach ($options as $key => $option) 
    {
        $correct = $option->correct == 1 ? "selected" : "";
        $incorrect = $option->correct == 2 ? "selected" : "";

        $optionHTML .= <<<HTML
            <div class="d-flex gap-2 p-1 sectionCardOptionRow" data-id="{$option->ID}">
                <i class="d-flex align-items-center justify-content-center fas fa-lg fa-grip-lines pr-2" style="line-height: normal;"></i>
                <input class="sectionCardInput" data-field="optionName" placeholder="Enter Option" value="{$option->title}">
                <input type="number" min="1" step="1" class="sectionCardInput" style="max-width: 50px;" data-field="optionCorrectOrder" placeholder="Order" value="{$option->correctOrdering}">
                <div class="buttonFakeBackground">
                    <div class="sectionCardToolbarButton delQuestionOption" data-id="{$option->ID}" title="Question Image"><i class="far fa-lg fa-trash-alt"></i></div>
                </div>
            </div>
        HTML;
    }

    $optionHTML .= <<<HTML
        </div>
    HTML;

    $optionHTML .= <<<HTML
        <div class="d-flex">
            <div class="buttonFakeBackground mr-2">
                <div class="sectionCardToolbarButton addQuestionOption" title="Add Option"><i class="fas fa-lg fa-plus"></i></div>
            </div>
            <div class="sectionCardLabel d-flex align-items-center">Add Option</div>
        </div>
    HTML;

    $content = <<<HTML
        <div class="sectionCardLabel mb-2">Question Title</div>
        <div class="d-flex gap-2">
            <input class="sectionCardInput" data-field="title" placeholder="Question Title..." value="{$question->title}">
            <div class="buttonFakeBackground">
                <div class="sectionCardToolbarButton openQuestionImage" title="Question Image"><i class="fas fa-lg fa-paperclip"></i></div>
            </div>
        </div>
        <div class="sectionCardLabel mb-2 mt-3">Option Settings</div>
        <div class="d-flex gap-2">
            <div class="sectionCardOptionGroup" data-field="optionOrder">
                <div class="sectionCardOption {$setOrder}" data-value="1">Set Order</div>
                <div class="sectionCardOption {$randomOrder}" data-value="2">Random Order</div>
            </div>
            <div class="sectionCardOptionGroup" data-field="scoring">
                <div class="sectionCardOption {$combinedScore}" data-value="1">Combined Score</div>
                <div class="sectionCardOption {$individualScore}" data-value="2">Individual Score</div>
            </div>
            <div class="sectionCardLabel d-flex align-items-center mx-2">Options:</div>
            <input type="number" min="1" step="1" class="sectionCardInput" data-field="optionCount" placeholder="Show Options..." value="{$question->optionCount}">
            <div class="sectionCardLabel d-flex align-items-center mx-2">Points:</div>
            <input type="number" min="0" step="1" class="sectionCardInput" data-field="points" placeholder="Points..." value="{$question->points}">
        </div>
        <div class="sectionCardLabel mb-2 mt-3">Options</div>
        {$optionHTML}
    HTML;

    return getQuestionTemplate($question, $content);
}

function getFillBlanksQuestion ($question)
{
    global $scdb;

    $fragments = $scdb->get_results("SELECT * FROM ia_question_fragments WHERE questionID = '" . $question->ID . "' AND active = 1 ORDER BY ordering ASC;");

    $combinedScore   = $question->scoring == 1 ? "activeOption" : "";
    $individualScore = $question->scoring == 2 ? "activeOption" : "";

    $fragmentHTML = <<<HTML
        <div class="questionFragmentContent mb-2">
    HTML;

    $interactiveFragments = 0;
    foreach ($fragments as $key => $fragment) 
    {
        if ($fragment->typeID != 1)
        {
            $type = $scdb->get_var("SELECT name FROM ia_fragment_types WHERE ID = '" . $fragment->typeID . "';");
            $interactiveFragments = $fragmentNumber = $interactiveFragments + 1;

            $fragmentHTML .= <<<HTML
                <span class="fragment interactiveFragment pr-2" data-id="{$fragment->ID}">
                    <div class="interactiveFragmentNumber">{$fragmentNumber}</div>
                    <div class="interactiveFragmentText">{$type}</div>
                </span>
            HTML;
        }
        else
        {
            $fragmentHTML .= <<<HTML
                <span contenteditable="true" class="fragment" data-id="{$fragment->ID}" value="{$fragment->content}">{$fragment->content}</span>
            HTML;
        }
    }

    $fragmentHTML .= <<<HTML
        </div>
        <div class="deleteFragment"><i class="fas fa-times"></i></div>
    HTML;

    $fragmentTypeHTML = "";
    $fragmentTypes = $scdb->get_results("SELECT * FROM ia_fragment_types;");
    foreach ($fragmentTypes as $key => $fragmentType) 
    {
        $fragmentTypeHTML .= "<option value='" . $fragmentType->ID . "'>" . $fragmentType->name . "</option>";
    }

    $fragmentHTML .= <<<HTML
        <div class="d-flex align-items-center gap-2">
            <select class="sectionCardSelect fragmentTypeSelector">
                {$fragmentTypeHTML}
            </select>
            <div class="buttonFakeBackground">
                <div class="sectionCardToolbarButton addQuestionFragment" title="Add Fragment"><i class="fas fa-lg fa-plus"></i></div>
            </div>
            <div class="sectionCardLabel d-flex align-items-center">Add Fragment</div>
        </div>
    HTML;

    $content = <<<HTML
        <div class="sectionCardLabel mb-2">Question Title</div>
        <div class="d-flex gap-2">
            <input class="sectionCardInput" data-field="title" placeholder="Question Title..." value="{$question->title}">
            <div class="buttonFakeBackground">
                <div class="sectionCardToolbarButton openQuestionImage" title="Question Image"><i class="fas fa-lg fa-paperclip"></i></div>
            </div>
        </div>
        <div class="sectionCardLabel mb-2 mt-3">Question Settings</div>
        <div class="d-flex gap-2">
            <div class="sectionCardOptionGroup" data-field="scoring">
                <div class="sectionCardOption {$combinedScore}" data-value="1">Combined Score</div>
                <div class="sectionCardOption {$individualScore}" data-value="2">Individual Score</div>
            </div>
            <div class="sectionCardLabel d-flex align-items-center ml-5 mr-2">Points:</div>
            <input type="number" min="0" step="1" class="sectionCardInput" data-field="points" placeholder="Points..." value="{$question->points}">
        </div>
        <div class="sectionCardLabel mb-2 mt-3">Content</div>
        {$fragmentHTML}
    HTML;

    return getQuestionTemplate($question, $content);
}

// Main Template

function getQuestionTemplate ($question, $content = "")
{
    global $scdb;
    
    $types = $scdb->get_results("SELECT * FROM ia_question_types ORDER BY name ASC;");
    $categories = $scdb->get_results("SELECT * FROM ia_categories ORDER BY name ASC;");

    $requiredCheck = $question->required == 1 ? "checked" : "";
    $requiredText = $question->required == 1 ? "Required" : "Optional";

    $typeOptions = "";

    foreach ($types as $key => $type) 
    {
        $selected = $type->ID == $question->typeID ? "selected" : "";

        $typeOptions .= <<<HTML
            <option value="{$type->ID}" {$selected}>{$type->name}</option>
        HTML;
    }

    $categoryOptions = "";

    foreach ($categories as $key => $category) 
    {
        $selected = $category->ID == $question->categoryID ? "selected" : "";

        $categoryOptions .= <<<HTML
            <option value="{$category->ID}" {$selected}>{$category->name}</option>
        HTML;
    }
    
    $order = $question->ordering + 1;
    $type = $scdb->get_row("SELECT * FROM ia_question_types WHERE ID = '" . $question->typeID . "';");

    $typeName = $type->name ?? "No Type";
    $typeTime = $type->estimatedTime ?? "0";
    $timePlural = $type->estimatedTime != 1 ? "s" : "";

    $showContent = $content == "" ? "hidden" : "";
    $showNoContent = $content != "" ? "hidden" : "";

    $html = <<<HTML
        <div class="sectionCard" data-id="{$question->ID}">
            <div class="sectionCardToolbar">
                <div class="sectionCardTitle w-50 ml-2">{$question->title}</div>
                <div class="d-flex justify-content-end align-items-center gap-2 mr-2 h-100">
                    <div class="sectionCardToolbarButton moveSectionUp" title="Move Up"><i class="fas fa-lg fa-chevron-up"></i></div>
                    <div class="sectionCardToolbarButton moveSectionDown" title="Move Down"><i class="fas fa-lg fa-chevron-down"></i></div>
                    <div class="sectionCardToolbarButton toggleMinimised" title="Minimise"><i class="fas fa-lg fa-minus"></i></div>
                    <div class="sectionCardToolbarButton duplicateSection" title="Duplicate Question"><i class="far fa-lg fa-clone"></i></div>
                    <div class="sectionCardToolbarButton deleteSection" title="Remove Question"><i class="far fa-lg fa-trash-alt"></i></div>
                </div>
            </div>
            <div class="sectionCardContent">
                <div class="sectionCardNoContent {$showNoContent}">Select a question type to customise this question</div>
                <div class="sectionCardMinContent hidden px-2">Question&nbsp;<span class="sectionCounter">{$order}</span>: {$typeName}</div>
                <div class="sectionCardShowContent {$showContent} p-2">{$content}</div>
            </div>
            <hr class="my-0">
            <div class="sectionCardFooter px-2">
                <div class="d-flex align-items-center">
                    <div class="switchContainer mr-2">
                        <label class="switch mb-0">
                            <input type="checkbox" class="sectionCardRequired" {$requiredCheck}>
                            <span class="slider" style="width: 40px;"></span>
                        </label>
                    </div>
                    <div class="sectionCardRequiredLabel">{$requiredText}</div>
                </div>
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <select class="sectionCardSelect sectionTypeSelector">
                        <option value="">--- Question Type ---</option>
                        {$typeOptions}
                    </select>
                    <select class="sectionCardSelect sectionCategorySelector">
                        <option value="">--- Question Category ---</option>
                        {$categoryOptions}
                    </select>
                </div>
            </div>
        </div>
    HTML;

    return $html;
}

// Divider

function getQuestionDivider ()
{
    $html = <<<HTML
        <div class="sectionDividerContainer">
            <div class="sectionDividerLine"></div>
            <div class="sectionDividerIcon"><i class="fas fa-lg fa-plus-square"></i></div>
            <div class="sectionDividerText">Add new section</div>
        </div>
    HTML;

    return $html;
}