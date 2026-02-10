<?php
$mysqli = new mysqli('127.0.0.1', 'root', '', 'kapitanph_revamped', 3306);
$result = $mysqli->query("SHOW TABLES LIKE '%role%'");
while ($row = $result->fetch_array()) {
    echo $row[0] . PHP_EOL;
}
