<?php	
	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");	
	include($_SERVER['DOCUMENT_ROOT']."/classes/rodape.php");

// session_start();
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";
noerrors();

checalogin();

// $permissao = checapermissao(14);	
// if (!$permissao){	
// 		echo '<script type="text/javascript">alert("Seu acesso não possui permissão para essa ação.")</script>';	
// 		echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
// }

?>
<script type="text/javascript">
	setMotivo();
	setLocal();	
	setSupervisao(1);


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
<div class="container">
	<div class="row">
		<div class="col-md-3">
			
		</div>
	</div>	
</div>


	<div class='conteudo' id="conteudo">		
		<div class="grande-tab">
			<div >
				<div class="panel panel-default">
					<div class="panel-body">

					<form name="formdados" method="post" action="salva_he.php" enctype="multipart/form-data">

						<div class="row panel-heading">
							<h3>Cadastro de hora extra</h3>
						</div>
						<br>
						<div class="row">
							<div class="col-md-3">
								<label for="NR_ANO_REFERENCIA">Ano</label>
								<select id="NR_ANO_REFERENCIA" name="NR_ANO_REFERENCIA"  onchange="setEmpregado(this.value)">
									<option selected disabled></option>
									<option value="2019">2019</option>
									<option value="2020">2020</option>
									<option value="2021">2021</option>
									<option value="2022">2022</option>
									<option value="2023">2023</option>
								</select>
							</div>	
						</div>
<br><br>
						<div class="row">
							<table>
								<tr>
									<td></td>
									<td>Vitória</td>
									<td>Colatina</td>
									<td>Conselheiro Pena</td>
									<td>Governador Valadares</td> 
									<td>Mário Carvalho</td>
									<td>Drummond</td>
									<td>Santa Bárbara</td>
									<td>Funil</td>
									<td>Bordo</td>
									<td>Tecnologia Operacional</td>
									<td>Confiabilidade</td>
									<td>PCM Eletro</td>
								</tr>
								<tr>
									<th>Janeiro</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Fevereiro</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Março</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Abril</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Maio</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Junho</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Julho</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Janeiro</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Agosto</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Setembro</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Outubro</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Novembro</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
								<tr>
									<th>Dezembro</th>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
									<td><input type="time" name=""></td>
								</tr>
							</table>
						</div>

							<div class="col-md-3">
								<label for="NR_MES_REFERENCIA">Mês</label>
								<select id="NR_MES_REFERENCIA" name="NR_MES_REFERENCIA">
									<option value="01">Janeiro</option>
									<option value="02">Fevereiro</option>
									<option value="03">Março</option>
									<option value="04">Abril</option>
									<option value="05">Maio</option>
									<option value="06">Junho</option>
									<option value="07">Julho</option>
									<option value="08">Agosto</option>
									<option value="09">Setembro</option>
									<option value="10">Outubro</option>
									<option value="11">Novembro</option>
									<option value="12">Dezembro</option>
								</select>
							</div>
							<div class="col-md-3">
								<label class="labelcampos" for="NR_TEMPO_HE">Tempo</label>
								<input  type="time" id="NR_TEMPO_HE" name="NR_TEMPO_HE">
							</div>

						</div>
						
	


						<br>				
						<div class="row"> 
							<input type="hidden" name="tipo" value="<?=$tipo?>">
							<div class="col-md-12" align="center">
								<button title="Salvar nova solicitação de demanda" class="btn btnvale" onclick="return validaform()">Salvar</button>
								<button title="Cancela a nova solicitação" class="btn btnvale" onclick="cancelar()">Cancelar</button>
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