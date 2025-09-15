<?php
require_once "load.php";

function getSchema($db) 
{
    $schema = [];
    $tables = $db->get_col("SHOW TABLES");
    foreach ($tables as $table) 
    {
        $schema[$table] = 
        [
            "columns" => [], 
            "indexes" => []
        ];

        $cols = $db->get_results("SHOW COLUMNS FROM `" . $table . "`;");
        foreach ($cols as $col) 
        {
            $schema[$table]["columns"][$col->Field] = $col;
        }

        $indexes = $db->get_results("SHOW INDEX FROM `" . $table . "`;");
        foreach ($indexes as $index) 
        {
            $schema[$table]["indexes"][$index->Key_name][] = $index->Column_name;
        }
    }
    return $schema;
}

$baseSchema = getSchema($baseDB);
$syncSchema = getSchema($syncDB);

foreach ($baseSchema as $table => $meta) 
{
    echo "Checking table: " . $table;
    if (!isset($syncSchema[$table])) 
    {
        $create = $baseDB->get_var("SHOW CREATE TABLE `" . $table . "`;", 1);
        $syncDB->query($create);
        echo "Created table: " . $table . "\n";
    } 
    else 
    {
        foreach ($meta["columns"] as $col => $def) 
        {
            if (!isset($syncSchema[$table]["columns"][$col])) 
            {
                $definition = "`{" . $def->Field . "}` {" . $def->Type . "}";
                if ($def->Null === "NO") $definition .= " NOT NULL";
                if ($def->Default !== null) $definition .= " DEFAULT '{" . $def->Default . "}'";
                if ($def->Extra) $definition .= " {" . $def->Extra . "}";

                $syncDB->query("ALTER TABLE `" . $table . "` ADD " . $definition . ";");
                echo "Added column: " . $col . " in " . $table . "\n";
            } 
            else if ($def->Type !== $syncSchema[$table]["columns"][$col]->Type) 
            {
                $syncDB->query("ALTER TABLE `" . $table . "` MODIFY `{" . $def->Field . "}` {" . $def->Type . "}");
                echo "Modified column: " . $col . " in " . $table . "\n";
            }
        }

        foreach ($meta["indexes"] as $index => $columns) 
        {
            if (!isset($syncSchema[$table]["indexes"][$index]) || implode(",", $syncSchema[$table]["indexes"][$index]) !== implode(",", $columns)) 
            {
                if (isset($syncSchema[$table]["indexes"][$index])) 
                {
                    if ($index == "PRIMARY") 
                    {
                        $syncDB->query("ALTER TABLE `" . $table . "` DROP PRIMARY KEY");
                    } 
                    else 
                    {
                        $syncDB->query("ALTER TABLE `" . $table . "` DROP INDEX `" . $index . "`");
                    }
                    echo "Dropped index: " . $index . " in " . $table . "\n";
                }

                $col_list = "`" . implode("`,`", $columns) . "`";

                if ($index == "PRIMARY") 
                {
                    $syncDB->query("ALTER TABLE `" . $table . "` ADD PRIMARY KEY (" . $col_list . ");");
                    echo "Added PRIMARY KEY on (" . $col_list . ") in " . $table . "\n";
                } 
                else 
                {
                    $syncDB->query("ALTER TABLE `" . $table . "` ADD INDEX `" . $index . "` (" . $col_list . ");");
                    echo "Added index: " . $index . " on (" . $col_list . ") in " . $table . "\n";
                }
            }
        }
    }
}
echo "Done";
?>
