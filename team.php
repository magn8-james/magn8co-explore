<?php
include 'load.php';

$teamID = isset($_GET['team']) ? $_GET['team'] : 0;

$team = $scdb->get_row("SELECT * FROM teams WHERE ID = '" . $teamID . "';");
$team->members = $scdb->get_results("SELECT * FROM temp_npcs WHERE affiliation = '" . $teamID . "' ORDER BY name ASC;");
$team->memberCount = count($team->members);
$team->units = $scdb->get_results("SELECT * FROM temp_units WHERE affiliation = '" . $teamID . "' ORDER BY name ASC;");
$team->patrols = $scdb->get_results("SELECT * FROM temp_paths WHERE affiliation = '" . $teamID . "' ORDER BY name ASC;");

$diplomat = $scdb->get_row("SELECT * FROM temp_npcs WHERE ID = '" . $team->diplomat . "';");
$general = $scdb->get_row("SELECT * FROM temp_npcs WHERE ID = '" . $team->general . "';");
$leader = $scdb->get_row("SELECT * FROM temp_npcs WHERE ID = '" . $team->leader . "';");
$accountant = $scdb->get_row("SELECT * FROM temp_npcs WHERE ID = '" . $team->accountant . "';");
$speaker = $scdb->get_row("SELECT * FROM temp_npcs WHERE ID = '" . $team->speaker . "';");

$loyalty = 
[
    $diplomat->loyalty,
    $general->loyalty,
    $leader->loyalty,
    $accountant->loyalty,
    $speaker->loyalty
];

$loyalty = array_filter($loyalty);
$loyalty = floor(array_sum($loyalty) / count($loyalty));

$leadership = 
[
    $diplomat->business + $diplomat->charisma,
    $general->strength + $general->speed,
    $leader->strength + $leader->intelligence,
    $accountant->intelligence + $accountant->business,
    $speaker->charisma + $speaker->speed
];

$leadership = array_filter($leadership);

$leadershipPower = array_sum($leadership);
$average = $leadershipPower / count($leadership);

$diff = 0;

foreach ($leadership as $score)
{
    $diff += abs($score - $average);
}

$stability = (100 - ceil(pow($diff / $leadershipPower, 0.7) * 100));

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
                <div class="flex gap-2 mx-2 mt-2">
                    <div class="col-6">
                        <div class="card">
                            <div class="cardHeader" id="infoTitle">Information</div>
                            <div class="cardSubHeader">Gang Overview</div>
                            <hr>
                            <div class="flex justify-between items-center py-2">
                                <strong>Name</strong>
                                <span><?= $team->name; ?></span>
                                <input type="text" class="simpleInput hidden" id="gangName" placeholder="New Gang Name..." value="<?= $team->name; ?>">
                            </div>
                            <hr>
                            <div class="flex justify-between py-2">
                                <strong>Money</strong>
                                £<?= number_format($team->money); ?>
                            </div>
                            <hr>
                            <div class="flex justify-between py-2">
                                <strong>Members</strong>
                                <?= number_format($team->memberCount); ?>
                            </div>
                            <hr>
                            <div class="flex justify-between py-2">
                                <strong>Reputation</strong>
                                <?= $team->reputation; ?>
                            </div>
                            <hr>
                            <div class="flex justify-between py-2">
                                <strong>Honour</strong>
                                <?= $team->honour; ?>
                            </div>
                            <hr>
                            <div class="flex justify-between py-2">
                                <strong>Headquarters</strong>
                                None (X: ?? Y: ??)
                            </div>
                            <hr>
                            <div class="flex justify-end gap-1 py-1">
                                <div class="button renameGang" title="Rename Gang"><i class="fas fa-pencil-alt"></i></div>
                                <div class="button changeHQ" title="Change HQ"><i class="fas fa-building"></i></div>
                            </div>
                            <hr>
                        </div>
                    </div>
                    <div class="col-18">
                        <div class="flex gap-1 my-1">
                            <div id="leadership_tab" class="tab button buttonSelected"><i class="fas fa-lg fa-sitemap"></i>&nbsp; View Leadership</div>
                            <div id="members_Tab" class="tab button"><i class="fas fa-lg fa-users"></i>&nbsp; View Members</div>
                            <div id="diplomacy_Tab" class="tab button"><i class="fas fa-lg fa-user-tie"></i>&nbsp; View Diplomacy</div>
                        </div>
                        <div id="leadership_content" class="tabContent">
                            <div class="flex gap-3p">
                                <div class="col card gangRoleCard" data-role="diplomat" style="margin-top: 125px;">
                                    <div class="gangRoleTitle"><strong>Diplomat</strong></div>
                                    <div class="gangRoleIcon" style="color: <?= $diplomat ? $team->colour : "#CCCCCC" ?>;"><i class="fas fa-user-tie fa-xl"></i></div>
                                    <div class="gangRoleName my-2" style="color: <?= $diplomat ? $team->colour : "#CCCCCC" ?>;"><?= $diplomat->name ?? "None Assigned"; ?></div>
                                    <div class="gangRoleStats">
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="bus" style="color: <?= $team->colour; ?>">
                                            <strong>BUS</strong>
                                            <span class="flex justify-end"><?= $diplomat->business ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="cha" style="color: <?= $team->colour; ?>">
                                            <strong>CHA</strong>
                                            <span class="flex justify-end"><?= $diplomat->charisma ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="loy">
                                            <strong>LOY</strong>
                                            <span class="flex justify-end"><?= $diplomat->loyalty ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-end gap-1 pt-1">
                                            <div class="button goToUnit" data-x="<?= $diplomat->x; ?>" data-y="<?= $diplomat->y; ?>" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                            <div class="button replaceLeadership" data-type="diplomat" title="Replace Diplomat"><i class="fas fa-sync"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col card gangRoleCard" data-role="general" style="margin-top: 75px;">
                                    <div class="gangRoleTitle"><strong>General</strong></div>
                                    <div class="gangRoleIcon" style="color: <?= $general ? $team->colour : "#CCCCCC" ?>;"><i class="fas fa-user-shield fa-xl"></i></div>
                                    <div class="gangRoleName my-2" style="color: <?= $general ? $team->colour : "#CCCCCC" ?>;"><?= $general->name ?? "None Assigned" ?></div>
                                    <div class="gangRoleStats">
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="str" style="color: <?= $team->colour; ?>">
                                            <strong>STR</strong>
                                            <span class="flex justify-end"><?= $general->strength ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="spd" style="color: <?= $team->colour; ?>">
                                            <strong>SPD</strong>
                                            <span class="flex justify-end"><?= $general->speed ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="loy">
                                            <strong>LOY</strong>
                                            <span class="flex justify-end"><?= $general->loyalty ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-end gap-1 pt-1">
                                            <div class="button goToUnit" data-x="<?= $general->x; ?>" data-y="<?= $general->y; ?>" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                            <div class="button replaceLeadership" data-type="general" title="Replace General"><i class="fas fa-sync"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col card gangRoleCard" data-role="leader" style="margin-top: 25px;">
                                    <div class="gangRoleTitle"><strong>Leader</strong></div>
                                    <div class="gangRoleIcon" style="color: <?= $leader ? $team->colour : "#CCCCCC" ?>"><i class="fas fa-user fa-xl"></i></div>
                                    <div class="gangRoleName my-2" style="color: <?= $leader ? $team->colour : "#CCCCCC" ?>;"><?= $leader->name ?? "None Assigned"; ?></div>
                                    <div class="gangRoleStats">
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="str" style="color: <?= $team->colour; ?>">
                                            <strong>STR</strong>
                                            <span class="flex justify-end"><?= $leader->strength ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="int" style="color: <?= $team->colour; ?>">
                                            <strong>INT</strong>
                                            <span class="flex justify-end"><?= $leader->intelligence ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="loy">
                                            <strong>LOY</strong>
                                            <span class="flex justify-end"><?= $leader->loyalty ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-end gap-1 pt-1">
                                            <div class="button goToUnit" data-x="<?= $leader->x; ?>" data-y="<?= $leader->y; ?>" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                            <div class="button replaceLeadership" data-type="leader" title="Replace Leader"><i class="fas fa-sync"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col card gangRoleCard" data-role="accountant" style="margin-top: 75px;">
                                    <div class="gangRoleTitle"><strong>Accountant</strong></div>
                                    <div class="gangRoleIcon" style="color: <?= $accountant ? $team->colour : "#CCCCCC" ?>;"><i class="fas fa-user-graduate fa-xl"></i></div>
                                    <div class="gangRoleName my-2" style="color: <?= $accountant ? $team->colour : "#CCCCCC" ?>;"><?= $accountant->name ?? "None Assigned"; ?></div>
                                    <div class="gangRoleStats">
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="int" style="color: <?= $team->colour; ?>">
                                            <strong>INT</strong>
                                            <span class="flex justify-end"><?= $accountant->intelligence ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="bus" style="color: <?= $team->colour; ?>">
                                            <strong>BUS</strong>
                                            <span class="flex justify-end"><?= $accountant->business ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="loy">
                                            <strong>LOY</strong>
                                            <span class="flex justify-end"><?= $accountant->loyalty ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-end gap-1 pt-1">
                                            <div class="button goToUnit" data-x="<?= $accountant->x; ?>" data-y="<?= $accountant->y; ?>" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                            <div class="button replaceLeadership" data-type="accountant" title="Replace Accountant"><i class="fas fa-sync"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col card gangRoleCard" data-role="speaker" style="margin-top: 125px;">
                                    <div class="gangRoleTitle"><strong>Speaker</strong></div>
                                    <div class="gangRoleIcon" style="color: <?= $speaker ? $team->colour : "#CCCCCC" ?>;"><i class="fas fa-user-plus fa-xl"></i></div>
                                    <div class="gangRoleName my-2" style="color: <?= $speaker ? $team->colour : "#CCCCCC" ?>;"><?= $speaker->name ?? "None Assigned"; ?></div>
                                    <div class="gangRoleStats">
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="cha" style="color: <?= $team->colour; ?>">
                                            <strong>CHA</strong>
                                            <span class="flex justify-end"><?= $speaker->charisma ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="spd" style="color: <?= $team->colour; ?>">
                                            <strong>SPD</strong>
                                            <span class="flex justify-end"><?= $speaker->speed ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-between gangRoleStat py-1" data-stat="loy">
                                            <strong>LOY</strong>
                                            <span class="flex justify-end"><?= $speaker->loyalty ?? "??"; ?></span>
                                        </div>
                                        <hr>
                                        <div class="flex justify-end gap-1 pt-1">
                                            <div class="button goToUnit" data-x="<?= $speaker->x; ?>" data-y="<?= $speaker->y; ?>" title="Go To Unit"><i class="fas fa-location-arrow"></i></div>
                                            <div class="button replaceLeadership" data-type="speaker" title="Replace Speaker"><i class="fas fa-sync"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-center gap-3p mx-5">
                                <div class="col teamMetric sideMetric" id="loyaltyStat" style="background-color: <?= $team->colour; ?>">
                                    <div class="metricValue"><?= $loyalty; ?></div>
                                    <div class="metricText">Loyalty</div>
                                </div>
                                <div class="col teamMetric" id="leadershipStat" style="background-color: <?= $team->colour; ?>">
                                    <div class="metricValue"><?= $leadershipPower; ?></div>
                                    <div class="metricText">Leadership</div>
                                </div>
                                <div class="col teamMetric sideMetric" id="stabilityStat" style="background-color: <?= $team->colour; ?>">
                                    <div class="metricValue"><?= $stability; ?></div>
                                    <div class="metricText">Stability</div>
                                </div>
                            </div>
                        </div>
                        <div id="members_content" class="tabContent hidden">
                            <div class="card" style="max-height: calc(100svh - 155px); padding-right: 0px;">
                                <div class="cardHeader" id="infoTitle">Members</div>
                                <div class="cardSubHeader">All current gang members</div>
                                <hr>
                                <div class="flex items-center py-1 memberTitle" style="padding-right: 5px;">
                                    <div class="col-6"><strong>Name</strong></div>
                                    <div class="col-2 text-center age"><strong>Age</strong></div>
                                    <div class="col-2 text-center loy"><strong>Loyalty</strong></div>
                                    <div class="col-2 text-center str"><strong>STR</strong></div>
                                    <div class="col-2 text-center spd"><strong>SPD</strong></div>
                                    <div class="col-2 text-center int"><strong>INT</strong></div>
                                    <div class="col-2 text-center bus"><strong>BUS</strong></div>
                                    <div class="col-2 text-center cha"><strong>CHA</strong></div>
                                    <div class="col-2 text-center rep"><strong>REP</strong></div>
                                    <div class="col-2 text-center hon"><strong>HON</strong></div>
                                </div>
                                <hr>
                                <div class="scroll-y" style="max-height: calc(100svh - 217px); padding-right: 5px;">
                                    <?php
                                        foreach ($team->members as $key => $member) 
                                        {
                                    ?>
                                            <div class="flex items-center py-1 member" data-id="<?= $member->ID; ?>">
                                                <div class="col-6"><?= $member->name; ?></div>
                                                <div class="col-2 text-center age"><?= $member->age; ?></div>
                                                <div class="col-2 text-center loy"><?= $member->loyalty; ?></div>
                                                <div class="col-2 text-center str"><?= $member->strength; ?></div>
                                                <div class="col-2 text-center spd"><?= $member->speed; ?></div>
                                                <div class="col-2 text-center int"><?= $member->intelligence; ?></div>
                                                <div class="col-2 text-center bus"><?= $member->business; ?></div>
                                                <div class="col-2 text-center cha"><?= $member->charisma; ?></div>
                                                <div class="col-2 text-center rep"><?= $member->reputation; ?></div>
                                                <div class="col-2 text-center hon"><?= $member->honour; ?></div>
                                            </div>
                                            <hr>
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div id="diplomacy_content" class="tabContent hidden">
                            <div class="card" style="max-height: calc(100svh - 155px); padding-right: 0px;">
                                <div class="cardHeader" id="infoTitle">Diplomacy</div>
                                <div class="cardSubHeader">All teams</div>
                                <hr>
                                <div class="flex items-center py-1" style="padding-right: 5px;">
                                    <div class="col-6"><strong>Name</strong></div>
                                    <div class="col-6"><strong>Leader</strong></div>
                                    <div class="col-3 text-center"><strong>Status</strong></div>
                                    <div class="col-2 text-center"><strong>Relations</strong></div>
                                    <div class="col-2 text-center"><strong>Members</strong></div>
                                    <div class="col-2 text-center"><strong>Reputation</strong></div>
                                    <div class="col-2 text-center"><strong>Honour</strong></div>
                                    <div class="col-4 text-right"><strong>Actions</strong></div>
                                </div>
                                <hr>
                                <div class="scroll-y" style="max-height: calc(100svh - 217px); padding-right: 5px;">
                                    <?php 
                                        $teams = $scdb->get_results("SELECT 
                                                t.ID, 
                                                t.name, 
                                                t.colour, 
                                                t.honour, 
                                                t.reputation, 
                                                r.score AS score, 
                                                s.name AS status,
                                                leader.name AS leader,
                                                (
                                                    SELECT COUNT(*) 
                                                    FROM temp_npcs 
                                                    WHERE affiliation = t.ID
                                                ) AS members
                                            FROM teams t
                                            LEFT JOIN (
                                                SELECT 
                                                    CASE 
                                                        WHEN team1 = '" . $team->ID . "' THEN team2 
                                                        ELSE team1 
                                                    END AS opposite_team, 
                                                    score, 
                                                    status
                                                FROM 
                                                    temp_relations
                                                WHERE 
                                                    team1 = '" . $team->ID . "' OR team2 = '" . $team->ID . "'
                                            ) r ON t.ID = r.opposite_team
                                            LEFT JOIN temp_relation_statuses s ON r.status = s.ID
                                            LEFT JOIN temp_npcs leader ON t.leader = leader.ID
                                            WHERE t.ID != '" . $team->ID . "'
                                            ORDER BY score DESC
                                        ;");
                                        foreach ($teams as $otherTeam) 
                                        {
                                    ?>
                                            <div class="flex justify-between items-center py-2">
                                                <div class="col-6"><strong style="color: <?= $otherTeam->colour; ?>"><?= $otherTeam->name; ?></strong></div>
                                                <div class="col-6"><strong style="color: <?= $otherTeam->leader ? $otherTeam->colour : "#CCCCCC"; ?>"><?= $otherTeam->leader ?? "No Leader"; ?></strong></div>
                                                <div class="col-3 text-center"><?= $otherTeam->status; ?></div>
                                                <div class="col-2 text-center"><?= $otherTeam->score; ?></div>
                                                <div class="col-2 text-center"><?= $otherTeam->members; ?></div>
                                                <div class="col-2 text-center"><?= $otherTeam->reputation; ?></div>
                                                <div class="col-2 text-center"><?= $otherTeam->honour; ?></div>
                                                <div class="col-4 flex justify-end">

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
                </div>
            </div>
            <script>
                let currentReplace;

                $(document).on("click", ".tab", function ()
                {
                    $(".tab").removeClass("buttonSelected");
                    $(this).addClass("buttonSelected");

                    let id = $(this).attr("id").split("_")[0];
                    
                    $(".tabContent").addClass("hidden");
                    $("#" + id + "_content").removeClass("hidden");
                });

                $(document).on("click", ".renameGang", function ()
                {
                    let input = $("#gangName");
                    if ($(this).hasClass("buttonSelected"))
                    {
                        $(this).removeClass("buttonSelected");
                        $(input).addClass("hidden");
                        $(input).prev().removeClass("hidden");
                    }
                    else
                    {
                        $(this).addClass("buttonSelected");
                        $(input).removeClass("hidden");
                        $(input).prev().addClass("hidden");
                        $(input).focus();
                    }
                });

                $(document).on("keydown", "#gangName", function (event)
                {
                    if (event.which == 13) 
                    {
                        changeGangName($(this).val());
                    }
                });

                $(document).on("click", ".replaceLeadership", function (event)
                {
                    $(".member div").css("color", "#FFFFFF");
                    $(".memberTitle div").css("color", "#FFFFFF");
                    if ($(this).hasClass("buttonSelected"))
                    {
                        $(this).removeClass("buttonSelected");
                        $(".member").removeClass("memberSelect");
                        currentReplace = "";
                    }
                    else
                    {
                        let type = $(this).data("type");
                        currentReplace = type;
                        switch (type) 
                        {
                            case "leader":
                                $(".member .str").css("color", "<?= $team->colour; ?>");
                                $(".member .int").css("color", "<?= $team->colour; ?>");
                                $(".memberTitle .str").css("color", "<?= $team->colour; ?>");
                                $(".memberTitle .int").css("color", "<?= $team->colour; ?>");
                                break;
                            case "general":
                                $(".member .str").css("color", "<?= $team->colour; ?>");
                                $(".member .spd").css("color", "<?= $team->colour; ?>");
                                $(".memberTitle .str").css("color", "<?= $team->colour; ?>");
                                $(".memberTitle .spd").css("color", "<?= $team->colour; ?>");
                                break;
                            case "accountant":
                                $(".member .int").css("color", "<?= $team->colour; ?>");
                                $(".member .bus").css("color", "<?= $team->colour; ?>");
                                $(".memberTitle .int").css("color", "<?= $team->colour; ?>");
                                $(".memberTitle .bus").css("color", "<?= $team->colour; ?>");
                                break;
                            case "diplomat":
                                $(".member .bus").css("color", "<?= $team->colour; ?>");
                                $(".member .cha").css("color", "<?= $team->colour; ?>");
                                $(".memberTitle .bus").css("color", "<?= $team->colour; ?>");
                                $(".memberTitle .cha").css("color", "<?= $team->colour; ?>");
                                break;
                            case "speaker":
                                $(".member .cha").css("color", "<?= $team->colour; ?>");
                                $(".member .spd").css("color", "<?= $team->colour; ?>");
                                $(".memberTitle .cha").css("color", "<?= $team->colour; ?>");
                                $(".memberTitle .spd").css("color", "<?= $team->colour; ?>");
                                break;
                            default:
                                break;
                        }
                        $(this).addClass("buttonSelected");
                        $(".member").addClass("memberSelect");
                        $("#members_Tab").click();
                    }
                });

                $(document).on("click", ".memberSelect", function (event)
                {
                    $.ajax(
                    {
                        type: 'POST',
                        url: 'replace-leadership.php',
                        dataType: "json",
                        data: 
                        {
                            type: currentReplace,
                            teamID: <?php echo $team->ID; ?>,
                            npcID: $(this).data("id")
                        },
                        success: function(response) 
                        {
                            $("#loyaltyStat .metricValue").text(response.loyalty);
                            $("#leadershipStat .metricValue").text(response.leadership);
                            $("#stabilityStat .metricValue").text(response.stability);

                            let card = $(".gangRoleCard[data-role='" + currentReplace + "']");

                            switch (currentReplace) 
                            {
                                case "leader":
                                    $(card).find(".gangRoleStat[data-stat='str']").children().last().text(response.npc.strength);
                                    $(card).find(".gangRoleStat[data-stat='int']").children().last().text(response.npc.intelligence);
                                    break;
                                case "general":
                                    $(card).find(".gangRoleStat[data-stat='str']").children().last().text(response.npc.strength);
                                    $(card).find(".gangRoleStat[data-stat='spd']").children().last().text(response.npc.speed);
                                    break;
                                case "accountant":
                                    $(card).find(".gangRoleStat[data-stat='int']").children().last().text(response.npc.intelligence);
                                    $(card).find(".gangRoleStat[data-stat='bus']").children().last().text(response.npc.business);
                                    break;
                                case "diplomat":
                                    $(card).find(".gangRoleStat[data-stat='bus']").children().last().text(response.npc.business);
                                    $(card).find(".gangRoleStat[data-stat='cha']").children().last().text(response.npc.charisma);
                                    break;
                                case "speaker":
                                    $(card).find(".gangRoleStat[data-stat='cha']").children().last().text(response.npc.charisma);
                                    $(card).find(".gangRoleStat[data-stat='spd']").children().last().text(response.npc.speed);
                                    break;
                                default:
                                    break;
                            }
                            $(card).find(".gangRoleStat[data-stat='loy']").children().last().text(response.npc.loyalty);
                            $(card).find(".gangRoleName").text(response.npc.name);
                            $("#leadership_tab").click();
                            $(".replaceLeadership").removeClass("buttonSelected");
                            $(".member").removeClass("memberSelect");
                            $(".member div").css("color", "#FFFFFF");
                            $(".memberTitle div").css("color", "#FFFFFF");
                        }
                    });
                });

                function changeGangName (newName)
                {
                    $.ajax(
                    {
                        type: 'POST',
                        url: 'change-gang-name.php',
                        dataType: "json",
                        data: 
                        {
                            newName: newName,
                            teamID: <?php echo $team->ID; ?>
                        },
                        success: function(response) 
                        {
                            $(".renameGang").removeClass("buttonSelected");
                            $("#gangName").val(response.newName);
                            $("#gangName").prev().text(response.newName);
                            $("#gangName").addClass("hidden");
                            $("#gangName").prev().removeClass("hidden");
                        }
                    });
                }
            </script>
            <div class="footer"></div>
        </div>
        <script>
            
        </script>
    </div>
</body>