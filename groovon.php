<?php
include 'db.php';
$dbhost = 'p3plzcpnl509540.prod.phx3.secureserver.net:3306';
$dbuser = 'GRVUser';
$dbpass = 'GRV!pw#2025';
$dbname = 'groovon';
$db     = new db($dbhost, $dbuser, $dbpass, $dbname);

if($debug==true){
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
}

date_default_timezone_set('Africa/Cairo');
$ts = date('Y-m-d h:i:s', time());
?>
