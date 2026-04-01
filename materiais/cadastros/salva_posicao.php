<?php
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 			
	include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/sidebar/sidebar.php");				//inclui menu do caller
	$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";

	$ID_SUPERVISAO = $_POST['ID_SUPERVISAO'];
	$DS_POSICAO = $_POST['DS_POSICAO'];

	function settext($str){
		$str = str_replace("\r\n", "<br>", $str);
		$str = str_replace("\r", "<br>", $str);
		$str = str_replace("\n", "<br>", $str);
		$str = str_replace("'", "", $str);
		$str = str_replace('"', "", $str);		
		return $str;		
	}
	mysqli_select_db($con, "LOCACAO");	//banco a se conectar
	$tabela = "TBL_POSICOES";
	$queryPosicao = "INSERT INTO TBL_POSICOES (ID_SUPERVISAO, DS_POSICAO) VALUES ({$ID_SUPERVISAO}, '".settext($DS_POSICAO)."')";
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