<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerID = $scdb->get_var("SELECT learnerID FROM learner_accounts WHERE ID = " . $lid);
$course = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$courseID = $course->courseID;

$resources = $scdb->get_results("SELECT * FROM eps_course_resources WHERE courseID = '" . $courseID . "' AND active = 1;");
$links = $scdb->get_results("SELECT * FROM eps_course_links WHERE courseID = '" . $courseID . "';");
$learnerLinks = $scdb->get_results("SELECT * FROM eps_learner_course_links WHERE learnerCourseID = '" . $course->ID . "';");

get_header_top();
?>

<!-- END OF PAGE HEAD FILES -->
<?php
get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php
            get_topbar();
        ?>
        <div class="page-wrapper">
            <div class="row mt-2">
                <div class="col-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title d-flex justify-content-between">Materials</h4>
                            <table id="materialsTable" class="table display table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Files</th>
                                        <th>Tags</th>
                                        <th>Added</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        foreach ($resources as $resource) 
                                        {
                                            $tags = unserialize($resource->tags);
                                            if (!is_array($tags)) {
                                                $tags = [];
                                            }
                                            $tagList = "";
                                            foreach ($tags as $key => $tag)
                                            {
                                                if ($key >= 1)
                                                {
                                                    $tagList .= ", ";
                                                }
                                                $tagName = $scdb->get_var("SELECT name FROM resource_tags WHERE ID = '" . $tag . "';");
                                                $tagList .= $tagName;
                                            }
                                    ?>
                                            <tr>
                                                <td>
                                                    <a href="#" class="viewFile" data-path="<?= $resource->filePath; ?>"><?= $resource->name; ?></a>
                                                </td>
                                                <td><?= $tagList != "" ? $tagList : "No Tags"; ?></td>
                                                <td><?= date("jS F Y", $resource->time); ?></td>
                                            </tr>
                                    <?php
                                        } 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title d-flex justify-content-between">Links</h4>
                            <hr class="mt-2 mb-0">
                            <?php
                            if (is_array($links)){
                                foreach ($links as $link)
                                {
                            ?>
                                    <div class="row py-2">
                                        <div class="col">
                                            <strong><a href="<?= $link->url; ?>"><?= $link->name; ?></a></strong>
                                        </div>
                                        <div class="col text-right">
                                            <?= $link->url; ?>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                            <?php
                                }
                            }
                            if (is_array($learnerLinks)) {
                                foreach ($learnerLinks as $link)
                                {
                            ?>
                                    <div class="row py-2">
                                        <div class="col">
                                            <strong><a href="<?= $link->url; ?>"><?= $link->name; ?></a></strong>
                                        </div>
                                        <div class="col text-right">
                                            <?= $link->url; ?>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                            <?php
                                }
                                if (!is_array($links) && !is_array($learnerLinks))
                                {
                            ?>
                                    <div class="row py-2 text-center">
                                        This course does not have any external links available.
                                    </div>
                                    <hr class="my-0">
                            <?php
                                }
                            }
                            ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).on("click", ".viewFile", function() 
        {
            let filepath = $(this).data("path");

            $.ajax(
            {
                type: 'POST',
                url: 'create-file-pointer.php',
                data: 
                {
                    filepath: filepath
                },
                success: function(code) 
                {
                    $(location).attr('href', "file-viewer.php?id=" + code);
                }
            });
        });
    </script>

    <script>
        $('#materialsTable').DataTable(
        {
            "order": 
            [
                [0, 'asc']
            ],
            "displayLength": 25
        });
    </script>

    <style>
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border: none;
        }

        .card-title {
            font-weight: bold;
        }

        .card-text .label {
            font-weight: bold;
        }

        .delete-otj-record {
            cursor: pointer;
        }

        /* Ensure proper word wrapping */
        #recorded-training-table td {
            word-wrap: break-word;
            white-space: normal;
            max-width: 150px;
            /* Set a max width to prevent overflow */
        }

        #recorded-training-table .table-responsive {
            overflow-x: auto;
        }
    </style>
</body>

</html>