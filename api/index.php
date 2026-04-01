<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE, GET, OPTIONS, PATCH, POST, PUT");
header("Access-Control-Allow-Headers", "Origin, X-Requested-With, Content-Type, Accept");
header('Access-Control-Allow-Credentials: true');
header("Content-Type: application/json; charset=UTF-8;");
header("Accept: */*");
ob_start();
session_start();
include_once("System/Autoload.php");
Autoload::Init();
if (isset($_GET['cmd'])) {
    $Command = $_GET['cmd'];
    unset($_GET['cmd']);

    $WebService = new WebService($Command, $_POST, $_GET);
    echo $WebService->Request();
}
?>