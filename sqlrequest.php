<?php
//-----------------------------------------------------------------------------------------
// Generic MySQL runner V 1.0
// By eglobal-eg.com, Sep. 2021
//
// endpoint: 	  https://eglobal-eg.com/API/Inquiries/SQLRequest.php
//
// Methods:       POST
// Message type:  JSON
// Database:	  "50.62.209.44:3306", "API_DB", "UGBOX2020", "UGB2020!PW"
// Responses:	  200 OK, 400 Bad request, 405 Method not allowed
//-----------------------------------------------------------------------------------------
$debug=false;
include 'groovon.php';


if($debug==true)
{
    error_reporting(E_ALL);
    ini_set('display_errors', 'on');
}

$input  = json_decode(file_get_contents('php://input'),true);
$sql    = $input['sql'];
$limit  = $input['limit'];
if($limit != null && $limit != '')
{
    $sql .= ' LIMIT '.$limit;
}
$result = $db->query($sql)->fetchAll();
$db->close();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Added Number of returned rows 2022-08-22, Yasser Elsherif
header('RowCount: '.count($result));

if($limit==1 && count($result) > 0)
{
    // If limit is 1, return the first row as an object
    $result = $result[0];
}
else if(count($result) == 0)
{
    // If no rows returned, return an empty array
    $result = [];
}
echo json_encode($result, true);
http_response_code(200);
