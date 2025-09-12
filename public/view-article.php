<?php 
    include 'load-hub.php'; 
    // error_reporting(E_ALL);
    // ini_set("display_errors", 1);
    
    $icon_path = 'assets/images/magn8-favicon.png';
    $title = 'Magn8 Hub | powered by magn8';

    $categories = $scdb->get_results("SELECT * FROM supportCategories;");
    $clients = $scdb->get_results("SELECT * FROM supportClients;");

    $id = $_GET['id'];
    $article = $scdb->get_row("SELECT * FROM supportArticles WHERE ID = " . $id . ";");

    $client = $scdb->get_row("SELECT name FROM supportClients WHERE ID = " . $article->clientID . ";")->name;
    $category = $scdb->get_row("SELECT name FROM supportCategories WHERE ID = " . $article->categoryID . ";")->name;

    if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateArticle'])
    {
        $updated = $scdb->query("UPDATE supportArticles SET content = '" . $_POST['articleContent'] . "' WHERE ID = " . $id . ";");
        header("Location: view-article.php?id=" . $id);
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateArticleDetails'])
    {
        $updated = $scdb->query("UPDATE supportArticles SET categoryID = " . $_POST['articleCategory'] . ", clientID = " . $_POST['articleClient'] . ", title = '" . $_POST['articleTitle'] . "' WHERE ID = " . $id . ";");
        header("Location: view-article.php?id=" . $id);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $icon_path ?>">
    <title><?php echo $title ?></title>
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="dist/css/style.min.css" rel="stylesheet">
    <link href="dist/css/hub.css" rel="stylesheet">
</head>
<body>
    <div class="hubNav">
        <img src="assets/images/system-logo.jpg" alt="Magn8 Logo">
        <div class="navItems">
            <a href="hub.php?tab=portalTab" class="navItem" id="portalNavItem">Portal</a>
            <a href="hub.php?tab=dashboardTab" class="navItem" id="dashboardNavItem">Dashboard</a>
            <a href="hub.php?tab=workflowTab" class="navItem navCurrent" id="workflowNavItem">Workflow</a>
            <a href="hub.php?tab=libraryTab" class="navItem" id="libraryNavItem">Library</a>
        </div>
    </div>

    <div class="row mt-2 ml-2">
        <div class="col-12">
            <h2><span class="hubAbbr"><?php echo $category; ?></span> - <?php echo $article->title; ?></h2>
        </div>
    </div>

    <div class="row mt-2 ml-2">
        <div class="col-sm-8">
            <form method="post" class="row" style="width: 100%;">
                <div class="card ticketDetails mr-2 col-12">
                    <div class="card-body">
                        <div class="row ticketDetailsTitle ml-0 mr-0">
                            <h3>Ticket History:</h3>
                            <div id="viewButton">
                                <button type="button" class="btn btn-md btn-info btn-hub" id="showEdit"><strong>Edit Article</strong></button>
                            </div>
                            <div id="editButtons" class="hidden">
                                <button type="button" class="btn btn-md btn-danger" id="hideEdit"><strong>Cancel Edit</strong></button>
                                <button type="submit" class="btn btn-md btn-success ml-2" name="updateArticle" value="updateArticle"><strong>Submit Edit</strong></button>
                            </div>
                        </div>
                        <hr class="ticketLine mt-2 mb-2">
                        <div id="viewArea">
                            <textarea class="mce" id="viewBox"><?php echo $article->content; ?></textarea>
                        </div>
                        <div id="editArea" class="hidden">
                            <textarea name="articleContent" id="editBox"><?php echo $article->content; ?></textarea>
                        </div>
                    </div>
                    <script>
                        $("#showEdit").click(function ()
                        {
                            $("#viewArea").addClass("hidden");
                            $("#editArea").removeClass("hidden");
                            $("#viewButton").addClass("hidden");
                            $("#editButtons").removeClass("hidden");
                        });
                        $("#hideEdit").click(function ()
                        {
                            $("#viewArea").removeClass("hidden");
                            $("#editArea").addClass("hidden");
                            $("#viewButton").removeClass("hidden");
                            $("#editButtons").addClass("hidden");
                        });
                    </script>
                </div>
            </form>
        </div>
        <div class="col-sm-4">
            <form method="post" class="row" style="width: 100%;">
                <div class="card ticketDetails mr-2 col-12">
                    <div class="card-body">
                        <div class="row ticketDetailsTitle ml-0 mr-0">
                            <h3>Article Details:</h3>
                            <button type="submit" name="updateArticleDetails" value="updateArticleDetails" class="btn btn-md btn-info btn-hub hidden" id="updateArticleDetails"><strong>Save Changes</strong></button>
                        </div>
                        <div class="form-group row mb-0 mt-2">
                            <div class="col-6">
                                <label for="articleTitle" class="ticketSelect">Title:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control ticketInput" name="articleTitle" value="<?php echo $article->title; ?>" placeholder="Article Title...">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-0 mt-2">
                            <div class="col-6">
                                <label for="articleCategory" class="ticketSelect">Category:</label>
                                <div class="input-group">
                                    <select name="articleCategory" class="form-control ticketInput">
                                        <option value="0" <?php echo $article->categoryID == 0 ? 'selected' : null; ?>>None</option>
                                    <?php  
                                        foreach ($categories as $category) 
                                        {
                                    ?>
                                        <option value="<?php echo $category->ID; ?>" <?php echo $article->categoryID == $category->ID ? 'selected' : null; ?>><?php echo $category->name ?></option>
                                    <?php
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-0 mt-2">
                            <div class="col-6">
                                <label for="articleClient" class="ticketSelect">Client:</label>
                                <div class="input-group">
                                    <select name="articleClient" class="form-control ticketInput">
                                        <option value="0" <?php echo $article->clientID == 0 ? 'selected' : null; ?>>None</option>
                                        <?php  
                                            foreach ($clients as $client) 
                                            {
                                        ?>
                                            <option value="<?php echo $client->ID; ?>" <?php echo $article->clientID == $client->ID ? 'selected' : null; ?>><?php echo $client->name ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <script>
                            $(".ticketInput").change(function ()
                            {
                                $("#updateArticleDetails").removeClass("hidden");
                            });
                        </script>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        $("#portalNavItem").click(function()
        {
            $(".navCurrent").removeClass("navCurrent");
            $("#portalNavItem").addClass("navCurrent");
            $("#portalTab").removeClass("hidden");
            $("#dashboardTab").addClass("hidden");
            $("#workflowTab").addClass("hidden");
            $("#libraryTab").addClass("hidden");
        });
        $("#dashboardNavItem").click(function()
        {
            $(".navCurrent").removeClass("navCurrent");
            $("#dashboardNavItem").addClass("navCurrent");
            $("#portalTab").addClass("hidden");
            $("#dashboardTab").removeClass("hidden");
            $("#workflowTab").addClass("hidden");
            $("#libraryTab").addClass("hidden");
        });
        $("#workflowNavItem").click(function()
        {
            $(".navCurrent").removeClass("navCurrent");
            $("#workflowNavItem").addClass("navCurrent");
            $("#portalTab").addClass("hidden");
            $("#dashboardTab").addClass("hidden");
            $("#workflowTab").removeClass("hidden");
            $("#libraryTab").addClass("hidden");
        });
        $("#libraryNavItem").click(function()
        {
            $(".navCurrent").removeClass("navCurrent");
            $("#libraryNavItem").addClass("navCurrent");
            $("#portalTab").addClass("hidden");
            $("#dashboardTab").addClass("hidden");
            $("#workflowTab").addClass("hidden");
            $("#libraryTab").removeClass("hidden");
        });
    </script>

    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>

    <script>
        $(document).ready(function() 
        {
            if ($(".mce").length > 0) 
            {
                tinymce.init(
                {
                    selector: ".mce",
                    theme: "modern",
                    readonly: 1,
                    menubar: false,         
                    statusbar: false,
                    toolbar: false,
                    plugins: ["autoresize"],
                    autoresize_bottom_margin: 5
                });
            }
            tinymce.init(
            {
                selector: "textarea#editBox",
                theme: "modern",      
                statusbar: false,
                height: 250,
                plugins: [
                    "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                    "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                    "save table contextmenu directionality emoticons template paste textcolor"
                ],
                toolbar: "insertfile undo redo | styleselect | bold italic forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent "
            });
        });
    </script>
</body>