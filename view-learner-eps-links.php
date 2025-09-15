<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addLink'] == 'addLink') 
{
    $name = isset($_POST['name']) ? $_POST['name'] : "";
    $url = isset($_POST['url']) ? $_POST['url'] : "";

    $inserted = $scdb->insert("eps_learner_course_links",
    [
        "name" => $name,
        "url" => $url,
        "learnerCourseID" => $learnerCourse->ID,
        "addedAt" => time(),
        "addedBy" => $auid
    ]);
}

$links = $scdb->get_results("SELECT * FROM eps_learner_course_links WHERE learnerCourseID = '" . $learnerCourse->ID . "';");

?>

<div class="row mt-2">
    <div class="col-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title d-flex justify-content-between">Links</h4>
                <div class="table-responsive mt-40">
                    <table id="learnerLinksTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>URL</th>
                                <th>Added At</th>
                                <th>Added By</th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                foreach ($links as $link)
                                {
                                    $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $link->addedBy . "';");
                            ?>
                                    <tr>
                                        <td><?= $link->name; ?></td>
                                        <td><?= $link->url; ?></td>
                                        <td><?= date("jS F Y", $link->addedAt); ?></td>
                                        <td><?= $user->firstName . " " . $user->lastName; ?></td>
                                        <td class="d-flex">
                                            <a href="del-eps-learner-course-link.php?id=<?= $link->ID; ?>&cid=<?= $learnerCourse->ID; ?>" title="Delete Link"><i class="fas fa-trash-alt ml-1 fa-lg" style="color: red;"></i></a>
                                        </td>
                                    </tr>
                            <?php
                                } 

                                if (!is_array($links))
                                {
                            ?>
                                    <tr>
                                        <td colspan="5" class="text-center">There are currently no links for this learner's course.</td>
                                    </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <?php
            if ($aul != 22)
            {
        ?>
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title section_title">Create Link</h4>
                        <form method="POST">
                            <hr class="mt-2 mb-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center"><strong>Name</strong></div>
                                <div class="col-8">
                                    <input type="text" name="name" class="form-control" placeholder="Link Name">
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center"><strong>URL</strong></div>
                                <div class="col-8">
                                    <input type="text" name="url" class="form-control" placeholder="Link URL">
                                </div>
                            </div>
                            <hr class="my-0">
                            <button type="submit" class="btn btn-md btn-success" name="addLink" value="addLink">Create Link</button>
                        </form>
                    </div>
                </div>
        <?php
            }
        ?>
    </div>
</div>

<script>
    $(document).ready(function() 
    {
        var table = $('#learnerLinksTable').DataTable(
        {
            "order": 
            [
                [0, 'asc']
            ],
            "displayLength": 25
        });
    });
</script>