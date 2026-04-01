<?php
header('Content-Type: application/json; charset=utf-8');
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php");

//identifica se há filtro como parametro
if (isset($_REQUEST['w']) && strlen($_REQUEST['w'])>0){
	$w = ("WHERE ". $_REQUEST['w']);
}else{
	$w = "";
}

if (!$con) {
    die('Erro de conexão: ' . mysqli_error($con));
}

mysqli_select_db($con, 'CADERNO');
$sql="SELECT ID_SERVICO, ID_USUARIO, ID_SUPERVISAO, ID_TIPO_SERVICO, ID_ATIVO, ID_SISTEMA, ID_LOCAL, ID_TURMA, ID_STATUS, ID_EQUIPAMENTO, DS_TAG, DS_SN, DS_PRATELEIRA, DS_OM, DS_OBS, DS_SERVICO, BL_ATIVO,
DATE_FORMAT(DT_LANCAMENTO,'%d/%m/%Y') AS 'DT_LANCAMENTO',
DATE_FORMAT(DT_SERVICO,'%d/%m/%Y') AS 'DT_SERVICO',
(SELECT USUARIOS.TBL_USUARIOS.NM_USUARIO FROM USUARIOS.TBL_USUARIOS WHERE CADERNO.TBL_SERVICOS.ID_USUARIO = USUARIOS.TBL_USUARIOS.ID_USUARIO) NM_USUARIO,
(SELECT USUARIOS.TBL_USUARIOS.CD_MATRICULA FROM USUARIOS.TBL_USUARIOS WHERE CADERNO.TBL_SERVICOS.ID_USUARIO = USUARIOS.TBL_USUARIOS.ID_USUARIO) CD_MATRICULA_USUARIO,
(SELECT LOCACAO.TBL_SUPERVISOES.NM_SUPERVISAO FROM LOCACAO.TBL_SUPERVISOES WHERE CADERNO.TBL_SERVICOS.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO) NM_SUPERVISAO,
(SELECT TBL_TIPOS_SERVICOS.DS_SERVICO FROM TBL_TIPOS_SERVICOS WHERE TBL_TIPOS_SERVICOS.ID_SERVICO = CADERNO.TBL_SERVICOS.ID_TIPO_SERVICO) DS_TIPO_SERVICO,
(SELECT GERAL.TBL_ATIVOS.DS_ATIVO FROM GERAL.TBL_ATIVOS WHERE TBL_SERVICOS.ID_ATIVO = GERAL.TBL_ATIVOS.ID_ATIVO) DS_ATIVO,
(SELECT GERAL.TBL_SISTEMAS.DS_SISTEMA FROM GERAL.TBL_SISTEMAS WHERE TBL_SERVICOS.ID_SISTEMA = GERAL.TBL_SISTEMAS.ID_SISTEMA) DS_SISTEMA,
(SELECT LOCACAO.TBL_LOCAIS.DS_LOCAL FROM LOCACAO.TBL_LOCAIS WHERE TBL_SERVICOS.ID_LOCAL = LOCACAO.TBL_LOCAIS.ID_LOCAL) DS_LOCAL,
(SELECT LOCACAO.TBL_TURMAS.DS_TURMA FROM LOCACAO.TBL_TURMAS WHERE TBL_SERVICOS.ID_TURMA = LOCACAO.TBL_TURMAS.ID_TURMA) DS_TURMA,
(SELECT TBL_STATUS.DS_STATUS FROM TBL_STATUS WHERE TBL_SERVICOS.ID_STATUS = TBL_STATUS.ID_STATUS) DS_STATUS,
(SELECT TBL_EQUIPAMENTOS.DS_EQUIPAMENTO FROM TBL_EQUIPAMENTOS WHERE TBL_SERVICOS.ID_EQUIPAMENTO = TBL_EQUIPAMENTOS.ID_EQUIPAMENTO) DS_EQUIPAMENTO,
TIME_FORMAT(HR_INI,'%H:%i') AS 'HR_INI',
TIME_FORMAT(HR_FIM,'%H:%i') AS 'HR_FIM',
CASE WHEN BL_APROPRIADO = 1 THEN 'Sim'  END AS BL_APROPRIADO
FROM TBL_SERVICOS ".$w;
$result = mysqli_query($con,$sql);
$totalrows = mysqli_num_rows($result);

if ($totalrows >0) {
	//Preenche a sessão data
	$dados =  '{"data":[';
	while($row = mysqli_fetch_array($result)) {    
		$dados .= '[
		"'.$row['ID_SERVICO'].			'",
		"'.$row['DT_LANCAMENTO'].		'",
		"'.$row['DT_SERVICO'].			'",	
		"'.$row['NM_USUARIO'].			'",
		"'.$row['CD_MATRICULA_USUARIO'].'",	
		"'.$row['NM_SUPERVISAO'].		'",
		"'.$row['DS_TIPO_SERVICO'].		'",
		"'.$row['DS_ATIVO'].			'",
		"'.$row['DS_SISTEMA'].			'",
		"'.$row['DS_LOCAL'].			'",
		"'.$row['DS_TURMA'].			'",
		"'.$row['DS_STATUS'].			'",
		"'.$row['DS_EQUIPAMENTO'].		'",
		"'.$row['DS_TAG'].				'",
		"'.$row['DS_SN'].				'",
		"'.$row['DS_PRATELEIRA'].		'",
		"'.$row['HR_INI'].				'",
		"'.$row['HR_FIM'].				'",
		"'.$row['DS_OM'].				'",
		"'.$row['DS_OBS'].				'",
		"'.$row['DS_SERVICO'].			'",
		"'.$row['BL_APROPRIADO'].		'"],';	
	}
	$dados = substr($dados, 0, strlen($dados) - 1) . '],';  //remove a última virgula e completa sessão "data"



	//preenche sessão usuarios
	$dados .= '"usuario":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '
		{"ID":"'.$row['ID_USUARIO'].	'","NOME":"'.$row['NM_USUARIO'].'"},';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão supervisoes
	$dados .= '"supervisao":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '
		{"NOME":"'.$row['NM_SUPERVISAO'].	'","ID":"'.$row['ID_SUPERVISAO']. '"},';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão tipo servicos
	$dados .= '"tipo_servico":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '
		{"DS":"'.$row['DS_TIPO_SERVICO'].	'","ID":"'.$row['ID_TIPO_SERVICO'].'"},';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão ativo
	$dados .= '"ativo":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '
		{"DS":"'.$row['DS_ATIVO'].	'","ID":"'.$row['ID_ATIVO'].'"},';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão sistema
	$dados .= '"sistema":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '
		{"DS":"'.$row['DS_SISTEMA'].	'","ID":"'.$row['ID_SISTEMA'].'"},';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão local
	$dados .= '"local":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '
		{"DS":"'.$row['DS_LOCAL'].	'","ID":"'.$row['ID_LOCAL'].'"},';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão TURMA
	$dados .= '"turma":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '
		{"DS":"'.$row['DS_TURMA'].	'","ID":"'.$row['ID_TURMA'].'"},';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão status
	$dados .= '"status":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '
		{"DS":"'.$row['DS_STATUS'].	'","ID":"'.$row['ID_STATUS'].'"},';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão equipamento
	$dados .= '"equipamento":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '
		{"DS":"'.$row['DS_EQUIPAMENTO'].	'","ID":"'.$row['ID_EQUIPAMENTO'].'"},';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão tag
	$dados .= '"tag":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '[
		"'.$row['DS_TAG'].	'"],';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão SN
	$dados .= '"sn":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '[
		"'.$row['DS_SN'].	'"],';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão prateleira
	$dados .= '"prateleira":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '[
		"'.$row['DS_PRATELEIRA'].	'"],';
	}
	$dados = substr($dados, 0, strlen($dados) - 1). '],';		//remove a última virgula



	//preenche sessão om
	$dados .= '"om":[';
	mysqli_data_seek($result, 0);
	while($row = mysqli_fetch_array($result)) {
		$dados .= '[
		"'.$row['DS_OM'].	'"],';
	}
	$dados = substr($dados, 0, strlen($dados) - 1);		//remove a última virgula




	//Fechamento do arquivo e impressão
	$dados .=']}';
	echo $dados;
}else{
	echo '{"data":[]}';
}
mysqli_close($con);
?>
