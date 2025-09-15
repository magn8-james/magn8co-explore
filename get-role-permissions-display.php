<?php
include 'load.php';

$roleID = isset($_POST['role']) ? addslashes($_POST['role']) : 0;
$permissionList = [];

$permissions = $scdb->get_results("SELECT * FROM permissions;");

foreach ($permissions as $key => $permission) 
{
    $record = $scdb->get_var("SELECT type FROM role_permissions WHERE roleID = '" . $roleID . "' AND permissionID = '" . $permission->ID . "';");

    if ($record)
    {
        $state = $record == 1 ? 0 : 2;
    }
    else
    {
        $state = 1;
    }

    $newPermission = (object)
    [
        "ID" => $permission->ID,
        "state" => $state
    ];

    $permissionList[] = $newPermission;
}

echo json_encode($permissionList);