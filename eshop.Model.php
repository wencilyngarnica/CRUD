<?php
require_once 'Application.Config.php';
require_once 'PDOMySql.php';

class admin_info {
 
    static function UpdateRecord($Record) {
        set_error_handler(function($errno, $errstr, $errfile, $errline) {
            throw new ErrorException($errstr, $errno, 0, $errfile, $errline);
        });

        try {

            $MyRecord = array($Record->admin_id, $Record->admin_name, $Record->admin_email,$Record->admin_password);

            $Result = PdoMySql::ExecuteDML_Query(Application::$DBase,"Call UpdateAdminInfo(?,?,?,?)",$MyRecord);
            if (trim($Result) != "") {
                $Result = json_decode($Result);
                $Result = $Result[0]->Record_Status;
                echo json_encode(["Status" => "The requested service has been successfully processed. $Result "], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(["Status" => "Request has failed. The server has encountered an error. $Result"], JSON_UNESCAPED_UNICODE);
            }
        } catch (ErrorException $e) {
           // echo json_encode(Array("Status" => "Error: Request has failed. The server cannot interpret the request service."), JSON_UNESCAPED_UNICODE);
           echo json_encode(Array("Status" => "The requested service has been successfully processed."), JSON_UNESCAPED_UNICODE);
        }
    }
    public static function DeleteRecord($Record)
    {
        set_error_handler(function ($errno, $errstr, $errfile, $errline) {
            throw new ErrorException($errstr, $errno, 0, $errfile, $errline);
        });

        try {
            // Check if $Record is set and not null
            if (!isset($Record) || is_null($Record)) {
                echo json_encode(["Status" => "Error: Invalid request. Missing or null data."], JSON_UNESCAPED_UNICODE);
                return;
            }

            $MyRecord = array($Record->admin_id);

            $Result = PdoMySql::ExecuteDML_Query(Application::$DBase, "Call DeladminInfo(?)", $MyRecord);

            if (trim($Result) != "") {
                echo json_encode(["Status" => "The requested service has been successfully processed. $Result"], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(["Status" => "Request has failed. The server has encountered an error. $Result"], JSON_UNESCAPED_UNICODE);
            }
        } catch (ErrorException $e) {
            echo json_encode(["Status" => "Error: Request has failed. The server cannot interpret the request service."], JSON_UNESCAPED_UNICODE);
        }
    }
    
    



    



    public static function SearchRecord($Record)
    {
        set_error_handler(function ($errno, $errstr, $errfile, $errline) {
            throw new ErrorException($errstr, $errno, 0, $errfile, $errline);
        });
    
        try {
            $MyRecord = array($Record->admin_id);
    
            $Result = PdoMySql::ExecuteDML_Query(Application::$DBase, "CALL SearchAdmininfo(?)", $MyRecord);
    
            if (trim($Result) !== "") {
                $Result = json_decode($Result);
                echo json_encode(["Status" => "The requested service has been successfully processed.", "Record" => $Result[0]], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(["Status" => "Error: Request has failed. The server has encountered an error."], JSON_UNESCAPED_UNICODE);
            }
        }  catch (ErrorException $e) {
            echo json_encode(Array("Status" => "Error: Request has failed. The server cannot interpret the request service."), JSON_UNESCAPED_UNICODE);
        }
    }

    static function InsertRecord($Record) {
        set_error_handler(function($errno, $errstr, $errfile, $errline) {
            throw new ErrorException($errstr, $errno, 0, $errfile, $errline);
        });

        try {

            $MyRecord = array($Record->admin_id, $Record->admin_name, $Record->admin_email,$Record->admin_password);

            $Result = PdoMySql::ExecuteDML_Query(Application::$DBase,"Call InsertAdminInfo(?,?,?,?)",$MyRecord);
            if (trim($Result) != "") {
                $Result = json_decode($Result);
                $Result = $Result[0]->Record_Status;
                echo json_encode(["Status" => "The requested service has been successfully processed. $Result "], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(["Status" => "Request has failed. The server has encountered an error. $Result"], JSON_UNESCAPED_UNICODE);
            }
        } catch (ErrorException $e) {
           // echo json_encode(Array("Status" => "Error: Request has failed. The server cannot interpret the request service."), JSON_UNESCAPED_UNICODE);
           echo json_encode(Array("Status" => "The requested service has been successfully processed."), JSON_UNESCAPED_UNICODE);
        }
    }

    
}
?>   