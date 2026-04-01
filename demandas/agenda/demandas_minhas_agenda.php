 
<?php 
session_start();
//header('Content-Type: application/json; charset=utf-8');
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 

//QUERY DADOS		
mysqli_select_db($con, "DEMANDAS");
$sql = "select
TBL_EXECUTANTES_DEMANDAS.*,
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
from TBL_EXECUTANTES_DEMANDAS

inner join TBL_DEMANDAS on TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA = TBL_DEMANDAS.ID_DEMANDA
left join TBL_STATUS on TBL_DEMANDAS.ID_STATUS = TBL_STATUS.ID_STATUS
left join TBL_CRITICIDADE on TBL_DEMANDAS.ID_CRITICIDADE = TBL_CRITICIDADE.ID_CRITICIDADE
left join USUARIOS.TBL_USUARIOS on TBL_DEMANDAS.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
left join LOCACAO.TBL_SUPERVISOES ON USUARIOS.TBL_USUARIOS.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO
left join LOCACAO.TBL_GERENCIAS ON LOCACAO.TBL_SUPERVISOES.ID_GERENCIA = LOCACAO.TBL_GERENCIAS.ID_GERENCIA  

where 
TBL_DEMANDAS.ID_STATUS <> 2 AND TBL_DEMANDAS.ID_STATUS <> 3 AND TBL_DEMANDAS.ID_STATUS <> 7 AND
TBL_DEMANDAS.DT_INI_PREVISAO is not null AND TBL_DEMANDAS.DT_INI_PREVISAO <> '' AND
TBL_DEMANDAS.DT_FIM_PREVISAO is not null AND TBL_DEMANDAS.DT_FIM_PREVISAO <> '' AND
TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE = ".$_SESSION['ID_USUARIO']." ORDER BY TBL_DEMANDAS.ID_DEMANDA DESC";
$query = mysqli_query($con, $sql) or die(mysql_error());
$total = mysqli_num_rows($query);

//Guarda os dados no formato que a lib agenda aceita
/*
{
content: 'Event 1',
startDate: new Date(2014, 6, 4),
endDate: new Date(2014, 6, 20),
allDay: true
},
*/
$dados ="";
$x = 1;	//contador de demandas;
while($row = mysqli_fetch_array($query)) {   
	$dados .= '{';		
	$dados .= 'content: "' .$row['DS_DEMANDA'] .'",';
	$dados .= 'startDate: new Date(' .formatadata($row['DT_INI_PREVISAO']) .','.$x.'),';
	$dados .= 'endDate: new Date(' .formatadata($row['DT_FIM_PREVISAO']) .','.$x.'),';
	$dados .= 'allDay: false, ';				
	$dados .= 'color: ' . color($row['ID_STATUS']);
	//$dados .= 'editable: false,';
	//$dados .= 'meeting: true,';
	//$dados .= 'reminder: true,';
	$dados .= '},';			
	$x++;
}

function color($status){
	if ($status == 1){ return '"rgba(0,123, 255, 0.3)",' ;	}//Em andamento "#007bff"
	if ($status == 2){ return '"rgba(40, 167, 69, 0.3)",' ;	}//concluidas #28a745
	if ($status == 3){ return '"rgba(220,  )",' ;			}//recusadas #dc3545
	if ($status == 4){ return '"rgba(255,255,153, 0.3)",' ;	}//pausadas #FFFF99
	if ($status == 5){ return '"#8c8c8c",' ;	}//nao iniciadas
	if ($status == 6){ return '"rgba(255, 193, 7, 0.3)",' ;	}//aguardando om ffc107
}

function formatadata($data){
	$dia = substr($data, 0,2);
	$mes = substr($data,3,2);
	$mes = $mes -1;
	$ano = substr($data,6,4);	
	return ($ano .", ". $mes .", ". $dia);
}


if ($total > 0){
	$demandas_agenda = $dados;
}else $demandas_agenda =  "{},";

//echo $demandas_agenda;

mysqli_close($con);
?>
