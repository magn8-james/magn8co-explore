<?php
$funder_id = getFID();
$funder = getFunder();

$base_directory = 'uploads/funders/' . $funder_id;

$child = $_GET['dir'] ?? '';
$dirWithBase = $base_directory . "/" . (urldecode($child)) . "/";
$dirWithoutBase = urldecode($child) . "/";

?>
<div class="row mt-4">
	<div class="col-4">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title section_title"><i class="fas fa-file-upload mr-3"></i> Upload File</h4>
				<form method="post" enctype="multipart/form-data">
					<input type="file" name="fileToUpload" class="dropify">
					<div class="form-group" style="margin-top: 20px">
						<label class="form-label">File Name</label>
						<input type="text" name="file_name" class="form-control">
					</div>
					<button type="submit" class="btn btn-md btn-success mt-4" name="add_file" value="add_file">Add File</button>
				</form>
			</div>
		</div>
	</div>
	<div class="col-8">
		<div class="card">
			<div class="card-body file-manager">
				<h4 class="card-title section_title"><i class="fas fa-file-archive mr-3"></i> File Manager</h4>
				<div style="display: flex; align-items: center; justify-content: space-between">
				<p>Current Directory: <?php echo htmlspecialchars($dirWithoutBase); ?></p>
					<form method="post" style="display: flex; align-items: center; justify-content: center">
						<input name="create_dir">
						<button type="submit" class="btn btn-info d-none d-lg-block ml-2" name="dir_create">Create</button>
					</form>
				</div>
				<form method="post">
					<ul>
                        <?php
                        $parent_dir = dirname($dirWithBase);
                        if ($child) {
                            echo '<li><a href="' . ($parent_dir == './' ? '' : '?dir=' . urlencode(substr($parent_dir, strlen($base_directory)))) . '"><i class="fas fa-level-up-alt"></i> Parent Directory</a></li>';
                        }

                        if ($handle = opendir($dirWithBase)) {
                            while (false !== ($entry = readdir($handle))) {
                                if ($entry != '.' && $entry != '..') {
                                    $is_dir = is_dir($dirWithBase . $entry);
                                    $icon_class = $is_dir ? 'fas fa-folder' : 'fas fa-file';

                                    if ($is_dir) {
                                        echo '<li style="display: flex;" class="justify-content-between align-items-center">
												<a href="?dir=' . urlencode($dirWithoutBase . $entry) . '">
													<i class="' . $icon_class . '"></i>' . htmlspecialchars($entry) . '</a>
													<button style="appearance: none; background: none; border: none; outline: none;" name="delete_item" value="' . $base_directory . $dirWithoutBase . $entry . '"><i class="fa fa-times-circle" style="color: red;"></i></button>
												</li>';
                                    } else {
                                        echo '<li style="display: flex;" class="justify-content-between align-items-center">
												<a href="' . ltrim($base_directory, ".") . $dirWithoutBase . $entry . '">
													<i class="' . $icon_class . '"></i>'
													. htmlspecialchars($entry) .
												'</a>
												<button style="appearance: none; background: none; border: none; outline: none;" name="delete_item" value="' . $base_directory . $dirWithoutBase . $entry . '"><i class="fa fa-times-circle" style="color: red;"></i></button>
											</li>';
                                    }
                                }
                            }
                            closedir($handle);
                        }
                        ?>
					</ul>
				</form>
			</div>
		</div>
	</div>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
	<style>
        .file-manager ul {
            list-style: none;
            padding: 0;
        }

        .file-manager li {
            padding: 5px;
            margin: 5px 0;
            background-color: #f9f9f9;
            border-radius: 5px;
        }

        .file-manager li:hover {
            background-color: #ddd;
        }

        .file-manager li a i {
            margin-right: 5px;
        }

        .upload-form {
            margin-top: 20px;
        }

        .upload-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .upload-form input[type="submit"] {
            margin-top: 5px;
        }

        .message {
            margin-top: 10px;
            padding: 10px;
            border-radius: 5px;
        }

        .error {
            background-color: #fdd;
            border: 1px solid #f00;
            color: #f00;
        }

        .success {
            background-color: #dfd;
            border: 1px solid #0c0;
            color: #0c0;
        }
	</style>
</div>