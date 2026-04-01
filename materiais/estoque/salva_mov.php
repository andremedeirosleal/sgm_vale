<?php
	header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma
	session_start();

	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 			
	include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller
	
	$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";

	$ID_MATERIAL = $_POST['ID_MATERIAL'];
	$ID_POSICAO = $_POST['ID_POSICAO'];
	$ID_ENDERECO = $_POST['ID_ENDERECO'];
	$TP_MOV = $_POST['TP_MOV'];
	$NR_QTD = $_POST['NR_QTD'];
	$MOTIVO_UTIL = $_POST['MOTIVO_UTIL'];
	$ID_USUARIO = $_SESSION['ID_USUARIO'];
	$DT_INFO = $_POST['DT_MOV'];
	$MOVIMENTACAO = $_POST['MOVIMENTACAO'];
	$ID_POSICAO_2 = $_POST['ID_POSICAO_2'];

	$codedit = $_POST['codedit'];

	function settext($str){
		$str = str_replace("\r\n", "<br>", $str);
		$str = str_replace("\r", "<br>", $str);
		$str = str_replace("\n", "<br>", $str);
		$str = str_replace("'", "", $str);
		$str = str_replace('"', "", $str);		
		return $str;		
	}
	function formata_data($data){
		$year = substr($data,6,4);
		$month = substr($data,3,2);
		$day = substr($data,0,2);

		$rstData=$year."-".$month."-".$day;

		return $rstData;
	}
	
	mysqli_select_db($con, "MATERIAIS");	//banco a se conectar
	//Se for edição de registro ou aceite de movimentação temporária
	if ($codedit != null) {		
		
		for($i = 0; $i < count($ID_MATERIAL);$i++){
			//registra uma baixa definitiva de material 
			$querySalvaMovimentacao = "INSERT INTO TBL_MOV_MATERIAL (ID_MATERIAL_POSICAO, ID_ENDERECO, NR_QTD, ID_USUARIO, DT_INFO, DS_MOTIVO) VALUES (".$ID_MATERIAL[$i].", ". $ID_ENDERECO. ", ".($TP_MOV[$i] ? "+":"-").$NR_QTD[$i].", {$ID_USUARIO}, '".formata_data($DT_INFO)."',".toMySQL($MOTIVO_UTIL[$i]).")";
			$salvaMovimentacao = mysqli_query($con, $querySalvaMovimentacao) or die (mysqli_error($con));
			
		}
			//Atualiza a movimentação temporária para informar que esta foi aceita.
			$queryConcluiMovimentacao = "UPDATE TBL_MOVIMENTACOES SET NR_CONCLUSAO = 1 WHERE ID_MOVIMENTACAO = ".$codedit."";
			$ConcluiMovimentacao = mysqli_query($con, $queryConcluiMovimentacao) or die (mysqli_error($con));
		
		if (!$salvaMovimentacao || !$ConcluiMovimentacao) {
			echo '
				<script>
					alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
					window.location = "/sgm/materiais/estoque/em_movimentacao.php";
				</script>';
		} else {
			echo '
				<script>
					alert("Movimentação concluída com sucesso!");
					window.location = "/sgm/materiais/estoque/em_movimentacao.php";
				</script>';
			}
	} 
	//Se não é uma movimentação e não é edição
	// else if ($MOVIMENTACAO == null){
	// 	for($i = 0; $i < count($ID_MATERIAL);$i++){
	// 		$queryPosMat =  "SELECT ID_MATERIAL_POSICAO FROM TBL_MATERIAIS_POSICOES WHERE ID_POSICAO = " .$ID_POSICAO. " AND ID_MATERIAL = " .$ID_MATERIAL[$i]. "";
	// 		$resultado = mysqli_query($con, $queryPosMat) or die (mysqli_error($con));
	// 		$RESULT = mysqli_fetch_assoc($resultado);

	// 		$queryMovimentacao = "INSERT INTO TBL_MOV_MATERIAL (ID_MATERIAL_POSICAO, ID_ENDERECO, NR_QTD, ID_USUARIO, DT_INFO, DS_MOTIVO) VALUES (".$RESULT['ID_MATERIAL_POSICAO'].", ". $ID_ENDERECO. ", ".($TP_MOV[$i] ? "+":"-").$NR_QTD[$i].", {$ID_USUARIO}, '".formata_data($DT_INFO)."',".toMySQL($MOTIVO_UTIL[$i]).")";
	// 		$insereMovimentacao = mysqli_query($con, $queryMovimentacao) or die (mysqli_error($con));
	// 	}
		
	// 	//echo $queryPosMat;
	// 	//echo $queryMovimentacao;
				
	// 	if (!$insereMovimentacao) {
	// 		echo '
	// 			<script>
	// 				alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
	// 				window.location = "/sgm/materiais/estoque/mov_material.php";
	// 			</script>';
	// 	} else {
	// 		echo '
	// 			<script>
	// 				alert("Alteração de estoque salvo com sucesso!");
	// 				window.location = "/sgm/materiais/estoque/mov_material.php";
	// 			</script>';
	// 		}
	// } 
	//Se é uma movimentação e não é edição
	else {
		$insereMovimentacao = null;
		$insereEMMovimentacao = null;
		for($i = 0; $i < count($ID_MATERIAL);$i++){
			if(isset($MOVIMENTACAO[$i]) && $MOVIMENTACAO[$i] != null){
				$queryPosMat =  "SELECT ID_MATERIAL_POSICAO FROM TBL_MATERIAIS_POSICOES WHERE ID_POSICAO = " .$ID_POSICAO. " AND ID_MATERIAL = " .$ID_MATERIAL[$i]. "";
				$resultado = mysqli_query($con, $queryPosMat) or die (mysqli_error($con));
				$RESULT = mysqli_fetch_assoc($resultado);
	
				$queryMovimentacao = "INSERT INTO TBL_MOV_MATERIAL (ID_MATERIAL_POSICAO, ID_ENDERECO, NR_QTD, ID_USUARIO, DT_INFO, DS_MOTIVO) VALUES (".$RESULT['ID_MATERIAL_POSICAO'].", ". $ID_ENDERECO. ", ".($TP_MOV[$i] ? "+":"-").$NR_QTD[$i].", {$ID_USUARIO}, '".formata_data($DT_INFO)."',".toMySQL($MOTIVO_UTIL[$i]).");";
				$insereMovimentacao = mysqli_query($con, $queryMovimentacao) or die (mysqli_error($con));
				
				//Consulta informações do material da posição destino
				$queryPosMat =  "SELECT ID_MATERIAL_POSICAO FROM TBL_MATERIAIS_POSICOES WHERE ID_POSICAO = " .$ID_POSICAO_2. " AND ID_MATERIAL = " .$ID_MATERIAL[$i]. "";
				$resultado = mysqli_query($con, $queryPosMat) or die (mysqli_error($con));
				$result2 = mysqli_fetch_assoc($resultado);
				
				//Cria registro na tabela de movimentação temporária (limbo), para aguardar aprovação e baixar no destino
				$queryEMMovimentacao = "INSERT INTO TBL_MOVIMENTACOES (ID_MATERIAL_POSICAO, NR_QTD, ID_USUARIO, DT_INFO, ID_POSICAO_ORIGEM, ID_ENDERECO_ORIGEM) VALUES (".$result2['ID_MATERIAL_POSICAO'].", ".$NR_QTD[$i].", {$ID_USUARIO}, '".formata_data($DT_INFO)."', {$ID_POSICAO}, {$ID_ENDERECO} )";
				$insereEMMovimentacao = mysqli_query($con, $queryEMMovimentacao) or die (mysqli_error($con));
				$ID_MOVIMENTACAO = mysqli_insert_id($con);
			}
			else{
				$queryPosMat =  "SELECT ID_MATERIAL_POSICAO FROM TBL_MATERIAIS_POSICOES WHERE ID_POSICAO = " .$ID_POSICAO. " AND ID_MATERIAL = " .$ID_MATERIAL[$i]. "";
				$resultado = mysqli_query($con, $queryPosMat) or die (mysqli_error($con));
				$result1 = mysqli_fetch_assoc($resultado);
				
				//Baixa o material ma posição de origem
				$queryMovimentacao = "INSERT INTO TBL_MOV_MATERIAL (ID_MATERIAL_POSICAO, ID_ENDERECO, NR_QTD, ID_USUARIO, DT_INFO, DS_MOTIVO) VALUES (".$result1['ID_MATERIAL_POSICAO'].", ". $ID_ENDERECO. ", ".($TP_MOV[$i] ? "+":"-").$NR_QTD[$i].", {$ID_USUARIO}, '".formata_data($DT_INFO)."',".toMySQL($MOTIVO_UTIL[$i]).")";
				$insereMovimentacao = mysqli_query($con, $queryMovimentacao) or die (mysqli_error($con));
				
				
				//Consulta informações do material da posição destino
				// $queryPosMat =  "SELECT ID_MATERIAL_POSICAO FROM TBL_MATERIAIS_POSICOES WHERE ID_POSICAO = " .$ID_POSICAO_2. " AND ID_MATERIAL = " .$ID_MATERIAL[$i]. "";
				// $resultado = mysqli_query($con, $queryPosMat) or die (mysqli_error($con));
				// $result2 = mysqli_fetch_assoc($resultado);
				
				// //Cria registro na tabela de movimentação temporária (limbo), para aguardar aprovação e baixar no destino
				// $queryEMMovimentacao = "INSERT INTO TBL_MOVIMENTACOES (ID_MATERIAL_POSICAO, NR_QTD, ID_USUARIO, DT_INFO, ID_POSICAO_ORIGEM, ID_ENDERECO_ORIGEM) VALUES (".$result2['ID_MATERIAL_POSICAO'].", ".$NR_QTD[$i].", {$ID_USUARIO}, '".formata_data($DT_INFO)."', {$ID_POSICAO}, {$ID_ENDERECO} )";
				// $insereEMMovimentacao = mysqli_query($con, $queryEMMovimentacao) or die (mysqli_error($con));
				// $ID_MOVIMENTACAO = mysqli_insert_id($con);
			}
		}
	
		if ($ID_POSICAO_2 == 13) {
			echo '
				<script>
					alert("Alteração de estoque salvo com sucesso!");
					window.location = "/sgm/materiais/bordo/incluir_reparo.php?mp='.$result1['ID_MATERIAL_POSICAO'].'&qtd='.$NR_QTD[0].'&mov='.$ID_MOVIMENTACAO.'";
				</script>';
		}else {
			echo '
				<script>
					alert("Alteração de estoque salvo com sucesso!");
					window.location = "/sgm/materiais/estoque/mov_material.php";
				</script>';
		}
	}
    function toMySQL($value){
        if (is_null($value) or empty($value)) {
            return "NULL";
        }
        $Temp = str_replace(",", ".", $value);
        if (is_numeric($Temp)) {
            return $Temp;
        }
        $String = str_replace('"', "\"", $value);
        $String = str_replace("'", "\'", $value);
        return "\"" . $String . "\"";
    }

?>


