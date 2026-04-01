<?php
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 			

	include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller
	$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";

	$ID_MATERIAL = $_POST['ID_MATERIAL'];
	$DS_MATERIAL = $_POST['DS_MATERIAL'];
	$ID_CLASSIFICACAO = $_POST['ID_CLASSIFICACAO'];
	$ID_EQUIPAMENTO = $_POST['ID_EQUIPAMENTO'];
	
	$CD_VALE = $_POST['CD_VALE'];
	$NR_PRECO = $_POST['NR_PRECO'];
	$DS_FABRICANTE = $_POST['DS_FABRICANTE'];
	$DS_PARTNUMBER_FABRICANTE = $_POST['DS_PARTNUMBER_FABRICANTE'];
	$BT_ATIVO = $_POST["BT_ATIVO"];

	$TP_FOTO_MATERIAL =  $_FILES['TP_FOTO_MATERIAL']['tmp_name'];
	$TAMANHO_FOTO_MATERIAL = $_FILES['TP_FOTO_MATERIAL']['size'];
 	$fp = fopen($TP_FOTO_MATERIAL, "rb");
	$CONTEUDO_FOTO_MATERIAL = fread($fp, $TAMANHO_FOTO_MATERIAL);
	$CONTEUDO_FOTO_MATERIAL = addslashes($CONTEUDO_FOTO_MATERIAL);
 	fclose($fp);
	
	$ID_POSICAO = $_POST["ID_POSICAO"];

	function settext($str){
		$str = str_replace("\r\n", "<br>", $str);
		$str = str_replace("\r", "<br>", $str);
		$str = str_replace("\n", "<br>", $str);
		$str = str_replace("'", "", $str);
		$str = str_replace('"', "", $str);		
		return $str;		
	}
	
	mysqli_select_db($con, "MATERIAIS");	//banco a se conectar
	$tabela = "TBL_MATERIAIS";
	$queryMaterial = "UPDATE TBL_MATERIAIS SET CD_VALE_MATERIAL = '{$CD_VALE}', DS_MATERIAL = '".settext($DS_MATERIAL)."',
ID_CLASSIFICACAO = '{$ID_CLASSIFICACAO}', NR_PRECO = '{$NR_PRECO}', DS_FABRICANTE = '".settext($DS_FABRICANTE)."', DS_PARTNUMBER_FABRICANTE = '".settext($DS_PARTNUMBER_FABRICANTE)."', ID_EQUIPAMENTO = '{$ID_EQUIPAMENTO}', TP_FOTO_MATERIAL = '{$CONTEUDO_FOTO_MATERIAL}', BT_ATIVO = '{$BT_ATIVO}' WHERE ID_MATERIAL = ".$ID_MATERIAL;
	$insereMaterial = mysqli_query($con, $queryMaterial);
	$ID_MATERIAL = mysqli_insert_id($con);
// echo $queryMaterial;
	if (!$insereMaterial) {
		echo '
			<script>
				alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
				window.location = "/sgm/materiais/cadastros/index.php";
			</script>';
	} else {
		echo '
			<script>
				alert("Material cadastrado com sucesso!");
				window.location = "/sgm/materiais/cadastros/index.php";
			</script>';
	}

	if (sizeof($ID_POSICAO) > 0) {
		// APLICABILIDADE:
		for ($i=0; $i < sizeof($ID_POSICAO); $i++) { 
			$queryPosicao = "UPDATE ON TBL_MATERIAIS_POSICOES (ID_MATERIAL, ID_POSICAO) VALUES ({$ID_MATERIAL}, {$ID_POSICAO[$i]})";
			$insereAplicabilidade = mysqli_query($con, $queryPosicao);
		}
	}
?>


