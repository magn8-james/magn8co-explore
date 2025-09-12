<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_usertype'] == 'add_usertype') {
    $inserted = $scdb->insert('user_levels', ['userType' => $_POST['usertype']]);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_fileType'] == 'add_fileType') {
    $inserted = $scdb->insert('file_types', ['type' => $_POST['fileType'], 'learnerRequired' => $_POST['learnerRequired']]);
    header('Location: #file_types');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_register'] == 'add_register') {
    $inserted = $scdb->insert('register_sessions', ['regSession' => $_POST['regSession']]);
    header('Location: #registers');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_eps_register'] == 'add_eps_register') {
    $inserted = $scdb->insert('eps_session_types', 
    [
        'name' => $_POST['type']
    ]);
    header('Location: #epsRegisters');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addEPSCriteriaType'] == 'addEPSCriteriaType') {
    $inserted = $scdb->insert('eps_criteria_types', 
    [
        'type' => $_POST['type']
    ]);
    header('Location: #epsCriteriaTypes');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_activity'] == 'add_activity') {
    $inserted = $scdb->insert('activity_types', ['name' => $_POST['activity']]);
    header('Location: #activities');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_sector'] == 'add_sector') {
    $inserted = $scdb->insert('sectors', ['name' => $_POST['type']]);
    header('Location: #sectors');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_location'] == 'add_location') {
    $inserted = $scdb->insert('locations', ['location' => $_POST['type']]);
    header('Location: #locations');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_rejection'] == 'add_rejection') {
    $inserted = $scdb->insert('rejection_reasons', ['name' => $_POST['type']]);
    header('Location: #rejections');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_qual'] == 'add_qual') {
    $inserted = $scdb->insert('additional_quals', ['name' => $_POST['name']]);
    header('Location: #qualifications');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_source'] == 'add_source') {
    $inserted = $scdb->insert('source_types', ['source_type' => $_POST['source']]);
    header('Location: #source_categories');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_reason'] == 'add_reason') {
    $inserted = $scdb->insert('archive_reasons', ['reason' => $_POST['reason']]);
    header('Location: #archive_reasons');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_status'] == 'add_status') {
    $inserted = $scdb->insert('interview_status', ['status' => $_POST['status']]);
    header('Location: #interview_status');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_department'] == 'add_department') {
    $inserted = $scdb->insert('user_department', ['department' => $_POST['department']]);
    header('Location: #departments');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_coverage'] == 'add_coverage') {
    $inserted = $scdb->insert('coverages', ['name' => $_POST['coverageName']]);
    header('Location: #coverages');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_sub'] == 'add_sub') {
    $inserted = $scdb->insert('funder_categories', ['status' => $_POST['sub-category']]);
    header('Location: #funder_categories');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_stage'] == 'add_stage') {
    $inserted = $scdb->insert('job_stages', ['stage' => $_POST['stage']]);
    header('Location: #job_stages');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_employer_role'] == 'add_employer_role') {
    $inserted = $scdb->insert('employer_roles', ['roleName' => $_POST['roleName']]);
    header('Location: #employer_staff_roles');
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_tag'] == 'add_tag') {
    $inserted = $scdb->insert('tags', ['name' => $_POST['tagName']]);
    header('Location: #task_tags');
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_resourceTag'] == 'add_resourceTag') {
    $inserted = $scdb->insert('resource_tags', ['name' => $_POST['tagName']]);
    header('Location: #resource_tags');
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_employer_review_status'] == 'add_employer_review_status') {
    $inserted = $scdb->insert('employer_review_statuses', ['status' => $_POST['status']]);
    header('Location: #employer_review_statuses');
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_eps_completion_grade'] == 'add_eps_completion_grade') {
    $inserted = $scdb->insert('eps_completion_grades', ['grade' => $_POST['grade']]);
    header('Location: #eps_completion_grades');
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_eps_course_status'] == 'add_eps_course_status') {
    $inserted = $scdb->insert('eps_course_statuses', ['status' => $_POST['status']]);
    header('Location: #eps_course_statuses');
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_eps_ticket_types'] == 'add_eps_ticket_types') {
    $inserted = $scdb->insert('internal_ticket_types', ['name' => $_POST['type']]);
    header('Location: #epsTicketTypes');
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">System Settings</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">System Settings</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">System Settings</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">User Types</h4>
                                <h6 class="card-subtitle mt-4">Add a user type below to be used when adding new users.
                                </h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>User Type*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="usertype" class="form-control" id="usertype" placeholder="User Type" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_usertype" value="add_usertype" class="btn btn-info btn-lg waves-effect waves-light">Add User
                                                    Type</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added User Types</b></h4>

                                        <table width="100%">
                                            <?php
                                            $uts = $scdb->get_results("SELECT * FROM user_levels ORDER BY userType ASC");
                                            foreach ($uts as $ut) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $ut->userType; ?></td>
                                                    <td align="center">
                                                        <a href="edit-priveleges.php?utid=<?php echo $ut->ID; ?>" title="Edit Priveleges"><i class="fas fa-pencil-alt fa-lg"></i></a>
                                                        <?php
                                                        if ($ut->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=user_levels&id=<?php echo $ut->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Type"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=user_levels&id=<?php echo $ut->ID; ?>&origin=system-settings" style="color: red;" title="Activate Type"><i class="fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="departments">
                            <div class="card-body">
                                <h4 class="card-title section_title">Departments</h4>
                                <h6 class="card-subtitle mt-4">Add a department below to be used when adding new users.
                                </h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Department*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="department" class="form-control" id="usertype" placeholder="Department" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_department" value="add_department" class="btn btn-info btn-lg waves-effect waves-light">Add
                                                    Department</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Departments</b></h4>

                                        <table width="100%">
                                            <?php
                                            $uts = $scdb->get_results("SELECT * FROM user_department ORDER BY department ASC");
                                            foreach ($uts as $ut) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $ut->department; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($ut->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=user_department&id=<?php echo $ut->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Type"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=user_department&id=<?php echo $ut->ID; ?>&origin=system-settings" style="color: red;" title="Activate Type"><i class="fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="file_types">
                            <div class="card-body">
                                <h4 class="card-title section_title">File Types</h4>
                                <h6 class="card-subtitle mt-4">Add a file type below to be used uploading documents.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>File Type*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="fileType" class="form-control" id="supplier" placeholder="File Type" required>
                                                </div>
                                            </div>
                                            <div class="form-group row mt-3">
                                                <label for="learnerRequired" class="mb-0">Required for learners:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <select name="learnerRequired" class="form-control" required>
                                                        <option value="">--- Please Select ---</option>
                                                        <option value="0">No</option>
                                                        <option value="1">Yes</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_fileType" value="add_fileType" class="btn btn-info btn-lg waves-effect waves-light">Add File Type</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added File Types</b></h4>
                                        <table width="100%">
                                            <?php
                                            $sts = $scdb->get_results("SELECT * FROM file_types ORDER BY type ASC");
                                            foreach ($sts as $st) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $st->type; ?></td>
                                                    <td><?php echo $st->learnerRequired == 1 ? "Required" : null; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($st->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=file_types&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate File Type"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=file_types&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate File Type"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="task_tags">
                            <div class="card-body">
                                <h4 class="card-title section_title">Task Tags</h4>
                                <h6 class="card-subtitle mt-4">Add a tag below to be applied to learner tasks.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Tag Name *</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="tagName" class="form-control" placeholder="Tag Name" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_tag" value="add_tag" class="btn btn-info btn-lg waves-effect waves-light">Add Tag</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Tags</b></h4>
                                        <table width="100%">
                                            <?php 
                                                $tags = $scdb->get_results("SELECT * FROM tags ORDER BY name ASC");
                                                foreach($tags as $tag)
                                                {
                                            ?>
                                                    <tr>
                                                        <td width="90%"><?php echo $tag->name;?></td>
                                                        <td align="center">
                                                            <?php 
                                                                if($tag->active == 1)
                                                                {
                                                            ?>
                                                                    <a href="toggle-item.php?table=tags&id=<?php echo $tag->ID;?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Tag"><i class="fas fa-check-circle fa-lg"></i></a>
                                                            <?php 
                                                                } 
                                                                else 
                                                                {
                                                            ?>
                                                                    <a href="toggle-item.php?table=tags&id=<?php echo $tag->ID;?>&origin=system-settings" style="color: red;" title="Activate Tag"><i class="fas fas fa-ban fa-lg"></i></a>
                                                            <?php 
                                                                } 
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" class="hrs"></td>
                                                    </tr>
                                            <?php 
                                                } 
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="resource_tags">
                            <div class="card-body">
                                <h4 class="card-title section_title">Resource Tags</h4>
                                <h6 class="card-subtitle mt-4">Add a tag below to be applied to documents in the resource center.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Tag Name *</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="tagName" class="form-control" placeholder="Tag Name" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_resourceTag" value="add_resourceTag" class="btn btn-info btn-lg waves-effect waves-light">Add Tag</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Tags</b></h4>
                                        <table width="100%">
                                            <?php 
                                                $tags = $scdb->get_results("SELECT * FROM resource_tags ORDER BY name ASC");
                                                foreach($tags as $tag)
                                                {
                                            ?>
                                                    <tr>
                                                        <td width="90%"><?php echo $tag->name;?></td>
                                                        <td align="center">
                                                            <?php 
                                                                if($tag->active == 1)
                                                                {
                                                            ?>
                                                                    <a href="toggle-item.php?table=resource_tags&id=<?php echo $tag->ID;?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Tag"><i class="fas fa-check-circle fa-lg"></i></a>
                                                            <?php 
                                                                } 
                                                                else 
                                                                {
                                                            ?>
                                                                    <a href="toggle-item.php?table=resource_tags&id=<?php echo $tag->ID;?>&origin=system-settings" style="color: red;" title="Activate Tag"><i class="fas fas fa-ban fa-lg"></i></a>
                                                            <?php 
                                                                } 
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" class="hrs"></td>
                                                    </tr>
                                            <?php 
                                                } 
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="eps_course_statuses">
                            <div class="card-body">
                                <h4 class="card-title section_title">Course Statuses</h4>
                                <h6 class="card-subtitle mt-4">Add a course status below to be used when tracking a course.
                                </h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Status*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="status" class="form-control" placeholder="Status name" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_eps_course_status" value="add_eps_course_status" class="btn btn-info btn-lg waves-effect waves-light">Add Status</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Statuses</b></h4>

                                        <table width="100%">
                                            <?php
                                            $sts = $scdb->get_results("SELECT * FROM eps_course_statuses ORDER BY status ASC");
                                            foreach ($sts as $st) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $st->status; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($st->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=eps_course_statuses&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Grade"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=eps_course_statuses&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate Grade"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="interview_status">
                            <div class="card-body">
                                <h4 class="card-title section_title">Interview Statuses</h4>
                                <h6 class="card-subtitle mt-4">Add a status below to be used when managing interviews.
                                </h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Status*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="status" class="form-control" id="supplier" placeholder="Status Name" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_status" value="add_status" class="btn btn-info btn-lg waves-effect waves-light">Add
                                                    Status</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Statuses</b></h4>

                                        <table width="100%">
                                            <?php
                                            $sts = $scdb->get_results("SELECT * FROM interview_status ORDER BY status ASC");
                                            foreach ($sts as $st) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $st->status; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($st->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=interview_status&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Status"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=interview_status&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate Status"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="employer_review_statuses">
                            <div class="card-body">
                                <h4 class="card-title section_title">Employer Review Statuses</h4>
                                <h6 class="card-subtitle mt-4">Add a status below to be used when completing a review.
                                </h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Status*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="status" class="form-control" placeholder="Status Name" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_employer_review_status" value="add_employer_review_status" class="btn btn-info btn-lg waves-effect waves-light">Add Status</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Statuses</b></h4>

                                        <table width="100%">
                                            <?php
                                            $sts = $scdb->get_results("SELECT * FROM employer_review_statuses ORDER BY status ASC");
                                            foreach ($sts as $st) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $st->status; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($st->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=employer_review_statuses&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Status"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=employer_review_statuses&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate Status"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="eps_completion_grades">
                            <div class="card-body">
                                <h4 class="card-title section_title">Completion Grades</h4>
                                <h6 class="card-subtitle mt-4">Add a completion grade below to be used when completing a course.
                                </h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Grade*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="grade" class="form-control" placeholder="Grade name" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_eps_completion_grade" value="add_eps_completion_grade" class="btn btn-info btn-lg waves-effect waves-light">Add Grade</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Grades</b></h4>

                                        <table width="100%">
                                            <?php
                                            $sts = $scdb->get_results("SELECT * FROM eps_completion_grades ORDER BY grade ASC");
                                            foreach ($sts as $st) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $st->grade; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($st->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=eps_completion_grades&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Grade"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=eps_completion_grades&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate Grade"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="funder_categories">
                            <div class="card-body">
                                <h4 class="card-title section_title">Funding Sub-Categories</h4>
                                <h6 class="card-subtitle mt-4">Add a sub-category below to be used when managing funders.
                                </h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Sub-Category*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="sub-category" class="form-control" id="funder-category" placeholder="Sub-Category" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_sub" value="add_sub" class="btn btn-info btn-lg waves-effect waves-light">Add
                                                    Sub-Category</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Sub-Categories</b></h4>

                                        <table width="100%">
                                            <?php
                                            $sts = $scdb->get_results("SELECT * FROM funder_categories ORDER BY status ASC");
                                            foreach ($sts as $st) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $st->status; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($st->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=funder_categories&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Status"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=funder_categories&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate Status"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="source_categories">
                            <div class="card-body">
                                <h4 class="card-title section_title">Source Categories</h4>
                                <h6 class="card-subtitle mt-4">Add a source category below to be used when managing lead
                                    sources.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Sources*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="source" class="form-control" id="supplier" placeholder="Source Type" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_source" value="add_source" class="btn btn-info btn-lg waves-effect waves-light">Add Source
                                                    Type</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Source Type</b></h4>

                                        <table width="100%">
                                            <?php
                                            $sts = $scdb->get_results("SELECT * FROM source_types ORDER BY source_type ASC");
                                            foreach ($sts as $st) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $st->source_type; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($st->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=source_types&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Source Type"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=source_types&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate Source Type"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="registers">
                            <div class="card-body">
                                <h4 class="card-title section_title">Register Session Types</h4>
                                <h6 class="card-subtitle mt-4">Add a session type below to be used within the Registers.
                                </h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Session Name*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="regSession" class="form-control" id="supplier" placeholder="eg. Morning" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_register" value="add_register" class="btn btn-info btn-lg waves-effect waves-light">Add Session
                                                    Type</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Session Types</b></h4>

                                        <table width="100%">
                                            <?php
                                            $sts = $scdb->get_results("SELECT * FROM register_sessions ORDER BY regSession ASC");
                                            foreach ($sts as $st) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $st->regSession; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($st->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=register_sessions&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Register Session"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=register_sessions&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate Register Session"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="epsRegisters">
                            <div class="card-body">
                                <h4 class="card-title section_title">E-Portfolio Session Types</h4>
                                <h6 class="card-subtitle mt-4">Add a session type below to be used for E-portfolio Registers.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Session Type*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="type" class="form-control" placeholder="Session Type" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_eps_register" value="add_eps_register" class="btn btn-info btn-lg waves-effect waves-light">Add Session Type</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Session Types</b></h4>
                                        <table width="100%">
                                            <?php
                                                $sts = $scdb->get_results("SELECT * FROM eps_session_types ORDER BY name ASC;");
                                                foreach ($sts as $st) 
                                                {
                                            ?>
                                                    <tr>
                                                        <td width="90%"><?php echo $st->name; ?></td>
                                                        <td align="center">
                                                            <?php
                                                                if ($st->active == 1) 
                                                                {
                                                            ?>
                                                                    <a href="toggle-item.php?table=eps_session_types&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Session Type"><i class="fas fa-check-circle fa-lg"></i></a>
                                                            <?php
                                                                } 
                                                                else 
                                                                {
                                                            ?>
                                                                    <a href="toggle-item.php?table=eps_session_types&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate Session Type"><i class="fas fas fa-ban fa-lg"></i></a>
                                                            <?php
                                                                }
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" class="hrs"></td>
                                                    </tr>
                                            <?php
                                                }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="epsCriteriaTypes">
                            <div class="card-body">
                                <h4 class="card-title section_title">E-Portfolio Criteria Types</h4>
                                <h6 class="card-subtitle mt-4">Add a criteria type below to be used for E-portfolio Criteria.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Criteria Type*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="type" class="form-control" placeholder="Criteria Type" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="addEPSCriteriaType" value="addEPSCriteriaType" class="btn btn-info btn-lg waves-effect waves-light">Add Criteria Type</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Criteria Types</b></h4>
                                        <table width="100%">
                                            <?php
                                                $epsCriteriaTypes = $scdb->get_results("SELECT * FROM eps_criteria_types ORDER BY `type` ASC;");
                                                foreach ($epsCriteriaTypes as $epsCriteriaType) 
                                                {
                                            ?>
                                                    <tr>
                                                        <td width="90%"><?php echo stripslashes($epsCriteriaType->type); ?></td>
                                                        <td align="center">
                                                            <?php
                                                                if ($epsCriteriaType->active == 1) 
                                                                {
                                                            ?>
                                                                    <a href="toggle-item.php?table=eps_criteria_types&id=<?php echo $epsCriteriaType->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Criteria Type"><i class="fas fa-check-circle fa-lg"></i></a>
                                                            <?php
                                                                } 
                                                                else 
                                                                {
                                                            ?>
                                                                    <a href="toggle-item.php?table=eps_criteria_types&id=<?php echo $epsCriteriaType->ID; ?>&origin=system-settings" style="color: red;" title="Activate Criteria Type"><i class="fas fas fa-ban fa-lg"></i></a>
                                                            <?php
                                                                }
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" class="hrs"></td>
                                                    </tr>
                                            <?php
                                                }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="epsTicketTypes">
                            <div class="card-body">
                                <h4 class="card-title section_title">E-Portfolio Ticket Types</h4>
                                <h6 class="card-subtitle mt-4">Add a ticket type below to be used for E-portfolio Tickets.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Ticket Type*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="type" class="form-control" placeholder="Ticket Type" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_eps_ticket_types" value="add_eps_ticket_types" class="btn btn-info btn-lg waves-effect waves-light">Add Ticket Type</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Ticket Types</b></h4>
                                        <table width="100%">
                                            <?php
                                                $sts = $scdb->get_results("SELECT * FROM internal_ticket_types ORDER BY name ASC;");
                                                foreach ($sts as $st) 
                                                {
                                            ?>
                                                    <tr>
                                                        <td width="90%"><?php echo $st->name; ?></td>
                                                        <td align="center">
                                                            <?php
                                                                if ($st->active == 1) 
                                                                {
                                                            ?>
                                                                    <a href="toggle-item.php?table=internal_ticket_types&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Ticket Type"><i class="fas fa-check-circle fa-lg"></i></a>
                                                            <?php
                                                                } 
                                                                else 
                                                                {
                                                            ?>
                                                                    <a href="toggle-item.php?table=internal_ticket_types&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate Ticket Type"><i class="fas fas fa-ban fa-lg"></i></a>
                                                            <?php
                                                                }
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" class="hrs"></td>
                                                    </tr>
                                            <?php
                                                }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="activities">
                            <div class="card-body">
                                <h4 class="card-title section_title">Employer Activity Types</h4>
                                <h6 class="card-subtitle mt-4">Add an activity type below to be used within the Employer
                                    Activity Tab.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Activity Name*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="activity" class="form-control" id="activity" placeholder="eg. Catch up meeting" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_activity" value="add_activity" class="btn btn-info btn-lg waves-effect waves-light">Add Activity
                                                    Type</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Activity Types</b></h4>
                                        <table width="100%">
                                            <?php
                                            $activities = $scdb->get_results("SELECT * FROM activity_types ORDER BY ID ASC");
                                            foreach ($activities as $activity) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $activity->name; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($activity->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=activity_types&id=<?php echo $activity->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Activity"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=activity_types&id=<?php echo $activity->ID; ?>&origin=system-settings" style="color: red;" title="Activate Activity"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="sectors">
                            <div class="card-body">
                                <h4 class="card-title section_title">Employer Sectors</h4>
                                <h6 class="card-subtitle mt-4">Add a sector below to be assigned to employers.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Sector Name*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="type" class="form-control" id="type" placeholder="eg. Technology" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_sector" value="add_sector" class="btn btn-info btn-lg waves-effect waves-light">Add
                                                    Sector</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Sectors</b></h4>
                                        <table width="100%">
                                            <?php
                                            $sectors = $scdb->get_results("SELECT * FROM sectors ORDER BY ID ASC");
                                            foreach ($sectors as $sector) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $sector->name; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($sector->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=sectors&id=<?php echo $sector->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Sector"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=sectors&id=<?php echo $sector->ID; ?>&origin=system-settings" style="color: red;" title="Activate Sector"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="coverages">
                            <div class="card-body">
                                <h4 class="card-title section_title">Employer Coverage</h4>
                                <h6 class="card-subtitle mt-4">Add a Coverage below to be assigned to employers.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Coverage Name*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="coverageName" class="form-control" id="coverageName" placeholder="type coverage... " required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_coverage" value="add_coverage" class="btn btn-info btn-lg waves-effect waves-light">Add
                                                    Coverage</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Coverages</b></h4>
                                        <table width="100%">
                                            <?php
                                            $coverages = $scdb->get_results("SELECT * FROM coverages ORDER BY ID ASC");
                                            foreach ($coverages as $coverage) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $coverage->name; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($coverage->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=coverages&id=<?php echo $coverage->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Coverage"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=coverages&id=<?php echo $coverage->ID; ?>&origin=system-settings" style="color: red;" title="Activate Coverage"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="locations">
                            <div class="card-body">
                                <h4 class="card-title section_title">Employer Locations</h4>
                                <h6 class="card-subtitle mt-4">Add a location below to be used assigned to employers.
                                </h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Location Name*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="type" class="form-control" id="type" placeholder="eg. Catch up meeting" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_location" value="add_location" class="btn btn-info btn-lg waves-effect waves-light">Add
                                                    Location</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Locations</b></h4>
                                        <table width="100%">
                                            <?php
                                            $locations = $scdb->get_results("SELECT * FROM locations ORDER BY ID ASC");
                                            foreach ($locations as $location) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $location->location; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($location->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=locations&id=<?php echo $location->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Location"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=locations&id=<?php echo $location->ID; ?>&origin=system-settings" style="color: red;" title="Activate Location"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="rejections">
                            <div class="card-body">
                                <h4 class="card-title section_title">Document Rejection Reasons</h4>
                                <h6 class="card-subtitle mt-4">Add a reason below to be used when rejecting a document.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Rejection Type*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="type" class="form-control" id="type" placeholder="eg. Missing Details..." required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_rejection" value="add_rejection" class="btn btn-info btn-lg waves-effect waves-light">Add Reason</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Reasons</b></h4>
                                        <table width="100%">
                                            <?php
                                            $rejections = $scdb->get_results("SELECT * FROM rejection_reasons ORDER BY ID ASC");
                                            foreach ($rejections as $rejection) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $rejection->name; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($rejection->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=rejection_reasons&id=<?php echo $rejection->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Reason"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=rejection_reasons&id=<?php echo $rejection->ID; ?>&origin=system-settings" style="color: red;" title="Activate Reason"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="qualifications">
                            <div class="card-body">
                                <h4 class="card-title section_title">Additional Qualifications</h4>
                                <h6 class="card-subtitle mt-4">Add a qualification below that can be tracked for each
                                    learner.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Qualification Name*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="name" class="form-control" id="name" placeholder="eg. Cooking level 1" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_qual" value="add_qual" class="btn btn-info btn-lg waves-effect waves-light">Add
                                                    Qualification</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Qualifications</b></h4>
                                        <table width="100%">
                                            <?php
                                            $quals = $scdb->get_results("SELECT * FROM additional_quals ORDER BY ID ASC");
                                            foreach ($quals as $qual) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $qual->name; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($qual->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=additional_quals&id=<?php echo $qual->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Qualification"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=additional_quals&id=<?php echo $qual->ID; ?>&origin=system-settings" style="color: red;" title="Activate Qualification"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="archive_reasons">
                            <div class="card-body">
                                <h4 class="card-title section_title">Archived Reasons</h4>
                                <h6 class="card-subtitle mt-4">Add an archived reason below to be used when archiving a
                                    learner.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Archive Reasons*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="reason" class="form-control" id="supplier" placeholder="Archive Reason" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_reason" value="add_reason" class="btn btn-info btn-lg waves-effect waves-light">Add
                                                    reason</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Archive Reasons</b></h4>
                                        <table width="100%">
                                            <?php
                                            $sts = $scdb->get_results("SELECT * FROM archive_reasons ORDER BY reason ASC");
                                            foreach ($sts as $st) {
                                            ?>
                                                <tr>
                                                    <td width="90%"><?php echo $st->reason; ?></td>
                                                    <td align="center">
                                                        <?php
                                                        if ($st->active == 1) {
                                                        ?>
                                                            <a href="toggle-item.php?table=archive_reasons&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: #9fc51a;cursor: pointer;" title="Deactivate Reason"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <a href="toggle-item.php?table=archive_reasons&id=<?php echo $st->ID; ?>&origin=system-settings" style="color: red;" title="Activate Location"><i class="fas fas fa-ban fa-lg"></i></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="card" id="evidence_type">
                            <div class="card-body">
                                <h4 class="card-title section_title">Evidence Type</h4>
                                <h6 class="card-subtitle mt-4">Add an evidence type below</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post" id="addEvidenceForm">
                                            <p>Evidence Type*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="evidenceInput" class="form-control" id="evidenceInput" placeholder="Evidence Type" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" class="btn btn-info btn-lg waves-effect waves-light">Add Evidence Type</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Evidence Types</b></h4>
                                        <form id="evidenceForm">
                                            <select class="form-control" id="evidenceType" name="evidenceType" onchange="loadEvidenceData();">
                                                <option value="">-- Please Select --</option>
                                                <option value="identification">Identification evidence</option>
                                                <option value="address">Address evidence</option>
                                                <option value="employment">Employment evidence</option>
                                                <option value="benefits">Benefits evidence</option>
                                            </select>
                                        </form>
                                        <div class="table-container">
                                            <table width="100%" id="evidenceTable">
                                                <thead>
                                                    <tr>
                                                        <th>Evidence Type</th>
                                                        <th>Tools</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="tableBody">
                                                    <!-- Data will be loaded here via AJAX -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            var currentTableName = '';

                            function loadEvidenceData() {
                                var type = $('#evidenceType').val();
                                var tableNameMap = {
                                    'identification': 'identification_proof_documents',
                                    'address': 'address_proof_documents',
                                    'employment': 'employment_proof_documents',
                                    'benefits': 'benefits_proof_documents'
                                };

                                currentTableName = tableNameMap[type]; // Map the type to the table name

                                if (type !== "") {
                                    $.ajax({
                                        url: 'get-evidence-data.php',
                                        type: 'POST',
                                        data: {
                                            evidenceType: type
                                        },
                                        success: function(response) {
                                            $('#tableBody').html(response);
                                            window.href = 'system.settings.php?#evidence_type';
                                            attachClickEvents();
                                        },
                                        error: function() {
                                            alert('An error occurred while loading data.');
                                        }
                                    });
                                } else {
                                    $('#tableBody').html('');
                                }
                            }

                            function attachClickEvents() {
                                $('.status-icon').off('click').on('click', function() {
                                    var id = $(this).data('id');
                                    var status = $(this).hasClass('active') ? 0 : 1; // toggle status
                                    toggleStatus(id, status);
                                });
                            }

                            function toggleStatus(id, status) {
                                $.ajax({
                                    url: 'toggle-evidence-type-status.php',
                                    type: 'POST',
                                    data: {
                                        id: id,
                                        status: status,
                                        tableName: currentTableName
                                    },
                                    success: function(response) {
                                        // Ensure response is parsed as JSON
                                        try {
                                            var result = JSON.parse(response);
                                        } catch (e) {
                                            console.error('Failed to parse JSON:', response);
                                            alert('An error occurred while updating status.');
                                            return;
                                        }

                                        if (result.success) {
                                            loadEvidenceData(); // Refresh the data
                                        } else {
                                            alert('Failed to update status.');
                                        }
                                    },
                                    error: function() {
                                        alert('An error occurred while updating status.');
                                    }
                                });
                            }

                            $('#addEvidenceForm').on('submit', function(event) {
                                event.preventDefault();
                                var reason = $('#evidenceInput').val();
                                var tableName = currentTableName;

                                $.ajax({
                                    url: 'add-evidence-type.php',
                                    type: 'POST',
                                    data: {
                                        reason: reason,
                                        tableName: tableName
                                    },
                                    success: function(response) {
                                        try {
                                            var result = JSON.parse(response);
                                        } catch (e) {
                                            console.error('Failed to parse JSON:', response);
                                            alert('An error occurred while adding the evidence type.');
                                            return;
                                        }

                                        if (result.success) {
                                            loadEvidenceData(); // Refresh the data
                                            $('#evidenceInput').val(''); // Clear the input field
                                        } else {
                                            alert('Failed to add evidence type.');
                                        }
                                    },
                                    error: function() {
                                        alert('An error occurred while adding the evidence type.');
                                    }
                                });
                            });
                        </script>


                        <style>
                            #evidenceTable thead th {
                                background-color: #211047;
                                color: white;
                                padding: 10px;
                            }

                            #evidenceTable tbody tr td {
                                padding: 10px;
                                border: 1px solid #ddd;
                            }

                            .table-container {
                                margin-top: 20px;
                            }

                            .status-icon {
                                font-size: 20px;
                                cursor: pointer;
                            }

                            .status-icon.active {

                                color: #28a745;

                            }

                            .status-icon.inactive {

                                color: #dc3545;

                            }
                        </style>

                        <div class="card" id="job_stages">
                            <div class="card-body">
                                <h4 class="card-title section_title">Job Stages</h4>
                                <h6 class="card-subtitle mt-4">Add a job stage below to be used when creating or updating a job.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Job Stage*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="stage" class="form-control" id="supplier" placeholder="Job Stage" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_stage" value="add_stage" class="btn btn-info btn-lg waves-effect waves-light">Add Stage</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Job Stages</b></h4>

                                        <table width="100%">
                                            <?php
                                            $sts = $scdb->get_results("SELECT * FROM job_stages ORDER BY stage ASC");
                                            foreach ($sts as $st) { ?>
                                                <tr>
                                                    <td width="90%"><?php echo $st->stage; ?></td>
                                                    <td align="center"><?php if ($st->active == 1) { ?><a href="deactivate-stage.php?id=<?php echo $st->ID; ?>" style="color: #9fc51a;cursor: pointer;" title="Deactivate Stage"><i class="fas fa-check-circle fa-lg"></i></a><?php } else { ?><a href="activate-stage.php?id=<?php echo $st->ID; ?>" style="color: red;" title="Activate Stage"><i class="fas fas fa-ban fa-lg"></i></a><?php } ?></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Employer Staff Roles Section -->
                         <?php if ($auid == 1001) { ?>
                        <div class="card" id="employer_staff_roles">
                            <div class="card-body">
                                <h4 class="card-title section_title">Employer Staff Roles</h4>
                                <h6 class="card-subtitle mt-4">Add a staff role below to be used for employer contacts.</h6>
                                <div class="col-12 p-0 d-flex">
                                    <div class="col-5">
                                        <form class="form-horizontal" method="post">
                                            <p>Role Name*</p>
                                            <div class="form-group row mt-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="roleName" class="form-control" placeholder="Role Name" required>
                                                </div>
                                            </div>
                                            <div class="form-group row m-b-0">
                                                <button type="submit" name="add_employer_role" value="add_employer_role" class="btn btn-info btn-lg waves-effect waves-light">Add Role</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6 offset-1 added-settings">
                                        <h4><b>Added Staff Roles</b></h4>
                                        <table width="100%">
                                            <?php
                                            $roles = $scdb->get_results("SELECT * FROM employer_roles ORDER BY roleName ASC");
                                            foreach ($roles as $role) { ?>
                                                <tr>
                                                    <td width="90%"><?php echo $role->roleName; ?></td>
                                                    <td align="center">
                                                        <?php if ($role->active == 1) { ?>
                                                            <a href="deactivate-employer-role.php?id=<?php echo $role->ID; ?>" style="color: #9fc51a;cursor: pointer;" title="Deactivate Role"><i class="fas fa-check-circle fa-lg"></i></a>
                                                        <?php } else { ?>
                                                            <a href="activate-employer-role.php?id=<?php echo $role->ID; ?>" style="color: red;" title="Activate Role"><i class="fas fa-ban fa-lg"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="hrs"></td>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>


                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Information</h3>
                                <p>Use the forms on this page to populate the dropdowns throughout the system.</p>
                                <h3><b>What are the Icons?</b></h3>
                                <p>A green icon shows that the added list item is active and is avaiable to select, a
                                    red icon is a deactivated item, and unable to be selected.</p>
                                <p>To activate/deactivate an item, simply click on the icon.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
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
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

<script>
    $(document).ready(function() {
        // Set the current scroll position minus 50 pixels
        $(window).scrollTop($(window).scrollTop() - 110);
    });
</script>

</html>