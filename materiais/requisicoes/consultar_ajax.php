<?php
header('Content-Type: application/json; charset=utf-8');
include($_SERVER['DOCUMENT_ROOT'].'/classes/conexao.php');

session_start();

//identifica se há filtro como parametro
if (isset($_REQUEST['w']) && strlen($_REQUEST['w'])>0){
	$w = ("WHERE TBL_REQUISICOES.ID_REQUISICAO = ". $_REQUEST['w']);
}else{
	$w = "";
}

//identifica se é para filtrar por solicitante
if (isset($_REQUEST['q']) && strlen($_REQUEST['q'])==1){
	$w = ("WHERE TBL_REQUISICOES.ID_SOLICITANTE = ". $_SESSION['ID_USUARIO']);
}

//filtro para filtrar por tipo
if (isset($_REQUEST['t']) && strlen($_REQUEST['t'])>0){
	//checa o tipo de requisicao
	$tipo = $_REQUEST['t'];
	if ($tipo == "Investimento"){$tipo = " = 7";}	//Pega todos os investimentos
	if ($tipo == "Custeio"){$tipo = "<> 7 AND TBL_REQUISICOES.ID_TIPO_REQUISICAO <> 9";}	// Pega todos os custeios exceto os aguardando TTM (status 9)
	if ($tipo == "TTM"){$tipo = " = 9";}	// Pega todos os custeios guardando TTM (status 9)
	
	//checa se há mais algum parametro passado no request
	if (isset($_REQUEST['q']) && $_REQUEST['q']==1){
		$w .= " AND ";
	}else{
		$w .= " WHERE ";
	}
	
	$w .= " TBL_REQUISICOES.ID_TIPO_REQUISICAO " .$tipo;
}

//identifica se é para filtrar por status
if (isset($_REQUEST['o']) && strlen($_REQUEST['o']) >0){
	$o = $_REQUEST['o'];

	if($o == 11){
		// não executa nada
	}else{
		$w .= (" AND TBL_REQUISICOES.ID_STATUS = ". $o);
	}
}

mysqli_set_charset($con, "utf8");	//Configuração de idioma
if (!$con) {
    die('Erro de conexão: ' . mysqli_error($con));
}

mysqli_select_db($con, 'MATERIAIS');
$sql="SELECT TBL_REQUISICOES.*,

REPLACE(REPLACE(REPLACE(CONCAT('R$ ', FORMAT((NR_VALOR_UNITARIO),2)),'.','|'),',','.'),'|',',') AS NR_VALOR_UNITARIO,
REPLACE(REPLACE(REPLACE(CONCAT('R$ ', FORMAT((NR_QUANTIDADE*NR_VALOR_UNITARIO),2)),'.','|'),',','.'),'|',',') AS TOTAL_VALOR,
REPLACE(REPLACE(REPLACE(CONCAT('R$ ', FORMAT((NR_VALOR_UNITARIO_FINAL),2)),'.','|'),',','.'),'|',',') AS NR_VALOR_UNITARIO_FINAL,
REPLACE(REPLACE(REPLACE(CONCAT('R$ ', FORMAT((NR_QUANTIDADE*NR_VALOR_UNITARIO_FINAL),2)),'.','|'),',','.'),'|',',') AS TOTAL_VALOR_FINAL,


IF(DT_SOLICITACAO_RC, DATE_FORMAT(DT_SOLICITACAO_RC,'%d/%m/%Y'),NULL) AS DT_SOLICITACAO_RC,
IF(DT_CRIACAO_RC, DATE_FORMAT(DT_CRIACAO_RC,'%d/%m/%Y'),NULL) AS DT_CRIACAO_RC,
IF(DT_PROMESSA, DATE_FORMAT(DT_PROMESSA,'%d/%m/%Y'),NULL) AS DT_PROMESSA,
IF(DT_INICIAL_PEDIDO, DATE_FORMAT(DT_INICIAL_PEDIDO,'%d/%m/%Y'),NULL) AS DT_INICIAL_PEDIDO,
IF(DT_ENTREGA_AXO, DATE_FORMAT(DT_ENTREGA_AXO,'%d/%m/%Y'),NULL) AS DT_ENTREGA_AXO,
IF(DT_ENTREGA_SEDE, DATE_FORMAT(DT_ENTREGA_SEDE,'%d/%m/%Y'),NULL) AS DT_ENTREGA_SEDE,

PROJETOS.TBL_PROJETOS.DS_PROJETO,
PROJETOS.TBL_PROJETOS.CD_PROJETO,
PROJETOS.TBL_ELEMENTOS_PEP.CD_ELEMENTO,
PROJETOS.TBL_ELEMENTOS_PEP.DS_ELEMENTO,

TBL_MATERIAIS.DS_MATERIAL,
TBL_MATERIAIS.DS_FABRICANTE,
GERAL.TBL_EQUIPAMENTOS.*,
GERAL.TBL_SUB_SISTEMAS.*,
GERAL.TBL_SISTEMAS.*,

(SELECT USUARIOS.TBL_USUARIOS.NM_USUARIO FROM USUARIOS.TBL_USUARIOS WHERE MATERIAIS.TBL_REQUISICOES.ID_REQUISITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO) NM_REQUISITANTE,
(SELECT USUARIOS.TBL_USUARIOS.CD_MATRICULA FROM USUARIOS.TBL_USUARIOS WHERE MATERIAIS.TBL_REQUISICOES.ID_REQUISITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO) CD_MAT_REQ,
(SELECT USUARIOS.TBL_USUARIOS.NM_USUARIO FROM USUARIOS.TBL_USUARIOS WHERE MATERIAIS.TBL_REQUISICOES.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO) NM_SOLICITANTE,
(SELECT USUARIOS.TBL_USUARIOS.CD_MATRICULA FROM USUARIOS.TBL_USUARIOS WHERE MATERIAIS.TBL_REQUISICOES.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO) CD_MAT_SOLI,
(SELECT TBL_STATUS.DS_STATUS FROM TBL_STATUS WHERE TBL_REQUISICOES.ID_STATUS = TBL_STATUS.ID_STATUS) DS_STATUS_VERIFICAR_RC,
(SELECT LOCACAO.TBL_PLANTAS.CD_CENTRO FROM LOCACAO.TBL_PLANTAS WHERE MATERIAIS.TBL_REQUISICOES.ID_PLANTA = LOCACAO.TBL_PLANTAS.ID_PLANTA) CD_CENTRO,
(SELECT TBL_TIPOS_REQUISICOES.DS_TIPO_REQUISICAO FROM TBL_TIPOS_REQUISICOES WHERE MATERIAIS.TBL_REQUISICOES.ID_TIPO_REQUISICAO = TBL_TIPOS_REQUISICOES.ID_TIPO_REQUISICAO) DS_TIPO_REQUISICAO

FROM TBL_REQUISICOES 

left JOIN PROJETOS.TBL_ELEMENTOS_PEP ON TBL_REQUISICOES.ID_ELEMENTO_PEP = PROJETOS.TBL_ELEMENTOS_PEP.ID_ELEMENTO_PEP
left JOIN PROJETOS.TBL_PROJETOS ON PROJETOS.TBL_ELEMENTOS_PEP.ID_PROJETO = PROJETOS.TBL_PROJETOS.ID_PROJETO

left JOIN TBL_MATERIAIS ON TBL_REQUISICOES.ID_MATERIAL = TBL_MATERIAIS.ID_MATERIAL
left JOIN GERAL.TBL_EQUIPAMENTOS ON TBL_MATERIAIS.ID_EQUIPAMENTO = GERAL.TBL_EQUIPAMENTOS.ID_EQUIPAMENTO
left JOIN GERAL.TBL_SUB_SISTEMAS ON GERAL.TBL_EQUIPAMENTOS.ID_SUB_SISTEMA = GERAL.TBL_SUB_SISTEMAS.ID_SUB_SISTEMA
left join GERAL.TBL_SISTEMAS ON GERAL.TBL_SUB_SISTEMAS.ID_SISTEMA = GERAL.TBL_SISTEMAS.ID_SISTEMA
".$w;
// echo $sql."<br><br>";
$query = mysqli_query($con,$sql);
$total = mysqli_num_rows($query);

if ($total >0){
	while ($row=mysqli_fetch_assoc($query)){
		$result[] = $row;
	}

	$array = $result;
	$find = null;
	$replace = "";

	function recursive_array_replace ($find, $replace, $array) {
		if (!is_array($array)) {
			return str_replace($find, $replace, $array);
		}
	
		$newArray = [];
		foreach ($array as $key => $value) {
			$newArray[$key] = recursive_array_replace($find, $replace, $value);
		}
		return $newArray;
	}

	$dados = recursive_array_replace ($find, $replace, $array);

	echo json_encode(array("data"=>$dados));

}else echo '{"data":[]}';

mysqli_close($con);
?>
