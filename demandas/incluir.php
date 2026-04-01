<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/demandas/sidebar/sidebar.php");	
//include($_SERVER['DOCUMENT_ROOT']."/sgm/demandas/controles/dados.php");	

checalogin();

//carrega a gerência do usuário
mysqli_select_db($con, 'LOCACAO');
$sql = "SELECT ID_GERENCIA, NM_SUPERVISAO FROM TBL_SUPERVISOES WHERE ID_SUPERVISAO = ". $_SESSION['ID_SUPERVISAO'];
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_array($query);
$gerencia = $row['ID_GERENCIA'];

?>
<!DOCTYPE html>
<html lang="en">
<style>
	.btnvale{
		z-index = 10;
		width:100px;
	}
	
	.destino{
		margin-left:10px;
		margin-right:10px;		
		height:70px;
		border: 1px solid #cccccc;
		border-radius:5px;
		
	}
	
	table.table-bordered > tbody > tr > td{
		border:none !important;
	}
	
	.hide{
		visibility:hidden;		
	}
	
	.labelcampos{
		
		margin-left:10px!important;
	}
</style>
<body >	
	
	
	<div class='conteudo' id="conteudo">		
		
		<!--TABS-->
		<ul class="nav nav-tabs">
			<li id="" class="active"><a class="selected" style="background-color:#F8F9FA;" href="#">Minhas demandas</a></li>
			<li id="" ><a href="demandas_status.php">Ver por status</a></li>	
			<li id="" ><a href="demandas_executantes.php">Ver por executantes</a></li>
			<li id="" ><a href="demandas_todas.php">Ver todas</a></li>							
		</ul>
		
		<div class="grande-tab">			
			<br><br>
		
			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1" class="active"><a class="selected" href="#">Nova demanda</a></li>
				<li id="tab_2" ><a href="/sgm/demandas/demandas_cadastrei.php">Demandas que cadastrei</a></li>
				<li id="tab_3" ><a href="/sgm/demandas/demandas_minhas.php">Minhas demandas</a></li>			
			</ul>
			<!-- CABEÇALHO -->		
			<div align="center" >
				<div align="center" class="panel panel-default" style="margin-left:5px; margin-right:5px">
					<div class="panel-body" >
						
						<div align="left">
							<label class="labelcampos" style="padding-left:10px !important;" >Area executante da demanda*</label>
						</div>
						<div class="destino">
							<table  align="center" class="" width="98%" border="0">								
								<tr>
									<td>
										<label class="labelcampos" for="EXECUTANTE">Executante*</label>
									</td>
									<td>
										<label class="labelcampos hide" id="lb_gerencia" for="GERENCIA">Gerência*</label>
									</td>
									<td>
										<label class="labelcampos hide" id="lb_supervisao" for="SUPERVISAO">Supervisão*</label>
									</td>
								</tr>
								<tr>
									<td>
										<table  border="0" align="left">
											<tr>												
												<td>
													<div align="left">
														<select autofocus style="width:300px; height:30px !important; margin:10px;" id="EXECUTANTE" onchange="show_area()" >
															<option value=""></option>
															<option value="<?php echo $_SESSION['ID_USUARIO'];?>"><?php echo $_SESSION['NM_USUARIO'];?> </option>
															<option value="sup">Outro</option>
														</select>
													</div>
												</td>	
											</tr>
										</table>
									</td>									
									<td>
										<select style="width:300px; height:30px !important; margin:10px;" class="hide" id="GERENCIA" onchange="setsupervisao(this.value)"/>									
									</td>									
									<td>
										<select style="width:300px; height:30px !important; margin:10px;" class="hide" id="SUPERVISAO"/>											
									</td>
								</tr>						
							</table>
						</div>
						
						<br>
						<table  align="center" class="" width="98%" border="0">
							
							<tr>
								<td colspan="2">
									<label class="" for="DESCRICAO">Descrição da demanda* </label> &nbsp &nbsp máximo(<span id="contachar">1000</span>)	
									<textarea class="form-control" id="DESCRICAO" name="DESCRICAO" rows="10" maxlength="1000" onkeyup="contachar(this.value, '1000')"></textarea>								
								</td>						
							</tr>
							<tr>
								<td  colspan="2">
									&nbsp								
								</td>								
							</tr>
							<tr>
								<td  colspan="">
									<label class="" for="ID_CRITICIDADE">Criticidade*</label>
									<select style="width:300px; height:30px !important;" id="CRITICIDADE"/>									
								</td>	
								<td>
									<div align="left">
										
									</div>
								</td>
							</tr>
						</table>	
					
											
						<div align="center" style="margin-left:9px; margin-right:9px" id="detalhes" class="collapse">
							<br>
							<table align="left" class=" table table-bordered " border="0" style="border:0px solid white !important">
								<tr>										
									<td>
										<label  class=" "  for="DT_CONCLUSAO">Previsão de início</label>
										<input type="text" class="form-control data" maxlength="10" name="DT_INI_PREVISAO" id="DT_INI_PREVISAO" placeholder="__/__/____"   >																			
									</td>
									<td>
										<label  class=" " for="DT_CONCLUSAO">Previsão de término</label>
										<input type="text" class="form-control data" maxlength="10" name="DT_FIM_PREVISAO" id="DT_FIM_PREVISAO" placeholder="__/__/____"  >																			
									</td>
									<td>
										<label  class=" " for="DS_OM">Ordem de manutenção</label>
										<input type="text" class="form-control" maxlength="50" name="DS_OM" id="DS_OM">																			
									</td>
								</tr>	
								<tr>
									<td colspan="3">
										<label class="" for="DS_ACOMPANHAMENTO">Acompanhamento da demanda</label>&nbsp &nbsp máximo(<span id="contachar">5000</span>)	
										<textarea class="form-control" id="DS_ACOMPANHAMENTO" name="DS_ACOMPANHAMENTO" maxlength="5000" rows="5" ></textarea>									
									</td>
								</tr>
							</table>						
							<br>					
							<table align="left" class=" table table-bordered" border="0" style="border:0px solid white !important">
								<tr>										
									<td colspan="2">
										<label  class="" for="ID_STATUS">Status</label>
										<select class="form-control" id="ID_STATUS"/>
									</td>
									<td>
										<label  class=" " for="DT_CONCLUSAO">Data conclusão</label>
										<input type="text" class="form-control data" maxlength="10" name="DT_CONCLUSAO" id="DT_CONCLUSAO" placeholder="__/__/____"  >
									</td>
								</tr>
								<tr>
									<td colspan="3">
										<label  class="" for="DS_CONCLUSAO">Descrição da conclusão</label>
										<textarea class="form-control" id="DS_CONCLUSAO" name="DS_CONCLUSAO" rows="3" ></textarea>									
									</td>																
								</tr>
							</table>
						</div>
						
											
						<!--div align="center" class="hide" id="btn_detalhes">
							<button class="btn btn-default" style="width:300px" data-toggle="collapse" data-target="#detalhes" class="collapsed" title="Exibe mais opções de preenchimento" ><i class="fa fa-list-alt  fa-lg"></i>  Preencher detalhes</button>			
						</div-->
						
						<table border="0" align="center">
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
		//armazena o id do último insert
		var CODIGO_DEMANDA ="";	
		
		$(document).ready(function() {	
			//configuração do datepicker
			$('.data').datepicker({
				format: "dd/mm/yyyy",
				language: "pt-BR",				
				todayHighlight: true
			});	
			$('.data').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			}); 
			
			
			$('.datepicker')
				.on('changeDate show', function(e) {
					// Revalidate the date when user change it
					$('.data').bootstrapValidator('revalidateField', 'endDate');
			});
			
			
			
			//CARREGA Status
			setstatus();
		}); 
		
		function cancelar(){
			window.location="/sgm/demandas/index.php";
		}
		
		
		function show_area(){
			var executante = document.getElementById("EXECUTANTE").value
			if (executante != 'sup'){
				$("#lb_gerencia, #lb_supervisao, #GERENCIA, #SUPERVISAO").addClass("hide");					
			}else{
				$("#lb_gerencia, #lb_supervisao, #GERENCIA, #SUPERVISAO").removeClass("hide");					
			}
			
			if(executante != 'sup' && executante.length >0){
				$("#detalhes").removeClass("collapse");					
			}else{
				$("#detalhes").addClass("collapse");	
			}
			
			
		}
		
		
		var str = "";
		function validaform(){		
			
			var DS_DEMANDA = document.getElementById('DESCRICAO').value;
			var ID_CRITICIDADE = document.getElementById('CRITICIDADE').value;
			var SUPERVISAO = document.getElementById('SUPERVISAO').value;
			var EXECUTANTE = document.getElementById('EXECUTANTE').value;
			
			//valida se executante esta preenchido
			if (EXECUTANTE.length ==0){
				document.getElementById('EXECUTANTE').focus();
				msgalert("Preencha os campos 'ÁREA EXECUTANTE DA DEMANDA'.");				
				return false;
			}
			
			if (EXECUTANTE.length == 'sup')
				if (SUPERVISAO.length < 1){				
					document.getElementById('SUPERVISAO').focus();
					msgalert("Preencha os campos 'ÁREA EXECUTANTE DA DEMANDA'.");				
					return false;
				}
			
			if (DS_DEMANDA.length < 5){				
				document.getElementById('DESCRICAO').focus();
				msgalert("Preencha com mais detalhes o campo 'DESCRIÇÃO DA DEMANDA'.");				
				return false;
			}
			
			if (ID_CRITICIDADE.length < 1){
				document.getElementById('CRITICIDADE').focus();
				msgalert("Selecione a criticidade da demanda.");				
				return false;
			}			
			
			//preenche a string de dados
			str += "&DS_DEMANDA=" + settextOUT(DS_DEMANDA);
			str += "&ID_CRITICIDADE=" + ID_CRITICIDADE;	
			str += "&ID_SOLICITANTE=" + "<?php echo $_SESSION['ID_USUARIO'] ?>";	
			str += "&ID_AREA_EXECUTANTE=" + SUPERVISAO;
			str += "&acao=incluir";
			str += "&DT_SOLICITACAO=" + datahoje();			
			
			var detalhes = valida_detalhes();
			if (detalhes) {			
							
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
														
							//Se usuario selecionou a si mesmo como executante
							if (document.getElementById("EXECUTANTE").value != 'sup'){
								//captura o id do último insert
								CODIGO_DEMANDA = str.substr(str.indexOf('sucesso') + 7, str.length);
								incluirexecutante();
							}else{
								msgalert("DEMANDA INCLUÍDA COM SUCESSO!");
								document.getElementById("DESCRICAO").value = "";
								document.getElementById("DESCRICAO").focus();
							}
						}
						
										
						if (str.indexOf('erro') > -1){
							msgalert("Erro ao tentar salvar o registro.\n");							
						}
					}
				};
				xmlhttp.open("GET","/sgm/demandas/controles/controles_ajax.php?"+str,true);
				xmlhttp.send();	
			}
				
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
			//CARREGA A SUPERVISÃO E GERENCIA DO USUARIO
			setTimeout(function(){				
				document.getElementById('GERENCIA').value = "<?php echo $gerencia;?>";
				document.getElementById('SUPERVISAO').value = "<?php echo $_SESSION['ID_SUPERVISAO'];?>";		
				//document.getElementById('DESCRICAO').focus();
				
			},500);				
		}
		
		
		setgerencia();						
		setsupervisao('"<?php echo $gerencia;?>"');	
		setcriticidade();
		
		//define o menu ativo		
		$("#nmdemandas").addClass("active");
		
		//carrega as gerencias
		function setgerencia(){			
			var str = "";
			$('#GERENCIA').html('');
			$.getJSON("/classes/locacao/gerencias_ajax.php?w="+str, function(result){
				for(i = 0; i< result.data.length; i++){   
					$('#GERENCIA').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));					
				}
			});
		}			
		
		function setsupervisao(str){			
			$('#SUPERVISAO').html('');
			$.getJSON("/classes/locacao/supervisoes_ajax.php?w="+str, function(result){
				for(i = 0; i< result.data.length; i++){   
					$('#SUPERVISAO').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));					
				}
			});
		}
		
		function setcriticidade(){
			//preenche criticidade	
			$('#CRITICIDADE').html('');			
			$.getJSON("/classes/demandas/criticidade_ajax.php", function(result){						
				for(i = 0; i< result.data.length; i++){   
					$('#CRITICIDADE').append($('<option>').text(result.data[i].DS_CRITICIDADE).attr('value', result.data[i].ID_CRITICIDADE));					
				}
			});
		}
		
		
		//preenche status;
		function setstatus(){
			$.getJSON("/classes/demandas/status_ajax.php" , function(result){						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_STATUS').append($('<option>').text(result.data[i].DS_STATUS).attr('value', result.data[i].ID_STATUS));					
				}
				document.getElementById("ID_STATUS").value = 5; //não iniciada
			});
		}
		
		function valida_detalhes(){			
			//VALIDAÇÃO DAS DATAS
			var DTINI = document.getElementById('DT_INI_PREVISAO').value;
			var DTFIM = document.getElementById('DT_FIM_PREVISAO').value;
			var DTCONCL =  document.getElementById('DT_CONCLUSAO').value;
			var IDSTATUS =  document.getElementById('ID_STATUS').value;
			var DSCONCL = document.getElementById('DS_CONCLUSAO').value;
			var OM = document.getElementById('DS_OM').value;
			var EXECUTANTE = document.getElementById('EXECUTANTE').value;
		
			//verifica se a opção de executante é o próprio usuario, se não for retorna true porque não haverá detalhes
			if (EXECUTANTE == 'sup' || EXECUTANTE.length <1) return true;
			
			
			//checa se uma das duas datas está preenchida e cobra que as duas estejam.
			if (DTFIM.length >0 || DTINI.length >0)
				if (DTFIM.length < 1 || DTINI.length < 1){
					msgalert('Preencha corretamente as datas de "PREVISÃO".');
					document.getElementById('DT_INI_PREVISAO').focus();
					return false;
				}

				
			//compara se data FIM PREVISAO E MENOR 		
			var compara = comparadatas(DTFIM, DTINI);
			if (compara == 'menor'){
				msgalert('"DATA FIM PREVISÃO" não pode ser menor que "DATA INÍCIO PREVISÃO".');
				document.getElementById('DT_FIM_PREVISAO').focus();
				return false;
			}
			
			//REQUISITOS PARA CONCLUIR A DEMANDA  	
			if (IDSTATUS == 2){
				//Checa se data de conclusao esta preenchida 	
				if (DTCONCL.length < 1){
					msgalert('Preencha o campo "DATA DE CONCLUSÃO" para concluir a demanda.');
					document.getElementById('DT_CONCLUSAO').focus();
					return false;
				}
				
				//checa se descrição da conclusão está preenchido.
				/*if (DSCONCL.length < 20){
					msgalert('Preencha com mais detalhes o campo "DESCRIÇÃO DA CONCLUSÃO".');
					document.getElementById('DS_CONCLUSAO').focus();
					return false;
				}*/
			}else{
				//verifica se data conclusao esta preenchida mas STATUS nao e CONCLUIDA
				if (DTCONCL.length > 0){
					var confirma = false;
					confirma = confirm('"DATA CONCLUSÃO" está preenchida mas status está diferente de "CONCLUÍDA".\n\nDeseja concluir essa demanda?');
					if (confirma){
						document.getElementById("ID_STATUS").value = 2;
						document.getElementById("DT_CONCLUSAO").focus();
					}else{	
						document.getElementById("DT_CONCLUSAO").value = "";
						return false;
					}
				}
			}
			
			//verifica se status é diferente de "NÃO INICIADA"
			if (IDSTATUS != 5){
				//verifica se datas previsão estão preenchidas
				if (DTINI.length < 1 || DTFIM.length <1){
					msgalert("Preencha os campos 'DATAS DE PREVISÃO'.");
					document.getElementById('DT_INI_PREVISAO').focus();
					return false;
				}
			}
			
			//verifica se status é aguardando OM
			if (IDSTATUS == 6 && OM.length > 0 ){
				msgalert('Campo "ORDEM DE MANUTENÇÃO" tem que estar vazio para ser aceito o status "AGUARDANDO OM".');
				document.getElementById('DS_OM').focus();
				return false;
			}
			
			
			
			str += "&DT_CONCLUSAO=" + formatadata(document.getElementById('DT_CONCLUSAO').value);				
			str += "&DT_INI_PREVISAO=" + formatadata(document.getElementById('DT_INI_PREVISAO').value);				
			str += "&DT_FIM_PREVISAO=" + formatadata(document.getElementById('DT_FIM_PREVISAO').value);							
			str += "&DS_ACOMPANHAMENTO=" + settextOUT(document.getElementById('DS_ACOMPANHAMENTO').value);			
			str += "&ID_STATUS=" + settextOUT(document.getElementById('ID_STATUS').value);
			str += "&DS_CONCLUSAO=" + settextOUT(document.getElementById('DS_CONCLUSAO').value);
			str += "&DS_OM=" + settextOUT(document.getElementById('DS_OM').value);			
			return true;
		}
		
		function incluirexecutante(){				
			var str = "";			
			str = "&ID_DEMANDA=" + CODIGO_DEMANDA;
			str += "&ID_EXECUTANTE= <?php echo $_SESSION['ID_USUARIO'];?>";				
			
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
					}				
					
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar incluir executante.");							
					}
					
					if (str.indexOf('acesso') > -1){
						msgalert("Seu acesso não possui permissão para incluir executantes.");							
					}
				}
			};
			str = "/sgm/demandas/controles/controles_executantes_ajax.php?acao=incluir" + str			
			xmlhttp.open("GET",str,true);
			xmlhttp.send();					
		}
	</script>
</body>
</html>