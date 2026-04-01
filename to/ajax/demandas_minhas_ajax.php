
<?php 
session_start();
header('Content-Type: application/json; charset=utf-8');
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 

if (isset($_GET['w']) && strlen($_GET['w'])>0){	
	$w = " AND TBL_DEMANDAS.ID_DEMANDA =" .$_GET['w'];
}else{
	$w = "";
}

//QUERY DADOS		
mysqli_select_db($con, "TO");
$sql = "select
TBL_EXECUTANTES_DEMANDAS.*,
TBL_DEMANDAS.*,
IF(TBL_DEMANDAS.DT_SOLICITACAO, DATE_FORMAT(TBL_DEMANDAS.DT_SOLICITACAO,'%d/%m/%Y'),NULL) AS DT_SOLICITACAO,
IF(TBL_DEMANDAS.DT_CONCLUSAO, DATE_FORMAT(TBL_DEMANDAS.DT_CONCLUSAO,'%d/%m/%Y'),NULL) AS DT_CONCLUSAO,

TBL_STATUS.DS_STATUS,
TBL_CRITICIDADE.DS_CRITICIDADE,
USUARIOS.TBL_USUARIOS.NM_USUARIO NM_SOLICITANTE,
USUARIOS.TBL_USUARIOS.CD_MATRICULA,
USUARIOS.TBL_USUARIOS.DS_EMAIL,
LOCACAO.TBL_SUPERVISOES.NM_SUPERVISAO,
LOCACAO.TBL_GERENCIAS.NM_GERENCIA
from TBL_EXECUTANTES_DEMANDAS

inner join TBL_DEMANDAS on TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA = TBL_DEMANDAS.ID_DEMANDA
left join TBL_STATUS on TBL_DEMANDAS.ID_STATUS = TBL_STATUS.ID_STATUS
left join TBL_CRITICIDADE on TBL_DEMANDAS.ID_CRITICIDADE = TBL_CRITICIDADE.ID_CRITICIDADE
left join USUARIOS.TBL_USUARIOS on TBL_DEMANDAS.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
left join LOCACAO.TBL_SUPERVISOES ON USUARIOS.TBL_USUARIOS.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO
left join LOCACAO.TBL_GERENCIAS ON LOCACAO.TBL_SUPERVISOES.ID_GERENCIA = LOCACAO.TBL_GERENCIAS.ID_GERENCIA  

where 

TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE = ".$_SESSION['ID_USUARIO'].$w." ORDER BY TBL_DEMANDAS.ID_DEMANDA DESC";
$query = mysqli_query($con, $sql) or die(mysql_error());
$total = mysqli_num_rows($query);

//Preenche o array com nome dos campos
$fields = array();
$x = 0;
while ($fieldinfo=mysqli_fetch_field($query)){
	$fields[$x] = $fieldinfo->name;
    //echo "\n".$fields[$x];
	$x++;   
}

//Guarda os dados com nome dos campos
$dados =  '{"data":[';
while($row = mysqli_fetch_array($query)) {   
	$dados .= '{';	
		
	for ($x=0; $x< sizeof($fields); $x++){			
		$nome = $fields[$x];
		$valor = $row[$x];
		$dados .= '"'.$nome.'":"'.$valor.'",';		
	}			
	$dados = substr($dados, 0, strlen($dados) - 1) . '';  //remove a última virgula e completa sessão "data"
	$dados .= '},';	
}
$dados = substr($dados, 0, strlen($dados) - 1) . ']';  //remove a última virgula e completa sessão "data"

//Fechamento do arquivo e impressão
$dados .='}';

if ($total > 0){
	echo $dados;
}else{
	//echo '{"data":[{"ID":"","ID_EXECUTANTE":"","ID_DEMANDA":"","ID_DEMANDA":"","DT_SOLICITACAO":"","ID_SOLICITANTE":"","ID_CRITICIDADE":"","DS_DEMANDA":"","ID_STATUS":"","DT_CONCLUSAO":"","DS_ACOMPANHAMENTO":"","DS_CONCLUSAO":"","DT_SOLICITACAO":"","DT_CONCLUSAO":"","DS_STATUS":"","DS_CRITICIDADE":"","NM_SOLICITANTE":"","CD_MATRICULA":"","DS_EMAIL":"","NM_SUPERVISAO":"","NM_GERENCIA":""}]}';
	echo '{"data":[]}';
}
mysqli_close($con);
?>
