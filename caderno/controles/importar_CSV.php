<?php
	header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

	session_start();
	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");
	include($_SERVER['DOCUMENT_ROOT']."/sgm/caderno/controles/dados.php");	
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php");	
	mysqli_select_db($con, "CADERNO_DIGITAL");
    
	if (isset($_REQUEST['acao']) && $_REQUEST['acao']== 'importar'){
		//if there was an error uploading the file
		if ($_FILES["file"]["error"] > 0) {
			echo "<script>alert('Erro: " . $_FILES["file"]["error"] . "');</script>";
			return;
		}
		else {
			//Print file details
			//echo "Upload: " . $_FILES["file"]["name"] . "<br />";
			//echo "Type: " . $_FILES["file"]["type"] . "<br />";
			//echo "Size: " . ($_FILES["file"]["size"] / 1024) . " Kb<br />";
			//echo "Temp file: " . $_FILES["file"]["tmp_name"] . "<br />";

			//if file already exists
			if (file_exists("upload/" . $_FILES["file"]["name"])) {
				echo "<script>alert('". $_FILES["file"]["name"] . " already exists');</script>";
			}else {
				//Store file in directory "upload" with the name of "uploaded_file.txt"
				$storagename = "oms.txt";
				move_uploaded_file($_FILES["file"]["tmp_name"], "upload/" . $storagename);
				//echo "Stored in: " . "upload/" . $_FILES["file"]["name"] . "<br />";
			}
		}
		
		if ( $file = fopen( "upload/" . $storagename , r ) ) {
			//echo "File opened.<br />";
			$firstline = fgets ($file, 4096 );		
			$num = strlen($firstline) - strlen(str_replace(";", "", $firstline)); //Gets the number of fields, in CSV-files the names of the fields are mostly given in the first line

			//save the different fields of the firstline in an array called fields
			$fields = array();
			$fields = explode( ";", $firstline, ($num+1) );
			$line = array();
			$i = 0;

			//CSV: one line is one record and the cells/fields are seperated by ";"
			//so $dsatz is an two dimensional array saving the records like this: $dsatz[number of record][number of cell]
			while ( $line[$i] = fgets ($file, 4096) ) {
				$dsatz[$i] = array();
				$dsatz[$i] = explode( ";", $line[$i], ($num+1) );
				$i++;
			}

				
			//Confere o cabeçalho	
						
			if($fields[14]=="OM"){
				
				//Cria sql de multiupdates
				$sql="";
				//varre as linhas
				foreach ($dsatz as $key => $number) {					
					//varre as colunas
					$codigo = "";
					$valor = "";
					$col = "0";
					foreach ($number as $k => $content) {						
						if ($col ==0) $codigo = $content;
						if ($col == 14) {
							$valor = $content;
							$sql.= "update TBL_SERVICOS SET DS_OM = '" . $valor . "' where ID_SERVICO = ".$codigo.";\n<br>";
						}						
						$col ++;
					}
				}
				
				$query = mysqli_multi_query($con, $sql);
				if ($query) echo "<script>alert('DADOS SALVOS COM SUCESSO!'); location='/sgm/caderno/';</script>";
				else  echo "<script>alert('Erro ao salvar dados.');</script>";
			}else echo "<script>alert('ARQUIVO INVÁLIDO.');</script>";
		}
	}
?>

<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="UTF-8">
	</head>
	
	<style>
		.box{width:300px}#file{padding:20px;}
		
	</style>
	<script>
		window.onload = function(){
			$('#files').removeClass('form-control');
		}						
	</script>
	<body>
		<center>
			<h1>Carregar OM´s a partir do Excel</h1>
			<div class="box">
				<form method="POST" action="#" enctype="multipart/form-data">					
					<input accept=".csv" type="file" id="files" name="file"><br><br>
					<input type="hidden" name="acao" value="importar">
					<input class="btnvale" type="submit" value="Enviar">
				</form>				
			</div>
		</center>
	</body>
</html>