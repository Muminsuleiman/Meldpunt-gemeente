<?php
require 'vendor/autoload.php';

$db = new PDO('mysql:host=127.0.0.1;dbname=Meldpunt-Gemeente', 'root', '');
$db->exec('SET FOREIGN_KEY_CHECKS=0');
$db->exec('DROP TABLE IF EXISTS reports');
$db->exec('DROP TABLE IF EXISTS categories');
$db->exec('SET FOREIGN_KEY_CHECKS=1');
$db->exec('DELETE FROM migrations WHERE migration LIKE "%reports%" OR migration LIKE "%categories%"');
echo "Database cleaned successfully\n";
