<?php
include 'load.php';

$groupID = isset($_GET['id']) ? addslashes($_GET['id']) : 0;

$group = $scdb->get_row("SELECT * FROM initial_assessment_groups WHERE ID = '" . $groupID . "';");

$createdBy = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $group->createdBy . "';");

$assessmentCount = $scdb->get_var("SELECT COUNT(*) FROM initial_assessments WHERE groupID = '" . $group->ID . "';");
$courseCount = $scdb->get_var("SELECT COUNT(*) FROM course_initial_assessments WHERE assessmentGroupID = '" . $group->ID . "';");

$assessments = $scdb->get_results("SELECT * FROM initial_assessments WHERE groupID = '" . $group->ID . "';");
$connections = $scdb->get_results("SELECT * FROM initial_assessment_links;");

$assessmentMap = [];
foreach ($assessments as $assessment) 
{
    $assessment->connections = [];
    $assessment->depth = null;
    $assessmentMap[$assessment->ID] = $assessment;
}

foreach ($connections as $connection) 
{
    if (isset($assessmentMap[$connection->assessmentID])) 
    {
        $assessmentMap[$connection->assessmentID]->connections[] = (object)
        [
            "ID" => $connection->linksTo,
            "min" => $connection->minScore,
            "max" => $connection->maxScore
        ];
    }
}

$queue = [];
foreach ($assessmentMap as $assessment) 
{
    $hasParent = false;
    foreach ($connections as $connection) 
    {
        if ($connection->linksTo == $assessment->ID) 
        {
            $hasParent = true;
            break;
        }
    }
    
    if (!$hasParent) 
    {
        $assessment->depth = 0;
        $queue[] = $assessment;
    }
}

while (!empty($queue)) 
{
    $current = array_shift($queue);

    foreach ($current->connections as $child) 
    {
        if (isset($assessmentMap[$child->ID])) 
        {
            $child = $assessmentMap[$child->ID];

            // Ensure child's depth is updated correctly
            if ($child->depth === null || $child->depth < $current->depth + 1) 
            {
                $child->depth = $current->depth + 1;
                $queue[] = $child; // Add child to the queue to process further
            }
        }
    }
}

get_header_top();
?>
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Initial Assessment Group</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
            get_topbar();
            get_leftbar();
        ?>

        <div class="page-wrapper">
            <div class="container-fluid">
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $group->name);
                    close_breadcrumbs();
                ?>
                <div class="row mt-1" style="height: 75svh;">
                    <div class="col-4">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#details" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Details</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#links" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Links</span></a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active mt-2" id="details" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Assessment Group Details</h4>
                                        <form method="post">
                                            <hr class="mt-2 mb-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Name</strong></div>
                                                <div class="col-8 d-flex justify-content-end">
                                                    <input type="text" class="form-control" name="name" value="<?= $group->name; ?>" placeholder="Name..." required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Assessments</strong></div>
                                                <div class="col-8 d-flex justify-content-end"><?= $assessmentCount; ?></div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Courses</strong></div>
                                                <div class="col-8 d-flex justify-content-end"><?= $courseCount; ?></div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Created By</strong></div>
                                                <div class="col-8 d-flex justify-content-end"><?= $createdBy; ?></div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Created At</strong></div>
                                                <div class="col-8 d-flex justify-content-end"><?= date("jS M Y", $group->createdAt); ?></div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Last Modified</strong></div>
                                                <div class="col-8 d-flex justify-content-end"><?= date("jS M Y", $group->lastModified); ?></div>
                                            </div>
                                            <hr class="my-0">
                                            <button type="submit" class="btn btn-md btn-info mt-2">Update</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane mt-2" id="links" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Assessment Links</h4>
                                        <hr class="mt-2 mb-0">
                                        <?php
                                            foreach ($assessments as $assessment)
                                            {
                                        ?>
                                                <div class="row py-2">
                                                    <div class="col-8 d-flex align-items-center"><strong><?= $assessment->name; ?></strong></div>
                                                    <div class="col-4 d-flex justify-content-end">
                                                        <a href="view-ia.php?id=<?= $assessment->ID; ?>"><i class="fas fa-lg fa-search"></i></a>
                                                    </div>
                                                </div>
                                        <?php 
                                                $connections = $scdb->get_results("SELECT l.ID, ia.name, l.minScore, l.maxScore FROM initial_assessment_links l LEFT JOIN initial_assessments ia ON l.linksTo = ia.ID WHERE l.assessmentID = '" . $assessment->ID . "';");
                                                if (is_array($connections))
                                                {
                                        ?>
                                                    <div class="connections mb-2">
                                        <?php
                                                }
                                                
                                                foreach ($connections as $connection)
                                                {
                                        ?>
                                                    <div class="row align-items-center py-1">
                                                        <div class="col-5 d-flex align-items-center"><i class="fas fa-lg fa-link mr-2"></i><strong><?= $connection->name; ?></strong></div>
                                                        <div class="col-3 d-flex align-items-center">
                                                            <input type="number" id="min_<?= $connection->ID; ?>" class="form-control" placeholder="Min Score..." min="0" max="100" value="<?= $connection->minScore; ?>">
                                                        </div>
                                                        <div class="col-3 d-flex align-items-center">
                                                            <input type="number" id="max_<?= $connection->ID; ?>" class="form-control" placeholder="Max Score..." min="0" max="100" value="<?= $connection->maxScore; ?>">
                                                        </div>
                                                        <div class="col-1 d-flex align-items-center">
                                                            <i class="fas fa-lg fa-trash removeLink" id="remove_<?= $connection->ID; ?>"></i>
                                                        </div>
                                                    </div>
                                        <?php
                                                }
                                                
                                                if (is_array($connections))
                                                {
                                        ?>
                                                    </div>
                                        <?php
                                                }
                                        ?>
                                                <hr class="my-0">
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="visualiser" id="visualiser">
                            <canvas id="connections"></canvas>
                            <?php 
                                $assessmentColumns = [];
                                foreach ($assessments as $index => $assessment)
                                {
                                    $left = ($assessment->depth * 250) + 10;
                                    $top = ($assessmentColumns[$assessment->depth] * 150) + 10;
                                    $assessmentColumns[$assessment->depth] += 1;

                                    $scoring = $assessment->scoring == 1 ? "Static" : "Progressive";
                            ?>
                                    <div class="assessment" id="<?= $assessment->ID; ?>" data-connections='<?= json_encode($assessment->connections); ?>' style="left: <?= $left; ?>px; top: <?= $top; ?>px;">
                                        <div>
                                            <div class="assessmentTitle"><strong><?= $assessment->name; ?></strong></div>
                                            <div class="assessmentScoring">Scoring: <?= $scoring; ?></div>
                                            <div class="assessmentScoring">Taken: 24 Times</div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-end">
                                            <a href="#"><i class="fas fa-lg fa-link" style="color: #339933"></i></a>
                                            <a href="#"><i class="fas fa-lg fa-search ml-2"></i></a>
                                        </div>
                                    </div>
                            <?php 
                                } 
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function () 
            {
                const container = $('#visualiser');
                const canvas = $('#connections')[0];
                const ctx = canvas.getContext('2d');

                const cardWidth = 200;
                const cardHeight = 100;
                
                canvas.width = container.width();
                canvas.height = container.height();

                function drawConnections() 
                {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    $('.assessment').each(function () 
                    {
                        const card = $(this);
                        const connections = JSON.parse(card.attr('data-connections'));
                        const cardOffset = card.offset();
                        const cardCenter = 
                        {
                            x: cardOffset.left + cardWidth / 2 - container.offset().left,
                            y: cardOffset.top + cardHeight / 2 - container.offset().top
                        };

                        connections.forEach(conn => 
                        {
                            const target = $(`#${conn.ID}`);
                            let distance = 20;
                            let arrowSize = 6;
                            if (target.length) 
                            {
                                const targetOffset = target.offset();
                                const targetCenter = 
                                {
                                    x: targetOffset.left + target.width() / 2 - container.offset().left,
                                    y: targetOffset.top + target.height() / 2 - container.offset().top
                                };
                                let line = getEdgeIntersection(cardCenter.x, cardCenter.y, targetCenter.x, targetCenter.y);

                                ctx.beginPath();
                                
                                // Line
                                ctx.moveTo(line.startX, line.startY);
                                ctx.lineTo(line.endX, line.endY);
                                ctx.strokeStyle = '#000';
                                ctx.lineWidth = 2;
                                ctx.stroke();

                                // Text
                                let midX = (line.startX + line.endX) / 2;
                                let midY = (line.startY + line.endY) / 2;
                                let angle = Math.atan2(line.endY - line.startY, line.endX - line.startX);
                                let textAngle = angle;

                                let angleDeg = angle * (180 / Math.PI);

                                if (angleDeg > 90 || angleDeg < -90) 
                                {
                                    textAngle += Math.PI;
                                    distance = -distance;
                                }

                                let offsetX = Math.cos(angle + Math.PI / 2) * distance;
                                let offsetY = Math.sin(angle + Math.PI / 2) * distance;

                                ctx.save();

                                let text = `${conn.min}-${conn.max}%`;
                                if (conn.min == 0) text = "<" + conn.max + "%";
                                if (conn.max == 100) text = ">" + conn.min + "%";

                                ctx.font = '12px Arial';
                                ctx.fillStyle = '#000';
                                ctx.textAlign = "center";
                                ctx.translate(midX + offsetX, midY + offsetY);
                                ctx.rotate(textAngle);
                                ctx.fillText(text, 0, 0);
                                ctx.restore();

                                // Arrow
                                ctx.save();

                                ctx.translate(line.endX, line.endY);
                                ctx.rotate(angle);

                                ctx.beginPath();
                                ctx.moveTo(0, 0);
                                ctx.lineTo(-arrowSize, -arrowSize / 2);
                                ctx.lineTo(-arrowSize, arrowSize / 2);
                                ctx.closePath();

                                ctx.fillStyle = "black";
                                ctx.fill();
                                ctx.stroke();

                                ctx.restore();
                            }
                        });
                    });
                }
            
			    drawConnections();

                $('.assessment').draggable(
                {
                    containment: '#visualiser',
                    drag: drawConnections,
                    stop: drawConnections
                });

                function getEdgeIntersection(x1, y1, x2, y2) 
                {
                    const minStartX = x1 - cardWidth / 2;
                    const maxStartX = x1 + cardWidth / 2;
                    const minStartY = y1 - cardHeight / 2;
                    const maxStartY = y1 + cardHeight / 2;

                    const minEndX = x2 - cardWidth / 2;
                    const maxEndX = x2 + cardWidth / 2;
                    const minEndY = y2 - cardHeight / 2;
                    const maxEndY = y2 + cardHeight / 2;
                    
                    let angle = Math.atan2(y2 - y1, x2 - x1);
                    let stepX = Math.cos(angle);
                    let stepY = Math.sin(angle);

                    let checkX = x1;
                    let checkY = y1;

                    while (checkX >= minStartX && checkX <= maxStartX && checkY >= minStartY && checkY <= maxStartY)
                    {
                        checkX += stepX;
                        checkY += stepY;
                    }

                    let startX = checkX;
                    let startY = checkY;

                    while (!(checkX >= minEndX && checkX <= maxEndX && checkY >= minEndY && checkY <= maxEndY))
                    {
                        checkX += stepX;
                        checkY += stepY;
                    }

                    return { 
                        startX: startX, 
                        startY: startY,
                        endX: checkX, 
                        endY: checkY 
                    };
                }
            });
        </script>

        <style>
            #visualiser 
            {
                position: relative;
                width: 100%;
                height: 100%;
                border: 1px solid #ccc;
                border-radius: 10px;
                overflow: hidden;

                background-color:rgb(242, 245, 209);
                background-size: 3% 3%;
                background-image: radial-gradient(circle, rgb(149, 155, 79) 1px, rgb(242, 245, 209) 1px);
            }

            #visualiser .assessment 
            {
                position: absolute;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                width: 200px;
                height: 100px;
                background-color: #FFFFFF;
                border-radius: 5px;
                box-shadow: 0px 2px 4px 0px #00000099;
                box-sizing: border-box;
                padding: 5px;
                cursor: grab;
                text-align: center;
            }

            #visualiser .assessment .assessmentTitle
            {
                width: 100%;
                line-height: 18px;
                font-size: 16px;
                text-align: start;

                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            #visualiser .assessment .assessmentScoring
            {
                width: 100%;
                line-height: 18px;
                font-size: 14px;
                color: #555555;
                text-align: start;
            }

            .connections
            {
                background-color: #EEEEEE;
                border-radius: 5px;
                padding: 0px 5px;
            }

            .connections:empty
            {
                display: none;
            }

            .removeLink:hover
            {
                cursor: pointer;
                color: #993333;
            }
            
            canvas 
            {
                position: absolute;
                top: 0;
                left: 0;
                pointer-events: none;
            }
        </style>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>
<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->
<!-- Bootstrap popper Core JavaScript -->
<script src="assets/node_modules/popper/popper.min.js"></script>
<script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
<!--Wave Effects -->
<script src="dist/js/waves.js"></script>
<!--Menu sidebar -->
<script src="dist/js/sidebarmenu.js"></script>
<!--Custom JavaScript -->
<script src="dist/js/custom.min.js"></script>
</body>

</html>