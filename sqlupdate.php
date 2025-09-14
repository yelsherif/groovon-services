<?php
//-----------------------------------------------------------------------------------------
// Generic MySQL runner V 1.0
// By eglobal-eg.com, Sep. 2021
//
// endpoint: 		  https://eglobal-eg.com/API/Inquiries/SQLUpdate.php
//
// Methods:       POST
// Message type:  JSON
// Database:			"50.62.209.44:3306", "API_DB", "UGBOX2020", "UGB2020!PW"
// Responses:			200 OK, 400 Bad request, 405 Method not allowed
//-----------------------------------------------------------------------------------------

$debug=false; 
include 'groovon.php';

ini_set('max_execution_time', '1200');
set_time_limit(0);

$sql = null;

// Detect content type
$contentType = $_SERVER["CONTENT_TYPE"] ?? '';
if($debug)
   echo $contentType;
// Handle JSON input
if (stripos($contentType, 'application/json') !== false) {
    $input = json_decode(file_get_contents("php://input"), true);
    $sql = $input['sql'] ?? null;
}

// Handle form-urlencoded input
elseif (stripos($contentType, 'application/x-www-form-urlencoded') !== false) {
    $sql = $_POST['sql'] ?? null;
}
//echo $sql;

//$input  = json_decode(file_get_contents('php://input'), true);
if($debug)
  echo ($input);
//$sql    = $input['sql'];

$result = $db->query($sql);
$affectedRows = $result->affectedRows();
if($debug)
  echo("result: ".$result." | affected rows: ".$affectedRows);
$db->close();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('RowCount: ' . $affectedRows);

$resp = [
    "response" => "success",
    "rows affected" => $affectedRows
];

echo json_encode($resp);
http_response_code(200);
?>

