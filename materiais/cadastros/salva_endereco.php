<?php
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 			
	include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/sidebar/sidebar.php");				//inclui menu do caller
	$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";

	$ID_POSICAO = $_POST['ID_POSICAO'];
	$DS_ENDERECO = $_POST['DS_ENDERECO'];
	function settext($str){
		$str = str_replace("\r\n", "<br>", $str);
		$str = str_replace("\r", "<br>", $str);
		$str = str_replace("\n", "<br>", $str);
		$str = str_replace("'", "", $str);
		$str = str_replace('"', "", $str);		
		return $str;		
	}
	mysqli_select_db($con, "LOCACAO");	//banco a se conectar
	$tabela = "TBL_ENDERECOS";
	$queryPosicao = "INSERT INTO TBL_ENDERECOS (ID_POSICAO, DS_ENDERECO) VALUES ({$ID_POSICAO}, '".settext($DS_ENDERECO)."')";
	echo $queryPosicao;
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
				alert("Material cadastrado com sucesso!");
				window.location = "/sgm/materiais/";
			</script>';
		}

?>