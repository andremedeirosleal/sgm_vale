<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
isset($_GET['w']) && strlen($_GET['w'])>0
	$w = " WHERE MP.ID_MATERIAL = " .$_GET['w'];
	include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller
	$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";
//include($_SERVER['DOCUMENT_ROOT']."/sgm/demandas/controles/dados.php");	

checalogin();
//carrega a gerência do usuário
mysqli_select_db($con, 'LOCACAO');
$sql = "SELECT ID_GERENCIA, NM_SUPERVISAO FROM TBL_SUPERVISOES WHERE ID_SUPERVISAO = ". $_SESSION['ID_SUPERVISAO'];
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_array($query);
$gerencia = $row['ID_GERENCIA'];

$sql2 = 'SELECT * FROM TBL_POSICOES ORDER BY DS_POSICAO';
$TBL_POSICOES = array();
$resultado = mysqli_query($con, $sql2);
while($Posicoes = mysqli_fetch_assoc($resultado)) {
    array_push($TBL_POSICOES, $Posicoes);
}

?>


<script type="text/javascript">
	setSistema();
	function setSistema(){		
		$('#ID_SISTEMA').html('');
		$.getJSON("/classes/servicos/sistemas_ajax.php", function(result){
			for(i = 0; i< result.data.length; i++){ 
				$('#ID_SISTEMA').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));					
			}
		});
	}
	function setSubSistema(str){			
		$('#SUB_SISTEMA').html('');
		$.getJSON("/classes/servicos/sub_sistemas_ajax.php?w="+str, function(result){
			for(i = 0; i< result.data.length; i++){   
				$('#SUB_SISTEMA').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));					
			}
		});
	}
	function setEquipamento(str){
		$('#ID_EQUIPAMENTO').html('');
		$.getJSON("/classes/servicos/equipamento_ajax.php?w="+str, function(result){
			for(i = 0; i< result.data.length; i++){   
				$('#ID_EQUIPAMENTO').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));					
			}
		});
	}
	$(document).ready(function() {
		$("#TP_FOTO_MATERIAL").on('change', function () { 			
			if (typeof (FileReader) != "undefined") {
				var tamanhoArquivo = parseInt(document.getElementById("TP_FOTO_MATERIAL").files[0].size);
				if(tamanhoArquivo > 250000){ 
					alert("O tamanho máximo permitido é 250 KB.");
				} else {

				var image_holder_antes = $("#foto");
				image_holder_antes.empty();
		 
				var reader = new FileReader();
				reader.onload = function (e) {
					$("<img />", {
						"src": e.target.result,
						"class": "thumb-image1"
					}).appendTo(image_holder_antes);
				}
				image_holder_antes.show();
				reader.readAsDataURL($(this)[0].files[0]);}
			} else{
				alert("Este navegador nao suporta FileReader.");
			}
		});
	});	
	function validaform(){
			var ID_SISTEMA = document.getElementById('ID_SISTEMA').value;
			var SUB_SISTEMA = document.getElementById('SUB_SISTEMA').value;
			var ID_EQUIPAMENTO = document.getElementById('ID_EQUIPAMENTO').value;
			var ID_CLASSIFICACAO = document.getElementById('ID_CLASSIFICACAO').value;
			var DS_MATERIAL = document.getElementById('DS_MATERIAL').value;
			
			if (ID_SISTEMA == 0){
				document.getElementById('ID_SISTEMA').focus();
				msgalert("Selecione o SISTEMA do Material.");				
				return false;
			}

			if (SUB_SISTEMA == 0){
				document.getElementById('SUB_SISTEMA').focus();
				msgalert("Selecione o SUB-SISTEMA do Material.");				
				return false;
			}
			
			if (ID_EQUIPAMENTO == 0){
				document.getElementById('ID_EQUIPAMENTO').focus();
				msgalert("Selecione o EQUIPAMENTO do Material.");				
				return false;
			}
			
			if (ID_CLASSIFICACAO == 0){
				document.getElementById('ID_CLASSIFICACAO').focus();
				msgalert("Selecione CLASSIFICAÇÃO do Material.");				
				return false;
			}
			
			if (DS_MATERIAL < 5){
				document.getElementById('DS_MATERIAL').focus();
				msgalert("Informe o nome do material.");				
				return false;
			}				
			
			else {
				return document.forms["formdados"].submit();;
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
		z-index = 10;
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
	.checkbox input, input[type="checkbox"]{
		height: 15px !important;
		width: 15px !important;
		display: inline;
	}
	label {
		margin: 0;
		width: auto !important;
	}
</style>
<body>	
	<div class='conteudo' id="conteudo">		
		<div class="grande-tab">
			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1" class="active"><a class="selected" href="/sgm/sgm/materiais/cadastros/cad_material.php">Material</a></li>
				<li id="tab_2" ><a href="/sgm/materiais/cadastros/cad_posicao.php">Posição</a></li>
			</ul>
			<!-- CABEÇALHO -->		
			<div >
				<div class="panel panel-default">
					<div class="panel-body">

					<form name="formdados" method="post" action="salva_material.php" enctype="multipart/form-data">

						<div class="row panel-heading">
							<h3>Cadastro de material</h3>
						</div>
						<br>
						<div class="row">
							<div class="col-md-3">
								<select id="ID_SISTEMA" name="ID_SISTEMA" onchange="setSubSistema(this.value)">
									<option selected value="0" disabled>Sistema</option>
								</select>
							</div>
							<div class="col-md-3">
								<select id="SUB_SISTEMA" name="SUB_SISTEMA" onchange="setEquipamento(this.value)">
									<option selected value="0" disabled>Subsistema</option>
								</select>
							</div>
							<div class="col-md-3">
								<select id="ID_EQUIPAMENTO" name="ID_EQUIPAMENTO">
									<option selected value="0" disabled>Equipamento</option>
								</select>
							</div>
							<div class="col-md-3">
								<select id="ID_CLASSIFICACAO" name="ID_CLASSIFICACAO">
									<option selected value="0" disabled>Classificação</option>
									<option value="1">IC</option>
									<option value="2">PM</option>
									<option value="3">SD</option>
								</select>	
							</div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-6">
								<label class="labelcampos" for="DS_MATERIAL">Descrição do Material</label>
								<input  type="text" id="DS_MATERIAL" name="DS_MATERIAL">
							</div>
							<div class="col-md-3">
								<label class="labelcampos" for="CD_VALE">Código Vale</label>
								<input  type="number" id="CD_VALE" name="CD_VALE">
							</div>
							<div class="col-md-2">
								<label class="labelcampos" for="NR_PRECO">Preço</label>
								<input  type="number" id="NR_PRECO" name="NR_PRECO">
							</div>
							<div class="col-md-1" class="checkbox" align="center">
								<label for="BT_ATIVO">Ativo?</label>
								<input type="checkbox" checked id="BT_ATIVO" name="BT_ATIVO">
							</div>	
						</div>
						<br>
						<div class="row">
							<div class="col-md-6">
								<label class="labelcampos" for="DS_FABRICANTE">Fabricante</label>
								<input  type="text" id="DS_FABRICANTE" name="DS_FABRICANTE">
							</div>
							<div class="col-md-6">
								<label class="labelcampos" for="DS_PARTNUMBER_FABRICANTE">Part Number Fabricante</label>
								<input  type="text" id="DS_PARTNUMBER_FABRICANTE" name="DS_PARTNUMBER_FABRICANTE">
							</div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-4">
								<div align="center" id="foto">
									<img src="/images/blank.png"/>
								</div>
								<input id="TP_FOTO_MATERIAL" name="TP_FOTO_MATERIAL" type="file" accept="image/*" style="visibility: hidden; width:1px"/>
								<div align="center"><label class="custom-file-input1" for="TP_FOTO_MATERIAL" ></label></div>							
							</div>
							<div class="col-md-8" class="checkbox" align="left">
                                <?php foreach($TBL_POSICOES as $Posicao) : ?>
                                    <input type="checkbox" id="ID_POSICAO<?=$Posicao['ID_POSICAO']?>" value="<?=$Posicao['ID_POSICAO']?>" name="ID_POSICAO[]" />
                                    <label for="ID_POSICAO<?=$Posicao['ID_POSICAO']?>"><?=$Posicao['DS_POSICAO']?></label><br>
                                <?php endforeach ?>
							</div>
						</div>
						<br>						
						<div class="row">
							<div class="col-md-12" align="center">
								<button title="Salvar nova solicitação de demanda" class="btn btnvale" onclick="return validaform()">Salvar</button>								
								<button title="Cancela a nova solicitação" class="btn btn-default btnvale" onclick="cancelar()">Cancelar</button>
							</div>
						</div>	
					</div>
					</form>
					</div>
				</div>
			</div>
		</div>		
</body>
</html>