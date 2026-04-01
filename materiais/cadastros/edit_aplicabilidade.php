<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma
session_start();
include($_SESSION['menu']);										//inclui menu do caller
mysqli_select_db($con, 'LOCACAO');

//Checa permissao e se o usuario logado tem permissao
$permissao = checapermissao(11);
if ($permissao == false){		
	if (!$permissao){
		echo '<script type="text/javascript">alert("Seu acesso não possui permissão para essa ação.")</script>';	
		echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
	}
}

//cria os checkboxes
$sql = "SELECT * FROM TBL_POSICOES ORDER BY ID_POSICAO ASC";
$query = mysqli_query($con,$sql);	
$checkboxes = "<table border='0' align='center'>";
while ($row=mysqli_fetch_assoc($query)) {
	$checkboxes .= '<tr><td><input type="checkbox" 
	id="'.$row['ID_POSICAO'].'" 
	name="'.$row['ID_POSICAO'].'"
	value="'.$row['ID_POSICAO'].'"
	/></td><td> &nbsp'.$row['DS_POSICAO'].'</td></tr>';
}
$checkboxes .= '</table>';

mysqli_select_db($con, 'MATERIAIS');
//checa se existe o usuario
$codedit = $_REQUEST['codedit'];
$sql = "SELECT MP.ID_MATERIAL_POSICAO, MP.ID_MATERIAL, M.DS_MATERIAL, P.ID_POSICAO FROM TBL_MATERIAIS_POSICOES AS MP
INNER JOIN LOCACAO.TBL_POSICOES AS P ON MP.ID_POSICAO = P.ID_POSICAO
INNER JOIN TBL_MATERIAIS AS M ON MP.ID_MATERIAL = M.ID_MATERIAL
WHERE M.ID_MATERIAL = $codedit";
$query = mysqli_query($con,$sql);	
$total="";
$total = mysqli_num_rows($query);

if (strlen($total) == 0 ){	
	echo '<script type="text/javascript">alert("' . "MATERIAL NÃO ENCONTRADO." . '")</script>';	
	echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
}else{
	$row = mysqli_fetch_assoc($query);
	$nome = $row['DS_MATERIAL'];
}


//salva as alterações
if (isset($_REQUEST['acao']) && $_REQUEST['acao']=="salvar"){	
	$tabela = 'TBL_MATERIAIS_POSICOES';
	
	//DELETA TODAS AS POSICOES DE MATERIAIS DO MATERIAL SELECIONADO
	//$sql = "DELETE FROM $tabela WHERE ID_MATERIAL = $codedit";
	//$result = mysqli_query($con, $sql);	
	
	$sql = "";
	$posicoes = " ";
	foreach ($_REQUEST as $key => $value){		
		if ($key != 'acao' && $key != 'codedit'){
			
			//checa se já existe a posição de material, senão insere
			$sql = "SELECT ID_MATERIAL_POSICAO FROM $tabela WHERE ID_MATERIAL= $codedit AND ID_POSICAO = $value;";
			$query = mysqli_query($con, $sql);
			$total = mysqli_num_rows($query);
			if ($total < 1){ 		
				$sql = "INSERT INTO $tabela (ID_MATERIAL, ID_POSICAO) VALUES ($codedit, ".$value.");";
				$query = mysqli_query($con, $sql);				
			}
			
			//constroi where de consulta às posições marcadas
			$posicoes .= " OR ID_POSICAO=$value";			
		}
	}

	//consulta registros que foram desmarcados os deleta 
	$sql = "SELECT * FROM $tabela WHERE ID_MATERIAL = $codedit AND ID_POSICAO NOT IN(SELECT ID_POSICAO FROM $tabela WHERE ID_MATERIAL = $codedit AND (1=0 $posicoes));";
	$query = mysqli_query($con, $sql);
	while ($row = mysqli_fetch_assoc($query)){
		$sql = "DELETE FROM $tabela WHERE ID_MATERIAL_POSICAO = ".$row['ID_MATERIAL_POSICAO'];
		$result = mysqli_query($con, $sql);		
	}
	
	//echo "<script>alert('DADOS ATUALIZADOS COM SUCESSO.'); location='/sgm/materiais/cadastros/index.php'</script>";
	echo "<script>alert('DADOS ATUALIZADOS COM SUCESSO.'); </script>";
	//else echo "<script>alert('Erro ao inserir dados.');</script>";
}

?>

<html>
<head>
	<meta charset="utf-8">
	<link href="/classes/style.css" rel="stylesheet" type="text/css">  
		
	<script language="javascript">	
		//define o menu ativo			
		$("#mnusuarios").addClass("active");		
	</script>
	<style type="text/css">
				
		.form-control {
			height: 27px;
			font-size:12px;
		}
		.field_name{
			color:gray;
		}
		.titulo{
			font-size:16px;
			font-weight:bold;
		}				
	</style>
</head>
<body> 

<div align="center">
	<div align="center" class="panel panel-default" style="width:620px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15); margin-top:30px; text-align:center">
		<div align="center" class="panel-heading" style="width:620px; text-align:center">
			<h4 align="center"><span class="titulo">Aplicabilidade do material</span></h4>
			<p align="center"><?= $nome ?> </p>
		</div>
		<div class="panel-body">
			<form name="form1" method="post" action="edit_aplicabilidade.php" enctype="multipart/form-data">										
				<!--PERMISSÕES DOS USUÁRIOS-->
				<div class="permissoes">
					<?php 						
							
						echo $checkboxes;
						
						//consulta e marca marca os checkboxes com permissão do usuário
						$sql = "SELECT * FROM TBL_MATERIAIS_POSICOES WHERE ID_MATERIAL = $codedit";
						$query = mysqli_query($con, $sql);							
						while($row=mysqli_fetch_assoc($query)){
							echo "<script>document.getElementById('".$row['ID_POSICAO']."').checked=true;</script>";
						}
					
					?>					
				</div>					
				<br>								
				<input type="hidden" name="acao" id="acao" value="salvar"/>					
				<input type="hidden" name="codedit" id="codedit" value="<?php echo $codedit; ?>"/>					 
				<button class="btn btn-primary btnvale" id="btnvale" align="middle" style="width:200px;height:30px" type="submit" onClick="return ValidaForm()">Salvar</button>
				<button class="btn btn-primary btnvale" id="btnvale" align="middle" style="width:200px;height:30px" type="button" onClick="return redirecionar()">Cancelar</button>					
			</form>				
		</div>
	</div>
</div>
</body>
</html>