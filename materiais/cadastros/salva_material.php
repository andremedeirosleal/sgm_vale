<?php
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php");
	include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller	

	function settext($str){
		$str = str_replace("\r\n", "<br>", $str);
		$str = str_replace("\r", "<br>", $str);
		$str = str_replace("\n", "<br>", $str);
		$str = str_replace("'", "", $str);
		$str = str_replace('"', "", $str);		
		return $str;		
	}

	$tipo = $_POST['tipo'];


	


	if ($tipo == "material") {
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

		mysqli_select_db($con, "MATERIAIS");	//banco a se conectar
		$queryMaterial = "INSERT INTO TBL_MATERIAIS (CD_VALE_MATERIAL, DS_MATERIAL, ID_CLASSIFICACAO,NR_PRECO, DS_FABRICANTE, DS_PARTNUMBER_FABRICANTE, ID_EQUIPAMENTO, TP_FOTO_MATERIAL, BT_ATIVO) VALUES ('{$CD_VALE}', '".settext($DS_MATERIAL)."', '{$ID_CLASSIFICACAO}', '{$NR_PRECO}', '".settext($DS_FABRICANTE)."', '".settext($DS_PARTNUMBER_FABRICANTE)."', '{$ID_EQUIPAMENTO}', '{$CONTEUDO_FOTO_MATERIAL}', '{$BT_ATIVO}')";
		$insereMaterial = mysqli_query($con, $queryMaterial);
		$ID_MATERIAL = mysqli_insert_id($con);
		// echo $queryMaterial . "<br>";
		if (!$insereMaterial) {
			echo '
				<script>
					alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
					window.location = "/sgm/materiais/cadastros/cad_material.php";
				</script>';
		} else {
			echo '
				<script>
					alert("Material cadastrado com sucesso!");
					window.location = "/sgm/materiais/cadastros/cad_material.php";
				</script>';
		}

		if (sizeof($ID_POSICAO) > 0) {
			// APLICABILIDADE:
			for ($i=0; $i < sizeof($ID_POSICAO); $i++) { 
				$queryPosicao = "INSERT INTO TBL_MATERIAIS_POSICOES (ID_MATERIAL, ID_POSICAO) VALUES ({$ID_MATERIAL}, {$ID_POSICAO[$i]})";
				$insereAplicabilidade = mysqli_query($con, $queryPosicao);
			}
		}
	} 
	elseif ($tipo == "posicao") {
		$ID_SUPERVISAO = $_POST['ID_SUPERVISAO'];
		$DS_POSICAO = $_POST['DS_POSICAO'];

		mysqli_select_db($con, "LOCACAO");	//banco a se conectar
		$queryPosicao = "INSERT INTO TBL_POSICOES (ID_SUPERVISAO, DS_POSICAO) VALUES ({$ID_SUPERVISAO}, '".settext($DS_POSICAO)."')";
		$inserePosicao = mysqli_query($con, $queryPosicao);

		if (!$inserePosicao) {
			echo '
				<script>
					alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
					window.location = "/sgm/materiais/";
				</script>';
		} else {
			echo '
				<script>
					alert("Posição cadastrada com sucesso!");
					window.location = "/sgm/materiais/";
				</script>';
			}
	}
	elseif ($tipo == "endereco") {
		$ID_POSICAO = $_POST['ID_POSICAO'];
		$DS_ENDERECO = $_POST['DS_ENDERECO'];

		mysqli_select_db($con, "LOCACAO");	//banco a se conectar
		$queryPosicao = "INSERT INTO TBL_ENDERECOS (ID_POSICAO, DS_ENDERECO) VALUES ({$ID_POSICAO}, '".settext($DS_ENDERECO)."')";
		$inserePosicao = mysqli_query($con, $queryPosicao);

		if (!$inserePosicao) {
			echo '
				<script>
					alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
					window.location = "/sgm/materiais/";
				</script>';
		} else {
			echo '
				<script>
					alert("Endereço cadastrado com sucesso!");
					window.location = "/sgm/materiais/";
				</script>';
			}
	}
?>


