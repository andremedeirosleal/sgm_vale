<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/to/sidebar/sidebar.php");	
include($_SERVER['DOCUMENT_ROOT']."/sgm/to/controles/dados.php");	

checalogin();
?>
<!DOCTYPE html>
<html lang="en">
<style>
	.btnvale{
		z-index = 10;
		width:100px;
	}
	
	
</style>
<body >	
	
	
	<div class='conteudo' id="conteudo">		
		
		<!--TABS-->
		<ul class="nav nav-tabs">
			<li id="" class="active"><a style="background-color:#F8F9FA;" href="#">Minhas demandas</a></li>
			<li id="" ><a href="demandas_status.php">Ver por status</a></li>							
			<li id="" ><a href="demandas_todas.php">Ver todas</a></li>							
		</ul>
		
		<div class="grande-tab">			
			<br><br>
		
			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1" class="active"><a href="#">Nova demanda</a></li>
				<li id="tab_2" ><a href="/sgm/to/demandas_cadastrei.php">Demandas que cadastrei</a></li>
				<li id="tab_3" ><a href="/sgm/to/demandas_minhas.php">Minhas demandas</a></li>			
			</ul>
			<!-- CABEÇALHO -->		
			<div align="center" >
				<div align="center" class="panel panel-default" style="margin-left:5px; margin-right:5px">
					<div class="panel-body" >
					
						<table  align="center" class="" width="98%" border="0">
							<tr>
								<td colspan="2">
									<label class="labelcampos" for="DESCRICAO">Descrição da demanda*</label>	
									<textarea class="form-control" id="DESCRICAO" name="DESCRICAO" rows="10" ></textarea>								
								</td>						
							</tr>
							<tr>
								<td  colspan="2">
									<label class="labelcampos" for="ID_CRITICIDADE">Criticidade*</label>
									<select style="width:300px; height:30px !important; margin-top:10px" id="CRITICIDADE"/>									
								</td>
							</tr>																	
							<tr>
								<td >								
									<div align="right" style="margin:5px;"><button align="middle"  title="Salvar nova solicitação de demanda" class="btn btnvale" onclick="validaform()">Salvar</button></div>								
								</td>
								<td >
									<div align="left" style="margin:5px;"><button align="middle"  title="Cancela a nova solicitação" class="btn btn-default btnvale"   onclick="cancelar()">Cancelar</button></div>
								</td>
							</tr>
						</table>						
						
					</div>
				</div>
			</div>
		</div>		
	</div>
		
	<script language="javascript">				
		
		
		
		
		function cancelar(){
			window.location="/sgm/to/index.php";
		}
		
		function validaform(){		
			
			var DS_DEMANDA = document.getElementById('DESCRICAO').value;
			var ID_CRITICIDADE = document.getElementById('CRITICIDADE').value;
			var str = "";
						
			if (DS_DEMANDA.length < 10){				
				document.getElementById('DESCRICAO').focus();
				msgalert("Preencha com mais detalhes o campo 'DESCRIÇÃO DA DEMANDA'.");				
				return false;
			}
			
			if (ID_CRITICIDADE.length < 1){
				document.getElementById('CRITICIDADE').focus();
				msgalert("Selecione a criticidade da demanda.");				
				return false;
			}			
						
			str += "&DS_DEMANDA=" + DS_DEMANDA;
			str += "&ID_CRITICIDADE=" + ID_CRITICIDADE;	
			str += "&ID_SOLICITANTE=" + "<?php echo $_SESSION['ID_USUARIO'] ?>";				
			str += "&acao=incluir";
			str += "&DT_SOLICITACAO=" + datahoje();
			
			
			
			if (window.XMLHttpRequest) {
				// code for IE7+, Firefox, Chrome, Opera, Safari
				xmlhttp = new XMLHttpRequest();
			} else {
				// code for IE6, IE5
				xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
			}
			xmlhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					var str = this.response
					
					if (str.indexOf('sucesso') > -1){
						msgalert("DEMANDA INCLUÍDA COM SUCESSO!");
						document.getElementById("DESCRICAO").value = "";
						document.getElementById("DESCRICAO").focus();						
					}else{				
						if (str.indexOf('erro') > -1){
							msgalert("Erro ao tentar salvar o registro.\n"+str);							
						}else{
							msgalert("Preencha corretamente os campos obrigatórios (" + str + ").");
							document.getElementById(str).focus();
						}
					}
				}
			};
			xmlhttp.open("GET","/sgm/to/controles/controles_ajax.php?"+str,true);
			xmlhttp.send();					
		}
		
		
		function datahoje(){
			var dia = "";
			var mes = "";
			var ano = "";
			var strtdate = "";
			
			now = new Date;
			dia = now.getDate();
			if (dia < 10) dia = "0" + dia;
			
			mes = now.getMonth() + 1;
			if (mes < 10) mes = "0" + mes;
						
			ano = now.getFullYear();
			
			strdate = ano + "-" +  mes + "-" + dia; 
			return strdate;
		}
		
		window.onload = function() {			
			//preenche criticidade							
			$.getJSON("/sgm/to/ajax/criticidade_ajax.php", function(result){						
				for(i = 0; i< result.data.length; i++){   
					$('#CRITICIDADE').append($('<option>').text(result.data[i].DS_CRITICIDADE).attr('value', result.data[i].ID_CRITICIDADE));					
				}
			});
		}
	</script>
</body>
</html>