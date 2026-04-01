<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma
session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");	
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";

if (!isset($_REQUEST['codedit']) || strlen($_REQUEST['codedit']) <1){
	echo '<script type="text/javascript">msgalert("Código inválido.")</script>';	
	echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
}
checalogin();

$permissao = checapermissao(11);	
if ($permissao == false){	
	//checa se usuário é o mesmo que cadastrou
	$permissao = checausuario($row['ID_SOLICITANTE']);	
	if (!$permissao){
		echo '<script type="text/javascript">msgalert("Seu acesso não possui permissão para essa ação.")</script>';	
		echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
	}
}


mysqli_select_db($con, 'MATERIAIS');
$sql = "SELECT ID_MATERIAL, CD_VALE_MATERIAL, DS_MATERIAL, ID_CLASSIFICACAO, BT_ATIVO,
NR_PRECO, DS_FABRICANTE, DS_PARTNUMBER_FABRICANTE, E.ID_EQUIPAMENTO, E.DS_EQUIPAMENTO, 
SS.ID_SUB_SISTEMA, SS.DS_SUB_SISTEMA, S.ID_SISTEMA, S.DS_SISTEMA 
FROM TBL_MATERIAIS AS M
INNER JOIN GERAL.TBL_EQUIPAMENTOS AS E ON M.ID_EQUIPAMENTO = E.ID_EQUIPAMENTO
INNER JOIN GERAL.TBL_SUB_SISTEMAS AS SS ON E.ID_SUB_SISTEMA = SS.ID_SUB_SISTEMA
INNER JOIN GERAL.TBL_SISTEMAS AS S ON SS.ID_SISTEMA = S.ID_SISTEMA
WHERE ID_MATERIAL = ".$_REQUEST['codedit'];
$query = mysqli_query($con, $sql) or die(mysqli_error());
$dadoMaterial = mysqli_fetch_assoc($query);
$dado = mysqli_num_rows($query);


//confere se encontrou dados
if ($dado < 1){
	echo '<html><script>alert("Código não encontrado.")</script></html>';	
	echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
}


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
	
	$(function(){
		var ID_CLASSIFICACAO = <?php echo $dadoMaterial['ID_CLASSIFICACAO'];?>;
		document.getElementById("ID_CLASSIFICACAO").value = ID_CLASSIFICACAO;
		document.getElementById("ID_CLASSIFICACAO").value = ID_CLASSIFICACAO;
		var btativo = <?php echo $dadoMaterial['BT_ATIVO'];?> ;
		
		if (btativo==0) document.getElementById("BT_ATIVO").checked = false;
		if (btativo==1) document.getElementById("BT_ATIVO").checked = true;
		
		
	});
	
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
	.grande-tab, .panel-default {
    	text-align: left !important;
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

					<form name="formdados" method="post" action="edit.php" enctype="multipart/form-data">
						<div class="row panel-heading">
							<h3 align="center">Cadastro de material</h3>
						</div>
						<br>
						<div class="row">
							<div class="col-md-3">
								<label for="ID_SISTEMA">Sistema</label>
								<select id="ID_SISTEMA" name="ID_SISTEMA" onchange="setSubSistema(this.value)">
									<option selected value="<?= $dadoMaterial[ID_SISTEMA]?>" ><?= $dadoMaterial[DS_SISTEMA]?></option>
								</select>
							</div>
							<div class="col-md-3">
								<label for="SUB_SISTEMA">Subsistema</label>
								<select id="SUB_SISTEMA" name="SUB_SISTEMA" onchange="setEquipamento(this.value)">
									<option selected value="<?= $dadoMaterial[ID_SUB_SISTEMA]?>"><?= $dadoMaterial[DS_SUB_SISTEMA]?></option>
								</select>
							</div>
							<div class="col-md-3">
								<label for="ID_EQUIPAMENTO">Equipamento</label>
								<select id="ID_EQUIPAMENTO" name="ID_EQUIPAMENTO">
									<option selected value="<?= $dadoMaterial[ID_EQUIPAMENTO]?>"><?=$dadoMaterial[DS_EQUIPAMENTO]?></option>
								</select>
							</div>
							<div class="col-md-3">
								<label for="ID_CLASSIFICACAO">Classificação</label>
								<select id="ID_CLASSIFICACAO" name="ID_CLASSIFICACAO">									
									<option value="1">IC</option>
									<option value="2">PM</option>
									<option value="3">SD</option>
									<option value="4">SD PCM</option>
									<option value="5">SD ADM</option>

								</select>	
							</div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-6">
								<label class="labelcampos" for="DS_MATERIAL">Descrição do Material</label>
								<input  type="text" id="DS_MATERIAL" value="<?= $dadoMaterial[DS_MATERIAL]?>" name="DS_MATERIAL">
							</div>
							<div class="col-md-3">
								<label class="labelcampos" for="CD_VALE">Código Vale</label>
								<input  type="number" id="CD_VALE" value="<?= $dadoMaterial[CD_VALE_MATERIAL]?>" name="CD_VALE">
							</div>
							<div class="col-md-2">
								<label class="labelcampos" for="NR_PRECO">Preço</label>
								<input  type="number" id="NR_PRECO" value="<?= $dadoMaterial[NR_PRECO]?>" name="NR_PRECO">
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
								<input  type="text" id="DS_FABRICANTE" name="DS_FABRICANTE" value="<?= $dadoMaterial[DS_FABRICANTE]?>">
							</div>
							<div class="col-md-6">
								<label class="labelcampos" for="DS_PARTNUMBER_FABRICANTE">Part Number Fabricante</label>
								<input  type="text" id="DS_PARTNUMBER_FABRICANTE" name="DS_PARTNUMBER_FABRICANTE" value="<?= $dadoMaterial[DS_PARTNUMBER_FABRICANTE]?>">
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
						</div>
						<br>						
						<div class="row">
							<input  type="hidden" id="ID_MATERIAL" value="<?= $dadoMaterial[ID_MATERIAL]?>" name="ID_MATERIAL">

							<div class="col-md-12" align="center" style="margin-left: 40%; width: 10%">
								<button title="Salvar nova solicitação de demanda" class="btn btnvale" onclick="return validaform()">Salvar</button>								
								
							</div>
						</div>	
					</div>
					</form>
						<div class="col-md-12"  align="center" style="margin-top:-61px; width: 10%; margin-left: 50%" >
						<button title="Cancela a nova solicitação" class="btn btn-default btnvale" onclick="location='/sgm/materiais/cadastros/index.php'">Cancelar</button>
					</div>
				</div>
			</div>
		</div>		
</body>
</html>