<?php

require_once("eshop.Model.php");

$Method = strtoupper($_SERVER['REQUEST_METHOD']);
$Data = file_get_contents('php://input');
$objData = json_decode($Data);

if ($Method === "POST") {
    if (strtoupper($objData->Request) === "INSERT") {       
        admin_info::InsertRecord($objData->Record); 
    } else if (strtoupper($objData->Request) === "UPDATE") {       
        admin_info::UpdateRecord($objData->Record);         
    } else if (strtoupper($objData->Request) === "SEARCH") {
        admin_info::SearchRecord($objData->Record);
    } else if (strtoupper($objData->Request) === "DELETE") {
        admin_info::DeleteRecord($objData->Record);
    } else {
        echo json_encode(["Status" => "Error: Service request is not valid."], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode(["Status" => "Error: POST method is required in the process."], JSON_UNESCAPED_UNICODE);
}
?>
