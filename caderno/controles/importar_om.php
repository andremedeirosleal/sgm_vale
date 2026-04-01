<?php
	header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

	session_start();
	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php");	
	include($_SERVER['DOCUMENT_ROOT']."/lib/excel/PHPExcel/Classes/PHPExcel.php");
	mysqli_select_db($con, "CADERNO_DIGITAL");
    
	//checa se usuário é PCM
	$permitido = checapermissao(18); 
	if (!$permitido) echo "<script>alert('Acesso restrito a PCM´s da Eletroeletrônica.'); location='/sgm/caderno/'</script>";
	
	//checa submit do arquivo xlsx
	if (isset($_REQUEST['acao']) && $_REQUEST['acao']== 'importar'){
		try{			
			//if there was an error uploading the file		
			if ($_FILES["file"]["error"] > 0) {
				echo "<script>alert('Erro ao importar arquivo.');location='/sgm/caderno/controles/importar_om.php'</script>";
				return;
			}else {
				//Print file details
				//echo "Upload: " . $_FILES["file"]["name"] . "<br />";
				//echo "Type: " . $_FILES["file"]["type"] . "<br />";
				//echo "Size: " . ($_FILES["file"]["size"] / 1024) . " Kb<br />";
				//echo "Temp file: " . $_FILES["file"]["tmp_name"] . "<br />";
				
				//if file already exists
				if (file_exists("upload/" . $_FILES["file"]["name"])) {
					echo "<script>alert('". $_FILES["file"]["name"] . " already exists');</script>";
				}else {
					$ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);					
					$storagename = "oms.".$ext;
					move_uploaded_file($_FILES["file"]["tmp_name"], "upload/" . $storagename);
					//echo "Stored in: " . "upload/" . $_FILES["file"]["name"] . "<br />";
				}
			}
			
			if (file_exists("upload/" . $storagename)) {					
				// inicia o objeto para leitura
				$objReader = new PHPExcel_Reader_Excel5();
				$objReader2007 = new PHPExcel_Reader_Excel2007();

				// definir a abertura dos dados em modo só de leitura
				$objReader->setReadDataOnly(true);
				$objReader2007->setReadDataOnly(true);
				//$objPHPExcel = $objReader->load("upload/".$storagename);  		//para Xls
				$objPHPExcel2007 = $objReader2007->load("upload/".$storagename);    //para XLSX      
				
				//define qual folha da planilha será feita a leitura
				//$objPHPExcel->setActiveSheetIndex(0);		//para XLS
				$objPHPExcel2007->setActiveSheetIndex(0);   //para XLSX
					   
				//Confere o cabeçalho			
				$campo1 = ($objPHPExcel2007->getActiveSheet()->getCellByColumnAndRow(0, 2)->getValue());
				$campo2 = ($objPHPExcel2007->getActiveSheet()->getCellByColumnAndRow(14, 2)->getValue());					
								
				if($campo1=="Código" && $campo2=="OM"){				
					
					//Cria sql de multiupdates
					$sql="";
					$codigo = "x";
					$om = "";
					$linha = 3;
					
					//varre as linhas
					while (strlen($codigo) > 0){
						$codigo =  $objPHPExcel2007->getActiveSheet()->getCellByColumnAndRow(0, $linha)->getValue();
						$om = $objPHPExcel2007->getActiveSheet()->getCellByColumnAndRow(14, $linha)->getValue();
						if (strlen($codigo)>0){
							$sql.= "update TBL_SERVICOS SET DS_OM = '" . $om . "' where ID_SERVICO = ".$codigo.";\n";
						}
						$linha++;
					}							
					
					$query = mysqli_multi_query($con, $sql);
					if ($query) echo "<script>alert('DADOS SALVOS COM SUCESSO!'); location='/sgm/caderno/';</script>";
					else  echo "<script>alert('Erro ao salvar dados.');</script>";
					
				}else echo "<script>alert('Arquivo inválido.');</script>";			
			}else echo "<script>alert('Erro ao salvar arquivo.');</script>";
		}catch (Exception $e) {
			echo "<script>alert('Arquivo inválido ou erro de leitura.');</script>";
		}
	}
?>

<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="UTF-8">
	</head>
	
	<style>
		.box{
			width:500px;
			border: 1px solid gray;
			border-radius: 5px;
		}
		.box-in{margin: 10px;}
		#file{
			padding:20px;
		}
		.btnvale{width:150px; margin:5px;}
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
				<div class="box-in">
					<form method="POST" action="#" enctype="multipart/form-data">					
						<input accept=".xlsx" type="file" id="files" name="file"><br><br>
						<input type="hidden" name="acao" value="importar">					
						<table border=0 width="300px" align="center">	
							<tr>
								<td>
									<input class="btnvale" type="submit" value="Salvar" >
								</td>
								<td>
									<input class="btnvale" type="button" value="Cancelar" onclick="location='/sgm/caderno'">
								</td>
							</tr>
						</table>										
					</form>	
				</div>
			</div>
		</center>
	</body>
</html>