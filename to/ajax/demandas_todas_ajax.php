
<?php 
header('Content-Type: application/json; charset=utf-8');
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 
session_start();

//filtro por demanda
if (isset($_GET['w']) && strlen($_GET['w'])>0){	
	$w = " WHERE TBL_DEMANDAS.ID_DEMANDA =" .$_GET['w'];
}else{
	$w = "";
}

//filtro por status
if (isset($_GET['s']) && strlen($_GET['s'])==1){	
	$w = " WHERE TBL_DEMANDAS.ID_STATUS =" .$_GET['s'];
}

//QUERY DADOS		
mysqli_select_db($con, "TO");
$sql = "select
TBL_DEMANDAS.*,
IF(TBL_DEMANDAS.DT_SOLICITACAO, DATE_FORMAT(TBL_DEMANDAS.DT_SOLICITACAO,'%d/%m/%Y'),NULL) AS DT_SOLICITACAO,
IF(TBL_DEMANDAS.DT_CONCLUSAO, DATE_FORMAT(TBL_DEMANDAS.DT_CONCLUSAO,'%d/%m/%Y'),NULL) AS DT_CONCLUSAO,
IF(TBL_DEMANDAS.DT_INI_PREVISAO, DATE_FORMAT(TBL_DEMANDAS.DT_INI_PREVISAO,'%d/%m/%Y'),NULL) AS DT_INI_PREVISAO,
IF(TBL_DEMANDAS.DT_FIM_PREVISAO, DATE_FORMAT(TBL_DEMANDAS.DT_FIM_PREVISAO,'%d/%m/%Y'),NULL) AS DT_FIM_PREVISAO,

TBL_STATUS.DS_STATUS,
TBL_CRITICIDADE.DS_CRITICIDADE,
USUARIOS.TBL_USUARIOS.NM_USUARIO NM_SOLICITANTE,
USUARIOS.TBL_USUARIOS.CD_MATRICULA,
USUARIOS.TBL_USUARIOS.DS_EMAIL,
LOCACAO.TBL_SUPERVISOES.NM_SUPERVISAO,
LOCACAO.TBL_GERENCIAS.NM_GERENCIA
from TBL_DEMANDAS
left join TBL_STATUS on TBL_DEMANDAS.ID_STATUS = TBL_STATUS.ID_STATUS
left join TBL_CRITICIDADE on TBL_DEMANDAS.ID_CRITICIDADE = TBL_CRITICIDADE.ID_CRITICIDADE
left join USUARIOS.TBL_USUARIOS on TBL_DEMANDAS.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
left join LOCACAO.TBL_SUPERVISOES ON USUARIOS.TBL_USUARIOS.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO
left join LOCACAO.TBL_GERENCIAS ON LOCACAO.TBL_SUPERVISOES.ID_GERENCIA = LOCACAO.TBL_GERENCIAS.ID_GERENCIA " . $w;

$query = mysqli_query($con, $sql) or die(mysql_error());
$total = mysqli_num_rows($query);

if ($total >0){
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
	echo $dados;
}else echo '{"data":[]}';

mysqli_close($con);
?>
