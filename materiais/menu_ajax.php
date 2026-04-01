<?php
//Não exibe warnings
error_reporting(0);
ini_set("display_errors", 0 );
session_start();

include($_SERVER['DOCUMENT_ROOT'].'/classes/conexao.php');
mysqli_select_db($con, 'MATERIAIS');
mysqli_set_charset($con, "utf8"); //Configuração de idioma
if (!$con) {
    die('Could not connect: ' . mysqli_error($con));
}

$sql="SELECT COUNT(ID_MOVIMENTACAO) AS ID_MOVIMENTACAO FROM TBL_MOVIMENTACOES WHERE NR_CONCLUSAO = 0" ;
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_array($result);
$em_movimentacao = ($row['ID_MOVIMENTACAO']);

//IMPRIME NO FORMATO DE SELECT (APENAS AS OPÇÕES)
if ($em_movimentacao > 0) {
echo '
  <a title="Materiais em movimentação" id="menu" href="/sgm/materiais/estoque/em_movimentacao.php" role="button" aria-haspopup="true" aria-expanded="false"> 
    Movimentações 
    <span  class="glyphicon glyphicon-alert"></span>
    ('.$em_movimentacao.')
                  
  </a>';
  # code...
}


mysqli_close($con);
?>
<!DOCTYPE html>
<html>
<head>
</head>

<style type="text/css">
    body{ font-family: Arial; }
    .meuhr{
    /*height: 0px;*/
    margin: 5px;
    }

    .btn-default{
   
    color: #007E7A;
    top: 10px;
    border: 1px solid #D0D0D2;
    border-radius: 3px;
    }
    .navbar-brand:active, .navbar-brand:visited{
    color: white;
    }
    .navbar-brand:hover{
    color: #ECB11F;
    }
    .navbar{
    background-color: #007E7A;
    box-shadow: 0px 0px 5px #747678 ;
    }
    .navbar-nav > .open > a:visited, .navbar-nav > .open, .nav .open > a, .nav .open > a:focus   {background-color: #007E7A;}

    .menuUsers{
    background-color: #e6e6e7;
    }
    .navbar ul li ul li a{
    color: black;
    }
    .navbar ul li ul li a:hover{
    color: #ECB11F;
    /*background: #e6e6e7;*/
    }
    .navbar ul li a, .navbar-brand{
    color: white;
    }
    .navbar-toggle > .icon-bar{
    background-color: #747678;
    }
    .navbar-toggle  {
    border: 1px solid white;
    }

    .navbar-nav > li > a:hover, .navbar-nav > li > a:active, .nav > li > a:focus {
    color: #ECB11F;
    background-color: #007E7A;    
    }

    .usuarioLogado{
    position: absolute;
    color: white;
    top: 0px;
    font-style: italic;
    }
    .glyphicon-user a{
    position: absolute;
    left: -10px;
    top: 0px;
    color: white;
    }
    .glyphicon-user:hover{
    color: #ECB11F ;
    }
    .ativado{
    background: #747678;
    box-shadow: 0px 0px 5px #747678;
    }
</style>
<body>
</body>
</html>