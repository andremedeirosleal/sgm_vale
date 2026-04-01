
<?php 
header('Content-Type: application/json; charset=utf-8');
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 

//QUERY DADOS		
//ENCONTRA A GERENCIA DA SUPERVISAO DO USUARIO
$sql = "SELECT 
LOCACAO.TBL_GERENCIAS.ID_GERENCIA, LOCACAO.TBL_GERENCIAS.NM_GERENCIA, 
LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO, LOCACAO.TBL_SUPERVISOES.NM_SUPERVISAO,
TBL_TURMAS_USUARIOS.*,
LOCACAO.TBL_TURMAS.*,
TBL_USUARIOS.ID_USUARIO, TBL_USUARIOS.CD_MATRICULA, TBL_USUARIOS.NM_USUARIO, TBL_USUARIOS.ID_SUPERVISAO, TBL_USUARIOS.DS_EMAIL
from TBL_USUARIOS
left join LOCACAO.TBL_SUPERVISOES ON TBL_USUARIOS.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO
left join LOCACAO.TBL_GERENCIAS on LOCACAO.TBL_GERENCIAS.ID_GERENCIA = LOCACAO.TBL_SUPERVISOES.ID_GERENCIA
left join TBL_TURMAS_USUARIOS on TBL_TURMAS_USUARIOS.ID_USUARIO = TBL_USUARIOS.ID_USUARIO
left join LOCACAO.TBL_TURMAS on LOCACAO.TBL_TURMAS.ID_TURMA = TBL_TURMAS_USUARIOS.ID_USUARIO
WHERE LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO = 2 
ORDER BY TBL_USUARIOS.NM_USUARIO ASC";

mysqli_select_db($con, "USUARIOS");
$query = mysqli_query($con, $sql) or die(mysql_error());
$total = mysqli_num_rows($query);

if ($total >0){
	$dados =  '{"data":[';
	while($row = mysqli_fetch_array($query)) {   
		$dados .= '{
			"ID_EXECUTANTE":"'.$row['ID_USUARIO'].				'",
			"CD_MATRICULA":"'.$row['CD_MATRICULA'].			'",
			"NM_EXECUTANTE":"'.$row['NM_USUARIO'].				'",
			"NM_GERENCIA":"'.$row['NM_GERENCIA'].				'",
			"NM_SUPERVISAO":"'.$row['NM_SUPERVISAO'].			'",
			"DS_TURMA":"'.$row['DS_TURMA'].				'",
			"DS_EMAIL":"'.$row['DS_EMAIL'].				'"},';		
	}
	$dados = substr($dados, 0, strlen($dados) - 1) . ']';  //remove a última virgula e completa sessão "data"
	//Fechamento do arquivo e impressão
	$dados .='}';
	echo $dados;
}else echo '{"data":[]}';

mysqli_close($con);
?>
