<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//sidebar
$_SESSION['caller'] = "/sgm/materiais/bordo/index.php";

checalogin();

$permissao = checapermissao(12);
if (!$permissao){	
	//checa se usuário é o mesmo que cadastrou	
	echo '<script type="text/javascript">alert("Seu acesso não possui permissão para essa ação.")</script>';	
	echo '<script type="text/javascript">window.location="/sgm"</script>';	
}

$tipo = "novo";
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
	function setMateriais(){		
		$('#ID_MATERIAL_POSICAO').html('');
		var str = 1;
		$.getJSON("/classes/materiais/mat_pos_ajax.php?w=13", function(result){
			for(i = 0; i< result.data.length; i++){ 
				$('#ID_MATERIAL_POSICAO').append($('<option>').text(result.data[i].DS_MATERIAL).attr('value', result.data[i].ID_MATERIAL_POSICAO));					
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
	setMateriais();
	function validaform(){
			var ID_MATERIAL_POSICAO = document.getElementById('ID_MATERIAL_POSICAO').value;
			var NR_SERIE = document.getElementById('NR_SERIE').value;
			var NR_PATRIMONIO = document.getElementById('NR_PATRIMONIO').value;
			var NR_NOTA_MANUTENCAO = document.getElementById('NR_NOTA_MANUTENCAO').value;
			var ID_STATUS_REPARO = document.getElementById('ID_STATUS_REPARO').value;
			var DS_REPARO = document.getElementById('DS_REPARO').value;

			console.log(ID_STATUS_REPARO);
			if (ID_MATERIAL_POSICAO <= 0){
				document.getElementById('ID_MATERIAL_POSICAO').focus();
				msgalert("Selecione o material.");				
				return false;
			}

			if (NR_SERIE <= 0){
				document.getElementById('NR_SERIE').focus();
				msgalert("Informe o número de série.");				
				return false;
			}
			
			if (NR_PATRIMONIO == 0){
				document.getElementById('NR_PATRIMONIO').focus();
				msgalert("Informe o Patrimônio.");				
				return false;
			}
			
			if (NR_NOTA_MANUTENCAO == 0){
				document.getElementById('NR_NOTA_MANUTENCAO').focus();
				msgalert("Selecione o nt.");				
				return false;
			}
			if (ID_STATUS_REPARO <= 0){
				document.getElementById('ID_STATUS_REPARO').focus();
				msgalert("Selecione o status de entrada.");				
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
								<label for="ID_MATERIAL_POSICAO">Material</label>
								<select id="ID_MATERIAL_POSICAO" name="ID_MATERIAL_POSICAO">
								</select>
							</div>
							<div class="col-md-2">
								<label for="NR_SERIE">Número de série</label>
								<input type="text" id="NR_SERIE" name="NR_SERIE">
							</div>
							<div class="col-md-2">
								<label for="ID_POSICAO">Patrimônio</label>
								<input type="text" id="NR_PATRIMONIO" name="NR_PATRIMONIO">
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
								<textarea class="form-control" type="text" name="DS_REPARO" id="DS_REPARO" ><?=$DS_REPARO?></textarea> 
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