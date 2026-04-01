<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//sidebar
$_SESSION['caller'] = "/sgm/materiais/bordo/index.php";

checalogin();

$permissao = checapermissao(12);
if ($permissao == false){	
	//checa se usuário é o mesmo que cadastrou
	$permissao = checausuario($row['ID_SOLICITANTE']);	
	if (!$permissao){
		echo '<script type="text/javascript">msgalert("Seu acesso não possui permissão para essa ação.")</script>';	
		echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
	}
}

$tipo = "edicao";
mysqli_select_db($con, 'MATERIAIS');

if (isset($_GET['codedit']) && strlen($_GET['codedit'])>0){	
	$sql = "
	SELECT R.ID_MATERIAL, R.NR_SERIE, R.NR_PATRIMONIO, R.NR_NOTA_MANUTENCAO, R.DS_DEFEITO, R.ID_STATUS_REPARO, R.NR_ORDEM_MANUTENCAO, R.ID_TECNICO, R.DS_REPARO,

	M.DS_MATERIAL,

	SR.DS_STATUS_REPARO
	FROM TBL_REPAROS AS R

	INNER JOIN TBL_MATERIAIS AS M ON R.ID_MATERIAL = M.ID_MATERIAL
	INNER JOIN TBL_STATUS_REPARO AS SR ON R.ID_STATUS_REPARO = SR.ID_STATUS_REPARO

	WHERE R.ID_REPARO = " .($_REQUEST['codedit']);
		$query = mysqli_query($con,$sql);
		$row = mysqli_fetch_array($query);

	$ID_MATERIAL = $row['ID_MATERIAL'];
	$DS_MATERIAL = $row['DS_MATERIAL'];
	$NR_SERIE = $row['NR_SERIE'];
	$NR_PATRIMONIO = $row['NR_PATRIMONIO'];
	$NR_NOTA_MANUTENCAO = $row['NR_NOTA_MANUTENCAO'];
	$ID_USUARIO = $row['ID_TECNICO'];
	$DS_DEFEITO = $row['DS_DEFEITO'];
	$ID_STATUS_REPARO = $row['ID_STATUS_REPARO'];
	$DS_STATUS_REPARO = $row['DS_STATUS_REPARO'];
	$DS_REPARO = $row['DS_REPARO'];
	$NR_ORDEM_MANUTENCAO = $row['NR_ORDEM_MANUTENCAO'];

		if ($row['ID_TECNICO'] == !null) {
		$sql = "
		SELECT R.ID_TECNICO, U.NM_USUARIO FROM TBL_REPAROS AS R
		INNER JOIN USUARIOS.TBL_USUARIOS AS U ON R.ID_TECNICO = U.ID_USUARIO

		WHERE R.ID_TECNICO = " .($row['ID_USUARIO']);
			$query = mysqli_query($con,$sql);
			$row = mysqli_fetch_array($query);
		$NM_USUARIO = $row['NM_USUARIO'];
		}
}
?>
<script type="text/javascript">
	function setStatus(){		
		$('#ID_STATUS_REPARO').html('');
		var str = 1;
		$.getJSON("/classes/bordo/lista_status_ajax.php", function(result){
			for(i = 0; i< result.data.length; i++){ 
				$('#ID_STATUS_REPARO').append($('<option>').text(result.data[i].DS_STATUS_REPARO).attr('value', result.data[i].ID_STATUS_REPARO));					
			}
		});
	}
	function setUsuario(){		
		$('#ID_USUARIO').html('');
		var str = 1;
		$.getJSON("/classes/usuarios/usuarios_ajax.php?s=1", function(result){
			for(i = 0; i< result.data.length; i++){ 
				$('#ID_USUARIO').append($('<option>').text(result.data[i].NM_USUARIO).attr('value', result.data[i].ID_USUARIO));					
			}
		});
	}

	function setCampos(el){
		if (el == 4) {
			setUsuario();
			document.getElementById('NR_ORDEM_MANUTENCAO').disabled = false ;
			document.getElementById('ID_USUARIO').disabled = false ;
		} 
	}	
	setStatus();

	function validaform(){
			var ID_SUPERVISAO = document.getElementById('ID_SUPERVISAO').value;
			var ID_POSICAO = document.getElementById('ID_POSICAO').value;
			var ID_ENDERECO = document.getElementById('ID_ENDERECO').value;
			var ID_MATERIAL = document.getElementById('ID_MATERIAL').value;

			var NR_QTD = document.getElementById('NR_QTD').value;
			var DT_MOV = document.getElementById('DT_MOV').value;

			if (ID_SUPERVISAO < 0){
				document.getElementById('ID_SUPERVISAO').focus();
				msgalert("Selecione a SUPERVISÃO.");				
				return false;
			}

			if (ID_POSICAO <=0){
				document.getElementById('ID_POSICAO').focus();
				msgalert("Selecione a POSIÇÃO.");				
				return false;
			}
			
			if (ID_ENDERECO == 0){
				document.getElementById('ID_ENDERECO').focus();
				msgalert("Selecione o ENDEREÇO.");				
				return false;
			}
			
			if (ID_MATERIAL == 0){
				document.getElementById('ID_MATERIAL').focus();
				msgalert("Selecione o material.");				
				return false;
			}
			

			if (NR_QTD <= null){
				document.getElementById('NR_QTD').focus();
				msgalert("Informe a quantidade de material.");				
				return false;
			}
			if (DT_MOV <= 0){
				document.getElementById('DT_MOV').focus();
				msgalert("Informe a DATA.");				
				return false;
			}
			else {
				return document.forms["formdados"].submit();;
			}
	}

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
							<h3>Reparo de material</h3>
						</div>
						<br>
						<div class="row">
							<div class="col-md-6">
								<label for="ID_MATERIAL">Material</label>
								<input type="hidden" name="ID_MATERIAL" value="<?=$ID_MATERIAL?>">
								<input type="text" name="DS_MATERIAL" value="<?=$DS_MATERIAL?>" disabled>
							</div>
							<div class="col-md-2">
								<label for="NR_SERIE">Número de série</label>
								<input type="text" name="NR_SERIE" value="<?= $NR_SERIE ?>">
							</div>
							<div class="col-md-2">
								<label for="ID_POSICAO">Patrimônio</label>
								<input type="text" name="NR_PATRIMONIO" value="<?=$NR_PATRIMONIO?>">
							</div>
							<div class="col-md-2">
								<label for="NR_NOTA_MANUTENCAO">Nota de manutenção</label>
								<input type="text" id="NR_NOTA_MANUTENCAO" name="NR_NOTA_MANUTENCAO" value="<?=$NR_NOTA_MANUTENCAO?>">
							</div>							
						</div><br>
						<div class="row">
							<div class="col-md-12">
								<label for="DS_DEFEITO">Descrição do defeito</label>
							</div>
						</div>
						<div class="row">		
							<div class="col-md-12">
								<textarea class="form-control" type="text" name="DS_DEFEITO" value="<?=$DS_DEFEITO?>" ><?=$DS_DEFEITO?></textarea> 
							</div>
						</div><br>
						<div class="row">
							<div class="col-md-4">
								<label for="ID_STATUS_REPARO">Status</label>
								<select id="ID_STATUS_REPARO" name="ID_STATUS_REPARO" onchange="setCampos(this.value)">
									<option value="<?=$ID_STATUS_REPARO?>" > <?= $DS_STATUS_REPARO ?></option>
								</select>
							</div>
							<div class="col-md-4">
								<label for="NR_ORDEM_MANUTENCAO">Ordem de manutenção</label>
								<input type="text" id="NR_ORDEM_MANUTENCAO" name="NR_ORDEM_MANUTENCAO" disabled value="<?=$NR_ORDEM_MANUTENCAO?>">
							</div>
							<div class="col-md-4">
								<label for="ID_USUARIO">Técnico responsável</label>
								<select id="ID_USUARIO" name="ID_USUARIO" disabled>
									<option value="<?=$ID_USUARIO?>"> <?= $NM_USUARIO ?></option>
								</select>						
							</div>
						</div><br>	
						<div class="row">
							<div class="col-md-12">
								<label for="DS_REPARO">Descrição do reparo feito</label>
							</div>
						</div>
						<div class="row">		
							<div class="col-md-12">
								<textarea class="form-control" type="text" name="DS_REPARO" ><?=$DS_REPARO?></textarea> 
							</div>
						</div><br>

						<input type="hidden" name="tipo" value="<?=$tipo?>">
						<input type="hidden" name="codedit" value="<?=$_GET['codedit']?>">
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