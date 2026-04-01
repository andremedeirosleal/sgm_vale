<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");
include($_SERVER['DOCUMENT_ROOT']."/sgm/caderno/controles/dados.php");	

mysqli_select_db($con, "CADERNO");
?>

 <center><h1> Em desenvolvimento </h1></center>