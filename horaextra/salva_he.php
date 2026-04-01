<?php
	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");	
	include($_SERVER['DOCUMENT_ROOT']."/classes/rodape.php");
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php");
	// include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller	
	
	function getFullHour($hora) {
	    $seconds = intval($hora); //Converte para inteiro

	    $negative = $seconds < 0; //Verifica se é um valor negativo

	    if ($negative) {
	        $seconds = -$seconds; //Converte o negativo para positivo para poder fazer os calculos
	    }

	    $hours = floor($seconds / 3600);
	    $mins = floor(($seconds - ($hours * 3600)) / 60);
	    $secs = floor($seconds % 60);

	    $sign = $negative ? '-' : ''; //Adiciona o sinal de negativo se necessário

	    return $sign . sprintf('%02d:%02d:%02d', $hours, $mins, $secs);
	}
	function settext($str){
		$str = str_replace("\r\n", "<br>", $str);
		$str = str_replace("\r", "<br>", $str);
		$str = str_replace("\n", "<br>", $str);
		$str = str_replace("'", "", $str);
		$str = str_replace('"', "", $str);		
		return $str;		
	}
	


		$ID_LOCAL = $_POST['ID_LOCAL'];
		$ID_TP_MOTIVO = $_POST['ID_TP_MOTIVO'];
		$ID_USUARIO = $_POST['ID_USUARIO'];
		$TP_HE = $_POST['TP_HE'];
		$NR_TEMPO_HE = $_POST['NR_TEMPO_HE'];
		$DT_HE_INICIO = $_POST['DT_HE_INICIO'];
		$DT_HE_FIM = $_POST['DT_HE_FIM'];
		$HR_HE_INICIO = $_POST['HR_HE_INICIO'];
		$HR_HE_FIM = $_POST['HR_HE_FIM'];
		$ID_USUARIO_CADASTRANTE = $_SESSION['ID_USUARIO'];
		$ID_SUPERVISAO = $_POST['ID_SUPERVISAO'];
		

		echo("LOCAL: " . $ID_LOCAL. "<br>");
		echo("ID_TP_MOTIVO: " . $ID_TP_MOTIVO. "<br>");
		echo("ID_USUARIO: " . $ID_USUARIO. "<br>");
		echo("TP_HE: " . $TP_HE. "<br>");
		echo("NR_TEMPO_HE: " . $NR_TEMPO_HE. "<br>");
		echo("DT_HE_INICIO: " . $DT_HE_INICIO. "<br>");
		echo("DT_HE_FIM: " . $DT_HE_FIM. "<br>");
		echo("HR_HE_INICIO: " . $HR_HE_INICIO. "<br>");
		echo("HR_HE_FIM: " . $HR_HE_FIM. "<br>");
		echo("ID_USUARIO_CADASTRANTE: " . $ID_USUARIO_CADASTRANTE. "<br>");

			mysqli_select_db($con, "horas_extras");	//banco a se conectar



		if ($TP_HE == 4){
			$queryHE = "INSERT INTO tbl_hora_extra (ID_SUPERVISAO, ID_TP_MOTIVO, ID_USUARIO, TP_HE, NR_TEMPO_HE, DT_HE_INICIO, DT_HE_FIM, HR_HE_INICIO, HR_HE_FIM, ID_USUARIO_CADASTRANTE) VALUES ('{$ID_SUPERVISAO}', '{$ID_TP_MOTIVO}', '{$ID_USUARIO}', '{$TP_HE}', '-{$NR_TEMPO_HE}', '{$DT_HE_INICIO}','{$DT_HE_FIM}','{$HR_HE_INICIO}','{$HR_HE_FIM}', '{$ID_USUARIO_CADASTRANTE}')";
			$insereHE = mysqli_query($con, $queryHE);
			echo($queryHE)."<br>";
			echo $insereHE;
			if (!$insereHE) {
				echo '
					<script>
						alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
						window.location = "/sgm/horaextra/cadastro_he.php";
					</script>';
			} else {
				echo '
					<script>
						alert("Hora extra cadastrada com sucesso!");
						window.location = "/sgm/horaextra/cadastro_he.php";
					</script>';
			}
			
		}
		elseif ($TP_HE == 1) {
			if ($NR_TEMPO_HE > '02:00') {
			$partes = explode(':', $NR_TEMPO_HE);
			$NR_TEMPO_HE = $partes[0] * 3600 + $partes[1] * 60 + $partes[2];
			$NR_TEMPO_HE = $NR_TEMPO_HE - 7200;
			$NR_TEMPO_HE = getFullHour($NR_TEMPO_HE);				
			$queryHE = "INSERT INTO tbl_hora_extra (ID_SUPERVISAO, ID_LOCAL, ID_TP_MOTIVO, ID_USUARIO, TP_HE, NR_TEMPO_HE_PAGA, NR_TEMPO_HE_FOLGAVEL, DT_HE_INICIO, DT_HE_FIM, HR_HE_INICIO, HR_HE_FIM, ID_USUARIO_CADASTRANTE) VALUES ('{$ID_SUPERVISAO}', '{$ID_LOCAL}', '{$ID_TP_MOTIVO}', '{$ID_USUARIO}', '{$TP_HE}', '{$NR_TEMPO_HE}', '02:00:00', '{$DT_HE_INICIO}','{$DT_HE_FIM}','{$HR_HE_INICIO}','{$HR_HE_FIM}', '{$ID_USUARIO_CADASTRANTE}')";
			$insereHE = mysqli_query($con, $queryHE); 
			echo mysqli_error($con) . "<br>";
			echo($queryHE)."<br>";
			
			} else {
			$queryHE = "INSERT INTO tbl_hora_extra (ID_SUPERVISAO, ID_LOCAL, ID_TP_MOTIVO, ID_USUARIO, TP_HE, NR_TEMPO_HE_FOLGAVEL, DT_HE_INICIO, DT_HE_FIM, HR_HE_INICIO, HR_HE_FIM, ID_USUARIO_CADASTRANTE) VALUES ('{$ID_SUPERVISAO}', '{$ID_LOCAL}', '{$ID_TP_MOTIVO}', '{$ID_USUARIO}', '{$TP_HE}', '{$NR_TEMPO_HE}', '{$DT_HE_INICIO}','{$DT_HE_FIM}','{$HR_HE_INICIO}','{$HR_HE_FIM}', '{$ID_USUARIO_CADASTRANTE}')";
			$insereHE = mysqli_query($con, $queryHE);
			echo mysqli_error($con);

			echo ($queryHE)."<br>";
			echo $insereHE;
			}
			
			if (!$insereHE) {
				echo '
				<script>
					alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
					window.location = "/sgm/horaextra/cadastro_he.php";
				</script>';
			} else {
				echo '
					<script>
						alert("Hora extra cadastrada com sucesso!");
						window.location = "/sgm/horaextra/cadastro_he.php";
					</script>';
			}

		}
		else{
			mysqli_select_db($con, "horas_extras");	//banco a se conectar
			$queryHE = "INSERT INTO tbl_hora_extra (ID_SUPERVISAO, ID_LOCAL, ID_TP_MOTIVO, ID_USUARIO, TP_HE, NR_TEMPO_HE, DT_HE_INICIO, DT_HE_FIM, HR_HE_INICIO, HR_HE_FIM, ID_USUARIO_CADASTRANTE) VALUES ('{$ID_SUPERVISAO}', '{$ID_LOCAL}', '{$ID_TP_MOTIVO}', '{$ID_USUARIO}', '{$TP_HE}', '{$NR_TEMPO_HE}', '{$DT_HE_INICIO}','{$DT_HE_FIM}','{$HR_HE_INICIO}','{$HR_HE_FIM}', '{$ID_USUARIO_CADASTRANTE}')";
			$insereHE = mysqli_query($con, $queryHE);
			echo $queryHE;
			echo $queryMaterial . "<br>";
			if (!$insereHE) {
				echo '
					<script>
						alert("Falha na conexão com o banco de dados, contacte o administrador do sistema");
						window.location = "/sgm/horaextra/cadastro_he.php";
					</script>';
			} else {
				echo '
					<script>
						alert("Hora extra cadastrada com sucesso!");
						window.location = "/sgm/horaextra/cadastro_he.php";
					</script>';
			}
			
		}



?>


