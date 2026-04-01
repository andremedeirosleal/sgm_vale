<?php
	session_start();
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 			
	include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//sidebar
	$_SESSION['caller'] = "/sgm/materiais/bordo/index.php";

	checalogin();

	$tipo = $_POST['tipo'];
	$ID_MATERIAL_POSICAO = $_POST['ID_MATERIAL_POSICAO'];
	$ID_MOVIMENTACAO = $_POST['ID_MOVIMENTACAO'];
	$NR_QTD = $_POST['NR_QTD'];
	$ID_MATERIAL = $_POST['ID_MATERIAL'];
	$NR_SERIE = $_POST['NR_SERIE'];
	$NR_PATRIMONIO = $_POST['NR_PATRIMONIO'];
	$NR_NOTA_MANUTENCAO = $_POST['NR_NOTA_MANUTENCAO'];
	$DS_DEFEITO = $_POST['DS_DEFEITO'];
	$ID_USUARIO = $_POST['ID_USUARIO'];
	$DS_REPARO = $_POST['DS_REPARO'];
	$NR_ORDEM_MANUTENCAO = $_POST['NR_ORDEM_MANUTENCAO'];
	$ID_STATUS_REPARO = $_POST['ID_STATUS_REPARO'];
	$codedit = $_POST['codedit'];
	$data ='"'.date('Y-m-d').'"';


	echo "string";

	function settext($str){
		$str = str_replace("\r\n", "<br>", $str);
		$str = str_replace("\r", "<br>", $str);
		$str = str_replace("\n", "<br>", $str);
		$str = str_replace("'", "", $str);
		$str = str_replace('"', "", $str);		
		return $str;		
	}
	mysqli_select_db($con, "MATERIAIS");	//banco a se conectar
	
	if ($tipo == "cadastro") {
		$queryMaterial = "SELECT ID_MATERIAL FROM TBL_MATERIAIS_POSICOES WHERE ID_MATERIAL_POSICAO = ".$ID_MATERIAL_POSICAO;
		$SELECT = mysqli_query($con, $queryMaterial);
		$ID_MATERIAL = mysqli_fetch_assoc($SELECT);
		for ($i=0; $i < $NR_QTD; $i++) { 
		$queryReparo = "INSERT INTO TBL_REPAROS (ID_MOVIMENTACAO, DT_CADASTRO, ID_MATERIAL, NR_SERIE, NR_PATRIMONIO, NR_NOTA_MANUTENCAO, DS_DEFEITO, ID_CADASTRADO_POR) VALUES (".$ID_MOVIMENTACAO.", ".$data.", ". $ID_MATERIAL['ID_MATERIAL']. ", '".$NR_SERIE[$i]."', '" .$NR_PATRIMONIO[$i]. "', '" .$NR_NOTA_MANUTENCAO[$i]. "', '" .settext($DS_DEFEITO[$i])."', '".$_SESSION['ID_USUARIO']."')";
		echo $queryReparo;
			$insereReparo = mysqli_query($con, $queryReparo) or die (mysqli_error($con));
		}
		if (!$insereReparo) {
			echo '
				<script>
					alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
					window.location = "/sgm/materiais/bordo/tabelas/aguardando_entrada.php";
				</script>';
		} else {
			echo '
				<script>
					alert("Reparo cadastrado com sucesso!");
					window.location = "/sgm/materiais/bordo/tabelas/aguardando_entrada.php";
				</script>';
		}

		if (sizeof($ID_POSICAO) > 0) {
			// APLICABILIDADE:
			for ($i=0; $i < sizeof($ID_POSICAO); $i++) { 
				$queryPosicao = "UPDATE ON TBL_MATERIAIS_POSICOES (ID_MATERIAL, ID_POSICAO) VALUES ({$ID_MATERIAL}, {$ID_POSICAO[$i]})";
				$insereAplicabilidade = mysqli_query($con, $queryPosicao);
			}
		}
	} else if ($tipo == "edicao") {
		
		if ($ID_STATUS_REPARO == '4') {
			$queryUpdate = "UPDATE TBL_REPAROS SET NR_SERIE = '".$NR_SERIE."', NR_PATRIMONIO = '".$NR_PATRIMONIO."', NR_NOTA_MANUTENCAO = '".$NR_NOTA_MANUTENCAO."', DT_CADASTRO = ".$data.",DS_DEFEITO = '".settext($DS_DEFEITO)."', ID_STATUS_REPARO = '" .$ID_STATUS_REPARO. "', ID_TECNICO = '" .$ID_USUARIO."', DS_REPARO = '" .settext($DS_REPARO). "', NR_ORDEM_MANUTENCAO = '" .$NR_ORDEM_MANUTENCAO."' WHERE ID_REPARO = " .$codedit;


			echo $queryUpdate."<br><br><br><br><br>";
			$insereUpdate = mysqli_query($con, $queryUpdate) or die (mysqli_error($con));
		} 
		if ($ID_STATUS_REPARO == '7') {
			$queryUpdate = "UPDATE TBL_REPAROS SET NR_SERIE = '".$NR_SERIE."', NR_PATRIMONIO = '".$NR_PATRIMONIO."', NR_NOTA_MANUTENCAO = '".$NR_NOTA_MANUTENCAO."', DT_CADASTRO = ".$data.",DS_DEFEITO = '".settext($DS_DEFEITO)."', ID_STATUS_REPARO = '" .$ID_STATUS_REPARO. "', DS_REPARO = '" .settext($DS_REPARO). "' WHERE ID_REPARO = " .$codedit;
			echo $queryUpdate."<br><br><br><br><br>";
			$insereUpdate = mysqli_query($con, $queryUpdate) or die (mysqli_error($con));
		} else {
			$queryUpdate = "UPDATE TBL_REPAROS SET NR_SERIE = '".$NR_SERIE."', NR_PATRIMONIO = '".$NR_PATRIMONIO."', NR_NOTA_MANUTENCAO = '".$NR_NOTA_MANUTENCAO."', DT_CADASTRO = ".$data.",DS_DEFEITO = '".settext($DS_DEFEITO)."', ID_STATUS_REPARO = '" .$ID_STATUS_REPARO. "', DS_REPARO = '" .settext($DS_REPARO). "' WHERE ID_REPARO = " .$codedit;	
			echo $queryUpdate."<br><br><br><br><br>";
			$insereUpdate = mysqli_query($con, $queryUpdate) or die (mysqli_error($con));
		}

		if (!$insereUpdate) {
			echo '
				<script>
					alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
					window.location = "/sgm/materiais/bordo/tabelas/aguardando_reparo.php";
				</script>';
		} if ($ID_STATUS_REPARO == 7) {
			$queryMaterial = "SELECT ID_MATERIAL_POSICAO FROM TBL_MATERIAIS_POSICOES WHERE ID_MATERIAL = ".$ID_MATERIAL." AND ID_POSICAO = 14";
			$SELECT = mysqli_query($con, $queryMaterial);
			$ID_MATERIAL = mysqli_fetch_assoc($SELECT);
			$m = $ID_MATERIAL['ID_MATERIAL_POSICAO'];
			echo '
				<script>
					alert("Andamento do reparo cadastrado com sucesso!");
					window.location = "/sgm/materiais/estoque/mov_material.php?m='.$m.'";
				</script>';

		}

		else {
			echo '
				<script>
					alert("Andamento do reparo cadastrado com sucesso!");
					window.location = "/sgm/materiais/bordo/tabelas/aguardando_reparo.php";
				</script>';
		}
	} else if ($tipo == "novo"){
		$queryMaterial = "SELECT ID_MATERIAL FROM TBL_MATERIAIS_POSICOES WHERE ID_MATERIAL_POSICAO = ".$ID_MATERIAL_POSICAO;
		echo $queryMaterial;
		$SELECT = mysqli_query($con, $queryMaterial);
		$ID_MATERIAL = mysqli_fetch_assoc($SELECT);
		echo($ID_MATERIAL['ID_MATERIAL']);
		$queryReparo = "INSERT INTO TBL_REPAROS (ID_MOVIMENTACAO, DT_CADASTRO, ID_MATERIAL, NR_SERIE, NR_PATRIMONIO, NR_NOTA_MANUTENCAO, DS_DEFEITO, ID_CADASTRADO_POR) VALUES (NULL, ".$data.", '". $ID_MATERIAL['ID_MATERIAL']. "', '".$NR_SERIE."', '" .$NR_PATRIMONIO. "', '" .$NR_NOTA_MANUTENCAO. "', '" .settext($DS_DEFEITO)."', ".$_SESSION['ID_USUARIO'].")";
		echo $queryReparo."<br><br><br><br><br>";
			$insereReparo = mysqli_query($con, $queryReparo) or die (mysqli_error($con));
		
		if (!$insereReparo) {
			echo '
				<script>
					alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
					window.location = "/sgm/materiais/bordo/tabelas/aguardando_entrada.php";
				</script>';
		} else {
			echo '
				<script>
					alert("Reparo cadastrado com sucesso!");
					window.location = "/sgm/materiais/bordo/tabelas/aguardando_entrada.php";
				</script>';
		}
	}

?>