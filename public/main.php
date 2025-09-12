<?php
include 'load.php';

$firstNames = 
[
    "Albert", "Alfred", "Archibald", "Arthur", "Bernard", "Cecil", "Charles", "Christopher", 
    "Clifford", "Cyril", "David", "Douglas", "Edward", "Ernest", "Frederick", "George", 
    "Harold", "Harry", "Henry", "Horace", "Hubert", "Jack", "James", "John", "Joseph", 
    "Kenneth", "Leonard", "Lionel", "Louis", "Malcolm", "Maurice", "Michael", "Norman", 
    "Oliver", "Oscar", "Percy", "Peter", "Philip", "Raymond", "Reginald", "Richard", "Robert", 
    "Roland", "Samuel", "Sidney", "Stanley", "Thomas", "Victor", "Walter", "William", "Albert", 
    "Amos", "Andrew", "Arthur", "Benjamin", "Bernard", "Bruce", "Carl", "Clarence", "Clifford", 
    "Dennis", "Edward", "Ernest", "Frank", "Freddie", "Garfield", "Gilbert", "Graham", "Harold", 
    "Henry", "Hugh", "Ivan", "Jack", "Joseph", "Julian", "Leonard", "Lionel", "Maurice", 
    "Melvin", "Neville", "Nicholas", "Oliver", "Oscar", "Patrick", "Percy", "Reginald", "Robert", 
    "Roland", "Sidney", "Spencer", "Stanley", "Thomas", "Victor", "Walter", "Wilfred", "Winston", 
    "Zachary", "Bernard", "Carl", "Ernest"
];

$lastNames = 
[
    "Adams", "Baker", "Ball", "Barrett", "Bell", "Bennett", "Bishop", "Black", "Blake", "Booth",
    "Brown", "Campbell", "Carter", "Chapman", "Clark", "Clayton", "Collins", "Cooper", "Curtis", "Davis",
    "Dixon", "Evans", "Fisher", "Ford", "Foster", "Graham", "Green", "Griffiths", "Hall", "Harris",
    "Harrison", "Hart", "Hayes", "Henderson", "Hill", "Holmes", "Howard", "Hughes", "Jackson", "James",
    "Johnson", "Jones", "Kemp", "King", "Knight", "Lawrence", "Lee", "Lewis", "Lloyd", "Marshall",
    "Martin", "Mason", "Matthews", "Miller", "Mitchell", "Morgan", "Morris", "Nelson", "Owen", "Parker",
    "Payne", "Phillips", "Powell", "Price", "Reid", "Roberts", "Robinson", "Russell", "Scott", "Shaw",
    "Simpson", "Smith", "Sullivan", "Taylor", "Thomas", "Turner", "Walker", "Ward", "Watson", "Webb",
    "White", "Williams", "Wilson", "Wood", "Wright", "Anderson", "Barker", "Blair", "Bowen", "Bradley",
    "Bridges", "Brock", "Burton", "Cameron", "Chambers", "Clarke", "Cunningham", "Douglas", "Doyle",
    "Gibson", "Glover", "Granger", "Gregory", "Harris", "Hayward", "Hodges", "Howell", "Hume", "Ingram",
    "Jenkins", "Jordan", "Kerr", "Lamb", "Lawson", "MacDonald", "Murray", "Naylor", "Nicholson", "Perry"
];

// $policeTiles = $scdb->get_results("SELECT * FROM tiles WHERE ownedBy = '1' AND type IN (1, 3, 5);");
// $nuetralTiles = $scdb->get_results("SELECT * FROM tiles WHERE ownedBy = '1';");
// $gangTiles = $scdb->get_results("SELECT * FROM tiles WHERE ownedBy = '1';");

// foreach ($policeTiles as $tile)
// {
//     $chance = rand(1, 100);
//     if ($chance <= 4)
//     {
//         $inserted = $scdb->insert("temp_units",
//         [
//             "name" => "Patrol",
//             "affiliation" => 1,
//             "x" => $tile->x,
//             "y" => $tile->y,
//             "movement" => 10
//         ]);

//         $unitID = $scdb->getInsert_Id();
//         $npcCount = rand(1, 3);
//         for ($i = 0; $i < $npcCount; $i++)
//         {
//             $name = $firstNames[rand(0, 99)] . " " . $lastNames[rand(0, 99)];
//             $age = rand(20, 55);
//             $inserted = $scdb->insert("temp_npcs",
//             [
//                 "name" => $name,
//                 "age" => $age,
//                 "affiliation" => 1,
//                 "unit" => $unitID,
//                 "x" => $tile->x,
//                 "y" => $tile->y
//             ]);
//         }
//     }
// }

/* Schedule:
    Monday:
    Tuesday:
    Wednesday:
    Thursday:
    Friday:
    Saturday:
    Sunday:
        00:00 - 05:59
        06:00 - 11:59
        12:00 - 16:59
        17:00 - 20:59
        21:00 - 23:59

*/

/* TODO:
    O Create NPC table
    O Create Unit table
    O Display icons for units
    O Display units in info panel
    O Display all current members in members panel
    O Ability to select member and teleport to them on the map
    O Ability to merge members into a unit
    O Randomly place police units on roads (more likely in police controlled areas)
    O Ability to select unit and then move up to 10 tiles

    O Add action bar
    O Add group table with types
    O Add tags
    O Add home to npc table referring to groupID
    O add work to npc table referring to groupID
    O Add schedules table
    O Add scheduleID to npc table
    > Add conditional positioning based on day of week and time of day (schedule)
    O Add paths table
    O Add path to unit table
    O make unit follow path each "turn"

    O Add unit select button
    O Add selected unit display
    O Escape removes selected unit
    O Add fight action within 1 square of a neutral/enemy unit/npc
    O Add raid action within 1 square of a neutral/enemy building
    O Add destroy action within 1 square of a neutral/enemy building

    O Select unit button needs to appear when a disbanded NPC is added
    O Update the tile of the disbanded unit
    O Make sure to add select unit button to recently created units
    O Update data positions if an empty unit is given an npc
    O Fix disbanding empty units
    O Escape should stop add NPC to unit selection
    O Fix disbanding units when there is no "No Unit" section

    O Make move buttons display live movement
    O Add speed and movement to NPC table
    O Unit movement should be minimum of the NPCs in a unit
    O Reset movement on doTurn()
    O Only allow movement up to the movement value
    O Highlight steps in red if they exceed the unit movement
    O Update movement counter if first npc added to unit

    O Add status column to units
    O Add status table with names
    O Display unit status next to name on member, selected and local units
    O display status for newly created units
    O Add status button to selected unit
    O When the status button is clicked, display a popup with all applicable statuses
    O When option is clicked, set status and hide popup
    O Only move units on their patrol when they are in the patrolling status

    O Add patrols tab
    O When clicked, display list of patrols with units assigned
    O Add the view patrol button
    O When a view patrol button is clicked, display the patrol on the map
    O Add the edit patrol button
    O When a edit patrol button is clicked, display the patrol on the map
    O While editing a patrol, clicking a tile adds a path node to the patrol and updates the path
    O While editing a patrol, right clicking a path node removes it from the patrol and updates the path
    O When add to patrol button is clicked set patrol and click the units tile
    O Add ability to add a patrol with a name
    o Various event syncing and fixes
    O Position map in middle of the patrol when viewing/editing
    O Fix path edit propogation of updates

    O Add gang page
    O Add link to gang page
    - Add information card
    - Add Relations card
    O Add Leadership cards

    O Add money to teams table
    O Add honour to teams table
    O Add reputation to teams table
    O Add relations table with 2 team IDs and a score between 0 and 100 and a status 
    O Add relation statuses table with a name
    O Add leader to teams table
    O Add general to teams table
    O Add accountant to teams table
    O Add diplomat to teams table
    O Add speaker to teams table

    O Add money to npcs table
    O Add strength to npcs table
    O Add speed to npcs table
    O Add intelligence to npcs table
    O Add business to npcs table
    O Add charisma to npcs table
    O Add loyalty to npcs table
    O Add honour to npcs table
    O Add reputation to npcs table

    - Highlight currently selected tile with color-mix

    - Clean up the code into grouped functions at some point
*/

$mode = isset($_GET['mode']) ? $_GET['mode'] : "";
$teamID = isset($_GET['team']) ? $_GET['team'] : 0;

$team = $scdb->get_row("SELECT * FROM teams WHERE ID = '" . $teamID . "';");
$team->members = $scdb->get_results("SELECT * FROM temp_npcs WHERE affiliation = '" . $teamID . "';");
$team->memberCount = count($team->members);
$team->units = $scdb->get_results("SELECT * FROM temp_units WHERE affiliation = '" . $teamID . "' ORDER BY name ASC;");
$team->patrols = $scdb->get_results("SELECT * FROM temp_paths WHERE affiliation = '" . $teamID . "' ORDER BY name ASC;");

$display = (object)
[
    "minX" => 72,
    "maxX" => 72 + 39, 
    "minY" => 110,
    "maxY" => 110 + 26
];

$tiles = $scdb->get_results("SELECT * FROM tiles WHERE x >= '" . $display->minX . "' AND x <= '" . $display->maxX . "' AND y >= '" . $display->minY . "' AND y <= '" . $display->maxY . "' ORDER BY y ASC, x ASC;");
// $tiles = $scdb->get_results("SELECT * FROM tiles WHERE y >= 102 AND x <= 125 ORDER BY y ASC, x ASC;");
$groupID = $scdb->get_var("SELECT MAX(tileGroup) FROM tiles;");

$buildingVariations = 
[
    "#484848",
    "#404040",
    "#383838",
    "#303030",
    "#282828"
];

$grassVariations = 
[
    "#50A550",
    "#55AA55"
];

$units = $scdb->get_results("SELECT * FROM temp_units WHERE x >= '" . $display->minX . "' AND x <= '" . $display->maxX . "' AND y >= '" . $display->minY . "' AND y <= '" . $display->maxY . "';");
$units = $units ?? [];

foreach ($units as $key => $unit) 
{
    $units[$key]->npcs = $scdb->get_results("SELECT * FROM temp_npcs WHERE unit = '" . $unit->ID . "';");
    $units[$key]->size = count($units[$key]->npcs);
}

$mapNPCs = $scdb->get_results("SELECT * FROM temp_npcs WHERE x >= '" . $display->minX . "' AND x <= '" . $display->maxX . "' AND y >= '" . $display->minY . "' AND y <= '" . $display->maxY . "' AND unit = '0';");
$mapNPCs = $mapNPCs ?? [];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/magn8-favicon.png">
    <title>Main</title>

	<link href="main.css" rel="stylesheet">
	<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
</head>
<body>
    <div class="flex w-100" style="height: 100svh;">
        <div class="menu">
            <div class="logo"></div>
            <div class="options">
                <a href="main.php" class="option"><i class="fas fa-map fa-lg"></i></a>
                <a href="team.php" class="option"><i class="fas fa-users fa-lg"></i></a>
                <a href="industry.php" class="option"><i class="fas fa-industry fa-lg"></i></a>
                <a href="me.php" class="option"><i class="fas fa-user-tie fa-lg"></i></a>
            </div>
        </div>
        <div class="page">
            <div class="header"></div>
            <div class="content">
                <div class="h-100 w-100 flex justify-between">
                    <div class="panel">
                        <div class="panelTabs">
                            <div class="panelTab active" id="infoTab"><i class="fas fa-map fa-lg"></i> Map</div>
                            <div class="panelTab" id="membersTab"><i class="fas fa-users fa-lg"></i> Members</div>
                            <div class="panelTab" id="patrolsTab"><i class="fas fa-retweet fa-lg"></i> Patrols</div>
                            <div class="panelTab" id="buildingsTab"><i class="fas fa-city fa-lg"></i> Buildings</div>
                        </div>
                        <div class="tabContent" id="infoContent">
                            <div class="card">
                                <div class="cardHeader" id="infoTitle">Unknown</div>
                                <div class="cardSubHeader">Controlled By <span id="infoOwned">Unknown</span> (X: <span id="infoX">1</span>, Y: <span id="infoY">1</span>)</div>
                            </div>
                            <div class="card mt-2 hidden" id="infoActionCard">
                            <div class="cardHeader">Selected Unit</div>
                                <div class="flex justify-between items-center">
                                    <div class="cardSubHeader">
                                        <span id="infoActionUnit" style="color: <?php echo $team->colour; ?>;"></span>&nbsp; 
                                        <span id="infoActionUnitStatus" style="color: #CCCCCC;"></span>
                                    </div>
                                    <div class="flex justify-end items-center gap-1" id="infoActions"></div>
                                </div>
                            </div>
                        </div>
                        <div class="tabContent hidden" id="membersContent">
                            <div class="card" style="max-height: calc(100svh - 155px); padding-right: 0px;">
                                <div class="flex justify-between items-center">
                                    <div class="cardHeader" id="infoTitle"><?php echo $team->name ?? "No Affiliation"; ?></div>
                                    <div class="button createUnit" style="margin-right: 5px;" title="Create Unit"><i class="fas fa-plus"></i></div>
                                </div>
                                <div class="cardSubHeader"><?php echo $team->memberCount; ?> Member<?php echo $team->memberCount != 1 ? "s" : ""; ?></div>
                                <hr>
                                <div class="scroll-y" style="max-height: calc(100svh - 217px); padding-right: 5px;">
                                    <?php
                                        foreach ($team->units as $unit)
                                        {
                                            $status = $scdb->get_var("SELECT name FROM temp_unit_statuses WHERE ID = '" . $unit->status . ";'");
                                    ?>
                                            <div id="menuUnit_<?php echo $unit->ID; ?>" class="memberUnit">
                                                <div class="flex justify-between py-2">
                                                    <div style="color: <?php echo $team->colour ?>;">
                                                        <?php echo $unit->name; ?>&nbsp; 
                                                        <span style="color: #CCCCCC;">(<?php echo $status; ?>)</span>
                                                    </div>
                                                    <div style="color: #CCCCCC;">(X: <?php echo $unit->x; ?>, Y: <?php echo $unit->y; ?>)</div>
                                                </div>
                                                <?php
                                                    $someMembers = false;
                                                    foreach ($team->members as $key => $member)
                                                    {
                                                        if ($member->unit == $unit->ID)
                                                        {
                                                            unset($team->members[$key]);
                                                            if (!$someMembers)
                                                            {
                                                                $someMembers = true;
                                                ?>
                                                                <div class="unitNPCs" style="border-color: <?php echo $team->colour; ?>;">
                                                <?php
                                                            }
                                                ?>
                                                            <div class='py-1'><strong><?php echo $member->name; ?></strong>&nbsp; <?php echo $member->age; ?></div>
                                                <?php
                                                        }
                                                    }

                                                    if ($someMembers)
                                                    {
                                                ?>
                                                        </div>
                                                <?php
                                                    }
                                                ?>
                                            
                                                <div class="flex justify-end pb-1 gap-1">
                                                    <!-- <div class="button removeNPCFromUnit" title="Remove From Unit"><i class="fas fa-minus"></i></div> -->
                                                    <div class="button selectUnit" data-id="selectUnit_<?php echo $unit->ID; ?>" data-x="<?php echo $unit->x ?>" data-y="<?php echo $unit->y ?>" title="Select Unit"><i class="fas fa-hand-pointer"></i></div>
                                                    <div class="button disbandUnit" data-x="<?php echo $unit->x ?>" data-y="<?php echo $unit->y ?>" data-id="<?php echo $unit->ID; ?>" title="Disband Unit"><i class="fas fa-trash"></i></div>
                                                    <div class="button goToUnit" data-x="<?php echo $unit->x ?>" data-y="<?php echo $unit->y ?>" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                                    <div class="button moveUnit" data-x="<?php echo $unit->x; ?>" data-y="<?php echo $unit->y; ?>" data-unittype="unit" data-unitid="<?php echo $unit->ID; ?>" title="Move Unit"><i class="fas fa-walking"></i>&nbsp; <span class="moveUnitMovement"><?= $unit->movement; ?></span></div>
                                                </div>
                                            </div>
                                            <hr>
                                    <?php
                                        }

                                        if (count($team->members) >= 1)
                                        {
                                    ?>
                                            <div id="menuUnit_None">
                                                <div class="flex justify-between py-2">
                                                    <div style="color: #CCCCCC;">No Unit</div>
                                                </div>
                                                <div class="unitNPCs" style="border-color: <?php echo $team->colour; ?>;">
                                                    <?php
                                                        foreach ($team->members as $key => $member)
                                                        {
                                                    ?>
                                                            <div class='flex justify-between items-center py-1' id="teamMember_<?php echo $member->ID; ?>">
                                                                <div><strong><?php echo $member->name; ?></strong>&nbsp; <?php echo $member->age; ?> <span style="color: #CCCCCC;">(X: <?php echo $member->x; ?>, Y: <?php echo $member->y; ?>)</span></div>
                                                                <div class="flex gap-1">
                                                                    <div class="button selectUnit" data-id="selectNPC_<?php echo $member->ID; ?>" data-x="<?php echo $member->x ?>" data-y="<?php echo $member->y ?>" title="Select NPC"><i class="fas fa-hand-pointer"></i></div>
                                                                    <div class="button addNPCToUnit" data-id="<?php echo $member->ID; ?>" title="Add To Unit"><i class="fas fa-plus"></i></div>
                                                                    <div class="button goToUnit" data-x="<?php echo $member->x; ?>" data-y="<?php echo $member->y; ?>" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                                                    <div class="button moveUnit" data-x="<?php echo $member->x; ?>" data-y="<?php echo $member->y; ?>" data-unittype="npc" data-unitid="<?php echo $member->ID; ?>" title="Move Unit"><i class="fas fa-walking"></i>&nbsp; <span class="moveUnitMovement"><?= $unit->movement; ?></span></div>
                                                                </div>
                                                            </div>
                                                    <?php
                                                        }
                                                    ?>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="tabContent hidden" id="patrolsContent">
                            <div class="card" style="max-height: calc(100svh - 155px); padding-right: 0px;">
                                <div class="flex justify-between items-center">
                                    <div class="cardHeader" id="infoTitle"><?= $team->name ?? "No Affiliation"; ?></div>
                                    <div class="button createPatrol" style="margin-right: 5px;" title="Create Patrol"><i class="fas fa-plus"></i></div>
                                </div>
                                <div class="cardSubHeader"><?= $team->patrolCount; ?> Patrol<?= $team->patrolCount != 1 ? "s" : ""; ?></div>
                                <hr>
                                <div class="scroll-y" style="max-height: calc(100svh - 217px); padding-right: 5px;">
                                    <?php
                                        foreach ($team->patrols as $patrol)
                                        {
                                            $patrolUnits = $scdb->get_results("SELECT * FROM temp_units WHERE pathID = '" . $patrol->ID . "';");
                                    ?>
                                            <div id="menuPatrol_<?= $patrol->ID; ?>" class="menuPatrol">
                                                <div class="flex justify-between py-2" style="color: <?php echo $team->colour ?>;">
                                                    <div><?= $patrol->name; ?></div>
                                                    <div style="color: #CCCCCC;"><?= count($patrolUnits); ?> Unit<?= count($patrolUnits) != 1 ? "s" : ""; ?></div>
                                                </div>
                                                <?php
                                                    $someUnits = false;
                                                    foreach ($patrolUnits as $key => $unit)
                                                    {
                                                        $memberCount = $scdb->get_var("SELECT COUNT(*) FROM temp_npcs WHERE unit = '" . $unit->ID . "';");
                                                        if (!$someUnits)
                                                        {
                                                            $someUnits = true;
                                                ?>
                                                            <div class="patrolUnits" style="border-color: <?php echo $team->colour; ?>;">
                                                <?php
                                                        }
                                                ?>
                                                        <div class='flex justify-between items-center py-1'>
                                                            <div><strong><?php echo $unit->name; ?></strong>&nbsp; <span style="color: #CCCCCC;"><?= $memberCount; ?> Member<?= $memberCount != 1 ? "s" : ""; ?></span></div>
                                                            <div class="flex justify-end pb-1 gap-1">
                                                                <div class="button selectUnit" data-id="selectUnit_<?php echo $unit->ID; ?>" data-x="<?php echo $unit->x ?>" data-y="<?php echo $unit->y ?>" title="Select Unit"><i class="fas fa-hand-pointer"></i></div>
                                                                <div class="button goToUnit" data-x="<?php echo $unit->x ?>" data-y="<?php echo $unit->y ?>" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                                            </div>
                                                        </div>
                                                <?php
                                                    }
                                                    
                                                    if ($someUnits)
                                                    {
                                            ?>
                                                        </div>
                                            <?php
                                                    }
                                                ?>
                                                <div class="flex justify-end pb-1 gap-1">
                                                    <div class="button viewPatrol" data-id="<?php echo $patrol->ID; ?>" title="View Patrol"><i class="fas fa-search"></i></div>
                                                    <div class="button editPatrol" data-id="<?php echo $patrol->ID; ?>" title="Edit Patrol"><i class="fas fa-pencil-alt"></i></div>
                                                </div>
                                            </div>
                                            <hr>
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="map mapGrid flex">
                        <?php
                            foreach ($tiles as $key => $tile)
                            {
                                $colour = $scdb->get_var("SELECT colour FROM teams WHERE ID = '" . $tile->ownedBy . "';");
                                $colour = $colour ?? "#FFFFFF";
                                switch ($tile->type) 
                                {
                                    case '1':
                                        $type = "road";
                                        $variation = "#8bb0aa";
                                        break;
                                    case '2':
                                        $type = "building";
                                        $variation = $tile->tileGroup % 5;
                                        $variation = $buildingVariations[$variation];
                                        break;
                                    case '3':
                                        $type = "grass";
                                        $variation = ($tile->x + $tile->y) % 2;
                                        $variation = $grassVariations[$variation];
                                        break;
                                    case '4':
                                        $type = "water";
                                        $variation = "#308dff";
                                        break;
                                    case '5':
                                        $type = "path";
                                        $variation = "#539671";
                                        break;
                                    default:
                                        break;
                                }

                                $currentUnits = array_values(array_filter($units, function ($unit) use ($tile)
                                {
                                    return $unit->x == $tile->x && $unit->y == $tile->y;
                                }));

                                $currentNPCs = array_values(array_filter($mapNPCs, function ($npc) use ($tile)
                                {
                                    return $npc->x == $tile->x && $npc->y == $tile->y;
                                }));

                                $unitCount = count($currentUnits);
                                $npcCount = count($currentNPCs);

                                $child = "";
                                if ($unitCount == 1)
                                {
                                    $unitColour = $scdb->get_var("SELECT colour FROM teams WHERE ID = '" . $currentUnits[0]->affiliation . "';");
                                    $child = "<i class='fas fa-user-friends' style='color: " . $unitColour . ";' id='unit_" . $currentUnits[0]->ID . "'></i>";
                                }
                                else if ($unitCount >= 2)
                                {
                                    $firstAffiliation = $currentUnits[0]->affiliation;
                                    $mixed = false;
                                    $differentKey = 1;
                                    foreach ($currentUnits as $unitKey => $unit) 
                                    {
                                        if ($unit->affiliation != $firstAffiliation)
                                        {
                                            $differentKey = $unitKey;
                                            $mixed = true;
                                            break;
                                        }
                                    }

                                    if ($mixed)
                                    {
                                        $firstColour = $scdb->get_var("SELECT colour FROM teams WHERE ID = '" . $currentUnits[0]->affiliation . "';");
                                        $secondColour = $scdb->get_var("SELECT colour FROM teams WHERE ID = '" . $currentUnits[$differentKey]->affiliation . "';");

                                        $unitColour = "color: transparent; background: linear-gradient(to right, " . $firstColour . " 50%, " . $secondColour . " 50%); -webkit-background-clip: text; background-clip: text;";
                                    }
                                    else
                                    {
                                        $unitColour = "color: " . $scdb->get_var("SELECT colour FROM teams WHERE ID = '" . $currentUnits[0]->affiliation . "';");
                                    }

                                    $unitID = "units";
                                    foreach ($currentUnits as $unit)
                                    {
                                        $unitID .= "_" . $unit->ID;
                                    }

                                    $child = "<i class='fas fa-user-friends' style='" . $unitColour . ";' id='" . $unitID . "'></i>";
                                }
                                else if ($npcCount == 1) // No units and 1 NPC
                                {
                                    $npcColour = $scdb->get_var("SELECT colour FROM teams WHERE ID = '" . $currentNPCs[0]->affiliation . "';");
                                    $child = "<i class='fas fa-user' style='color: " . $npcColour . ";' id='npc_" . $currentNPCs[0]->ID . "'></i>";
                                }
                                else if ($npcCount >= 2) // No units but at least 2 NPCs
                                {
                                    $firstAffiliation = $currentNPCs[0]->affiliation;
                                    $mixed = false;
                                    $differentKey = 1;
                                    foreach ($currentNPCs as $npcKey => $npc) 
                                    {
                                        if ($npc->affiliation != $firstAffiliation)
                                        {
                                            $differentKey = $npcKey;
                                            $mixed = true;
                                            break;
                                        }
                                    }
                                
                                    if ($mixed)
                                    {
                                        $firstColour = $scdb->get_var("SELECT colour FROM teams WHERE ID = '" . $currentNPCs[0]->affiliation . "';");
                                        $secondColour = $scdb->get_var("SELECT colour FROM teams WHERE ID = '" . $currentNPCs[$differentKey]->affiliation . "';");
                                
                                        $npcColour = "color: transparent; background: linear-gradient(to right, " . $firstColour . " 50%, " . $secondColour . " 50%); -webkit-background-clip: text; background-clip: text;";
                                    }
                                    else
                                    {
                                        $npcColour = "color: " . $scdb->get_var("SELECT colour FROM teams WHERE ID = '" . $currentNPCs[0]->affiliation . "';");
                                    }
                                
                                    $npcID = "npcs";
                                    foreach ($currentNPCs as $npc)
                                    {
                                        $npcID .= "_" . $npc->ID;
                                    }
                                
                                    $child = "<i class='fas fa-user' style='" . $npcColour . ";' id='" . $npcID . "'></i>";
                                }

                                $radius = "0px";
                                switch ($key)
                                {
                                    case "0":
                                        $radius = "5px 0px 0px 0px";
                                        break;
                                    case "39":
                                        $radius = "0px 5px 0px 0px";
                                        break;
                                    case "1040":
                                        $radius = "0px 0px 0px 5px";
                                        break;
                                    case "1079":
                                        $radius = "0px 0px 5px 0px";
                                        break;
                                }
                        ?>
                                <div class="tile" data-type="<?php echo $tile->type; ?>" data-x="<?php echo $tile->x; ?>" data-y="<?php echo $tile->y; ?>" data-group="<?php echo $tile->tileGroup; ?>" style="background-color: <?php echo $variation; ?>; border-color: <?php echo $colour; ?>; border-radius: <?php echo $radius; ?>;" id="tile_<?php echo $tile->ID; ?>"><?php echo $child; ?></div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
            </div>
            <div class="footer"></div>
        </div>
        <div class="tileInfo"></div>
        <div id="statusPopup" class="statusPopup hidden">
            <div class="mb-1 pr-3" style="color: #CCCCCC;">Change Status...</div>
            <hr>
            <div class="scroll-y">
                <?php
                    $statuses = $scdb->get_results("SELECT * FROM temp_unit_statuses;");
                    foreach ($statuses as $key => $status) 
                    {
                ?>
                        <div class="statusOption py-1" id="statusOption_<?= $status->ID; ?>"><?= $status->name; ?></div>
                        <hr>
                <?php
                    }
                ?>
            </div>
        </div>
        <svg id="patrolDisplay" class="patrolDisplay hidden" style="pointer-events: none;" width="1200" height="810" xmlns="http://www.w3.org/2000/svg"></svg>
        <script>
            let hoveredTile = "";
            let groupID = <?php echo $groupID; ?>;
            let drawPath = false;
            let moveUnitType;
            let moveUnitID;
            let startX;
            let startY;
            let currentPathLength = 0;
            let unitMovement = 10;

            let currentXOffset = <?php echo $display->minX; ?>;
            let currentYOffset = <?php echo $display->minY; ?>;

            let selectedUnitID;
            let selectedUnitType;

            let selectedNPC;

            let editingPatrol = null;

            function highlightPath(path) 
            {
                $(".distance-label").remove();
                path.forEach(({ x, y }, index) => 
                {
                    if (index == 0) return;
                    const tile = $(`.tile[data-x='${x}'][data-y='${y}']`);
                    
                    let label = tile.find(".distance-label");
                    let outOfRange = index > unitMovement ? ` style="color: #AA000077;"` : ``;
                    if (label.length == 0) 
                    {
                        label = $(`<div class='distance-label'${outOfRange}></div>`);
                        tile.css("position", "relative").append(label);
                    }
                    label.text(index);
                });
            }

            function calculatePath(startX, startY, endX, endY) 
            {
                startX = +startX;
                startY = +startY;
                endX = +endX;
                endY = +endY;
                if (startX === undefined || startY === undefined) 
                {
                    return [{ x: startX, y: startY }];
                }

                const queue = [{ x: startX, y: startY, path: [] }];
                const visited = new Set();
                const key = (x, y) => `${x},${y}`;

                while (queue.length) 
                {
                    const { x, y, path } = queue.shift();
                    const currentKey = key(x, y);
                    
                    if (visited.has(currentKey)) continue;
                    visited.add(currentKey);

                    if (x === endX && y === endY) return [...path, { x, y }];

                    const neighbors = 
                    [
                        { x: x + 1, y },
                        { x: x - 1, y },
                        { x, y: y + 1 },
                        { x, y: y - 1 }
                    ];

                    for (const neighbor of neighbors)
                    {
                        const neighborTile = $(`.tile[data-x='${neighbor.x}'][data-y='${neighbor.y}']`);
                        const neighborKey = key(neighbor.x, neighbor.y);

                        if (
                            neighborTile.length && 
                            [1, 3, 5].includes(parseInt(neighborTile.data("type"))) && 
                            !visited.has(neighborKey)
                        )
                        {
                            queue.push({ x: neighbor.x, y: neighbor.y, path: [...path, { x, y }] });
                        }
                    }
                }

                return null;
            }

            function doTurn ()
            {
                moveUnitPaths();
            }

            function moveUnitPaths()
            {
                setMapLoad();

                $.ajax(
                {
                    type: 'POST',
                    url: 'move-unit-paths.php',
                    dataType: "json",
                    data: 
                    {
                        steps: 1
                    },
                    success: function(response)
                    {
                        console.log(response + " Units Moved");
                        updateMap(91, 123);
                        resetUnitMovement();
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                        setMapError();
                    }
                });
            }

            function resetUnitMovement()
            {
                $.ajax(
                {
                    type: 'POST',
                    url: 'reset-unit-movement.php',
                    dataType: "json",
                    data: 
                    {
                        percent: 100
                    },
                    success: function(response)
                    {
                        console.log(response + " NPC movements reset");
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                        setMapError();
                    }
                });
            }

            $(document).on("mouseenter", ".tile", function ()
            {
                hoveredTile = $(this);

                if (!drawPath) return;

                const endX = parseInt($(this).data("x"));
                const endY = parseInt($(this).data("y"));
                const endType = parseInt($(this).data("type"));

                let valid = false;
                if ([1, 3, 5].includes(endType)) 
                {
                    const path = calculatePath(startX, startY, endX, endY);
                    if (path) 
                    {
                        valid = true;
                        currentPathLength = path.length;
                        highlightPath(path);
                    }
                }

                if (!valid)
                {
                    currentPathLength = 0;
                }
            });

            $(document).on("click", ".tile", function ()
            {
                $(".tile").removeClass("tile-select-top");
                $(".tile").removeClass("tile-select-bottom");
                $(".tile").removeClass("tile-select-left");
                $(".tile").removeClass("tile-select-right");
                $(".tile").removeClass("tileSelect");

                if (drawPath)
                {
                    if (currentPathLength - 1 <= unitMovement && currentPathLength - 1 >= 1)
                    {
                        moveUnit($(this), moveUnitID, moveUnitType, currentPathLength - 1);
                    }
                    else
                    {
                        console.log("Invalid Path");
                    }
                }
                else if (editingPatrol != null)
                {
                    addPathNode($(this));
                }
                else
                {
                    selectTile($(this));
                }
            });

            $(document).on("contextmenu", ".tile", function (e)
            {
                if (editingPatrol != null)
                {
                    e.preventDefault();
                    removePathNode($(this));
                }
            });

            function moveUnit (tile, moveUnitID, moveUnitType, movement)
            {
                let oldTile = $(".tile[data-x='" + startX + "'][data-y='" + startY + "']");
                let unitHTML = $(oldTile).find("i");

                $.ajax(
                {
                    type: 'POST',
                    url: 'move-unit.php',
                    dataType: "json",
                    data: 
                    {
                        unitID: moveUnitID,
                        unitType: moveUnitType,
                        movement: movement,
                        x: $(tile).data("x"),
                        y: $(tile).data("y")
                    },
                    success: function(response) 
                    {
                        console.log(response);
                        selectTile(tile);
                        reloadUnit(tile);
                        reloadUnit(oldTile);
                        $(".moveUnit.buttonSelected").find(".moveUnitMovement").text(response);
                        $(".moveUnit").removeClass("buttonSelected");
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                    }
                });
                
                stopDrawPath();
            }

            function stopDrawPath ()
            {
                drawPath = false;
                moveUnitID = null;
                $(".distance-label").remove();
            }

            function selectTile (tile)
            {
                let groupID = $(tile).data("group");
                if (groupID != 0)
                {
                    let groupTiles = $(".tile[data-group='" + groupID + "']");

                    groupTiles.each(function() 
                    {
                        let x = $(this).data("x");
                        let y = $(this).data("y");

                        let tileAbove = groupTiles.filter(`[data-x="${x}"][data-y="${y - 1}"]`);
                        let tileBelow = groupTiles.filter(`[data-x="${x}"][data-y="${y + 1}"]`);
                        let tileLeft = groupTiles.filter(`[data-x="${x - 1}"][data-y="${y}"]`);
                        let tileRight = groupTiles.filter(`[data-x="${x + 1}"][data-y="${y}"]`);

                        if (tileAbove.length === 0) $(this).addClass("tile-select-top");
                        if (tileBelow.length === 0) $(this).addClass("tile-select-bottom");
                        if (tileLeft.length === 0) $(this).addClass("tile-select-left");
                        if (tileRight.length === 0) $(this).addClass("tile-select-right");
                    });
                }
                else
                {
                    $(tile).addClass("tileSelect");
                }

                $.ajax(
                {
                    type: 'POST',
                    url: 'get-tile.php',
                    dataType: "json",
                    data: 
                    {
                        tileID: $(tile).attr("id").split("_")[1]
                    },
                    success: function(response) 
                    {
                        if (response.title != "")
                        {
                            $("#infoTitle").text(response.title);
                        }
                        else
                        {
                            $("#infoTitle").text("Unknown");
                        }

                        if (response.ownerName != "" && response.ownerName != null)
                        {
                            $("#infoOwned").text(response.ownerName);
                            $("#infoOwned").css("color", response.ownerColour);
                        }
                        else
                        {
                            $("#infoOwned").text("Unknown");
                            $("#infoOwned").css("color", "#CCCCCC");
                        }
                        $("#infoX").text(response.x);
                        $("#infoY").text(response.y);

                        // Add action checks here

                        $("#infoUnits").parent().remove();
                        let unitHTML = "";
                        if (response.units.length >= 1 || response.npcGroups.length >= 1)
                        {
                            unitHTML = `<div class='card mt-2'>
                                <div class='cardHeader flex justify-between py-1' id='infoUnits'>
                                    <div>Units Present</div>
                                    <div>${response.units.length}</div>
                                </div>
                            `;
                        }

                        if (response.units.length >= 1)
                        {
                            response.units.forEach(unit =>
                            {
                                unitHTML += `<hr>
                                    <div id="menuUnit_${unit.ID}">
                                        <div class="flex justify-between py-2" style="color: ${unit.ownerColour};">
                                            <div>${unit.name}&nbsp; <span style="color: #CCCCCC;">${unit.status}</span></div>
                                            <div>${unit.ownerName}</div>
                                        </div>
                                `;

                                if (unit.npcs.length >= 1)
                                {
                                    unitHTML += `
                                        <div class="unitNPCs" style="border-color: ${unit.ownerColour};">
                                    `;

                                    unit.npcs.forEach(npc =>
                                    {
                                        unitHTML += `
                                            <div class='py-1'><strong>${npc.name}</strong>&nbsp; ${npc.age}</div>
                                        `;
                                    });

                                    unitHTML += `
                                        </div>
                                    `;
                                }

                                if (unit.affiliation == <?php echo $teamID; ?>)
                                {
                                    unitHTML += `
                                            <div class="flex justify-end pb-1 gap-1">
                                                <div class="button selectUnit" data-id="selectUnit_${unit.ID}" data-x="${unit.x}" data-y="${unit.y}" title="Select Unit"><i class="fas fa-hand-pointer"></i></div>
                                                <div class="button goToUnit" data-x="${unit.x}" data-y="${unit.y}" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                                <div class="button moveUnit" data-x="${unit.x}" data-y="${unit.y}" data-unittype="unit" data-unitid="${unit.ID}" title="Move Unit"><i class="fas fa-walking"></i>&nbsp; <span class="moveUnitMovement">${unit.movement}</span></div>
                                            </div>
                                    `;
                                }

                                unitHTML += `
                                    </div>
                                `;
                            });
                        }

                        console.log(response);
                        if (response.npcGroups.length >= 1)
                        {
                            response.npcGroups.forEach(group =>
                            {
                                unitHTML += `<hr>
                                    <div>
                                        <div class="flex justify-between py-2" style="color: ${group.ownerColour};">
                                            <div>No Unit</div>
                                            <div>${group.ownerName}</div>
                                        </div>
                                        <div class="unitNPCs" style="border-color: ${group.ownerColour};">
                                `;
                                
                                group.npcs.forEach(npc =>
                                {
                                    unitHTML += `
                                        <div class='flex justify-between items-center py-1' id="presentNPC_${npc.ID}">
                                            <div><strong>${npc.name}</strong>&nbsp; ${npc.age}</div>
                                    `;

                                    if (npc.affiliation == <?php echo $teamID; ?>)
                                    {
                                        unitHTML += `
                                            <div class="flex gap-1">
                                                <div class="button selectUnit" data-id="selectNPC_${npc.ID}" data-x="${npc.x}" data-y="${npc.y}" title="Select NPC"><i class="fas fa-hand-pointer"></i></div>
                                                <div class="button addNPCToUnit" data-id="${npc.ID}" title="Add To Unit"><i class="fas fa-plus"></i></div>
                                                <div class="button goToUnit" data-x="${npc.x}" data-y="${npc.y}" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                                <div class="button moveUnit" data-x="${npc.x}" data-y="${npc.y}" data-unittype="npc" data-unitid="${npc.ID}" title="Move Unit"><i class="fas fa-walking"></i>&nbsp; <span class="moveUnitMovement">${npc.movement}</span></div>
                                            </div>
                                        `;
                                    }

                                    unitHTML += `
                                        </div>
                                    `;
                                });

                                unitHTML += `
                                    </div>
                                `;
                            });
                        }

                        if (response.units.length >= 1 || response.npcGroups.length >= 1)
                        {
                            unitHTML += `
                                </div>
                            `;
                        }

                        $("#infoContent").append(unitHTML);
                        $("#infoTab").click();
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                    }
                });
            }

            function setMapLoad()
            {
                $(".map").empty();
                $(".map").removeClass("mapGrid");
                $(".map").append("<div class='loadingMap'><div>Loading Map...</div></div>");
            }

            function setMapError()
            {
                $(".map").empty();
                $(".map").removeClass("mapGrid");
                $(".map").append("<div class='loadingMap'><div>Error Loading Map</div></div>");
            }

            function updateMap(x, y)
            {
                let newX = Math.max(1, x - 19);
                let newY = Math.max(1, y - 13);

                currentXOffset = newX;
                currentYOffset = newY;

                $.ajax(
                {
                    type: 'POST',
                    url: 'update-map.php',
                    dataType: "json",
                    data: 
                    {
                        x: newX,
                        y: newY
                    },
                    success: function(tiles) 
                    {
                        $(".map").empty();
                        
                        let mapHTML = "";
                        tiles.forEach(tile =>
                        {
                            mapHTML += `<div class="tile" data-type="${tile.type}" data-x="${tile.x}" data-y="${tile.y}" data-group="${tile.tileGroup}" style="background-color: ${tile.colour}; border-color: ${tile.ownerColour}; border-radius: ${tile.radius};" id="tile_${tile.ID}">${tile.child}</div>`;
                        });

                        $(".map").empty();
                        $(".map").addClass("mapGrid");
                        $(".map").append(mapHTML);
                        // $(`.tile[data-x="${x}"][data-y="${y}"]`).click();
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                    }
                });
            }

            function reloadUnit (tile)
            {
                $.ajax(
                {
                    type: 'POST',
                    url: 'get-tile-units.php',
                    dataType: "json",
                    data: 
                    {
                        tileID: $(tile).attr("id").split("_")[1]
                    },
                    success: function(response)
                    {
                        $(tile).empty();
                        $(tile).append(response.child)
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                    }
                });
            }

            function createUnit (name)
            {
                if (name == "") return;

                $.ajax(
                {
                    type: 'POST',
                    url: 'create-unit.php',
                    dataType: "json",
                    data: 
                    {
                        name: name,
                        affiliation: <?php echo $team->ID; ?>
                    },
                    success: function(response) 
                    {
                        $("#newUnitName").parent().next().remove();
                        $("#newUnitName").parent().remove();
                        $(".createUnit").removeClass("hidden");
                        $("#membersContent").find(".scroll-y").prepend(`<div id="menuUnit_${response.ID}" class="memberUnit">
                            <div class="flex justify-between py-2">
                                <div style="color: <?php echo $team->colour; ?>;">
                                    ${response.name}&nbsp; 
                                    <span style="color: #CCCCCC;">(Idle)</span>
                                </div>
                                <div style="color: #CCCCCC;">(X: ??, Y: ??)</div>
                            </div>
                            <div class="flex justify-end pb-1 gap-1">
                                <!-- <div class="button removeNPCFromUnit" title="Remove From Unit"><i class="fas fa-minus"></i></div> -->
                                <div class="button selectUnit" data-id="selectUnit_${response.ID}" data-x="0" data-y="0" title="Select NPC"><i class="fas fa-hand-pointer"></i></div>
                                <div class="button disbandUnit" data-x="0" data-y="0" data-id="${response.ID}" title="Disband Unit"><i class="fas fa-trash"></i></div>
                                <div class="button goToUnit" data-x="0" data-y="0" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                <div class="button moveUnit" data-x="0" data-y="0" data-unittype="unit" data-unitid="${response.ID}" title="Move Unit"><i class="fas fa-walking"></i>&nbsp; <span class="moveUnitMovement">0</span></div>
                            </div>
                        </div><hr>`);
                    }
                });
            }

            function createPatrol (name)
            {
                if (name == "") return;

                $.ajax(
                {
                    type: 'POST',
                    url: 'create-patrol.php',
                    dataType: "json",
                    data: 
                    {
                        name: name,
                        affiliation: <?php echo $team->ID; ?>
                    },
                    success: function(response) 
                    {
                        $("#newPatrolName").parent().next().remove();
                        $("#newPatrolName").parent().remove();
                        $(".createPatrol").removeClass("hidden");
                        $("#patrolsContent").find(".scroll-y").prepend(`<div id="menuPatrol_${response.ID}" class="menuPatrol">
                            <div class="flex justify-between py-2">
                                <div style="color: <?php echo $team->colour; ?>;">
                                    ${response.name}
                                </div>
                                <div style="color: #CCCCCC;">No Units</div>
                            </div>
                            <div class="flex justify-end pb-1 gap-1">
                                <div class="button viewPatrol" data-id="${response.ID}" title="View Patrol"><i class="fas fa-search"></i></div>
                                <div class="button editPatrol" data-id="${response.ID}" title="Edit Patrol"><i class="fas fa-pencil-alt"></i></div>
                            </div>
                        </div><hr>`);
                    }
                });
            }

            function updateSelectedUnit()
            {
                console.log(selectedUnitType);
                console.log(selectedUnitID);
                $.ajax(
                {
                    type: 'POST',
                    url: 'get-selected-unit.php',
                    dataType: "json",
                    data: 
                    {
                        unitType: selectedUnitType,
                        unitID: selectedUnitID
                    },
                    success: function(response)
                    {
                        console.log(response);
                        $("#infoActionUnit").text(response.name);
                        $("#infoActions").empty();
                        $("#infoActions").append(response.actions);
                        $("#infoActionUnitStatus").empty();
                        $("#infoActionUnitStatus").append(response.status);
                        $("#infoActionCard").removeClass("hidden");
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                    }
                });
            }

            function viewPatrol (patrolID)
            {
                $.ajax(
                {
                    type: 'POST',
                    url: 'view-patrol.php',
                    dataType: "json",
                    data: 
                    {
                        patrolID: patrolID
                    },
                    success: function(response)
                    {
                        console.log(response);

                        updateMap(response.centerX, response.centerY);

                        let x1 = 0;
                        let y1 = 0;
                        let x2 = 0;
                        let y2 = 0;
                        response.tiles.forEach(tile => 
                        {
                            x2 = ((tile.x - currentXOffset) * 30) + 15;
                            y2 = ((tile.y - currentYOffset) * 30) + 15;
                            if (x1 != 0)
                            {
                                let line = document.createElementNS("http://www.w3.org/2000/svg", "line");
                                line.setAttribute("x1", x1);
                                line.setAttribute("y1", y1);
                                line.setAttribute("x2", x2);
                                line.setAttribute("y2", y2);
                                line.setAttribute("style", "stroke: <?= $team->colour; ?>; stroke-width: 3;");
                                $("#patrolDisplay").append(line);
                            }

                            x1 = x2;
                            y1 = y2;
                        });

                        let nodeNum = 0;
                        response.nodes.forEach(node => 
                        {
                            nodeNum += 1;
                            let circle = document.createElementNS("http://www.w3.org/2000/svg", "circle");
                            circle.setAttribute("r", 9);
                            circle.setAttribute("cx", ((node.x - currentXOffset) * 30) + 15);
                            circle.setAttribute("cy", ((node.y - currentYOffset) * 30) + 15);
                            circle.setAttribute("style", "fill: <?= $team->colour; ?>;");

                            let text = document.createElementNS("http://www.w3.org/2000/svg", "text");
                            text.setAttribute("x", ((node.x - currentXOffset) * 30) + 11);
                            text.setAttribute("y", ((node.y - currentYOffset) * 30) + 20);
                            text.setAttribute("fill", "#FFFFFF");
                            text.setAttribute("font-size", "14");
                            text.setAttribute("font-family", "Arial");
                            text.textContent = nodeNum;

                            $("#patrolDisplay").append(circle);
                            $("#patrolDisplay").append(text);
                        });

                        let position = $(".map").offset();
                        $("#patrolDisplay").css(
                        {
                            top: position.top,
                            left: position.left
                        });
                        $("#patrolDisplay").removeClass("hidden");
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                    }
                });
            }

            function addPathNode (tile)
            {
                $.ajax(
                {
                    type: 'POST',
                    url: 'add-path-node.php',
                    dataType: "json",
                    data: 
                    {
                        patrolID: editingPatrol,
                        x: $(tile).data("x"),
                        y: $(tile).data("y")
                    },
                    success: function(response)
                    {
                        console.log(response);
                        $("#patrolDisplay").empty();
                        viewPatrol(editingPatrol);
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                    }
                });
            }

            function removePathNode (tile)
            {
                $.ajax(
                {
                    type: 'POST',
                    url: 'remove-path-node.php',
                    dataType: "json",
                    data: 
                    {
                        patrolID: editingPatrol,
                        x: $(tile).data("x"),
                        y: $(tile).data("y")
                    },
                    success: function(response)
                    {
                        console.log(response);
                        $("#patrolDisplay").empty();
                        viewPatrol(editingPatrol);
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                    }
                });
            }

            $(document).on("click", ".viewPatrol", function ()
            {
                if ($(this).hasClass("buttonSelected"))
                {
                    $(this).removeClass("buttonSelected");
                    $(".editPatrol").removeClass("buttonSelected");
                    $("#patrolDisplay").empty();
                    $("#patrolDisplay").addClass("hidden");
                    editingPatrol = null;
                }
                else
                {
                    let patrolID = $(this).data("id");
                    $(".viewPatrol").removeClass("buttonSelected");
                    $(".editPatrol").removeClass("buttonSelected");
                    $(this).addClass("buttonSelected");
                    $("#patrolDisplay").empty();
                    editingPatrol = null;

                    viewPatrol(patrolID);
                }
            });

            $(document).on("click", ".editPatrol", function ()
            {
                if ($(this).hasClass("buttonSelected"))
                {
                    $(this).removeClass("buttonSelected");
                    $(".viewPatrol").removeClass("buttonSelected");
                    $("#patrolDisplay").empty();
                    $("#patrolDisplay").addClass("hidden");
                    editingPatrol = null;
                }
                else
                {
                    editingPatrol = $(this).data("id");
                    $(".editPatrol").removeClass("buttonSelected");
                    $(".viewPatrol").removeClass("buttonSelected");
                    $(this).addClass("buttonSelected");
                    $("#patrolDisplay").empty();
                    viewPatrol(editingPatrol);
                }
            });

            $(document).on("click", ".statusOption", function ()
            {
                let button = $(".statusAction.buttonSelected");
                $("#statusPopup").addClass("hidden");
                $(".statusAction").removeClass("buttonSelected");

                $.ajax(
                {
                    type: 'POST',
                    url: 'change-unit-status.php',
                    dataType: "json",
                    data: 
                    {
                        unitID: $(button).data("id"),
                        statusID: $(this).attr("id").split("_")[1]
                    },
                    success: function(response)
                    {
                        console.log(response);
                        $("#infoActionUnitStatus").text(response.status);
                    },
                    error: function(xhr, status, error) 
                    {
                        console.error("AJAX Error:", status, error);
                    }
                });
            });

            $(document).on("click", ".statusAction", function ()
            {
                if ($(this).hasClass("buttonSelected"))
                {
                    $("#statusPopup").addClass("hidden");
                }
                else
                {
                    let card = $(this).parent().parent().parent();
                    let position = $(card).offset();

                    $("#statusPopup").removeClass("hidden");
                    $("#statusPopup").css(
                    {
                        top: position.top,
                        left: position.left + $(card).outerWidth() + 10
                    });
                }
                $(this).toggleClass("buttonSelected");
            });

            $(document).on("click", ".selectUnit", function ()
            {
                selectedUnitType = $(this).data("id").split("_")[0];
                selectedUnitID = $(this).data("id").split("_")[1];
                updateSelectedUnit();
                $("#infoTab").click();
            });

            $(document).on("click", ".moveUnit", function ()
            {
                if (!$(this).hasClass("buttonSelected"))
                {
                    $(".moveUnit").removeClass("buttonSelected");
                    $(this).addClass("buttonSelected");
                    startX = $(this).data("x");
                    startY = $(this).data("y");
                    moveUnitType = $(this).data("unittype");
                    moveUnitID = $(this).data("unitid");
                    unitMovement = $(this).find(".moveUnitMovement").text();
                    drawPath = true;
                }
                else
                {
                    $(this).removeClass("buttonSelected");
                    stopDrawPath();
                }
            });

            $(document).on("click", ".goToUnit", function ()
            {
                setMapLoad();
                let x = $(this).data("x");
                let y = $(this).data("y");
                updateMap(x, y);
            });

            $(document).on("click", ".addNPCToUnit", function ()
            {
                if (!$(this).hasClass("buttonSelected"))
                {
                    selectedNPC = $(this).data("id");
                    $(".addNPCToUnit").removeClass("buttonSelected");
                    $(this).addClass("buttonSelected");
                    $(".memberUnit").addClass("memberUnitSelect");
                    $("#membersTab").click();
                }
                else
                {
                    selectedNPC = null;
                    $(this).removeClass("buttonSelected");
                    $(".memberUnit").removeClass("memberUnitSelect");
                }
            });

            $(document).on("click", ".memberUnitSelect", function ()
            {
                let unit = $(this);
                if (selectedNPC)
                {
                    $.ajax(
                    {
                        type: 'POST',
                        url: 'add-npc-to-unit.php',
                        dataType: "json",
                        data: 
                        {
                            npcID: selectedNPC,
                            unitID: $(this).attr("id").split("_")[1]
                        },
                        success: function(response) 
                        {
                            $(".memberUnit").removeClass("memberUnitSelect");
                            $(".addNPCToUnit").removeClass("buttonSelected");
                            if ($(unit).find(".unitNPCs").length < 1)
                            {
                                let colour = "<?php echo $team->colour; ?>";
                                let header = $(unit).children()[0];
                                $(unit).children()[0].remove();
                                $(unit).prepend(`<div class="unitNPCs" style="border-color: ${colour};"></div>`);
                                $(unit).prepend(header);
                                $(unit).children().first().children().last().text(`(X: ${response.x}, Y: ${response.y})`);
                                console.log($(unit).find(".button"));
                                $(unit).find(".button").attr("data-x", response.x);
                                $(unit).find(".button").attr("data-y", response.y);
                                $(unit).find(".moveUnitMovement").text(response.movement);
                            }

                            $(unit).find(".unitNPCs").append(`<div class="py-1"><strong>${response.name}</strong>&nbsp; ${response.age}</div>`);
                            $(".addNPCToUnit[data-id='" + selectedNPC + "']").parent().parent().remove();

                            console.log(`.tile[data-x='${response.oldX}'][data-y='${response.oldY}']`);
                            
                            reloadUnit($(`.tile[data-x='${response.x}'][data-y='${response.y}']`));
                            reloadUnit($(`.tile[data-x='${response.oldX}'][data-y='${response.oldY}']`));
                        }
                    });
                }
            });

            $(document).on("click", ".patrolAction", function ()
            {
                if (!$(this).hasClass("buttonSelected"))
                {
                    $(this).addClass("buttonSelected");
                    $(".menuPatrol").addClass("menuPatrolSelect");
                    $("#patrolsTab").click();
                }
                else
                {
                    $(this).removeClass("buttonSelected");
                    $(".menuPatrol").removeClass("menuPatrolSelect");
                }
            });

            $(document).on("click", ".menuPatrolSelect", function ()
            {
                let patrol = $(this);
                if (selectedUnitID)
                {
                    $.ajax(
                    {
                        type: 'POST',
                        url: 'add-unit-to-patrol.php',
                        dataType: "json",
                        data: 
                        {
                            unitID: selectedUnitID,
                            patrolID: $(this).attr("id").split("_")[1]
                        },
                        success: function(response) 
                        {
                            $(".menuPatrol").removeClass("menuPatrolSelect");
                            $(".patrolAction").removeClass("buttonSelected");
                            if ($(patrol).find(".patrolUnits").length < 1)
                            {
                                let colour = "<?php echo $team->colour; ?>";
                                let header = $(patrol).children()[0];
                                $(patrol).children()[0].remove();
                                $(patrol).prepend(`<div class="patrolUnits" style="border-color: ${colour};"></div>`);
                                $(patrol).prepend(header);
                                $(patrol).children().first().children().last().text(`${response.unitCount} Unit${response.unitPlural}`);
                            }

                            $(patrol).find(".patrolUnits").append(`<div class="flex justify-between items-center py-1">
                                <div><strong>${response.name}</strong>&nbsp; <span style="color: #CCCCCC;">${response.memberCount} Member${response.memberPlural}</span></div>
                                <div class="flex justify-end pb-1 gap-1">
                                    <div class="button selectUnit" data-id="selectUnit_${response.ID}" data-x="${response.x}" data-y="${response.y}" title="Select Unit"><i class="fas fa-hand-pointer"></i></div>
                                    <div class="button goToUnit" data-x="${response.x}" data-y="${response.y}" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                </div>
                            </div>`);
                        }
                    });
                }
            });

            $(document).on("click", ".disbandUnit", function ()
            {
                let unit = $(this);

                $.ajax(
                {
                    type: 'POST',
                    url: 'disband-unit.php',
                    dataType: "json",
                    data: 
                    {
                        unitID: $(unit).data("id")
                    },
                    success: function(response) 
                    {
                        console.log(response);

                        let npcHTML = ``;
                        if (response.npcs != null)
                        {
                            let reloadX = $(unit).data("x");
                            let reloadY = $(unit).data("y");
                            reloadUnit($(`.tile[data-x='${reloadX}'][data-y='${reloadY}']`));

                            response.npcs.forEach(npc =>
                            {
                                npcHTML += `<div class="flex justify-between items-center py-1" id="teamMember_${npc.ID}">
                                    <div><strong>${npc.name}</strong>&nbsp; ${npc.age} <span style="color: #CCCCCC;">(X: ${npc.x}, Y: ${npc.y})</span></div>
                                    <div class="flex gap-1">
                                        <div class="button selectUnit" data-id="selectNPC_${npc.ID}" data-x="${npc.x}" data-y="${npc.y}" title="Select NPC"><i class="fas fa-hand-pointer"></i></div>
                                        <div class="button addNPCToUnit" data-id="${npc.ID}" title="Add To Unit"><i class="fas fa-plus"></i></div>
                                        <div class="button goToUnit" data-x="${npc.x}" data-y="${npc.y}" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                        <div class="button moveUnit" data-x="${npc.x}" data-y="${npc.y}" data-unittype="npc" data-unitid="${npc.ID}" title="Move Unit"><i class="fas fa-walking"></i>&nbsp; <span class="moveUnitMovement">${npc.movement}</span></div>
                                    </div>
                                </div>`;
                            });   
                        }

                        if ($("#menuUnit_None").length == 0)
                        {
                            $("#membersContent").find(".scroll-y").append(`<div id="menuUnit_None">
                                <div class="flex justify-between py-2">
                                    <div style="color: #CCCCCC;">No Unit</div>
                                </div>
                                <div class="unitNPCs" style="border-color: #216ced;">
                                    
                                </div>
                            </div>`);
                        }

                        $(unit).parent().parent().next().remove();
                        $(unit).parent().parent().remove();
                        $("#menuUnit_None").find(".unitNPCs").append(npcHTML);
                    }
                });
            });

            $(document).on("click", ".createUnit", function ()
            {
                $("#membersContent").find(".scroll-y").prepend(`<div class="flex justify-between items-center py-1">
                    <input type="text" class="simpleInput" id="newUnitName" placeholder="Unit Name...">
                    <div class="button submitUnit" title="Create Unit"><i class="fas fa-plus"></i></div>
                </div><hr>`);
                $("#newUnitName").focus();
                $(this).addClass("hidden");
            });

            $(document).on("click", ".createPatrol", function ()
            {
                $("#patrolsContent").find(".scroll-y").prepend(`<div class="flex justify-between items-center py-1">
                    <input type="text" class="simpleInput" id="newPatrolName" placeholder="Patrol Name...">
                    <div class="button submitPatrol" title="Create Patrol"><i class="fas fa-plus"></i></div>
                </div><hr>`);
                $("#newPatrolName").focus();
                $(this).addClass("hidden");
            });

            $(document).on("keydown", "#newUnitName", function (event)
            {
                if (event.which == 13) 
                {
                    createUnit($(this).val());
                }
            });

            $(document).on("click", ".submitUnit", function ()
            {
                createUnit($("#newUnitName").val());
            });

            $(document).on("keydown", "#newPatrolName", function (event)
            {
                if (event.which == 13) 
                {
                    createPatrol($(this).val());
                }
            });

            $(document).on("click", ".submitPatrol", function ()
            {
                createPatrol($("#newPatrolName").val());
            });

            $(document).on("click", ".member", function ()
            {
                let x = $(this).find(".memberX").text();
                let y = $(this).find(".memberY").text();
                setMapLoad();
                updateMap(x, y);
                
                $("#infoTab").click();
            });

            $(document).on("keydown", function (event) 
            {
                if (event.which == 27) // Escape
                {
                    // Stop unit movement
                    $(".moveUnit").removeClass("buttonSelected");
                    stopDrawPath();

                    // Stop add npc to unit selection
                    $(".memberUnit").removeClass("memberUnitSelect");
                    $(".addNPCToUnit").removeClass("buttonSelected");
                    
                    // Stop add unit to patrol selection
                    $(".menuPatrol").removeClass("menuPatrolSelect");
                    $(".patrolAction").removeClass("buttonSelected");

                    // Stop Patrol View/Edit
                    $(".viewPatrol").removeClass("buttonSelected");
                    $(".editPatrol").removeClass("buttonSelected");
                    $("#patrolDisplay").empty();
                    $("#patrolDisplay").addClass("hidden");
                    editingPatrol = null;

                    // Remove tile selection
                    $(".tile").removeClass("tile-select-top").removeClass("tile-select-bottom").removeClass("tile-select-left").removeClass("tile-select-right").removeClass("tileSelect");

                    // Remove selected unit
                    $("#infoActionCard").addClass("hidden");
                }
            });

            <?php
                if ($mode == "terrain")
                {
            ?>
                    $(document).ready(function() 
                    {
                        $(document).on("keydown", function (event) 
                        {
                            console.log(event.which);
                            if (event.which == 66)
                            {
                                groupID += 1;
                                console.log(groupID);
                            }
                            else
                            {
                                console.log(groupID);
                                let modifyTile = hoveredTile;
                                $.ajax(
                                {
                                    type: 'POST',
                                    url: 'change-tile-type.php',
                                    dataType: "json",
                                    data: 
                                    {
                                        tileID: $(modifyTile).attr("id").split("_")[1],
                                        newType: event.which,
                                        groupID: groupID
                                    },
                                    success: function(tile) 
                                    {
                                        console.log(tile);
                                        $(modifyTile).css("background-color", tile.colour);
                                        $(modifyTile).data("group", tile.tileGroup);
                                    },
                                    error: function(xhr, status, error) 
                                    {
                                        console.error("AJAX Error:", status, error);
                                    }
                                });
                            }
                        });
                    });
            <?php
                }
                else if ($mode == "groups")
                {
            ?>
                    $(document).ready(function() 
                    {
                        $(document).on("keydown", function (event) 
                        {
                            if (event.which == 67)
                            {
                                groupID = $(hoveredTile).data("group");
                            }
                            else if (event.which == 78)
                            {
                                groupID = "new";
                            }
                            else if (event.which == 13)
                            {
                                let modifyTile = hoveredTile;
                                $.ajax(
                                {
                                    type: 'POST',
                                    url: 'change-tile-group.php',
                                    dataType: "json",
                                    data: 
                                    {
                                        tileID: $(modifyTile).attr("id").split("_")[1],
                                        groupID: groupID
                                    },
                                    success: function(tile) 
                                    {
                                        $(modifyTile).css("background-color", tile.colour);
                                        $(modifyTile).attr("data-group", tile.tileGroup);
                                        groupID = tile.tileGroup;
                                    },
                                    error: function(xhr, status, error) 
                                    {
                                        console.error("AJAX Error:", status, error);
                                    }
                                });
                            }
                        });
                    });
            <?php
                }
            ?>

            $(document).on("click", ".panelTab", function ()
            {
                let id = $(this).attr("id").split("T")[0];

                $(".panelTab").removeClass("active");
                $(this).addClass("active");

                $(".tabContent").addClass("hidden");
                $("#" + id + "Content").removeClass("hidden");
            });
        </script>
    </div>
</body>