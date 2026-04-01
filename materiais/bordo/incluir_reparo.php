<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//sidebar

$_SESSION['caller'] = "/sgm/materiais/bordo/index.php";

checalogin();

$permissao = checapermissao(10);
if ($permissao == false){	
	//checa se usuário é o mesmo que cadastrou
	$permissao = checausuario($row['ID_SOLICITANTE']);	
	if (!$permissao){
		echo '<script type="text/javascript">msgalert("Seu acesso não possui permissão para essa ação.")</script>';	
		echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
	}
}

$ID_SUPERVISAO = "";
$NM_SUPERVISAO = "";
$ID_POSICAO = "";
$DS_POSICAO = "";
$ID_MATERIAL = "";
$DS_MATERIAL = "";
$NR_QTD = "";
$DT_INFO = "";

if (isset($_REQUEST ['mp'])) {
	mysqli_select_db($con, 'MATERIAIS');
	$sql = "
	SELECT
		MP.ID_MATERIAL_POSICAO, 
		M.DS_MATERIAL, M.CD_VALE_MATERIAL,
		EQ.DS_EQUIPAMENTO, EQ.ID_EQUIPAMENTO,
		SSIS.DS_SUB_SISTEMA, SSIS.ID_SUB_SISTEMA,
		SIS.DS_SISTEMA, SIS.ID_SISTEMA,
		P.ID_POSICAO, P.DS_POSICAO, 
		S.ID_SUPERVISAO, S.NM_SUPERVISAO
	FROM TBL_MATERIAIS_POSICOES AS MP
	INNER JOIN TBL_MATERIAIS AS M ON MP.ID_MATERIAL = M.ID_MATERIAL
	INNER JOIN LOCACAO.TBL_POSICOES AS P ON MP.ID_POSICAO = P.ID_POSICAO
	INNER JOIN LOCACAO.TBL_SUPERVISOES AS S ON P.ID_SUPERVISAO = S.ID_SUPERVISAO
	INNER JOIN GERAL.TBL_EQUIPAMENTOS AS EQ ON M.ID_EQUIPAMENTO = EQ.ID_EQUIPAMENTO
	INNER JOIN GERAL.TBL_SUB_SISTEMAS AS SSIS ON EQ.ID_SUB_SISTEMA = SSIS.ID_SUB_SISTEMA
	INNER JOIN GERAL.TBL_SISTEMAS AS SIS ON SSIS.ID_SISTEMA = SIS.ID_SISTEMA
	WHERE MP.ID_MATERIAL_POSICAO = " .($_REQUEST['mp']);
		$query = mysqli_query($con,$sql);
		$row = mysqli_fetch_array($query);

	$ID_SUPERVISAO = $row['ID_SUPERVISAO'];
	$NM_SUPERVISAO = $row['NM_SUPERVISAO'];
	$ID_POSICAO = $row['ID_POSICAO'];
	$DS_POSICAO = $row['DS_POSICAO'];
	$ID_MATERIAL_POSICAO = $row['ID_MATERIAL_POSICAO'];
	$DS_MATERIAL = $row['DS_MATERIAL'];

	$NR_QTD = $_REQUEST['qtd'];
	$ID_MOVIMENTACAO = $_REQUEST['mov'];
	$ID_SISTEMA = $row['ID_SISTEMA'];
	$DS_SISTEMA = $row['DS_SISTEMA'];

	$ID_SUB_SISTEMA = $row['ID_SUB_SISTEMA'];
	$DS_SUB_SISTEMA = $row['DS_SUB_SISTEMA'];

	$ID_EQUIPAMENTO = $row['ID_EQUIPAMENTO'];
	$DS_EQUIPAMENTO = $row['DS_EQUIPAMENTO'];

	$CD_VALE_MATERIAL = $row['CD_VALE_MATERIAL'];
	$tipo = "cadastro";

} else {
	echo '<script type="text/javascript">msgalert("Código de material não encontrado.")</script>';	
	echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
}
?>
<script type="text/javascript">
	// function validaform(){

	// 		var DS_DEFEITOS = document.querySelectorAll("#DS_DEFEITO");
	// 		for (var i = 0; i < DS_DEFEITOS.length; i++) {
	// 		var DS_DEFEITO = [DS_DEFEITOS[i]];


	// 		// 	if (NR_SERIE <=0){
	// 		// 		document.getElementById('NR_SERIE').focus();
	// 		// 		msgalert("Informe o número de série.");				
	// 		// 		return false;
	// 		// 	}			else {
	// 			// return document.forms["formdados"].submit();;
	// 		}
	// 		return false;}
	// 		// }
			
	// 		// if (ID_ENDERECO == 0){
	// 		// 	document.getElementById('ID_ENDERECO').focus();
	// 		// 	msgalert("Selecione o ENDEREÇO.");				
	// 		// 	return false;
	// 		// }
			
	// 		// if (ID_MATERIAL == 0){
	// 		// 	document.getElementById('ID_MATERIAL').focus();
	// 		// 	msgalert("Selecione o material.");				
	// 		// 	return false;
	// 		// }
			

	// 		// if (NR_QTD <= null){
	// 		// 	document.getElementById('NR_QTD').focus();
	// 		// 	msgalert("Informe a quantidade de material.");				
	// 		// 	return false;
	// 		// }
	// 		// if (DT_MOV <= 0){
	// 		// 	document.getElementById('DT_MOV').focus();
	// 		// 	msgalert("Informe a DATA.");				
	// 		// 	return false;
	// 		// }

	// }

	function DataBarras(id, evt){		
		var x = document.getElementById(id).value;		
		var charCode = (evt.which) ? evt.which : event.keyCode	   		
		
		//Só aceita se for número, senão descarta
		if (charCode > 31 && (charCode < 48 || charCode > 57))
	        return false;		
		else{
			//Acrescenta barras
			if (x.length == 2 || x.length == 5){
				document.getElementById(id).value = x.concat("/");}
			return true;
			}			
				
		}

</script>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link href="/classes/style.css" rel="stylesheet" type="text/css">        
</head>
<style>
	.btnvale{
		z-index: 10;
		width:100px;
	}
	.thumb-image1{
		width: 100%;
	}
	.destino{
		margin-left:10px;
		margin-right:10px;		
		height:55px;
		border: 1px solid #cccccc;
		border-radius:5px;
	}
	
	table.table-bordered > tbody > tr > td{
		border:none !important;
	}
	
	.hide{
		visibility:hidden;		
	}
	.checkbox input, input[type="checkbox"], .radio input, input[type="radio"]{
		height: 15px !important;
		width: 15px !important;
		display: inline;
	}
	.grande-tab, .panel-default{
		text-align: left !important;
	}
	label {
		margin: 0;
	}
</style>
<body>	
	<div class='conteudo' id="conteudo">		
		<div class="grande-tab">
			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1" class="active"><a class="selected" href="/sgm/materiais/consultar/materiais/cadastros/cad_material.php">Material</a></li>
				<!-- <li id="tab_2" ><a href="/sgm/materiais/consultar/materiais/cadastros/cad_endereco.php">Endereço</a></li> -->
				<!-- <li id="tab_2" ><a href="/sgm/materiais/consultar/materiais/cadastros/cad_posicao.php">Posições</a></li>			 -->
			</ul>
			<!-- CABEÇALHO -->		
			<div >
				<div class="panel panel-default">
					<div class="panel-body">

					<form name="formdados" method="post" action="salva_reparo.php" enctype="multipart/form-data">
						<div class="row panel-heading">
							<h3>Cadastro de reparo de material</h3>
						</div>
						<br>
						<div class="row">
							<div class="col-md-6">
								<label for="ID_SUPERVISAO">Supervisão</label>
								<select id="ID_SUPERVISAO" name="ID_SUPERVISAO">
									<option value="<?= $ID_SUPERVISAO ?>" disabled selected><?= $NM_SUPERVISAO ?></option>
								</select>
							</div>
							<div class="col-md-6">
								<label for="ID_POSICAO">Posição</label>
								<select id="ID_POSICAO" name="ID_POSICAO">
									<option value="<?= $ID_POSICAO ?>" disabled selected><?= $DS_POSICAO ?></option>
								</select>
							</div>
						</div><br>	
						<div class="row">							
							<div class="col-md-10">
								<label for="ID_MATERIAL_POSICAO">Material</label>
								<select id="ID_MATERIAL_POSICAO" name="ID_MATERIAL_POSICAO">
									<option value="<?=$ID_MATERIAL_POSICAO?>" > <?= $DS_MATERIAL ?> </option>
								</select>
							</div>
							<div class="col-md-2">
								<label for="CD_VALE_MATERIAL">Código Vale</label>
								<input type="text" disabled name="CD_VALE_MATERIAL" id="<?=$CD_VALE_MATERIAL?>" value="<?=$CD_VALE_MATERIAL?>">
							</div>
						</div><br>
						<div class="row">
							<div class="col-md-4">
								<label for="ID_SISTEMA">Sistema</label>
								<select id="ID_SISTEMA" name="ID_SISTEMA">
									<option value="<?=$ID_SISTEMA?>" > <?= $DS_SISTEMA ?> </option>
								</select>
							</div>
							<div class="col-md-4">
								<label for="ID_SUB_SISTEMA">Sub Sistema</label>
								<select id="ID_SUB_SISTEMA" name="ID_SUB_SISTEMA">
									<option value="<?=$ID_SUB_SISTEMA?>" > <?= $DS_SUB_SISTEMA ?> </option>
								</select>
							</div>
							<div class="col-md-4">
								<label for="ID_EQUIPAMENTO">Equipamento</label>
								<select id="ID_EQUIPAMENTO" name="ID_EQUIPAMENTO">
									<option value="<?=$ID_EQUIPAMENTO?>" > <?= $DS_EQUIPAMENTO ?> </option>
								</select>
							</div>
						</div><br>

							<?php
								for ($i=0; $i < $NR_QTD; $i++) { 
									echo '<br><br>
										<div class="row">
											<div class="col-md-4">
												<label for="NR_SERIE">Número de Série</label>
												<input type="text" id="NR_SERIE" name="NR_SERIE[]">
											</div>
											<div class="col-md-4">
												<label for="NR_PATRIMONIO">Patrimônio</label>
												<input type="text"  name="NR_PATRIMONIO[]">
											</div>
											<div class="col-md-4">
												<label for="NR_NOTA_MANUTENCAO">Nota de Manutenção</label>
												<input type="text"  name="NR_NOTA_MANUTENCAO[]">
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<label for="DS_DEFEITO">Descrição do defeito</label>
												<textarea class="form-control" required id="DS_DEFEITO" type="text"  name="DS_DEFEITO[]"></textarea>
											</div>
										</div><br><br>
									';
								}

							?>
						<div class="row">
							<input type="hidden" name="tipo" value="<?=$tipo?>">
							<input type="hidden" name="ID_MOVIMENTACAO" value="<?=$ID_MOVIMENTACAO?>">
							<input type="hidden" name="NR_QTD" value="<?=$NR_QTD?>">
							<div class="col-md-12" align="center">
								<button title="Salvar cadastro" class="btn btnvale" onclick="return validaform()">Salvar</button>
							</div>
						</div>
					</form>
					</div>
					</div>
				</div>
			</div>
		</div>		
</body>
</html>