 <?php
	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");	
	include($_SERVER['DOCUMENT_ROOT']."/classes/rodape.php");
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php");
session_start();
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";
noerrors();

checalogin();


?>


<script type="text/javascript">
	setSupervisao(1);
	setSupervisaoLocal(1);

	function setTipoHE(str){
		if (str == 4) {
			$('#ID_MOTIVO').html('');
			$.getJSON("/classes/horaextra/motivo_he_ajax.php?w=4", function(result){
			for(i = 0; i< result.data.length; i++){ 
				$('#ID_MOTIVO').append($('<option>').text(result.data[i]['NM_MOTIVO']).attr('value', result.data[i]['ID_MOTIVO']));					
				}
			});
			 document.getElementById("ID_TP_MOTIVO").disabled = true;
			 document.getElementById("ID_SUPERVISAO_Local").disabled = true;
			 document.getElementById("ID_LOCAL").disabled = true;
		} else {
		setMotivo();
		}
	}

	function setMotivo(){		
		$('#ID_MOTIVO').html('');
		$.getJSON("/classes/horaextra/motivo_he_ajax.php", function(result){
			for(i = 0; i< result.data.length; i++){ 
				if (i == 4) {
					$('#ID_MOTIVO').append($('<disabled option>').text(result.data[i]['NM_MOTIVO']).attr('value', result.data[i]['ID_MOTIVO']));					
				} else{
					$('#ID_MOTIVO').append($('<option>').text(result.data[i]['NM_MOTIVO']).attr('value', result.data[i]['ID_MOTIVO']));					
				}
			}
		});
	}

	function setTpMotivo(str){		
		$('#ID_TP_MOTIVO').html('');
		$.getJSON("/classes/horaextra/he_tp_motivo_ajax.php?w="+str, function(result){
			for(i = 0; i< result.data.length; i++){   
				$('#ID_TP_MOTIVO').append($('<option>').text(result.data[i]['NM_TIPO']).attr('value', result.data[i]['ID_TIPO']));					
			}
		});
	}

	function setLocal(str){
		$('#ID_LOCAL').html('');
		$.getJSON("/classes/horaextra/he_local_ajax.php?s="+str, function(result){
			console.log(str);
			for(i = 0; i< result.data.length; i++){   
				$('#ID_LOCAL').append($('<option>').text(result.data[i]['NM_LOCAL']).attr('value', result.data[i]['ID_LOCAL']));					
			}
		});
	}

	function setSupervisao(str){			
		$('#ID_SUPERVISAO').html('');
		$.getJSON("/classes/locacao/supervisoes_ajax.php?w="+str, function(result){
			for(i = 0; i< result.data.length; i++){   
				$('#ID_SUPERVISAO').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));					
			}
		});
	}

	function setSupervisaoLocal(str){			
		$('#ID_SUPERVISAO_Local').html('');
		$.getJSON("/classes/locacao/supervisoes_ajax.php?w="+str, function(result){
			for(i = 0; i< result.data.length; i++){   
				$('#ID_SUPERVISAO_Local').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));					
			}
		});
	}

	function setEmpregado(str){			
		$('#ID_USUARIO').html('');
		$.getJSON("/classes/usuarios/usuarios_ajax.php?s="+str, function(result){
			for(i = 0; i< result.data.length; i++){   
				$('#ID_USUARIO').append($('<option>').text(result.data[i]['NM_USUARIO']).attr('value', result.data[i]['ID_USUARIO']));					
			}
		});
	}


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
	
	function contaDias(data1, data2){	
		var oneDay = 24*60*60*1000; // hours*minutes*seconds*milliseconds
		
		if (data1.length < 1){
			data1 = new Date(Date.now()).toLocaleString();	//data de hoje
		}
		
		var dia = data1.substr(0, 2);
		var mes = data1.substr(3, 2);			
		var ano = data1.substr(6, 4);	
		var firstDate = new Date(ano,mes, dia);
		
		dia = data2.substr(0, 2);
		mes = data2.substr(3, 2);
		ano = data2.substr(6, 4);
		var secondDate = new Date(ano,mes,dia);
		var diffDays = Math.round(Math.abs((firstDate.getTime() - secondDate.getTime())/(oneDay)));
		return (diffDays);
		document.getElementById('d').value = diffDays;
	}

	function calculaHora(){
		var dayInicio = document.getElementById('DT_HE_INICIO').value.substr(0,2);
		var monthInicio = document.getElementById('DT_HE_INICIO').value.substr(3,2);
		var yearInicio = document.getElementById('DT_HE_INICIO').value.substr(6,4);
		var dayFim = document.getElementById('DT_HE_FIM').value.substr(0,2);
		var monthFim = document.getElementById('DT_HE_FIM').value.substr(3,2);
		var yearFim = document.getElementById('DT_HE_FIM').value.substr(6,4);
		var DT_HE_FIM = moment([yearFim, monthFim, dayFim, hourInicio, minuteInicio], 'YYYY-MM-DD HH:mm');
		
		var hourInicio = document.getElementById('HR_HE_INICIO').value.substr(0,2);
		var minuteInicio = document.getElementById('HR_HE_INICIO').value.substr(3,2);
		var hourFim = document.getElementById('HR_HE_FIM').value.substr(0,2);
		var minuteFim = document.getElementById('HR_HE_FIM').value.substr(3,2);
		var diffMins = parseInt(minuteFim)-parseInt(minuteInicio);
		var dataFinal = moment([yearFim, monthFim, dayFim, hourFim, minuteFim], 'YYYY-MM-DD HH:mm');
		var dataInicial = moment([yearInicio, monthInicio, dayInicio, hourInicio, minuteInicio], 'YYYY-MM-DD HH:mm');
		var totalTempo = dataFinal.diff(dataInicial, 'minutes');
		var totalMin = parseInt(totalTempo)%60;
		var NR_TEMPO_HE = dataFinal.diff(dataInicial, 'hours');
		var zero = "0";

		if (totalMin<10){
			totalMin = zero.concat(totalMin);
		}
		var total = NR_TEMPO_HE+":"+totalMin;
		document.getElementById('NR_TEMPO_HE').value = total;
		document.getElementById('NR_TEMPO_HE2').value = total;

		// document.getElementById('c').value = document.getElementById('dataInicio').value;

	}

	$(function() {
    	$( "#DT_HE_INICIO" ).datepicker({format: "dd/mm/yyyy"});
    	$( "#DT_HE_FIM" ).datepicker({format: "dd/mm/yyyy"});
	});

</script>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link href="/classes/style.css" rel="stylesheet" type="text/css">
	<script type="text/javascript" src="/lib/moment/moment.js"></script>        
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
<!-- 			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1" class="active"><a class="selected" href="/sgm/sgm/materiais/cadastros/cad_material.php">Material</a></li>
				<li id="tab_2" ><a href="/sgm/materiais/cadastros/cad_posicao.php">Posição</a></li>
				<li id="tab_2" ><a href="/sgm/materiais/cadastros/cad_endereco.php">Endereço</a></li>
			</ul> -->
			<!-- CABEÇALHO -->		
			<div >
				<div class="panel panel-default">
					<div class="panel-body">

					<form name="formdados" method="post" action="salva_he.php" enctype="multipart/form-data">

						<div class="row panel-heading">
							<h3>Cadastro de hora extra</h3>
						</div>
						<br>

						<div class="row">
							<div class="page-header">
							</div>
							<div class="col-md-4">
								<label for="ID_SUPERVISAO">Supervisão</label>
								<select id="ID_SUPERVISAO" name="ID_SUPERVISAO"  onchange="setEmpregado(this.value)">
									<option selected disabled></option>
								</select>
							</div>
							<div class="col-md-4">
								<label for="ID_USUARIO">Empregado</label>
								<select id="ID_USUARIO" name="ID_USUARIO">
								</select>
							</div>
							<div class="col-md-4">
								<label for="TP_HE">Tipo de Hora extra</label>
								<select id="TP_HE" name="TP_HE" onchange="setTipoHE(this.value)">
									<option selected value="0" disabled></option>
									<option value="1">Extensão</option>
									<option value="2">Convocação</option>
									<!-- <option value="3">Interstício</option> -->
									<option value="4">Folga</option>
									<option value="5">Sáb. Dom. e Feriados</option>
								</select>	
							</div>
						</div>
						<br>
						
						<div class="row">
							<div class="col-md-2">
								<label class="labelcampos" for="dataInicio">Data Início</label>
								<input type="text" placeholder="__/__/____" id="DT_HE_INICIO" name="DT_HE_INICIO">
							</div>
							<div class="col-md-2">
								<label class="labelcampos" for="horaFim">Hora Inicio</label>
								<input type="time" placeholder="__:__" id="HR_HE_INICIO" name="HR_HE_INICIO">
							</div>
							<div class="col-md-2">
								<label class="labelcampos" for="dataFim">Data Fim</label>
								<input type="text" placeholder="__/__/____" id="DT_HE_FIM" name="DT_HE_FIM">
							</div>
							<div class="col-md-2">
								<label class="labelcampos" for="horaFim">Hora Fim</label>
								<input type="time" placeholder="__:__" id="HR_HE_FIM" name="HR_HE_FIM" onchange="calculaHora()">
							</div>
							<div class="col-md-4">
								<label class="labelcampos" for="NR_TEMPO_HE">Total Horas</label>
								<input type="text" id="NR_TEMPO_HE2" name="NR_TEMPO_HE2" disabled>
								<input type="hidden" id="NR_TEMPO_HE" name="NR_TEMPO_HE">
							</div>
						</div>

						<div class="row">
							<div class="page-header">
							</div>
							<div class="col-md-3">
								<label for="ID_MOTIVO">Motivo</label>
								<select id="ID_MOTIVO" name="ID_MOTIVO" onchange="setTpMotivo(this.value)"></select>
							</div>
							<div class="col-md-3">
								<label for="ID_TP_MOTIVO">Tipo do motivo</label>
								<select id="ID_TP_MOTIVO" name="ID_TP_MOTIVO"">
								</select>
							</div>
							<div class="col-md-3">
								<label for="ID_SUPERVISAO_Local">Supervisão do local</label>
								<select id="ID_SUPERVISAO_Local" name="ID_SUPERVISAO_Local"  onchange="setLocal(this.value)">
									<option selected disabled></option>
								</select>
							</div>
							<div class="col-md-3">
								<label for="ID_LOCAL">Local</label>
								<select id="ID_LOCAL" name="ID_LOCAL">
									<option selected=""></option>
								</select>
							</div>

						</div>
						<br>


						<br>				
						<div class="row"> 
							<input type="hidden" name="tipo" value="<?=$tipo?>">
							<div class="col-md-12" align="center">
								<button title="Salvar nova solicitação de demanda" class="btn btnvale" onclick="return validaform()">Salvar</button>
								<button title="Cancela a nova solicitação" class="btn btnvale" onclick="cancelar()">Cancelar</button>
							</div>
						</div>
						<!-- <div class="row">
							<div class="col-md-4">
								<label class="labelcampos" for="totalHora">Total Horas</label>
								<input type="text" id="c" name="c" disabled>
							</div>
						</div> -->

					</div>
					</form>
					</div>
				</div>
			</div>
		</div>		
</body>
</html>